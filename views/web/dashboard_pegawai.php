<?php
// Panel pegawai: absensi hari ini, menu cepat, antrean hewan
$pageTitle = 'Panel Pegawai';
$useHero = true;
require __DIR__ . '/layout/head.php';

$menuGroups = [
    ['Operasional', 'login', [
        ['Check-In Hewan', 'checkin.php', 'login', 'pink', 'Terima hewan baru dan pilih kandang', '', 'utama' => true],
        ['Check-Out & Nota', 'checkout.php', 'receipt', 'orange', 'Pembayaran dan cetak nota', $totalTransaksiAktif . ' aktif', 'utama' => true],
        ['Status Kandang', 'kandang.php', 'cage', 'mint', 'Lihat kandang kosong dan terisi', $kandangKosong . ' kosong'],
        ['Absen Pegawai', 'absen.php', 'calendar', 'sky', 'Catat jam masuk dan pulang'],
    ]],
    ['Data', 'paw', [
        ['Data Pemilik', 'pemilik.php', 'users', 'sky', 'Pelanggan dan kontaknya'],
        ['Data Hewan', 'hewan.php', 'paw', 'violet', 'Daftar anabul'],
        ['Menu Layanan', 'layanan.php', 'scissors', 'pink', 'Daftar harga (lihat saja)'],
    ]],
];

$sudahAbsen = !empty($todayAbsen);
?>

<header class="hero" style="padding-bottom:40px">
    <span class="float-shape s1"></span>
    <span class="float-shape s2"></span>
    <div class="container">
        <div class="greeting">
            <div>
                <span class="section-label fade-up"><span class="badge-dot"></span>Panel Pegawai</span>
                <h1 class="page-title fade-up">Selamat bekerja, <span class="gradient-text"><?= e(explode(' ', trim($currentUser['nama']))[0]) ?></span>!</h1>
<div class="today-row fade-up">
                    <span class="today-chip"><?= icon('calendar', 15) ?> <?= date('j') ?> <?= ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'][(int)date('n')] ?> <?= date('Y') ?></span>
                    <span class="today-chip tone-orange"><?= icon('bed', 15) ?> <b><?= $totalTransaksiAktif ?></b> hewan menginap</span>
                    <span class="today-chip tone-green"><?= icon('cage', 15) ?> <b><?= $kandangKosong ?></b> kandang kosong</span>
                </div>
            </div>
            <a href="absen.php" class="absen-spot fade-up <?= $sudahAbsen ? 'is-done' : 'is-todo' ?>">
                <span class="absen-spot-icon"><?= icon($sudahAbsen ? 'check' : 'clock', 30) ?></span>
                <div class="absen-spot-text">
                    <?php if ($sudahAbsen): ?>
                        <small>Absensi hari ini</small>
                        <strong><?= e($todayAbsen['status']) ?></strong>
                        <span>Masuk <?= e(substr($todayAbsen['jam_masuk'] ?? '--:--', 0, 5)) ?> &middot; Pulang <?= $todayAbsen['jam_pulang'] ? e(substr($todayAbsen['jam_pulang'], 0, 5)) : 'belum' ?></span>
                    <?php else: ?>
                        <small>Kamu belum absen</small>
                        <strong>Saatnya absen masuk!</strong>
                        <span class="absen-spot-btn">Absen Sekarang <?= icon('arrow', 15) ?></span>
                    <?php endif; ?>
                </div>
            </a>
        </div>
    </div>
</header>

<main class="page-body">
<div class="container">
    <?php require __DIR__ . '/layout/flash.php'; ?>

    <!-- Ringkasan hari ini -->
    <section class="grid grid-3 mb-24">
        <a href="checkout.php" class="card stat-card tone-orange fade-up">
            <div class="stat-top"><span class="stat-label">Sedang Menginap</span><span class="stat-icon bg-tone"><?= icon('bed', 22) ?></span></div>
            <div class="stat-number" <?= counterAttr($totalTransaksiAktif) ?>>0</div>
            <p class="stat-note">hewan perlu diurus hari ini</p>
        </a>
        <a href="kandang.php?status=Kosong" class="card stat-card tone-mint fade-up">
            <div class="stat-top"><span class="stat-label">Kandang Kosong</span><span class="stat-icon bg-tone"><?= icon('cage', 22) ?></span></div>
            <div class="stat-number" <?= counterAttr($kandangKosong) ?>>0</div>
            <p class="stat-note">dari <b><?= $totalKandang ?></b> kandang</p>
        </a>
        <a href="kandang.php?status=Terisi" class="card stat-card tone-red fade-up">
            <div class="stat-top"><span class="stat-label">Kandang Terisi</span><span class="stat-icon bg-tone"><?= icon('paw', 22) ?></span></div>
            <div class="stat-number" <?= counterAttr($totalKandang - $kandangKosong) ?>>0</div>
            <p class="stat-note">sedang dihuni</p>
        </a>
    </section>

    <!-- Menu utama -->
    <section class="mb-24" aria-labelledby="menu-utama-title">
        <div class="section-head fade-up">
            <span class="section-label">Akses cepat</span>
            <h2 id="menu-utama-title">Menu <span class="gradient-text">Utama</span></h2>
        </div>
        <div class="menu-groups">
            <?php foreach ($menuGroups as [$judul, $ikon, $items]) echo menuGroup($judul, $ikon, $items); ?>
        </div>
    </section>

    <section class="grid grid-2 mb-24" style="margin-top:40px">
        <div class="card fade-up">
            <div class="card-head">
                <h3 class="card-title"><span class="title-icon bg-tone tone-orange"><?= icon('bed', 18) ?></span>Hewan Sedang Menginap</h3>
                <a href="checkout.php" class="btn btn-tone tone-orange">Semua <?= icon('arrow', 14) ?></a>
            </div>
            <?php if (empty($activeStays)): ?>
                <div class="soft-empty"><?= icon('coffee', 34) ?><p>Belum ada hewan yang menginap.</p></div>
            <?php else: foreach ($activeStays as $stay): ?>
                <?php $sp = speciesMeta($stay['pet_jenis']); ?>
                <a href="checkout.php?trans_id=<?= $stay['id'] ?>" class="stay-row tone-<?= $sp['tone'] ?>">
                    <?= petAvatar($stay['pet_jenis'], (int)$stay['pet_id'], 48) ?>
                    <div class="stay-row-text">
                        <strong><?= e($stay['pet_nama']) ?></strong>
                        <span><?= e($stay['owner_nama']) ?> · Kandang <?= e($stay['cage_nomor']) ?></span>
                        <small><?= icon('calendar', 12) ?> keluar <?= e($stay['tanggal_keluar']) ?></small>
                    </div>
                    <span class="badge tone-<?= statusTone($stay['status_layanan']) ?>"><?= e($stay['status_layanan']) ?></span>
                </a>
            <?php endforeach; endif; ?>
        </div>

        <div class="card fade-up">
            <div class="card-head">
                <h3 class="card-title"><span class="title-icon bg-tone tone-green"><?= icon('receipt', 18) ?></span>Check-Out Terakhir</h3>
            </div>
            <?php if (empty($recentCompleted)): ?>
                <div class="soft-empty"><?= icon('receipt', 34) ?><p>Belum ada transaksi selesai.</p></div>
            <?php else: foreach ($recentCompleted as $done): ?>
                <a href="invoice.php?id=<?= $done['id'] ?>" class="stay-row tone-green">
                    <span class="done-icon"><?= icon('check', 18) ?></span>
                    <div class="stay-row-text">
                        <strong><?= e($done['pet_nama']) ?></strong>
                        <span><?= e($done['owner_nama']) ?></span>
                        <small><?= icon('calendar', 12) ?> <?= e($done['tanggal_keluar']) ?></small>
                    </div>
                    <b class="stay-price"><?= formatRupiah($done['total_biaya']) ?></b>
                </a>
            <?php endforeach; endif; ?>
        </div>
    </section>
</div>
</main>

<?php require __DIR__ . '/layout/foot.php'; ?>
