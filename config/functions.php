<?php
/**
 * Helper Functions & Session Management
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Jakarta');

require_once __DIR__ . '/database.php';

// Konstanta Tarif Dasar Penitipan Hewan per Hari
define('HARGA_DASAR_HARI', 30000); // fallback jika belum ada paket Penitipan

function tarifDasarPenitipan(PDO $db): int {
    $harga = $db->query("SELECT harga FROM services WHERE LOWER(TRIM(kategori)) = 'penitipan' ORDER BY id ASC LIMIT 1")->fetchColumn();
    return $harga === false ? HARGA_DASAR_HARI : (int)$harga;
}

function validDate(string $date): bool {
    $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    return $parsed !== false && $parsed->format('Y-m-d') === $date;
}

function parseRupiahInput($raw): ?int {
    if (!is_scalar($raw)) return null;
    $value = preg_replace('/^Rp\s*/i', '', trim((string)$raw));
    if (!preg_match('/^(?:[0-9]+|[0-9]{1,3}(?:\.[0-9]{3})+)$/D', $value)) return null;
    $digits = str_replace('.', '', $value);
    if (strlen(ltrim($digits, '0')) > 10 || (float)$digits > 2147483647) return null;
    return (int)$digits;
}

/**
 * Format angka ke mata uang Rupiah
 * @param int|float $number
 * @return string
 */
function formatRupiah($number) {
    return 'Rp ' . number_format((float)$number, 0, ',', '.');
}

/**
 * Cek apakah user sudah login
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user']) && !empty($_SESSION['user']['id']);
}

/**
 * Dapatkan data user saat ini
 * @return array|null
 */
function currentUser() {
    return $_SESSION['user'] ?? null;
}

/**
 * Cek apakah user saat ini memiliki role Admin / Owner
 * @return bool
 */
function isAdmin() {
    if (!isset($_SESSION['user']['role'])) {
        return false;
    }
    $role = strtolower(trim($_SESSION['user']['role']));
    return in_array($role, ['admin', 'owner'], true);
}

/**
 * Wajibkan login, jika belum login redirect ke login.php
 */
function requireLogin() {
    if (!isLoggedIn()) {
        setFlash('warning', 'Silakan login terlebih dahulu untuk mengakses sistem.');
        header('Location: login.php');
        exit;
    }
}

/**
 * Wajibkan role Admin, jika bukan Admin redirect dengan pesan error
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        setFlash('danger', 'Akses ditolak: Menu ini hanya dapat diakses oleh Administrator.');
        header('Location: index.php');
        exit;
    }
}

/**
 * Set flash message ke session
 * @param string $type success|danger|warning|info
 * @param string $message
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Dapatkan flash message dan hapus dari session
 * @return array|null
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Sanitasi string input
 * @param string $data
 * @return string
 */
function sanitize($data) {
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

/**
 * Format tanggal format YYYY-MM-DD ke format Indonesia
 * @param string $dateStr
 * @return string
 */
function formatTanggalIndo($dateStr) {
    if (!$dateStr) return '-';
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $time = strtotime($dateStr);
    if (!$time) return $dateStr;
    $d = date('d', $time);
    $m = $bulan[(int)date('m', $time)];
    $y = date('Y', $time);
    return "$d $m $y";
}

/**
 * Format nomor telepon Indonesia ke link WhatsApp (wa.me/62...)
 * @param string $phone
 * @param string $message
 * @return string
 */
function formatWhatsAppUrl($phone, $message = '') {
    $digits = preg_replace('/[^0-9]/', '', (string)$phone);
    if ($digits === '') {
        return '';
    }
    if (strpos($digits, '0') === 0) {
        $digits = '62' . substr($digits, 1);
    } elseif (strpos($digits, '8') === 0) {
        $digits = '62' . $digits;
    }
    $url = 'https://wa.me/' . $digits;
    if ($message !== '') {
        $url .= '?text=' . rawurlencode($message);
    }
    return $url;
}

/**
 * Buat URL WhatsApp otomatis untuk kabar status menginap & grooming hewan
 * @param array $row
 * @return string
 */
function buildStatusWhatsAppUrl(array $row) {
    $ownerNama = $row['owner_nama'] ?? 'Kak';
    $petNama = $row['pet_nama'] ?? 'hewan kesayangan Anda';
    $statusInap = $row['status'] ?? 'Menginap';
    $statusGroom = $row['status_layanan'] ?? 'Tidak Ada';
    $serviceNama = $row['service_nama'] ?? '';

    $msg = "Halo Kak {$ownerNama}, kami dari *PawHotel & Salon* ingin mengabarkan update untuk *{$petNama}*:\n"
         . "• Status Menginap: *{$statusInap}*\n";
    if (!empty($serviceNama) && $statusGroom !== 'Tidak Ada') {
        $msg .= "• Status Grooming ({$serviceNama}): *{$statusGroom}*\n";
    }
    if ($statusInap === 'Siap Diambil') {
        $msg .= "\n{$petNama} sudah siap dijemput ya Kak. Terima kasih!";
    } else {
        $msg .= "\nTerima kasih telah mempercayakan {$petNama} bersama kami!";
    }
    return formatWhatsAppUrl($row['owner_telepon'] ?? '', $msg);
}

/**
 * Simpan URL WhatsApp untuk auto-direct setelah update status
 * @param string $url
 */
function setWaRedirect($url) {
    if (!empty($url)) {
        $_SESSION['wa_redirect'] = $url;
    }
}

/**
 * Ambil dan hapus URL WhatsApp redirect dari session
 * @return string|null
 */
function getWaRedirect() {
    if (!empty($_SESSION['wa_redirect'])) {
        $url = $_SESSION['wa_redirect'];
        unset($_SESSION['wa_redirect']);
        return $url;
    }
    return null;
}
