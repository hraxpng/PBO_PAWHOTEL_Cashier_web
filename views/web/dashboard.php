<?php
// Dashboard admin: ringkasan, lima modul utama, peta kandang
$pageTitle = 'Dashboard';
$useHero = true;
require __DIR__ . '/layout/head.php';

$circumference = 2 * M_PI * 70;
$totalJenis = array_sum($hewanPerJenis);

$menuGroups = [
    ['Operasional', 'login', [
        ['Check-In Baru', 'checkin.php', 'login', 'pink', 'Terima hewan, pilih kandang, hitung tarif', '', 'utama' => true],
        ['Kasir Check-Out', 'checkout.php', 'receipt', 'orange', 'Bayar, kembalian, dan cetak nota', $totalTransaksiAktif . ' aktif', 'utama' => true],
        ['Status Kandang', 'kandang.php', 'cage', 'mint', 'Kosong dan terisi', $kandangKosong . ' kosong', 'utama' => true],
    ]],
    ['Data Master', 'paw', [
        ['Data Pemilik', 'pemilik.php', 'users', 'sky', 'Pelanggan dan kontaknya', $totalPemilik . ' orang'],
        ['Data Hewan', 'hewan.php', 'paw', 'violet', 'Anabul beserta ras dan berat', $totalHewan . ' ekor'],
        ['Paket Layanan', 'layanan.php', 'scissors', 'pink', 'Harga grooming dan perawatan'],
    ]],
    ['Manajemen', 'shield', [
        ['Absensi Pegawai', 'absen.php', 'calendar', 'sky', 'Kehadiran dan rekap bulanan'],
        ['Laporan & Keuangan', 'laporan.php', 'chart', 'green', 'Pendapatan dan ekspor CSV'],
        ['Kelola Pegawai', 'users.php', 'shield', 'violet', 'Akun admin dan pegawai'],
    ]],
];
?>

<header class="hero">
    <span class="float-shape s1"></span>
    <span class="float-shape s2"></span>
    <span class="float-shape s3"></span>
    <div class="container hero-inner">
        <div>
            <span class="section-label fade-up"><span class="badge-dot"></span>Pet Hotel & Salon</span>
            <h1 class="fade-up">Halo, <span class="gradient-text"><?= e(explode(' ', trim($currentUser['nama'] ?? 'Staff'))[0]) ?></span>!<br>Anabul hari ini aman.</h1>
            <p class="hero-desc fade-up">
                Saat ini ada <b><?= $totalTransaksiAktif ?> hewan</b> yang menginap dengan okupansi kandang
                <b><?= $persenOkupansi ?>%</b>. Tarif tiap hewan dihitung otomatis saat check-in.
            </p>
            <div class="hero-cta fade-up">
                <a href="checkin.php" class="btn btn-primary btn-lg"><?= icon('plus', 18) ?> Check-In Baru</a>
                <a href="checkout.php" class="btn btn-secondary btn-lg"><?= icon('receipt', 18) ?> Proses Check-Out</a>
            </div>
        </div>

        <div class="fade-up hero-visual">
            <span class="hero-pet hp1"><?= petAvatar('Kucing', 0, 88) ?></span>
            <span class="hero-pet hp2"><?= petAvatar('Anjing', 0, 96) ?></span>
            <span class="hero-pet hp3"><?= petAvatar('Kelinci', 0, 80) ?></span>
            <div class="mockup-window">
                <div class="mockup-toolbar">
                    <span class="mockup-dot"></span><span class="mockup-dot"></span><span class="mockup-dot"></span>
                    <span>Peta kandang langsung</span>
                </div>
                <div class="mockup-body">
                    <div class="mockup-grid">
                        <?php foreach (array_slice($cages, 0, 8) as $cage): ?>
                            <?php $sp = speciesMeta($cage['jenis_hewan']); ?>
                            <div class="mini-cage tone-<?= statusTone($cage['status']) ?>">
                                <?= icon($sp['icon'], 22) ?><?= e($cage['nomor']) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mockup-legend">
                        <span><i style="background:#F43F5E"></i><?= $kandangTerisi ?> terisi</span>
                        <span><i style="background:#22C55E"></i><?= $kandangKosong ?> kosong</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<main class="page-body">
<div class="container">
    <?php require __DIR__ . '/layout/flash.php'; ?>

    <!-- Kartu statistik -->
    <section class="grid grid-4 mb-24">
        <div class="card stat-card tone-violet fade-up">
            <div class="stat-top"><span class="stat-label">Hewan Terdaftar</span><span class="stat-icon bg-tone"><?= icon('paw', 22) ?></span></div>
            <div class="stat-number" <?= counterAttr($totalHewan) ?>>0</div>
            <p class="stat-note">Kucing <b><?= $hewanPerJenis['Kucing'] ?></b> · Anjing <b><?= $hewanPerJenis['Anjing'] ?></b> · Kelinci <b><?= $hewanPerJenis['Kelinci'] ?></b></p>
        </div>
        <div class="card stat-card tone-orange fade-up">
            <div class="stat-top"><span class="stat-label">Sedang Menginap</span><span class="stat-icon bg-tone"><?= icon('bed', 22) ?></span></div>
            <div class="stat-number" <?= counterAttr($totalTransaksiAktif) ?>>0</div>
            <p class="stat-note"><b><?= $kandangKosong ?></b> kandang masih tersedia</p>
        </div>
        <div class="card stat-card tone-sky fade-up">
            <div class="stat-top"><span class="stat-label">Okupansi Kandang</span><span class="stat-icon bg-tone"><?= icon('pie', 22) ?></span></div>
            <div class="stat-number" <?= counterAttr($persenOkupansi, '', '%') ?>>0%</div>
            <div class="progress"><div class="progress-bar" data-width="<?= min(100, $persenOkupansi) ?>"></div></div>
        </div>
        <div class="card stat-card tone-green fade-up">
            <div class="stat-top"><span class="stat-label">Total Pendapatan</span><span class="stat-icon bg-tone"><?= icon('wallet', 22) ?></span></div>
            <div class="stat-number is-money" <?= counterAttr($totalPendapatan, 'Rp ') ?>>Rp 0</div>
            <p class="stat-note">Dari transaksi yang sudah selesai</p>
        </div>
    </section>


    <!-- Menu utama -->
    <section class="mb-24" style="margin-top:32px" aria-labelledby="menu-utama-title">
        <div class="section-head fade-up">
            <span class="section-label">Akses cepat</span>
            <h2 id="menu-utama-title">Menu <span class="gradient-text">Utama</span></h2>
        </div>
        <div class="menu-groups">
            <?php foreach ($menuGroups as [$judul, $ikon, $items]) echo menuGroup($judul, $ikon, $items); ?>
        </div>
    </section>

    <!-- Peta kandang dan distribusi hewan -->
    <section class="grid layout-main mb-24" style="margin-top:56px">
        <div class="card fade-up">
            <div class="card-head">
                <div>
                    <h3 class="card-title"><span class="title-icon bg-tone tone-mint"><?= icon('cage', 18) ?></span>Peta Okupansi Kandang</h3>
                    <p class="card-sub">Pantau ketersediaan kandang berdasarkan jenis hewan</p>
                </div>
                <a href="kandang.php" class="btn btn-tone tone-mint">Kelola <?= icon('arrow', 14) ?></a>
            </div>
            <div class="cage-mini-grid">
                <?php foreach ($cages as $cage): ?>
                    <?php $full = $cage['status'] === 'Terisi'; $sp = speciesMeta($cage['jenis_hewan']); ?>
                    <div class="cage-mini is-filled tone-<?= statusTone($cage['status']) ?>">
                        <div class="cage-mini-top">
                            <strong><?= e($cage['nomor']) ?></strong>
                            <span class="badge"><?= e($cage['status']) ?></span>
                        </div>
                        <div class="cage-mini-species"><?= icon($sp['icon'], 15) ?> <?= e($cage['jenis_hewan']) ?></div>
                        <div class="cage-mini-note">
                            <?php if ($full): ?>
                                <b><?= e($cage['pet_nama'] ?? 'Hewan') ?></b>
                                Keluar: <?= e($cage['tanggal_keluar'] ?? '-') ?>
                            <?php else: ?>
                                <b>Siap digunakan</b>Menunggu penghuni
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card fade-up">
            <h3 class="card-title"><span class="title-icon bg-tone tone-violet"><?= icon('pie', 18) ?></span>Distribusi Hewan</h3>
            <p class="card-sub" style="margin-bottom:18px">Proporsi pasien per jenis peliharaan</p>
            <div class="donut-wrap">
                <svg class="donut" viewBox="0 0 180 180">
                    <circle class="track" cx="90" cy="90" r="70"/>
                    <?php $offset = 0; foreach ($hewanPerJenis as $jenis => $jumlah): ?>
                        <?php if ($totalJenis > 0 && $jumlah > 0): $len = $jumlah / $totalJenis * $circumference; ?>
                            <circle class="seg tone-<?= speciesMeta($jenis)['tone'] ?>" cx="90" cy="90" r="70"
                                    stroke-dashoffset="<?= -$offset ?>" data-dash="<?= round($len - 3, 2) ?> 999"/>
                            <?php $offset += $len; ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </svg>
                <div class="donut-center"><strong <?= counterAttr($totalJenis) ?>>0</strong><span>ekor</span></div>
            </div>
            <div class="legend">
                <?php foreach ($hewanPerJenis as $jenis => $jumlah): ?>
                    <?php $sp = speciesMeta($jenis); ?>
                    <div class="legend-row tone-<?= $sp['tone'] ?>"><span><i></i><?= icon($sp['icon'], 15) ?> <?= $jenis ?></span><b><?= $jumlah ?> ekor</b></div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Hewan yang sedang menginap -->
    <section class="card fade-up">
        <div class="card-head">
            <div>
                <h3 class="card-title"><span class="title-icon bg-tone tone-orange"><?= icon('bed', 18) ?></span>Hewan Sedang Menginap</h3>
                <p class="card-sub">Transaksi aktif yang membutuhkan pengawasan dan layanan salon</p>
            </div>
            <div class="toolbar-actions">
                <a href="checkin.php" class="btn btn-tone tone-pink"><?= icon('plus', 14) ?> Check-In Baru</a>
                <a href="checkout.php" class="btn btn-tone tone-sky">Lihat Semua <?= icon('arrow', 14) ?></a>
            </div>
        </div>

        <?php if (!empty($activeStays)): ?>
        <div class="stay-scroll">
            <?php foreach ($activeStays as $stay): ?>
                <?php
                $sp = speciesMeta($stay['pet_jenis']);
                $masuk = strtotime($stay['tanggal_masuk']);
                $keluar = strtotime($stay['tanggal_keluar']);
                $totalHari = max(1, (int)round(($keluar - $masuk) / 86400));
                $berjalan = (int)round((strtotime(date('Y-m-d')) - $masuk) / 86400);
                $sisaHari = max(0, $totalHari - $berjalan);
                $persenInap = min(100, max(5, round($berjalan / $totalHari * 100)));
                ?>
                <a href="checkout.php?trans_id=<?= $stay['id'] ?>" class="stay-card tone-<?= $sp['tone'] ?>">
                    <?= petAvatar($stay['pet_jenis'], (int)$stay['pet_id'], 84) ?>
                    <h4><?= e($stay['pet_nama']) ?></h4>
                    <div class="stay-owner"><?= e($stay['owner_nama']) ?></div>
                    <div class="stay-meta">
                        <?= speciesBadge($stay['pet_jenis']) ?>
                        <span class="chip"><?= e($stay['cage_nomor']) ?></span>
                    </div>
                    <div class="progress"><div class="progress-bar" data-width="<?= $persenInap ?>"></div></div>
                    <div class="stay-left"><?= $sisaHari > 0 ? 'Sisa ' . $sisaHari . ' hari' : 'Waktunya dijemput' ?></div>
                </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Hewan & Pemilik</th><th>Kandang</th><th>Periode</th><th>Layanan</th><th>Status Layanan</th><th>Total</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                <?php if (empty($activeStays)): ?>
                    <tr class="empty-row"><td colspan="7"><?= icon('coffee', 34) ?>Tidak ada hewan yang sedang menginap saat ini.</td></tr>
                <?php else: foreach ($activeStays as $stay): ?>
                    <tr>
                        <td>
                            <div class="pet-line">
                                <?= petAvatar($stay['pet_jenis'], (int)$stay['pet_id'], 40) ?>
                                <div>
                                    <div class="cell-main"><?= e($stay['pet_nama']) ?></div>
                                    <div class="cell-sub"><?= e($stay['pet_jenis']) ?> (<?= e($stay['pet_ras']) ?>) · <?= e($stay['owner_nama']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td><span class="chip"><?= e($stay['cage_nomor']) ?></span></td>
                        <td>
                            <div><?= e($stay['tanggal_masuk']) ?> s/d <?= e($stay['tanggal_keluar']) ?></div>
                            <div class="cell-sub"><?= $stay['lama_hari'] ?> hari</div>
                        </td>
                        <td><?= e($stay['service_nama'] ?? 'Tanpa layanan') ?></td>
                        <td><span class="badge tone-<?= statusTone($stay['status_layanan']) ?>"><?= e($stay['status_layanan']) ?></span></td>
                        <td class="cell-money"><?= formatRupiah($stay['total_biaya']) ?></td>
                        <td><a href="checkout.php?trans_id=<?= $stay['id'] ?>" class="btn btn-tone tone-orange"><?= icon('receipt', 14) ?> Proses</a></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div class="paw-trail" aria-hidden="true">
        <?php for ($i = 0; $i < 7; $i++) echo icon('paw', 26); ?>
    </div>
</div>
</main>

<?php require __DIR__ . '/layout/foot.php'; ?>
