<?php
// Halaman login petugas
require_once __DIR__ . '/../../config/ui.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — PawHotel & Salon</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='28' fill='%23FF4D8D'/%3E%3Ctext x='50' y='68' font-size='56' text-anchor='middle'%3E🐾%3C/text%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body>
<div class="auth-page">
    <a href="landing.php" class="back-home">
        <span class="back-home-icon"><?= icon('home', 18) ?></span>
        <span><strong>Kembali ke Beranda</strong><small>Halaman utama PawHotel</small></span>
    </a>
    <span class="float-shape s1"></span>
    <span class="float-shape s2"></span>
    <span class="float-shape s3"></span>

    <div class="auth-layout">
    <aside class="auth-photos fade-up">
        <div class="auth-photo-a"><img src="assets/img/dog-corgi.jpg" alt="Dua anjing corgi berjalan bersama"></div>
        <div class="auth-photo-b"><img src="assets/img/cat-persian.jpg" alt="Kucing persia oranye"></div>
        <div class="auth-photo-c"><img src="assets/img/rabbit-angora.jpg" alt="Kelinci angora berbulu halus"></div>
        <div class="auth-quote">
            <?= icon('heart', 20) ?>
            <p>Setiap anabul pantas dirawat dengan sepenuh hati.</p>
        </div>
    </aside>

    <div class="auth-wrap">
        <div class="auth-brand fade-up">
            <div class="auth-logo"><?= icon('paw', 38) ?></div>
            <h1>Paw<span class="gradient-text">Hotel</span></h1>
            <p>Penitipan & Salon Hewan Kesayangan</p>
        </div>

        <div class="card auth-card fade-up">
            <h2>Selamat datang kembali</h2>
            <p>Masuk dengan akun petugas untuk melanjutkan.</p>

            <?php if ($error): ?>
                <div class="alert-inline tone-pink"><?= icon('error', 18) ?> <?= e($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="field">
                    <label class="label" for="username">Username</label>
                    <div class="input-icon">
                        <?= icon('user', 18) ?>
                        <input type="text" id="username" name="username" class="input" placeholder="Masukkan username"
                               value="<?= e($_POST['username'] ?? '') ?>" autocomplete="username" required autofocus>
                    </div>
                </div>
                <div class="field">
                    <label class="label" for="password">Password</label>
                    <div class="input-icon">
                        <?= icon('lock', 18) ?>
                        <input type="password" id="password" name="password" class="input" placeholder="Masukkan password"
                               autocomplete="current-password" required>
                        <button type="button" class="pw-toggle" id="pwToggle" aria-label="Tampilkan password" title="Tampilkan password">
                            <span class="pw-show"><?= icon('eye', 18) ?></span>
                            <span class="pw-hide hidden"><?= icon('eye-off', 18) ?></span>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg btn-block">Masuk <?= icon('arrow', 18) ?></button>
            </form>

            <div class="demo-accounts">
                <span>Akun contoh (klik untuk mengisi)</span>
                <div class="demo-row">
                    <button type="button" class="btn btn-tone tone-pink" data-fill-login="admin:admin123"><?= icon('crown', 14) ?> Admin</button>
                    <button type="button" class="btn btn-tone tone-sky" data-fill-login="pegawai:pegawai123"><?= icon('user', 14) ?> Pegawai</button>
                </div>
            </div>
        </div>

        <p class="auth-note">&copy; <?= date('Y') ?> PawHotel</p>
    </div>
    </div>
</div>
<script src="<?= asset('assets/js/app.js') ?>"></script>
</body>
</html>
