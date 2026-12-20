<?php
// hewan.php - CRUD Data Hewan Peliharaan
require_once __DIR__ . '/config/functions.php';
require_once __DIR__ . '/models/Hewan.php';
requireLogin();

$pageTitle = 'Data Hewan';
$pageHeader = 'Manajemen Hewan Peliharaan';
$pageSubHeader = 'Pencatatan data pasien hewan, ras, umur, dan berat badan';

$db = getDBConnection();

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create' || $action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $owner_id = (int)($_POST['owner_id'] ?? 0);
        $nama = trim($_POST['nama'] ?? '');
        $jenis = trim($_POST['jenis'] ?? '');
        $ras = trim($_POST['ras'] ?? '');
        $umur = filter_var($_POST['umur'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        $berat_kg = filter_var(str_replace(',', '.', $_POST['berat_kg'] ?? ''), FILTER_VALIDATE_FLOAT);

        if ($owner_id <= 0 || empty($nama) || !in_array($jenis, ['Kucing', 'Anjing', 'Kelinci'], true) || empty($ras) || $umur === false || $berat_kg === false || $berat_kg <= 0 || $berat_kg > 9999.99) {
            setFlash('danger', 'Semua data hewan wajib diisi dengan benar!');
        } else {
            try {
                // Instansiasi model OOP Hewan (validasi OOP)
                $hewanModel = buatModelHewan($nama, $jenis, $ras, $umur, $berat_kg, $owner_id, $id);

                if ($action === 'create') {
                    $stmt = $db->prepare("INSERT INTO pets (owner_id, nama, jenis, ras, umur, berat_kg) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $hewanModel->getOwnerId(),
                        $hewanModel->getNama(),
                        $hewanModel->getJenis(),
                        $hewanModel->getRas(),
                        $hewanModel->getUmur(),
                        $hewanModel->getBeratKg()
                    ]);
                    setFlash('success', 'Hewan "' . htmlspecialchars($nama) . '" berhasil ditambahkan.');
                } else {
                    $stmt = $db->prepare("UPDATE pets SET owner_id = ?, nama = ?, jenis = ?, ras = ?, umur = ?, berat_kg = ? WHERE id = ?");
                    $stmt->execute([
                        $hewanModel->getOwnerId(),
                        $hewanModel->getNama(),
                        $hewanModel->getJenis(),
                        $hewanModel->getRas(),
                        $hewanModel->getUmur(),
                        $hewanModel->getBeratKg(),
                        $id
                    ]);
                    setFlash('success', 'Data hewan berhasil diperbarui.');
                }
            } catch (Exception $e) {
                setFlash('danger', 'Gagal memproses hewan: ' . $e->getMessage());
            }
        }
        header('Location: hewan.php');
        exit;
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        try {
            // Cek apakah hewan ada transaksi
            $countTrans = (int)$db->query("SELECT COUNT(*) FROM transactions WHERE pet_id = $id")->fetchColumn();
            if ($countTrans > 0) {
                setFlash('danger', 'Hewan tidak dapat dihapus karena sudah memiliki riwayat transaksi penginapan.');
            } else {
                $stmt = $db->prepare("DELETE FROM pets WHERE id = ?");
                $stmt->execute([$id]);
                setFlash('success', 'Data hewan berhasil dihapus.');
            }
        } catch (PDOException $e) {
            setFlash('danger', 'Gagal menghapus hewan: ' . $e->getMessage());
        }
        header('Location: hewan.php');
        exit;
    }
}

// Data Pemilik untuk Dropdown
$ownersList = $db->query("SELECT id, nama, telepon FROM owners ORDER BY nama ASC")->fetchAll();

// Filter & Search
$search = trim($_GET['search'] ?? '');
$filterJenis = trim($_GET['jenis'] ?? '');

$sql = "
    SELECT p.*, o.nama as owner_nama, o.telepon as owner_telepon 
    FROM pets p 
    JOIN owners o ON o.id = p.owner_id 
    WHERE 1=1
";
$params = [];

if (!empty($search)) {
    $sql .= " AND (p.nama LIKE ? OR p.ras LIKE ? OR o.nama LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($filterJenis)) {
    $sql .= " AND p.jenis = ?";
    $params[] = $filterJenis;
}

$sql .= " ORDER BY p.nama ASC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$pets = $stmt->fetchAll();

require __DIR__ . '/views/web/hewan.php';
