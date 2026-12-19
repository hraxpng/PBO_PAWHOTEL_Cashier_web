<?php
// index.php - Dashboard Utama
require_once __DIR__ . '/config/functions.php';
requireLogin();

$pageTitle = 'Dashboard';
$pageHeader = 'Dashboard Overview';
$pageSubHeader = 'Ringkasan operasional penitipan, grooming, dan okupansi kandang';

$db = getDBConnection();
$hargaDasarHari = tarifDasarPenitipan($db);

// 1. Data Statistik Utama
$totalHewan = (int)$db->query("SELECT COUNT(*) FROM pets")->fetchColumn();
$totalPemilik = (int)$db->query("SELECT COUNT(*) FROM owners")->fetchColumn();
$totalTransaksiAktif = (int)$db->query("SELECT COUNT(*) FROM transactions WHERE status IN ('Menginap', 'Siap Diambil')")->fetchColumn();
$totalPendapatan = (int)$db->query("SELECT COALESCE(SUM(total_biaya), 0) FROM transactions WHERE status = 'Selesai'")->fetchColumn();

// Statistik Kandang
$totalKandang = (int)$db->query("SELECT COUNT(*) FROM cages")->fetchColumn();
$kandangTerisi = (int)$db->query("SELECT COUNT(*) FROM cages WHERE status = 'Terisi'")->fetchColumn();
$kandangKosong = (int)$db->query("SELECT COUNT(*) FROM cages WHERE status = 'Kosong'")->fetchColumn();
$persenOkupansi = $totalKandang > 0 ? round(($kandangTerisi / $totalKandang) * 100) : 0;

// Statistik Hewan per Jenis
$stmtHewanJenis = $db->query("SELECT jenis, COUNT(*) as jumlah FROM pets GROUP BY jenis");
$hewanPerJenis = ['Kucing' => 0, 'Anjing' => 0, 'Kelinci' => 0];
while ($row = $stmtHewanJenis->fetch()) {
    $hewanPerJenis[$row['jenis']] = (int)$row['jumlah'];
}

// 2. Daftar Kandang untuk visual map
$cages = $db->query("
    SELECT c.*, 
           t.id as trans_id, 
           p.nama as pet_nama, 
           p.ras as pet_ras,
           o.nama as owner_nama,
           t.tanggal_keluar
    FROM cages c
    LEFT JOIN transactions t ON t.cage_id = c.id AND t.status IN ('Menginap', 'Siap Diambil')
    LEFT JOIN pets p ON p.id = t.pet_id
    LEFT JOIN owners o ON o.id = p.owner_id
    ORDER BY c.nomor ASC
")->fetchAll();

// 3. Transaksi Menginap Terkini
$activeStays = $db->query("
    SELECT t.*, p.nama as pet_nama, p.jenis as pet_jenis, p.ras as pet_ras, 
           o.nama as owner_nama, o.telepon as owner_telepon,
           c.nomor as cage_nomor,
           s.nama as service_nama
    FROM transactions t
    JOIN pets p ON p.id = t.pet_id
    JOIN owners o ON o.id = p.owner_id
    JOIN cages c ON c.id = t.cage_id
    LEFT JOIN services s ON s.id = t.service_id
    WHERE t.status IN ('Menginap', 'Siap Diambil')
    ORDER BY t.tanggal_keluar ASC
    LIMIT 6
")->fetchAll();

// Data tambahan untuk panel pegawai
$currentUser = currentUser();
if (!isAdmin()) {
    $today = date('Y-m-d');
    $stmtToday = $db->prepare("SELECT * FROM absensi WHERE user_id = ? AND tanggal = ? LIMIT 1");
    $stmtToday->execute([(int)$currentUser['id'], $today]);
    $todayAbsen = $stmtToday->fetch();

    $recentCompleted = $db->query("
        SELECT t.id, t.total_biaya, t.tanggal_keluar, COALESCE(t.pet_nama, p.nama) as pet_nama, COALESCE(t.owner_nama, o.nama) as owner_nama
        FROM transactions t
        LEFT JOIN pets p ON p.id = t.pet_id
        LEFT JOIN owners o ON o.id = p.owner_id
        WHERE t.status = 'Selesai'
        ORDER BY t.id DESC
        LIMIT 5
    ")->fetchAll();
}

require __DIR__ . '/views/web/' . (isAdmin() ? 'dashboard' : 'dashboard_pegawai') . '.php';
