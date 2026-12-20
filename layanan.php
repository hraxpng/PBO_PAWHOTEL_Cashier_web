<?php
// layanan.php - CRUD Paket Layanan & Grooming Salon
require_once __DIR__ . '/config/functions.php';
require_once __DIR__ . '/models/Layanan.php';
requireLogin();

$pageTitle = 'Paket Layanan & Grooming';
$pageHeader = 'Manajemen Paket Layanan & Salon';
$pageSubHeader = 'Kelola paket grooming, perawatan kuku, mandi, dan tarif salon hewan';

$db = getDBConnection();

// Handle Actions (Hanya Admin/Owner yang boleh menambah, mengubah, atau menghapus menu layanan)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isAdmin()) {
        setFlash('danger', 'Akses ditolak: Pegawai hanya dapat melihat daftar menu layanan tanpa mengedit.');
        header('Location: layanan.php');
        exit;
    }
    $action = $_POST['action'] ?? '';

    if ($action === 'create' || $action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $nama = trim($_POST['nama'] ?? '');
        $kategori = trim($_POST['kategori'] ?? '');
        $harga = parseRupiahInput($_POST['harga'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');

        if (empty($nama) || empty($kategori) || $harga === null || (strcasecmp($kategori, 'Penitipan') === 0 && $harga < 5000)) {
            setFlash('danger', 'Nama, kategori, dan harga wajib diisi!');
        } else {
            try {
                if (strcasecmp($kategori, 'Penitipan') === 0) {
                    $kategori = 'Penitipan';
                    $other = $db->prepare("SELECT COUNT(*) FROM services WHERE LOWER(TRIM(kategori)) = 'penitipan' AND id <> ?");
                    $other->execute([$action === 'create' ? 0 : $id]);
                    if ($other->fetchColumn() > 0) throw new RuntimeException('Hanya satu paket tarif dasar Penitipan yang dapat digunakan. Edit paket yang sudah ada.');
                }
                if ($action === 'create') {
                    $stmt = $db->prepare("INSERT INTO services (nama, kategori, harga, deskripsi) VALUES (?, ?, ?, ?)");
                    $model = new Layanan($nama, $kategori, $harga, $deskripsi);
                    $stmt->execute([$model->getNama(), $model->getKategori(), $model->getHarga(), $model->getDeskripsi()]);
                    setFlash('success', 'Paket layanan berhasil ditambahkan.');
                } else {
                    $stmt = $db->prepare("UPDATE services SET nama = ?, kategori = ?, harga = ?, deskripsi = ? WHERE id = ?");
                    $model = new Layanan($nama, $kategori, $harga, $deskripsi, $id);
                    $stmt->execute([$model->getNama(), $model->getKategori(), $model->getHarga(), $model->getDeskripsi(), $model->getId()]);
                    setFlash('success', 'Paket layanan berhasil diperbarui.');
                }
            } catch (Exception $e) {
                setFlash('danger', 'Gagal memproses layanan: ' . $e->getMessage());
            }
        }
        header('Location: layanan.php');
        exit;
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        try {
            $stmt = $db->prepare("DELETE FROM services WHERE id = ?");
            $stmt->execute([$id]);
            setFlash('success', 'Paket layanan berhasil dihapus.');
        } catch (PDOException $e) {
            setFlash('danger', 'Gagal menghapus layanan: ' . $e->getMessage());
        }
        header('Location: layanan.php');
        exit;
    }
}

// Search
$search = trim($_GET['search'] ?? '');
if (!empty($search)) {
    $stmt = $db->prepare("SELECT * FROM services WHERE nama LIKE ? OR kategori LIKE ? OR deskripsi LIKE ? ORDER BY nama ASC");
    $stmt->execute(["%$search%", "%$search%", "%$search%"]);
} else {
    $stmt = $db->query("SELECT * FROM services ORDER BY nama ASC");
}
$services = $stmt->fetchAll();

require __DIR__ . '/views/web/layanan.php';
