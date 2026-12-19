<?php
// landing.php - Halaman depan (publik), tidak perlu login
require_once __DIR__ . '/config/functions.php';
require_once __DIR__ . '/config/kontak.php';

$pageTitle = 'Penitipan & Salon Hewan';
$db = getDBConnection();
$hargaDasarHari = tarifDasarPenitipan($db);

// Paket layanan salon dari database
$services = $db->query("SELECT * FROM services WHERE LOWER(TRIM(kategori)) <> 'penitipan' ORDER BY harga ASC")->fetchAll();

// Kelompokkan layanan per kategori untuk tab
$servicesByCategory = [];
foreach ($services as $s) {
    $servicesByCategory[$s['kategori']][] = $s;
}

// Jumlah kandang kosong per jenis hewan
$kandangKosong = ['Kucing' => 0, 'Anjing' => 0, 'Kelinci' => 0];
$stmtKosong = $db->query("SELECT jenis_hewan, COUNT(*) as jumlah FROM cages WHERE status = 'Kosong' GROUP BY jenis_hewan");
foreach ($stmtKosong->fetchAll() as $row) {
    $kandangKosong[$row['jenis_hewan']] = (int)$row['jumlah'];
}

$totalKandang = (int)$db->query("SELECT COUNT(*) FROM cages")->fetchColumn();
$totalKosong = array_sum($kandangKosong);
$totalHewan = (int)$db->query("SELECT COUNT(*) FROM pets")->fetchColumn();
$totalSelesai = (int)$db->query("SELECT COUNT(*) FROM transactions WHERE status = 'Selesai'")->fetchColumn();

// Tarif per hari sesuai aturan polymorphism di models/Hewan.php
$tarifJenis = [
    'Kucing'  => ['harga' => $hargaDasarHari, 'aturan' => 'Tarif dasar, tanpa biaya tambahan'],
    'Anjing'  => ['harga' => $hargaDasarHari, 'aturan' => '+ Rp 25.000 / hari jika berat di atas 10 kg'],
    'Kelinci' => ['harga' => $hargaDasarHari - 5000, 'aturan' => 'Potongan Rp 5.000 / hari dari tarif dasar'],
];

require __DIR__ . '/views/web/landing.php';
