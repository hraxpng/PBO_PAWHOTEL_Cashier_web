<?php
// users.php - Kelola Pegawai (Khusus Administrator)
require_once __DIR__ . '/config/functions.php';
require_once __DIR__ . '/models/User.php';
requireAdmin();
$currentUser = currentUser();

$pageTitle = 'Kelola Pegawai';
$pageHeader = 'Manajemen Pegawai & Administrator';
$pageSubHeader = 'Kelola data pengguna, kredensial login, dan hak akses sistem';

$db = getDBConnection();

// Handle Form Submission: Tambah / Ubah / Hapus
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $nama = trim($_POST['nama'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $role = $_POST['role'] ?? 'Pegawai';

        if (empty($nama) || empty($username) || empty($password) || !in_array($role, ['Admin', 'Pegawai'], true)) {
            setFlash('danger', 'Semua field wajib diisi!');
        } else {
            try {
                $stmt = $db->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)");
                $model = new User($nama, $username, password_hash($password, PASSWORD_DEFAULT), $role);
                $stmt->execute([$model->getNama(), $model->getUsername(), $model->getPassword(), $model->getRole()]);
                setFlash('success', 'Pegawai baru berhasil ditambahkan.');
            } catch (PDOException $e) {
                if (strpos($e->getMessage(), 'UNIQUE') !== false || $e->getCode() == 23000) {
                    setFlash('danger', 'Username "' . htmlspecialchars($username) . '" sudah digunakan. Silakan pilih username lain.');
                } else {
                    setFlash('danger', 'Gagal menambahkan pegawai: ' . $e->getMessage());
                }
            }
        }
        header('Location: users.php');
        exit;
    }

    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $nama = trim($_POST['nama'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $role = $_POST['role'] ?? 'Pegawai';

        if ($id <= 0 || empty($nama) || empty($username) || !in_array($role, ['Admin', 'Pegawai'], true) || ($id === (int)$currentUser['id'] && $role !== $currentUser['role'])) {
            setFlash('danger', 'Data tidak valid.');
        } else {
            try {
                if (!empty($password)) {
                    $stmt = $db->prepare("UPDATE users SET nama = ?, username = ?, password = ?, role = ? WHERE id = ?");
                    $stmt->execute([$nama, $username, password_hash($password, PASSWORD_DEFAULT), $role, $id]);
                } else {
                    $stmt = $db->prepare("UPDATE users SET nama = ?, username = ?, role = ? WHERE id = ?");
                    $stmt->execute([$nama, $username, $role, $id]);
                }
                setFlash('success', 'Data pegawai berhasil diperbarui.');
            } catch (PDOException $e) {
                if (strpos($e->getMessage(), 'UNIQUE') !== false || $e->getCode() == 23000) {
                    setFlash('danger', 'Username sudah digunakan oleh akun lain.');
                } else {
                    setFlash('danger', 'Gagal memperbarui pegawai: ' . $e->getMessage());
                }
            }
        }
        header('Location: users.php');
        exit;
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id === (int)$currentUser['id']) {
            setFlash('danger', 'Tidak dapat menghapus akun Anda sendiri yang sedang aktif!');
        } else {
            try {
                $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
                $stmt->execute([$id]);
                setFlash('success', 'Pegawai berhasil dihapus.');
            } catch (PDOException $e) {
                setFlash('danger', 'Gagal menghapus pegawai: ' . $e->getMessage());
            }
        }
        header('Location: users.php');
        exit;
    }
}

// Search & List Data
$search = trim($_GET['search'] ?? '');
if (!empty($search)) {
    $stmt = $db->prepare("SELECT * FROM users WHERE nama LIKE ? OR username LIKE ? ORDER BY nama ASC");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $db->query("SELECT * FROM users ORDER BY nama ASC");
}
$users = $stmt->fetchAll();

require __DIR__ . '/views/web/users.php';
