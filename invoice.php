<?php
// invoice.php - Nota pembayaran (siap cetak)
// ?nota=ID  -> nota gabungan (satu atau beberapa hewan milik satu pelanggan)
// ?id=ID    -> transaksi tunggal (nota lama atau tagihan yang belum dibayar)
require_once __DIR__ . '/config/functions.php';
requireLogin();

$notaId = (int)($_GET['nota'] ?? 0);
$transId = (int)($_GET['id'] ?? 0);
if ($notaId <= 0 && $transId <= 0) {
    header('Location: checkout.php');
    exit;
}

$db = getDBConnection();
$selectItem = "
    SELECT t.*,
           COALESCE(t.pet_nama, p.nama) as pet_nama, COALESCE(t.pet_jenis, p.jenis) as pet_jenis,
           COALESCE(t.pet_ras, p.ras) as pet_ras, p.umur as pet_umur, COALESCE(t.pet_berat, p.berat_kg) as pet_berat,
           COALESCE(t.owner_nama, o.nama) as owner_nama, COALESCE(t.owner_telepon, o.telepon) as owner_telepon,
           COALESCE(t.owner_alamat, o.alamat) as owner_alamat,
           c.nomor as cage_nomor,
           s.nama as service_nama, s.kategori as service_kategori
    FROM transactions t
    LEFT JOIN pets p ON p.id = t.pet_id
    LEFT JOIN owners o ON o.id = p.owner_id
    LEFT JOIN cages c ON c.id = t.cage_id
    LEFT JOIN services s ON s.id = t.service_id
";

$nota = null;
if ($notaId > 0) {
    $stmt = $db->prepare("SELECT * FROM invoices WHERE id = ?");
    $stmt->execute([$notaId]);
    $nota = $stmt->fetch();
    if (!$nota) die('Nota tidak ditemukan.');
    $stmt = $db->prepare($selectItem . " WHERE t.invoice_id = ? ORDER BY t.id");
    $stmt->execute([$notaId]);
    $items = $stmt->fetchAll();
} else {
    $stmt = $db->prepare($selectItem . " WHERE t.id = ?");
    $stmt->execute([$transId]);
    $items = $stmt->fetchAll();
    // Transaksi yang sudah punya nota gabungan dialihkan ke notanya
    if ($items && !empty($items[0]['invoice_id'])) {
        header('Location: invoice.php?nota=' . (int)$items[0]['invoice_id']);
        exit;
    }
}
if (empty($items)) die('Transaksi tidak ditemukan.');

$pelanggan = $items[0];
$totalTagihan = (int)array_sum(array_column($items, 'total_biaya'));
if ($nota) {
    $lunas = true;
    $kodeNota = 'NOTA-' . str_pad($nota['id'], 5, '0', STR_PAD_LEFT);
    $metode = $nota['metode_bayar'];
    $dibayar = (int)$nota['jumlah_bayar'];
    $kembalian = (int)$nota['kembalian'];
    $tanggalNota = $nota['created_at'];
} else {
    $lunas = $items[0]['status'] === 'Selesai';
    $kodeNota = 'INV-' . str_pad($items[0]['id'], 5, '0', STR_PAD_LEFT);
    $metode = 'Tunai';
    $dibayar = $items[0]['jumlah_bayar'] !== null ? (int)$items[0]['jumlah_bayar'] : null;
    $kembalian = (int)($items[0]['kembalian'] ?? 0);
    $tanggalNota = null;
}

require __DIR__ . '/views/web/invoice.php';
