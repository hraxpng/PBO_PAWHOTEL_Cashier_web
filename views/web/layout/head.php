<?php
// Kerangka atas halaman: <head>, navbar, dan judul halaman
require_once __DIR__ . '/../../../config/ui.php';

$currentUser = currentUser();
$currentPage = basename($_SERVER['PHP_SELF']);
$db = getDBConnection();

// Angka kecil yang tampil di menu
$activeStaysCount = 0;
$emptyCagesCount = 0;
try {
    $activeStaysCount = (int)$db->query("SELECT COUNT(*) FROM transactions WHERE status = 'Menginap'")->fetchColumn();
    $emptyCagesCount = (int)$db->query("SELECT COUNT(*) FROM cages WHERE status = 'Kosong'")->fetchColumn();
} catch (Exception $e) {
}

// Struktur menu: tiap grup berisi daftar link
if (isAdmin()) {
    $menu = [
        ['title' => 'Dashboard', 'url' => 'index.php', 'icon' => 'dashboard'],
        ['title' => 'Operasional', 'items' => [
            ['Check-In Hewan', 'checkin.php', 'login', 'pink', null],
            ['Check-Out & Kasir', 'checkout.php', 'receipt', 'orange', $activeStaysCount ? [$activeStaysCount . ' aktif', 'orange'] : null],
            ['Status Kandang', 'kandang.php', 'cage', 'mint', [$emptyCagesCount . ' kosong', 'mint']],
        ]],
        ['title' => 'Data Master', 'items' => [
            ['Data Hewan', 'hewan.php', 'paw', 'violet', null],
            ['Data Pemilik', 'pemilik.php', 'users', 'sky', null],
            ['Paket Layanan', 'layanan.php', 'scissors', 'pink', null],
        ]],
        ['title' => 'Kontrol', 'items' => [
            ['Laporan & Keuangan', 'laporan.php', 'chart', 'green', null],
            ['Absensi Pegawai', 'absen.php', 'calendar', 'sky', null],
            ['Kelola Pegawai', 'users.php', 'shield', 'violet', ['admin', 'violet']],
        ]],
    ];
} else {
    $menu = [
        ['title' => 'Panel Pegawai', 'url' => 'index.php', 'icon' => 'dashboard'],
        ['title' => 'Operasional', 'items' => [
            ['Absen Pegawai', 'absen.php', 'calendar', 'sky', null],
            ['Check-In Hewan', 'checkin.php', 'login', 'pink', null],
            ['Check-Out & Nota', 'checkout.php', 'receipt', 'orange', $activeStaysCount ? [$activeStaysCount . ' aktif', 'orange'] : null],
            ['Status Kandang', 'kandang.php', 'cage', 'mint', [$emptyCagesCount . ' kosong', 'mint']],
        ]],
        ['title' => 'Data', 'items' => [
            ['Menu Layanan', 'layanan.php', 'scissors', 'pink', ['lihat saja', 'gray']],
            ['Data Pemilik', 'pemilik.php', 'users', 'sky', null],
            ['Data Hewan', 'hewan.php', 'paw', 'violet', null],
        ]],
    ];
}

$pageLabel = $pageLabel ?? 'PawHotel & Salon';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' — ' : '' ?>PawHotel & Salon</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='28' fill='%23FF4D8D'/%3E%3Ctext x='50' y='68' font-size='56' text-anchor='middle'%3E🐾%3C/text%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body>

<nav class="navbar" id="navbar">
    <div class="container nav-inner">
        <a href="index.php" class="nav-brand">
            <span class="brand-icon"><?= icon('paw', 22) ?></span>
            <span>PawHotel<small><?= isAdmin() ? 'Admin / Owner' : 'Panel Pegawai' ?></small></span>
        </a>

        <ul class="nav-links" id="navLinks">
            <?php foreach ($menu as $group): ?>
                <?php if (isset($group['url'])): ?>
                    <li>
                        <a href="<?= $group['url'] ?>" class="nav-link <?= $currentPage === $group['url'] ? 'active' : '' ?>">
                            <?= icon($group['icon'], 16) ?> <?= e($group['title']) ?>
                        </a>
                    </li>
                <?php else: ?>
                    <?php
                    $groupActive = false;
                    foreach ($group['items'] as $it) {
                        if ($it[1] === $currentPage) $groupActive = true;
                    }
                    ?>
                    <li class="nav-item">
                        <button type="button" class="nav-link <?= $groupActive ? 'active' : '' ?>">
                            <?= e($group['title']) ?> <?= icon('chevron', 14) ?>
                        </button>
                        <ul class="nav-drop">
                            <?php foreach ($group['items'] as [$label, $url, $ico, $tone, $count]): ?>
                                <li>
                                    <a href="<?= $url ?>" class="<?= $currentPage === $url ? 'active' : '' ?>">
                                        <span class="drop-icon bg-tone tone-<?= $tone ?>" style="color:#fff"><?= icon($ico, 16) ?></span>
                                        <?= e($label) ?>
                                        <?php if ($count): ?>
                                            <span class="nav-count badge tone-<?= $count[1] ?>"><?= e($count[0]) ?></span>
                                        <?php endif; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>

        <div class="nav-actions">
            <div class="user-chip">
                <span class="avatar"><?= e(strtoupper(substr($currentUser['nama'] ?? 'U', 0, 1))) ?></span>
                <div class="user-meta">
                    <strong><?= e($currentUser['nama'] ?? 'User') ?></strong>
                    <span><?= e($currentUser['role'] ?? 'Pegawai') ?></span>
                </div>
                <a href="logout.php" class="logout-btn" data-logout title="Keluar"><?= icon('power', 16) ?></a>
            </div>
            <button type="button" class="nav-toggle" id="navToggle" aria-label="Menu"><?= icon('menu', 20) ?></button>
        </div>
    </div>
</nav>

<?php if (empty($useHero)): ?>
<header class="page-head">
    <div class="container">
        <div class="fade-up">
            <span class="section-label"><span class="badge-dot"></span><?= e($pageLabel) ?></span>
            <h1 class="page-title"><?= gradientTitle($pageHeader ?? 'Halaman') ?></h1>
            <?php if (!empty($pageSubHeader)): ?>
                <p class="page-desc"><?= e($pageSubHeader) ?></p>
            <?php endif; ?>
        </div>
        <div class="page-meta fade-up">
            <span class="meta-pill"><?= icon('calendar', 15) ?> <?= date('d M Y') ?></span>
            <span class="meta-pill"><?= icon('cage', 15) ?> Database: <?= strtoupper(DB_DRIVER) ?></span>
        </div>
    </div>
</header>
<?php endif; ?>
