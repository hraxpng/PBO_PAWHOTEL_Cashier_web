<?php
// checkin.php - Transaksi Check-In & Kalkulator Tarif OOP Polymorphism
require_once __DIR__ . '/config/functions.php';
require_once __DIR__ . '/models/Transaksi.php';
require_once __DIR__ . '/models/Hewan.php';
requireLogin();

$pageTitle = 'Transaksi Check-In';
$pageHeader = 'Check-In Hewan Peliharaan';
$pageSubHeader = 'Pendaftaran inap hewan, alokasi kamar kandang, dan kalkulasi tarif otomatis';

$db = getDBConnection();
$hargaDasarHari = tarifDasarPenitipan($db);

// Handle Check-In Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pet_id = (int)($_POST['pet_id'] ?? 0);
    $cage_id = (int)($_POST['cage_id'] ?? 0);
    $service_id = !empty($_POST['service_id']) ? (int)$_POST['service_id'] : null;
    $tanggal_masuk = trim($_POST['tanggal_masuk'] ?? '');
    $tanggal_keluar = trim($_POST['tanggal_keluar'] ?? '');

    if ($pet_id <= 0 || $cage_id <= 0 || empty($tanggal_masuk) || empty($tanggal_keluar)) {
        setFlash('danger', 'Harap lengkapi semua data check-in wajib!');
    } else {
        try {
            // Validasi tanggal
            if (!validDate($tanggal_masuk) || !validDate($tanggal_keluar)) {
                throw new InvalidArgumentException('Tanggal tidak valid.');
            }
            $dMasuk = new DateTime($tanggal_masuk);
            $dKeluar = new DateTime($tanggal_keluar);
            $interval = $dMasuk->diff($dKeluar);
            $lama_hari = (int)$interval->format('%r%a');

            if ($lama_hari <= 0) {
                setFlash('danger', 'Tanggal keluar harus minimal 1 hari setelah tanggal masuk.');
                header('Location: checkin.php');
                exit;
            }

            // Ambil data hewan & pemilik untuk snapshot history
            $stmtPet = $db->prepare("
                SELECT p.*, o.nama as owner_nama, o.telepon as owner_telepon, o.alamat as owner_alamat
                FROM pets p
                JOIN owners o ON o.id = p.owner_id
                WHERE p.id = ?
            ");
            $stmtPet->execute([$pet_id]);
            $petData = $stmtPet->fetch();

            if (!$petData) {
                setFlash('danger', 'Data hewan tidak ditemukan.');
                header('Location: checkin.php');
                exit;
            }

            // Cek apakah hewan sedang menginap
            $isStaying = (int)$db->query("SELECT COUNT(*) FROM transactions WHERE pet_id = $pet_id AND status IN ('Menginap', 'Siap Diambil')")->fetchColumn();
            if ($isStaying > 0) {
                setFlash('warning', 'Hewan "' . htmlspecialchars($petData['nama']) . '" masih memiliki status Menginap aktif!');
                header('Location: checkin.php');
                exit;
            }

            // Ambil data kandang
            $stmtCage = $db->prepare("SELECT * FROM cages WHERE id = ?");
            $stmtCage->execute([$cage_id]);
            $cageData = $stmtCage->fetch();

            if (!$cageData || $cageData['status'] !== 'Kosong') {
                setFlash('danger', 'Kandang terpilih sudah terisi atau tidak valid.');
                header('Location: checkin.php');
                exit;
            }

            if ($cageData['jenis_hewan'] !== $petData['jenis']) {
                setFlash('danger', 'Jenis kandang (' . $cageData['jenis_hewan'] . ') tidak sesuai dengan jenis hewan (' . $petData['jenis'] . ').');
                header('Location: checkin.php');
                exit;
            }

            // Hitung Biaya Penitipan menggunakan Model OOP Polymorphism!
            $hewanObj = buatModelHewan(
                $petData['nama'],
                $petData['jenis'],
                $petData['ras'],
                (int)$petData['umur'],
                (float)$petData['berat_kg']
            );
            $biaya_menginap = $hewanObj->hitungBiaya($hargaDasarHari, $lama_hari);

            // Hitung Biaya Layanan jika dipilih
            $biaya_layanan = 0;
            $status_layanan = 'Tidak Ada';
            if ($service_id) {
                $stmtSrv = $db->prepare("SELECT harga FROM services WHERE id = ? AND LOWER(TRIM(kategori)) <> 'penitipan'");
                $stmtSrv->execute([$service_id]);
                $srvData = $stmtSrv->fetch();
                if ($srvData) {
                    $biaya_layanan = (int)$srvData['harga'];
                    $status_layanan = 'Belum Diproses';
                } else {
                    throw new InvalidArgumentException('Paket layanan tidak valid.');
                }
            }

            $model = new Transaksi($pet_id, $cage_id, $tanggal_masuk, $tanggal_keluar, $lama_hari, $biaya_menginap, $biaya_layanan, 0, $service_id, 'Menginap', $status_layanan);
            $total_biaya = $model->getTotalBiaya();

            // Database Transaction (ACID)
            $db->beginTransaction();
            // Kunci baris hewan pada MySQL agar dua petugas tidak membuat transaksi ganda.
            $lock = $db->prepare('SELECT id FROM pets WHERE id = ?' . (DB_DRIVER === 'mysql' ? ' FOR UPDATE' : ''));
            $lock->execute([$pet_id]);
            if (!$lock->fetchColumn()) throw new RuntimeException('Hewan tidak ditemukan.');
            $active = $db->prepare("SELECT id FROM transactions WHERE pet_id = ? AND status IN ('Menginap', 'Siap Diambil')");
            $active->execute([$pet_id]);
            if ($active->fetchColumn()) throw new RuntimeException('Hewan masih memiliki transaksi aktif.');

            // 1. Update status kandang menjadi Terisi
            $stmtUpdCage = $db->prepare("UPDATE cages SET status = 'Terisi' WHERE id = ? AND status = 'Kosong' AND jenis_hewan = ?");
            $stmtUpdCage->execute([$cage_id, $petData['jenis']]);
            if ($stmtUpdCage->rowCount() === 0) {
                $db->rollBack();
                setFlash('danger', 'Gagal memesan kandang: kandang sudah tidak tersedia.');
                header('Location: checkin.php');
                exit;
            }

            // 2. Insert data transaksi (beserta snapshot hewan & pemilik)
            $stmtTrans = $db->prepare("
                INSERT INTO transactions (
                    pet_id, cage_id, service_id,
                    pet_nama, pet_jenis, pet_ras, pet_berat,
                    owner_nama, owner_telepon, owner_alamat,
                    tanggal_masuk, tanggal_keluar,
                    lama_hari, biaya_menginap, biaya_layanan, total_biaya, status, status_layanan
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Menginap', ?)
            ");
            $stmtTrans->execute([
                $pet_id,
                $cage_id,
                $service_id,
                $petData['nama'],
                $petData['jenis'],
                $petData['ras'],
                $petData['berat_kg'],
                $petData['owner_nama'],
                $petData['owner_telepon'],
                $petData['owner_alamat'],
                $tanggal_masuk,
                $tanggal_keluar,
                $lama_hari,
                $biaya_menginap,
                $biaya_layanan,
                $total_biaya,
                $status_layanan
            ]);

            $newTransId = $db->lastInsertId();
            $db->commit();

            setFlash('success', 'Check-In berhasil! Tiket transaksi #' . $newTransId . ' telah dicatat.');
            header('Location: checkout.php?trans_id=' . $newTransId);
            exit;
        } catch (Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            setFlash('danger', 'Gagal memproses check-in: ' . $e->getMessage());
        }
    }
}

// Data Hewan yang TIDAK sedang menginap
$petsAvailable = $db->query("
    SELECT p.*, o.nama as owner_nama, o.telepon as owner_telepon 
    FROM pets p
    JOIN owners o ON o.id = p.owner_id
    WHERE NOT EXISTS (
        SELECT 1 FROM transactions t WHERE t.pet_id = p.id AND t.status IN ('Menginap', 'Siap Diambil')
    )
    ORDER BY p.nama ASC
")->fetchAll();

// Data Kandang Kosong
$cagesEmpty = $db->query("SELECT * FROM cages WHERE status = 'Kosong' ORDER BY nomor ASC")->fetchAll();

// Data Layanan
$servicesList = $db->query("SELECT * FROM services WHERE LOWER(TRIM(kategori)) <> 'penitipan' ORDER BY nama ASC")->fetchAll();

// Transaksi Aktif Saat Ini
$activeCheckins = $db->query("
    SELECT t.*, p.nama as pet_nama, p.jenis as pet_jenis, p.ras as pet_ras,
           o.nama as owner_nama, c.nomor as cage_nomor, s.nama as service_nama
    FROM transactions t
    JOIN pets p ON p.id = t.pet_id
    JOIN owners o ON o.id = p.owner_id
    JOIN cages c ON c.id = t.cage_id
    LEFT JOIN services s ON s.id = t.service_id
    WHERE t.status IN ('Menginap', 'Siap Diambil')
    ORDER BY t.id DESC
")->fetchAll();

require __DIR__ . '/views/web/checkin.php';
