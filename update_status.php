<?php
// update_status.php - Endpoint terpusat update status Menginap & Grooming + auto-direct WhatsApp
require_once __DIR__ . '/config/functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$db = getDBConnection();
$transId = (int)($_POST['trans_id'] ?? 0);
$statusInap = trim($_POST['status'] ?? '');
$statusLayanan = trim($_POST['status_layanan'] ?? '');
$redirect = trim($_POST['redirect'] ?? 'index.php');

// Whitelist redirect target
$allowedRedirects = ['index.php', 'checkout.php'];
$redirectBase = explode('?', $redirect)[0];
if (!in_array($redirectBase, $allowedRedirects, true)) {
    $redirect = 'index.php';
}

if ($transId <= 0) {
    setFlash('danger', 'ID transaksi tidak valid.');
    header('Location: ' . $redirect);
    exit;
}

try {
    $stmt = $db->prepare("
        SELECT t.*,
               COALESCE(p.nama, t.pet_nama) as pet_nama,
               COALESCE(o.nama, t.owner_nama) as owner_nama,
               COALESCE(o.telepon, t.owner_telepon) as owner_telepon,
               s.nama as service_nama
        FROM transactions t
        LEFT JOIN pets p ON p.id = t.pet_id
        LEFT JOIN owners o ON o.id = p.owner_id
        LEFT JOIN services s ON s.id = t.service_id
        WHERE t.id = ? AND t.status != 'Selesai'
        LIMIT 1
    ");
    $stmt->execute([$transId]);
    $trans = $stmt->fetch();

    if (!$trans) {
        setFlash('danger', 'Transaksi aktif tidak ditemukan.');
        header('Location: ' . $redirect);
        exit;
    }

    $newStatusInap = in_array($statusInap, ['Menginap', 'Siap Diambil'], true) ? $statusInap : $trans['status'];
    $newStatusLayanan = $trans['status_layanan'];
    if ($trans['service_id'] && in_array($statusLayanan, ['Belum Diproses', 'Dalam Proses', 'Selesai'], true)) {
        $newStatusLayanan = $statusLayanan;
    }

    $upd = $db->prepare("UPDATE transactions SET status = ?, status_layanan = ? WHERE id = ? AND status <> 'Selesai'");
    $upd->execute([$newStatusInap, $newStatusLayanan, $transId]);

    $trans['status'] = $newStatusInap;
    $trans['status_layanan'] = $newStatusLayanan;

    $waUrl = buildStatusWhatsAppUrl($trans);
    if ($waUrl !== '') {
        setWaRedirect($waUrl);
    }

    setFlash('success', 'Status berhasil diperbarui (Menginap: ' . $newStatusInap . ($trans['service_id'] ? ', Grooming: ' . $newStatusLayanan : '') . ').');
} catch (PDOException $e) {
    setFlash('danger', 'Gagal memperbarui status: ' . $e->getMessage());
}

header('Location: ' . $redirect);
exit;
