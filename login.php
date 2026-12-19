<?php
// login.php
require_once __DIR__ . '/config/functions.php';

// Jika sudah login, langsung ke dashboard
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
$db = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi!';
    } else {
        try {
            $stmt = $db->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch();

            // Akun lama tetap dapat masuk; password plaintext dimigrasikan saat login berhasil.
            $legacy = $user && password_get_info($user['password'])['algo'] === null;
            if ($user && ($legacy ? hash_equals($user['password'], $password) : password_verify($password, $user['password']))) {
                if ($legacy || password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
                    $db->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
                }
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'nama' => $user['nama'],
                    'username' => $user['username'],
                    'role' => $user['role']
                ];
                setFlash('success', 'Selamat datang kembali, ' . htmlspecialchars($user['nama']) . '!');
                header('Location: index.php');
                exit;
            } else {
                $error = 'Username atau password salah!';
            }
        } catch (Exception $e) {
            $error = 'Terjadi kesalahan sistem: ' . $e->getMessage();
        }
    }
}

require __DIR__ . '/views/web/login.php';
