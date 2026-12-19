<?php
// checkout.php - Check-Out, Update Status Layanan, & Kasir Pembayaran
require_once __DIR__ . '/config/functions.php';
require_once __DIR__ . '/models/Nota.php';
requireLogin();

$pageTitle = 'Check-Out & Kasir';
$pageHeader = 'Kasir Check-Out & Pembayaran';
$pageSubHeader = 'Pembaruan progres grooming salon, verifikasi tagihan, dan proses pelunasan';

$db = getDBConnection();

// 1. Handle Update Status (delegasi ke update_status.php via redirect jika ada POST legacy)

// Kunci pelanggan: beberapa hewan dengan pemilik yang sama digabung dalam satu tagihan
function kunciPelanggan(array $row): string {
    if (!empty($row['owner_id'])) return 'o' . $row['owner_id'];
    return 'n' . md5(strtolower(trim(($row['owner_nama'] ?? '') . '|' . ($row['owner_telepon'] ?? ''))));
}

// Query dasar transaksi + data hewan, pemilik, kandang, dan layanan
$selectTransaksi = "
    SELECT t.*,
           p.owner_id as owner_id,
           i.metode_bayar as metode_bayar,
           COALESCE(t.pet_nama, p.nama) as pet_nama,
           COALESCE(t.pet_jenis, p.jenis) as pet_jenis,
           COALESCE(t.pet_ras, p.ras) as pet_ras,
           COALESCE(t.owner_nama, o.nama) as owner_nama,
           COALESCE(t.owner_telepon, o.telepon) as owner_telepon,
           COALESCE(t.owner_alamat, o.alamat) as owner_alamat,
           c.nomor as cage_nomor,
           s.nama as service_nama
    FROM transactions t
    LEFT JOIN pets p ON p.id = t.pet_id
    LEFT JOIN owners o ON o.id = p.owner_id
    JOIN cages c ON c.id = t.cage_id
    LEFT JOIN services s ON s.id = t.service_id
    LEFT JOIN invoices i ON i.id = t.invoice_id
";

// 2. Pelunasan: satu atau beberapa transaksi milik satu pelanggan jadi satu nota
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'checkout_payment') {
    $ids = array_values(array_unique(array_filter(array_map('intval', (array)($_POST['trans_ids'] ?? [])))));
    $metode = $_POST['metode_bayar'] ?? 'Tunai';
    $uang = parseRupiahInput($_POST['jumlah_bayar'] ?? '');
    $kembali = 'checkout.php' . ($ids ? '?trans_id=' . $ids[0] : '');

    if (empty($ids)) {
        setFlash('danger', 'Pilih minimal satu hewan yang akan dibayar.');
        header('Location: checkout.php');
        exit;
    }

    try {
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $db->prepare($selectTransaksi . " WHERE t.id IN ($marks) AND t.status IN ('Menginap', 'Siap Diambil')");
        $stmt->execute($ids);
        $rows = $stmt->fetchAll();

        if (count($rows) !== count($ids)) {
            throw new RuntimeException('Ada transaksi yang tidak ditemukan atau sudah selesai di-checkout.');
        }
        if (count(array_unique(array_map('kunciPelanggan', $rows))) > 1) {
            throw new RuntimeException('Satu nota hanya boleh berisi hewan milik satu pelanggan.');
        }

        $totalTagihan = (int)array_sum(array_column($rows, 'total_biaya'));
        $nota = new Nota($metode, $totalTagihan, $uang);   // validasi nominal dan hitung kembalian
        $pelanggan = $rows[0];

        $db->beginTransaction();

        $stmtInv = $db->prepare("INSERT INTO invoices (pelanggan_nama, pelanggan_telepon, pelanggan_alamat, metode_bayar, total_tagihan, jumlah_bayar, kembalian) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmtInv->execute([$pelanggan['owner_nama'], $pelanggan['owner_telepon'], $pelanggan['owner_alamat'], $nota->getMetode(), $nota->getTotalTagihan(), $nota->getJumlahBayar(), $nota->getKembalian()]);
        $notaId = (int)$db->lastInsertId();

        $stmtPay = $db->prepare("UPDATE transactions SET status = 'Selesai', jumlah_bayar = total_biaya, kembalian = 0, invoice_id = ? WHERE id = ? AND status IN ('Menginap', 'Siap Diambil')");
        // Kandang kembali Kosong setelah check-out
        $stmtCage = $db->prepare("UPDATE cages SET status = 'Kosong' WHERE id = ?");
        foreach ($rows as $r) {
            $stmtPay->execute([$notaId, $r['id']]);
            if ($stmtPay->rowCount() !== 1) throw new RuntimeException('Transaksi sudah diproses oleh petugas lain.');
            $stmtCage->execute([$r['cage_id']]);
        }

        $db->commit();

        $pesan = count($rows) . ' hewan di-check-out dalam satu nota (' . $nota->getMetode() . ').';
        if ($nota->getKembalian() > 0) $pesan .= ' Kembalian: ' . formatRupiah($nota->getKembalian());
        setFlash('success', 'Check-Out berhasil! ' . $pesan);
        header('Location: invoice.php?nota=' . $notaId);
        exit;
    } catch (Exception $e) {
        if ($db->inTransaction()) $db->rollBack();
        setFlash('danger', 'Gagal memproses check-out: ' . $e->getMessage());
        header('Location: ' . $kembali);
        exit;
    }
}

// Pencarian: nama pelanggan, nama hewan, atau nomor transaksi
$q = trim($_GET['q'] ?? '');
$qAngka = null;
if ($q !== '' && preg_match('/^(?:#|tiket|trx|inv|nota)?[\s\-#]*0*(\d+)$/i', $q, $m)) {
    $qAngka = (int)$m[1];
}

function cocokPencarian(array $row, string $q, ?int $qAngka): bool {
    if ($q === '') return true;
    if ($qAngka !== null && (int)$row['id'] === $qAngka) return true;
    return stripos($row['owner_nama'] ?? '', $q) !== false || stripos($row['pet_nama'] ?? '', $q) !== false;
}

// Transaksi aktif, dipisah: masih dirawat dan siap diambil
$semuaAktif = $db->query($selectTransaksi . " WHERE t.status IN ('Menginap', 'Siap Diambil') ORDER BY t.tanggal_keluar ASC, t.id ASC")->fetchAll();
$hewanPerPelanggan = [];
foreach ($semuaAktif as $r) {
    $hewanPerPelanggan[kunciPelanggan($r)][] = $r;
}

$activeTransactions = array_values(array_filter($semuaAktif, fn($r) => cocokPencarian($r, $q, $qAngka)));
$antreanDirawat = array_values(array_filter($activeTransactions, fn($r) => $r['status'] === 'Menginap'));
$antreanSiap = array_values(array_filter($activeTransactions, fn($r) => $r['status'] === 'Siap Diambil'));

// Transaksi terpilih (dari URL), jika tidak ada pakai yang pertama dalam hasil
$selectedTransId = (int)($_GET['trans_id'] ?? 0);
$selectedTrans = null;
foreach ($activeTransactions as $item) {
    if ((int)$item['id'] === $selectedTransId) { $selectedTrans = $item; break; }
}
if (!$selectedTrans) {
    $selectedTrans = $antreanSiap[0] ?? ($activeTransactions[0] ?? null);
    $selectedTransId = $selectedTrans ? (int)$selectedTrans['id'] : 0;
}

// Hewan lain milik pelanggan yang sama (bisa digabung dalam satu nota)
$hewanSatuNota = [];
if ($selectedTrans) {
    $hewanSatuNota = $hewanPerPelanggan[kunciPelanggan($selectedTrans)] ?? [$selectedTrans];
}

// Ringkasan Pendapatan Hari Ini & Keseluruhan
$totalPendapatanAll = (int)$db->query("SELECT COALESCE(SUM(total_biaya), 0) FROM transactions WHERE status = 'Selesai'")->fetchColumn();

// Riwayat Transaksi Selesai (untuk cetak ulang nota), ikut terfilter pencarian
$riwayatAll = $db->query($selectTransaksi . " WHERE t.status = 'Selesai' ORDER BY t.id DESC")->fetchAll();
$completedTransactions = array_slice(array_values(array_filter($riwayatAll, function ($r) use ($q, $qAngka) {
    return cocokPencarian($r, $q, $qAngka) || ($qAngka !== null && (int)($r['invoice_id'] ?? 0) === $qAngka);
})), 0, 15);

require __DIR__ . '/views/web/checkout.php';
