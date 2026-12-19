<?php
// Landing page publik PawHotel & Salon
require_once __DIR__ . '/../../config/ui.php';

$sudahLogin = isLoggedIn();
$ctaUrl = $sudahLogin ? 'index.php' : 'login.php';
$ctaText = $sudahLogin ? 'Buka Dashboard' : 'Login';

$fiturList = [
    ['cage', 'Kandang per jenis', 'Kucing, anjing, dan kelinci punya kandang sendiri agar tidak stres dan tetap aman.', 'mint'],
    ['whatsapp', 'Kabar via WhatsApp', 'Pemilik langsung dikabari saat hewan sudah selesai grooming atau siap dijemput.', 'green'],
    ['wallet', 'Tarif transparan', 'Biaya dihitung otomatis sesuai jenis dan berat hewan, tanpa biaya tersembunyi.', 'orange'],
    ['receipt', 'Nota digital', 'Pembayaran tunai dengan kembalian otomatis dan nota yang siap dicetak.', 'sky'],
];

$langkah = [
    ['Daftarkan hewan', 'Petugas mencatat data pemilik, jenis, ras, umur, dan berat hewan.', 'paw', 'pink'],
    ['Check-in & pilih kandang', 'Sistem hanya menampilkan kandang kosong yang cocok dengan jenis hewan.', 'login', 'orange'],
    ['Pantau & kabari', 'Status menginap dan grooming diperbarui, pemilik dikabari lewat WhatsApp.', 'whatsapp', 'mint'],
    ['Check-out & nota', 'Pelunasan di kasir, kembalian otomatis, lalu nota dicetak untuk pemilik.', 'receipt', 'violet'],
];

$faq = [
    ['Hewan apa saja yang bisa dititipkan?', 'Saat ini kami menerima kucing, anjing, dan kelinci. Masing-masing ditempatkan di kandang khusus sesuai jenisnya.'],
    ['Bagaimana tarif penitipan dihitung?', 'Tarif dasar ' . formatRupiah($hargaDasarHari) . ' per hari. Anjing di atas 10 kg ada tambahan Rp 25.000 per hari, sedangkan kelinci mendapat potongan Rp 5.000 per hari.'],
    ['Apakah bisa sekalian grooming?', 'Bisa. Pilih paket salon saat check-in, biayanya ditambahkan ke tagihan dan progresnya bisa dipantau petugas.'],
    ['Bagaimana saya tahu hewan sudah siap dijemput?', 'Petugas mengubah status menjadi Siap Diambil, lalu pesan WhatsApp otomatis disiapkan untuk pemilik.'],
    ['Metode pembayarannya apa?', 'Pembayaran dilakukan tunai di kasir saat check-out. Kembalian dihitung otomatis dan nota bisa dicetak.'],
];

$marquee = [['paw', 'Penitipan hewan'], ['scissors', 'Grooming & salon'], ['cage', 'Kandang bersih'], ['whatsapp', 'Update WhatsApp'], ['heart', 'Dirawat sepenuh hati'], ['receipt', 'Nota digital']];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PawHotel & Salon — Penitipan & Grooming Hewan</title>
    <meta name="description" content="Penitipan dan salon untuk kucing, anjing, dan kelinci dengan kandang bersih, tarif transparan, dan kabar langsung lewat WhatsApp.">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='28' fill='%23FF4D8D'/%3E%3Ctext x='50' y='68' font-size='56' text-anchor='middle'%3E🐾%3C/text%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/landing.css') ?>">
</head>
<body>

<!-- Navbar -->
<nav class="navbar" id="navbar">
    <div class="container nav-inner">
        <a href="#beranda" class="nav-brand">
            <span class="brand-icon"><?= icon('paw', 22) ?></span>
            <span>PawHotel<small>Hotel & Salon Hewan</small></span>
        </a>

        <ul class="nav-links" id="navLinks">
            <li><a href="#beranda" class="nav-link">Beranda</a></li>
            <li><a href="#tamu" class="nav-link">Tamu</a></li>
            <li><a href="#fasilitas" class="nav-link">Fasilitas</a></li>
            <li><a href="#layanan" class="nav-link">Layanan</a></li>
            <li><a href="#cara-kerja" class="nav-link">Cara Kerja</a></li>
            <li><a href="#estimasi" class="nav-link">Estimasi</a></li>
            <li><a href="#faq" class="nav-link">FAQ</a></li>
            <li><a href="#kontak" class="nav-link">Kontak</a></li>
        </ul>

        <div class="nav-actions">
            <a href="<?= $ctaUrl ?>" class="btn btn-primary btn-sm"><?= icon($sudahLogin ? 'dashboard' : 'lock', 15) ?> <?= $ctaText ?></a>
            <button type="button" class="nav-toggle" id="navToggle" aria-label="Menu"><?= icon('menu', 20) ?></button>
        </div>
    </div>
</nav>

<!-- Hero -->
<header class="lp-hero" id="beranda">
    <span class="float-shape s1"></span>
    <span class="float-shape s2"></span>
    <span class="float-shape s3"></span>

    <div class="container lp-hero-inner">
        <div class="lp-hero-text">
            <span class="section-label fade-up"><span class="badge-dot"></span><?= $totalKosong ?> kandang kosong hari ini</span>
            <h1 class="fade-up">Rumah kedua yang <span class="gradient-text">hangat</span> untuk anabul kesayangan</h1>
            <p class="fade-up">Penitipan dan salon untuk kucing, anjing, dan kelinci. Kandang bersih, tarif jelas, dan kabar langsung ke WhatsApp Anda.</p>
            <div class="hero-cta fade-up">
                <a href="#kontak" class="btn btn-primary btn-lg">Hubungi Kami <?= icon('arrow', 18) ?></a>
                <a href="#tamu" class="btn btn-secondary btn-lg">Kenalan dengan Tamu Kami</a>
            </div>
            <div class="lp-hero-proof fade-up">
                <div class="proof-faces">
                    <img src="assets/img/cat-persian.jpg" alt="Kucing persia oranye" width="44" height="44">
                    <img src="assets/img/rabbit-angora.jpg" alt="Kelinci angora" width="44" height="44">
                    <img src="assets/img/dog-beagle.jpg" alt="Anjing beagle" width="44" height="44">
                    <img src="assets/img/dog-maltese.jpg" alt="Anjing maltese putih" width="44" height="44">
                </div>
                <p><b><?= max($totalHewan, 4) ?>+ hewan</b> sudah terdaftar dan dirawat bersama kami</p>
            </div>
        </div>

        <div class="lp-collage fade-up" data-parallax>
            <div class="collage-blob"></div>
            <figure class="photo photo-main">
                <img src="assets/img/dog-samoyed.jpg" alt="Anjing samoyed putih berbulu tebal" width="1100" height="863">
            </figure>
            <figure class="photo photo-cat" data-depth="14">
                <img src="assets/img/cat-persian.jpg" alt="Kucing persia oranye menatap kamera" width="426" height="500">
            </figure>
            <figure class="photo photo-rabbit" data-depth="22">
                <img src="assets/img/rabbit-angora.jpg" alt="Kelinci angora abu-abu di dekat bunga" width="800" height="600">
            </figure>

            <div class="float-card fc-check" data-depth="30">
                <span class="stat-icon bg-tone tone-green"><?= icon('check', 20) ?></span>
                <div><strong>Check-in berhasil</strong><span>Kandang A-01 siap</span></div>
            </div>
            <div class="float-card fc-wa" data-depth="18">
                <span class="stat-icon bg-tone tone-mint"><?= icon('whatsapp', 20) ?></span>
                <div><strong>Siap dijemput!</strong><span>Pesan terkirim</span></div>
            </div>
        </div>
    </div>
</header>

<!-- Marquee -->
<section class="marquee" aria-hidden="true">
    <div class="marquee-track">
        <?php for ($i = 0; $i < 2; $i++): foreach ($marquee as [$ico, $label]): ?>
            <span class="marquee-item"><?= icon($ico, 20) ?> <?= $label ?></span>
            <span class="marquee-dot"></span>
        <?php endforeach; endfor; ?>
    </div>
</section>

<!-- Tamu kami -->
<section class="lp-section" id="tamu">
    <div class="container">
        <div class="section-head center fade-up">
            <span class="section-label">Tamu Kami</span>
            <h2>Tiga jenis hewan, <span class="gradient-text">tiga kandang khusus</span></h2>
            <p>Setiap jenis hewan punya kebutuhan berbeda, jadi kami pisahkan kandang dan tarifnya.</p>
        </div>

        <div class="guest-grid">
            <?php
            $tamu = [
                'Kucing'  => ['cat-persian.jpg', 'Kucing persia oranye', 'orange', 'Tenang, bersih, dan nyaman'],
                'Anjing'  => ['dog-beagle.jpg', 'Anjing beagle bertelinga panjang', 'sky', 'Aktif dan penuh energi'],
                'Kelinci' => ['rabbit-angora.jpg', 'Kelinci angora berbulu halus', 'violet', 'Lembut dan butuh ketenangan'],
            ];
            foreach ($tamu as $jenis => [$foto, $alt, $tone, $tagline]):
                $sp = speciesMeta($jenis);
            ?>
            <article class="guest-card tone-<?= $tone ?> fade-up">
                <img src="assets/img/<?= $foto ?>" alt="<?= e($alt) ?>" loading="lazy">
                <div class="guest-overlay">
                    <span class="badge guest-badge"><?= icon($sp['icon'], 14) ?> <?= $kandangKosong[$jenis] ?> kandang kosong</span>
                    <h3><?= $jenis ?></h3>
                    <p><?= $tagline ?></p>
                    <div class="guest-price">
                        <strong><?= formatRupiah($tarifJenis[$jenis]['harga']) ?></strong><span>/ hari</span>
                    </div>
                    <small><?= e($tarifJenis[$jenis]['aturan']) ?></small>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Fasilitas -->
<section class="lp-section soft" id="fasilitas">
    <div class="container">
        <div class="section-head fade-up">
            <span class="section-label">Fasilitas</span>
            <h2>Nyaman untuk hewan, <span class="gradient-text">tenang untuk Anda</span></h2>
            <p>Semua proses dicatat rapi di sistem agar tidak ada yang terlewat.</p>
        </div>

        <div class="bento">
            <article class="bento-photo fade-up">
                <img src="assets/img/cat-couch.jpg" alt="Dua kucing tidur santai di sofa pink" loading="lazy">
                <div class="bento-caption">
                    <span class="badge tone-pink"><?= icon('bed', 13) ?> Istirahat nyaman</span>
                    <h3>Tempat tidur yang bikin betah</h3>
                    <p>Kandang bersih dan tenang, supaya hewan bisa tidur nyenyak selama menginap.</p>
                </div>
            </article>

            <?php foreach ($fiturList as [$ico, $judul, $isi, $tone]): ?>
                <article class="bento-card tone-<?= $tone ?> fade-up">
                    <span class="module-icon"><?= icon($ico, 24) ?></span>
                    <h3><?= e($judul) ?></h3>
                    <p><?= e($isi) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Layanan salon -->
<section class="lp-section" id="layanan">
    <div class="container lp-split">
        <div class="split-photos fade-up">
            <figure class="sp-a"><img src="assets/img/dog-maltese.jpg" alt="Anjing maltese putih bersih setelah grooming" loading="lazy"></figure>
            <figure class="sp-b"><img src="assets/img/dog-chihuahua.jpg" alt="Chihuahua memakai sweter rajut" loading="lazy"></figure>
            <span class="sp-tag"><?= icon('sparkle', 16) ?> Wangi & rapi</span>
        </div>

        <div>
            <div class="section-head fade-up" style="margin-bottom:22px">
                <span class="section-label">Layanan Salon</span>
                <h2>Tampil bersih dan <span class="gradient-text">segar</span> setiap hari</h2>
                <p>Pilih paket saat check-in, biayanya otomatis masuk ke tagihan.</p>
            </div>

            <?php if (empty($servicesByCategory)): ?>
                <p class="empty-note">Daftar layanan belum tersedia.</p>
            <?php else: ?>
            <div data-tabs class="fade-up">
                <div class="tab-list">
                    <?php $first = true; foreach ($servicesByCategory as $kategori => $list): ?>
                        <button type="button" class="tab-btn <?= $first ? 'active' : '' ?>" data-tab="k<?= crc32($kategori) ?>"><?= e($kategori) ?></button>
                    <?php $first = false; endforeach; ?>
                </div>
                <?php $first = true; foreach ($servicesByCategory as $kategori => $list): ?>
                    <div class="tab-panel <?= $first ? 'active' : '' ?>" data-panel="k<?= crc32($kategori) ?>">
                        <?php foreach ($list as $s): ?>
                            <div class="service-row tone-<?= categoryTone($s['kategori']) ?>">
                                <span class="title-icon bg-tone"><?= icon('scissors', 17) ?></span>
                                <div>
                                    <strong><?= e($s['nama']) ?></strong>
                                    <span><?= e($s['deskripsi'] ?: 'Perawatan profesional untuk hewan kesayangan.') ?></span>
                                </div>
                                <b><?= formatRupiah($s['harga']) ?></b>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php $first = false; endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Cara kerja -->
<section class="lp-section soft" id="cara-kerja">
    <div class="container">
        <div class="section-head center fade-up">
            <span class="section-label">Cara Kerja</span>
            <h2>Empat langkah, <span class="gradient-text">tanpa ribet</span></h2>
        </div>
        <div class="steps">
            <?php foreach ($langkah as $i => [$judul, $isi, $ico, $tone]): ?>
                <article class="step tone-<?= $tone ?> fade-up">
                    <span class="step-no mono"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span>
                    <span class="module-icon"><?= icon($ico, 24) ?></span>
                    <h3><?= e($judul) ?></h3>
                    <p><?= e($isi) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Estimasi biaya -->
<section class="lp-section" id="estimasi">
    <div class="container">
        <div class="estimator fade-up" id="estimator" data-harga-dasar="<?= $hargaDasarHari ?>">
            <div class="est-left">
                <span class="section-label light">Estimasi Biaya</span>
                <h2>Hitung biaya penitipan dalam hitungan detik</h2>
                <p>Rumusnya sama dengan sistem kasir kami, jadi estimasi ini sesuai dengan tagihan saat check-out.</p>
                <img src="assets/img/dog-corgi.jpg" alt="Dua anjing corgi berjalan di jalan" loading="lazy">
            </div>

            <div class="est-right">
                <label class="label">Jenis hewan</label>
                <div class="pill-group" id="estJenis">
                    <button type="button" class="pill active" data-jenis="Kucing"><?= icon('cat', 17) ?> Kucing</button>
                    <button type="button" class="pill" data-jenis="Anjing"><?= icon('dog', 17) ?> Anjing</button>
                    <button type="button" class="pill" data-jenis="Kelinci"><?= icon('rabbit', 17) ?> Kelinci</button>
                </div>

                <div class="est-weight hidden" id="estWeight">
                    <label class="label">Berat anjing</label>
                    <div class="pill-group">
                        <button type="button" class="pill active" data-berat="ringan">Sampai 10 kg</button>
                        <button type="button" class="pill" data-berat="berat">Di atas 10 kg</button>
                    </div>
                </div>

                <label class="label" for="estDays">Lama menginap: <b id="estDaysLabel">3 hari</b></label>
                <input type="range" id="estDays" class="range" min="1" max="14" value="3">

                <label class="label" for="estService">Layanan salon (opsional)</label>
                <select id="estService" class="select">
                    <option value="0">Tanpa layanan</option>
                    <?php foreach ($services as $s): ?>
                        <option value="<?= $s['harga'] ?>"><?= e($s['nama']) ?> — <?= formatRupiah($s['harga']) ?></option>
                    <?php endforeach; ?>
                </select>

                <div class="est-result">
                    <div>
                        <span>Estimasi total</span>
                        <strong id="estTotal">Rp 0</strong>
                        <small id="estDetail"></small>
                    </div>
                    <a href="<?= $ctaUrl ?>" class="btn btn-primary"><?= $sudahLogin ? 'Buka Dashboard' : 'Daftarkan via Petugas' ?> <?= icon('arrow', 16) ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistik -->
<section class="lp-section tight">
    <div class="container">
        <div class="lp-stats">
            <div class="lp-stat fade-up"><strong <?= counterAttr($totalKandang) ?>>0</strong><span>Kandang tersedia</span></div>
            <div class="lp-stat fade-up"><strong <?= counterAttr($totalHewan) ?>>0</strong><span>Hewan terdaftar</span></div>
            <div class="lp-stat fade-up"><strong <?= counterAttr(count($services)) ?>>0</strong><span>Paket layanan</span></div>
            <div class="lp-stat fade-up"><strong <?= counterAttr($totalSelesai) ?>>0</strong><span>Transaksi selesai</span></div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="lp-section soft" id="faq">
    <div class="container faq-wrap">
        <div class="section-head fade-up">
            <span class="section-label">FAQ</span>
            <h2>Pertanyaan yang <span class="gradient-text">sering ditanyakan</span></h2>
            <p>Belum menemukan jawabannya? Tanyakan langsung ke petugas kami saat check-in.</p>
        </div>
        <div class="faq-list">
            <?php foreach ($faq as $i => [$tanya, $jawab]): ?>
                <div class="faq-item fade-up <?= $i === 0 ? 'open' : '' ?>">
                    <button type="button" class="faq-q" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
                        <?= e($tanya) ?> <?= icon('chevron', 18) ?>
                    </button>
                    <div class="faq-a"><p><?= e($jawab) ?></p></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Kontak & jam operasional -->
<section class="lp-section soft" id="kontak">
    <div class="container">
        <div class="section-head center fade-up">
            <span class="section-label">Hubungi Kami</span>
            <h2>Kontak & <span class="gradient-text">Jam Operasional</span></h2>
            <p>Tanya ketersediaan kandang, jadwal grooming, atau datang langsung ke tempat kami.</p>
        </div>
        <div class="contact-grid">
            <a href="https://wa.me/<?= KONTAK_WA ?>" target="_blank" rel="noopener" class="contact-card tone-green fade-up">
                <span class="contact-icon"><?= icon('whatsapp', 26) ?></span>
                <strong>WhatsApp</strong>
                <span><?= e(KONTAK_WA_TAMPIL) ?></span>
                <small>Balasan cepat di jam operasional</small>
            </a>
            <a href="mailto:<?= e(KONTAK_EMAIL) ?>" class="contact-card tone-sky fade-up">
                <span class="contact-icon"><?= icon('mail', 26) ?></span>
                <strong>Email</strong>
                <span><?= e(KONTAK_EMAIL) ?></span>
                <small>Untuk pertanyaan dan kerja sama</small>
            </a>
            <div class="contact-card tone-pink fade-up">
                <span class="contact-icon"><?= icon('pin', 26) ?></span>
                <strong>Alamat</strong>
                <span><?= e(KONTAK_ALAMAT) ?></span>
                <small>Parkir tersedia di depan</small>
            </div>
            <div class="contact-card tone-orange fade-up">
                <span class="contact-icon"><?= icon('clock', 26) ?></span>
                <strong>Jam Operasional</strong>
                <ul class="hours">
                    <?php foreach (JAM_OPERASIONAL as [$hari, $jam]): ?>
                        <li><span><?= e($hari) ?></span><b><?= e($jam) ?></b></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <div class="contact-cta fade-up">
            <a href="https://wa.me/<?= KONTAK_WA ?>?text=<?= rawurlencode('Halo PawHotel, saya ingin bertanya tentang penitipan hewan.') ?>" target="_blank" rel="noopener" class="btn btn-mint btn-lg"><?= icon('whatsapp', 18) ?> Chat via WhatsApp</a>
        </div>
    </div>
</section>

<!-- Ajakan akhir -->
<section class="lp-section">
    <div class="container">
        <div class="cta-band fade-up">
            <div>
                <h2>Siap menitipkan anabul Anda?</h2>
                <p>Datang ke tempat kami atau hubungi petugas. Seluruh data hewan dan tagihan tercatat rapi di sistem.</p>
                <div class="hero-cta">
                    <a href="<?= $ctaUrl ?>" class="btn btn-secondary btn-lg"><?= icon($sudahLogin ? 'dashboard' : 'lock', 18) ?> <?= $ctaText ?></a>
                    <a href="#kontak" class="btn btn-ghost btn-lg">Hubungi Kami</a>
                </div>
            </div>
            <div class="cta-photos">
                <img src="assets/img/cat-tabby.jpg" alt="Kucing tabby menatap dekat" loading="lazy">
                <img src="assets/img/dog-beagle.jpg" alt="Anjing beagle dengan kalung biru" loading="lazy">
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <span>&copy; <?= date('Y') ?> PawHotel & Salon</span>
        <span><?= e(KONTAK_WA_TAMPIL) ?> · <?= e(KONTAK_EMAIL) ?></span>
    </div>
</footer>

<script src="<?= asset('assets/js/app.js') ?>"></script>
<script src="<?= asset('assets/js/landing.js') ?>"></script>
</body>
</html>
