<?php
// pemilik.php - CRUD Data Pemilik Hewan
require_once __DIR__ . '/config/functions.php';
require_once __DIR__ . '/models/Pemilik.php';
requireLogin();

$pageTitle = 'Data Pemilik';
$pageHeader = 'Manajemen Pemilik Hewan';
$pageSubHeader = 'Kelola kontak dan informasi pemilik hewan peliharaan';

$db = getDBConnection();

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $nama = trim($_POST['nama'] ?? '');
        $telepon = trim($_POST['telepon'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');

        if (empty($nama) || empty($telepon)) {
            setFlash('danger', 'Nama dan nomor telepon pemilik wajib diisi!');
        } else {
            try {
                $stmt = $db->prepare("INSERT INTO owners (nama, telepon, alamat) VALUES (?, ?, ?)");
                $model = new Pemilik($nama, $telepon, $alamat);
                $stmt->execute([$model->getNama(), $model->getTelepon(), $model->getAlamat()]);
                setFlash('success', 'Data pemilik berhasil disimpan.');
            } catch (PDOException $e) {
                setFlash('danger', 'Gagal menyimpan pemilik: ' . $e->getMessage());
            }
        }
        header('Location: pemilik.php');
        exit;
    }

    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $nama = trim($_POST['nama'] ?? '');
        $telepon = trim($_POST['telepon'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');

        if ($id <= 0 || empty($nama) || empty($telepon)) {
            setFlash('danger', 'Data tidak valid.');
        } else {
            try {
                $stmt = $db->prepare("UPDATE owners SET nama = ?, telepon = ?, alamat = ? WHERE id = ?");
                $model = new Pemilik($nama, $telepon, $alamat, $id);
                $stmt->execute([$model->getNama(), $model->getTelepon(), $model->getAlamat(), $model->getId()]);
                setFlash('success', 'Data pemilik berhasil diperbarui.');
            } catch (PDOException $e) {
                setFlash('danger', 'Gagal mengubah pemilik: ' . $e->getMessage());
            }
        }
        header('Location: pemilik.php');
        exit;
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        try {
            // Cek apakah pemilik memiliki hewan
            $countPets = $db->query("SELECT COUNT(*) FROM pets WHERE owner_id = $id")->fetchColumn();
            if ($countPets > 0) {
                setFlash('danger', 'Tidak dapat menghapus pemilik ini karena masih memiliki ' . $countPets . ' data hewan peliharaan terdaftar.');
            } else {
                $stmt = $db->prepare("DELETE FROM owners WHERE id = ?");
                $stmt->execute([$id]);
                setFlash('success', 'Data pemilik berhasil dihapus.');
            }
        } catch (PDOException $e) {
            setFlash('danger', 'Gagal menghapus pemilik: ' . $e->getMessage());
        }
        header('Location: pemilik.php');
        exit;
    }
}

// Search & List Data
$search = trim($_GET['search'] ?? '');
if (!empty($search)) {
    $stmt = $db->prepare("
        SELECT o.*, COUNT(p.id) as jumlah_hewan 
        FROM owners o 
        LEFT JOIN pets p ON p.owner_id = o.id 
        WHERE o.nama LIKE ? OR o.telepon LIKE ? OR o.alamat LIKE ?
        GROUP BY o.id 
        ORDER BY o.nama ASC
    ");
    $stmt->execute(["%$search%", "%$search%", "%$search%"]);
} else {
    $stmt = $db->query("
        SELECT o.*, COUNT(p.id) as jumlah_hewan 
        FROM owners o 
        LEFT JOIN pets p ON p.owner_id = o.id 
        GROUP BY o.id 
        ORDER BY o.nama ASC
    ");
}
$owners = $stmt->fetchAll();

require __DIR__ . '/views/web/pemilik.php';
