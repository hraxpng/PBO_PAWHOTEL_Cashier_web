<?php
// Absensi: pegawai absen masuk/pulang, admin memantau kehadiran
$pageLabel = 'Kehadiran';
$pageScripts = ['absen.js'];
require __DIR__ . '/layout/head.php';

$statusList = ['Hadir', 'Izin', 'Sakit'];
$jam = fn($t) => $t ? substr($t, 0, 5) : '--:--';
$namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$namaBulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$tanggalPanjang = $namaHari[(int)date('w')] . ', ' . date('j') . ' ' . $namaBulan[(int)date('n')] . ' ' . date('Y');
$toneStatus = ['Hadir' => 'green', 'Izin' => 'yellow', 'Sakit' => 'pink'];
?>

<main class="page-body">
<div class="container">
    <?php require __DIR__ . '/layout/flash.php'; ?>

<?php if (!isAdmin()): ?>
    <?php
    $sudahMasuk = !empty($todayAbsen);
    $hadir = $sudahMasuk && $todayAbsen['status'] === 'Hadir';
    $sudahPulang = $sudahMasuk && !empty($todayAbsen['jam_pulang']);
    $durasi = '--';
    if ($hadir && $sudahPulang) {
        $d = max(0, strtotime($todayAbsen['jam_pulang']) - strtotime($todayAbsen['jam_masuk']));
        $durasi = floor($d / 3600) . ' j ' . floor(($d % 3600) / 60) . ' m';
    }
    $labelStatus = $sudahMasuk ? $todayAbsen['status'] : 'Belum absen';
    $toneHariIni = $sudahMasuk ? $toneStatus[$todayAbsen['status']] : 'orange';
    ?>

    <!-- Kartu absen besar -->
    <section class="absen-hero fade-up">
        <div class="absen-clock">
            <span class="clock-pill"><?= icon('calendar', 15) ?> <?= e($tanggalPanjang) ?></span>
            <div class="clock-big mono" id="liveClock"><?= date('H:i:s') ?></div>
            <p>Halo, <b><?= e(explode(' ', trim($currentUser['nama']))[0]) ?></b>.
                <?php if (!$sudahMasuk): ?>Jangan lupa absen masuk, ya!
                <?php elseif ($sudahPulang): ?>Terima kasih, sampai jumpa besok!
                <?php elseif ($hadir): ?>Semangat bekerja! Absen pulang sebelum meninggalkan kantor.
                <?php else: ?>Semoga lekas membaik dan tetap semangat.<?php endif; ?>
            </p>
        </div>

        <div class="absen-actions">
            <div class="absen-buttons">
                <form method="POST">
                    <input type="hidden" name="action" value="absen_masuk">
                    <input type="hidden" name="status" value="Hadir">
                    <button type="submit" class="absen-btn btn-in <?= $sudahMasuk ? 'is-done' : 'is-ready' ?>" <?= $sudahMasuk ? 'disabled' : '' ?>>
                        <span class="absen-btn-icon"><?= icon($sudahMasuk ? 'check' : 'login', 30) ?></span>
                        <strong>Absen Masuk</strong>
                        <small><?= $sudahMasuk ? ($hadir ? 'Tercatat ' . $jam($todayAbsen['jam_masuk']) : 'Sudah tercatat') : 'Tekan saat tiba' ?></small>
                    </button>
                </form>
                <form method="POST">
                    <input type="hidden" name="action" value="absen_pulang">
                    <?php $bisaPulang = $hadir && !$sudahPulang; ?>
                    <button type="submit" class="absen-btn btn-out <?= $sudahPulang ? 'is-done' : ($bisaPulang ? 'is-ready' : '') ?>" <?= $bisaPulang ? '' : 'disabled' ?>>
                        <span class="absen-btn-icon"><?= icon($sudahPulang ? 'check' : 'logout', 30) ?></span>
                        <strong>Absen Pulang</strong>
                        <small><?= $sudahPulang ? 'Tercatat ' . $jam($todayAbsen['jam_pulang']) : ($bisaPulang ? 'Tekan saat pulang' : 'Aktif setelah absen masuk') ?></small>
                    </button>
                </form>
            </div>

            <?php if (!$sudahMasuk): ?>
                <details class="absen-izin">
                    <summary>Tidak masuk hari ini? Catat izin atau sakit</summary>
                    <form method="POST" class="absen-izin-form">
                        <input type="hidden" name="action" value="absen_masuk">
                        <select name="status" class="select">
                            <option value="Izin">Izin</option>
                            <option value="Sakit">Sakit</option>
                        </select>
                        <input type="text" name="catatan" class="input" placeholder="Alasan (opsional)">
                        <button type="submit" class="btn btn-secondary">Kirim</button>
                    </form>
                </details>
            <?php endif; ?>
        </div>
    </section>

    <!-- Status hari ini -->
    <section class="grid grid-4 mb-24 absen-stats">
        <div class="card stat-card tone-<?= $toneHariIni ?> fade-up">
            <div class="stat-top"><span class="stat-label">Status Hari Ini</span><span class="stat-icon bg-tone"><?= icon($sudahMasuk ? 'check' : 'clock', 22) ?></span></div>
            <div class="stat-text"><?= e($labelStatus) ?></div>
        </div>
        <div class="card stat-card tone-sky fade-up">
            <div class="stat-top"><span class="stat-label">Jam Masuk</span><span class="stat-icon bg-tone"><?= icon('login', 22) ?></span></div>
            <div class="stat-text mono"><?= $hadir ? $jam($todayAbsen['jam_masuk']) : '--:--' ?></div>
        </div>
        <div class="card stat-card tone-violet fade-up">
            <div class="stat-top"><span class="stat-label">Jam Pulang</span><span class="stat-icon bg-tone"><?= icon('logout', 22) ?></span></div>
            <div class="stat-text mono"><?= $sudahPulang ? $jam($todayAbsen['jam_pulang']) : '--:--' ?></div>
        </div>
        <div class="card stat-card tone-mint fade-up">
            <div class="stat-top"><span class="stat-label">Durasi Kerja</span><span class="stat-icon bg-tone"><?= icon('clock', 22) ?></span></div>
            <div class="stat-text"><?= e($durasi) ?></div>
        </div>
    </section>

    <!-- Riwayat pribadi -->
    <section class="card fade-up">
        <div class="card-head">
            <div>
                <h3 class="card-title"><span class="title-icon bg-tone tone-sky"><?= icon('calendar', 18) ?></span>Riwayat Absensi Saya</h3>
                <p class="card-sub">30 catatan terakhir</p>
            </div>
            <div class="chip-row">
                <span class="badge tone-green">Hadir <?= $bulanIni['Hadir'] ?></span>
                <span class="badge tone-yellow">Izin <?= $bulanIni['Izin'] ?></span>
                <span class="badge tone-pink">Sakit <?= $bulanIni['Sakit'] ?></span>
                <span class="cell-sub">bulan ini</span>
            </div>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Tanggal</th><th>Masuk</th><th>Pulang</th><th>Status</th><th>Catatan</th></tr></thead>
                <tbody>
                <?php if (empty($myHistory)): ?>
                    <tr class="empty-row"><td colspan="5"><?= icon('calendar', 34) ?>Belum ada riwayat absensi.</td></tr>
                <?php else: foreach ($myHistory as $h): ?>
                    <tr>
                        <td class="cell-main"><?= e($h['tanggal']) ?></td>
                        <td class="mono"><?= $jam($h['jam_masuk']) ?></td>
                        <td class="mono"><?= $jam($h['jam_pulang']) ?></td>
                        <td><span class="badge tone-<?= statusTone($h['status']) ?>"><?= e($h['status']) ?></span></td>
                        <td class="cell-sub"><?= e($h['catatan'] ?: '-') ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </section>

<?php else: ?>
    <?php
    $totalPegawai = count($pegawai);
    $kartuRingkas = [
        ['Hadir', $ringkasHariIni['Hadir'], 'green', 'check'],
        ['Izin', $ringkasHariIni['Izin'], 'yellow', 'info'],
        ['Sakit', $ringkasHariIni['Sakit'], 'pink', 'warning'],
        ['Belum Absen', $ringkasHariIni['Belum'], 'orange', 'clock'],
    ];
    $bulanSebelum = date('Y-m', strtotime('-1 month', $awalBulan));
    $bulanSesudah = date('Y-m', strtotime('+1 month', $awalBulan));
    $offset = (int)date('N', $awalBulan) - 1;
    $jumlahHari = (int)date('t', $awalBulan);
    ?>

    <!-- Ringkasan hari ini -->
    <section class="absen-admin-head fade-up">
        <div>
            <span class="clock-pill"><?= icon('calendar', 15) ?> <?= e($tanggalPanjang) ?></span>
            <h2>Kehadiran hari ini</h2>
            <p><?= $totalPegawai ?> pegawai terdaftar<?= $ringkasHariIni['Belum'] > 0 ? ' · ' . $ringkasHariIni['Belum'] . ' belum absen' : ' · semua sudah absen' ?></p>
        </div>
        <div class="clock-big mono" id="liveClock"><?= date('H:i:s') ?></div>
    </section>

    <section class="grid grid-4 mb-24">
        <?php foreach ($kartuRingkas as [$label, $jumlah, $tone, $ico]): ?>
            <div class="card stat-card tone-<?= $tone ?> fade-up">
                <div class="stat-top"><span class="stat-label"><?= $label ?></span><span class="stat-icon bg-tone"><?= icon($ico, 22) ?></span></div>
                <div class="stat-number" <?= counterAttr($jumlah) ?>>0</div>
                <?php if ($label === 'Belum Absen' && !empty($belumAbsen)): ?>
                    <p class="stat-note"><?= e(implode(', ', array_map(fn($p) => explode(' ', trim($p['nama']))[0], array_slice($belumAbsen, 0, 3)))) ?><?= count($belumAbsen) > 3 ? ' +' . (count($belumAbsen) - 3) : '' ?></p>
                <?php else: ?>
                    <p class="stat-note">dari <b><?= $totalPegawai ?></b> pegawai</p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </section>

    <section data-tabs class="fade-up">
        <div class="tab-list">
            <button type="button" class="tab-btn active" data-tab="kalender"><?= icon('calendar', 15) ?> Kalender</button>
            <button type="button" class="tab-btn" data-tab="riwayat"><?= icon('users', 15) ?> Riwayat Pegawai</button>
            <button type="button" class="tab-btn" data-tab="rekap"><?= icon('chart', 15) ?> Rekap Bulanan</button>
        </div>

        <!-- Kalender kehadiran -->
        <div class="tab-panel active" data-panel="kalender">
            <div class="grid layout-main">
                <div class="card">
                    <div class="card-head">
                        <h3 class="card-title"><span class="title-icon bg-tone tone-sky"><?= icon('calendar', 18) ?></span><?= $namaBulan[(int)date('n', $awalBulan)] ?> <?= date('Y', $awalBulan) ?></h3>
                        <div class="cal-nav">
                            <a href="absen.php?bulan=<?= $bulanSebelum ?>" class="btn btn-soft btn-sm" aria-label="Bulan sebelumnya"><?= icon('back', 14) ?></a>
                            <a href="absen.php" class="btn btn-soft btn-sm">Hari ini</a>
                            <a href="absen.php?bulan=<?= $bulanSesudah ?>" class="btn btn-soft btn-sm" aria-label="Bulan berikutnya"><?= icon('arrow', 14) ?></a>
                        </div>
                    </div>
                    <div class="calendar">
                        <?php foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $h): ?><div class="cal-dow"><?= $h ?></div><?php endforeach; ?>
                        <?php for ($i = 0; $i < $offset; $i++): ?><div class="cal-day is-blank"></div><?php endfor; ?>
                        <?php for ($d = 1; $d <= $jumlahHari; $d++): ?>
                            <?php
                            $tgl = date('Y-m-d', strtotime($bulan . '-' . sprintf('%02d', $d)));
                            $baris = $kalender[$tgl] ?? [];
                            $hitung = ['Hadir' => 0, 'Izin' => 0, 'Sakit' => 0];
                            foreach ($baris as $b) $hitung[$b['status']]++;
                            $akhirPekan = (int)date('N', strtotime($tgl)) >= 6;
                            ?>
                            <button type="button" class="cal-day <?= $tgl === $today ? 'is-today' : '' ?> <?= $akhirPekan ? 'is-weekend' : '' ?> <?= $baris ? 'has-data' : '' ?>" data-date="<?= $tgl ?>">
                                <span class="cal-num"><?= $d ?></span>
                                <span class="cal-dots">
                                    <?php if ($hitung['Hadir']): ?><i class="dot tone-green"><?= $hitung['Hadir'] ?></i><?php endif; ?>
                                    <?php if ($hitung['Izin']): ?><i class="dot tone-yellow"><?= $hitung['Izin'] ?></i><?php endif; ?>
                                    <?php if ($hitung['Sakit']): ?><i class="dot tone-pink"><?= $hitung['Sakit'] ?></i><?php endif; ?>
                                </span>
                            </button>
                        <?php endfor; ?>
                    </div>
                    <div class="cal-legend">
                        <span><i class="dot tone-green"></i> Hadir</span>
                        <span><i class="dot tone-yellow"></i> Izin</span>
                        <span><i class="dot tone-pink"></i> Sakit</span>
                        <span class="cell-sub">Klik tanggal untuk melihat daftar pegawai</span>
                    </div>
                </div>

                <div class="card cal-detail" id="calDetail">
                    <h3 class="card-title"><span class="title-icon bg-tone tone-violet"><?= icon('users', 18) ?></span><span id="calDetailTitle">Detail tanggal</span></h3>
                    <div id="calDetailBody" class="cal-detail-body"><p class="empty-note">Pilih tanggal pada kalender.</p></div>
                </div>
            </div>
            <script type="application/json" id="calData"><?= json_encode($kalender, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
        </div>

        <!-- Riwayat seluruh pegawai -->
        <div class="tab-panel" data-panel="riwayat" id="riwayat">
            <div class="card">
                <form method="GET" action="absen.php#riwayat" class="filter-bar">
                    <div class="field">
                        <label class="label">Nama pegawai</label>
                        <input type="search" name="nama" class="input" placeholder="Cari nama atau username" value="<?= e($filterNama) ?>">
                    </div>
                    <div class="field">
                        <label class="label">Dari tanggal</label>
                        <input type="date" name="dari" class="input" value="<?= e($filterDari) ?>">
                    </div>
                    <div class="field">
                        <label class="label">Sampai tanggal</label>
                        <input type="date" name="sampai" class="input" value="<?= e($filterSampai) ?>">
                    </div>
                    <div class="filter-bar-actions">
                        <button type="submit" class="btn btn-secondary"><?= icon('search', 15) ?> Terapkan</button>
                        <?php if ($filterNama !== '' || $filterDari !== '' || $filterSampai !== ''): ?>
                            <a href="absen.php#riwayat" class="btn btn-soft">Reset</a>
                        <?php endif; ?>
                    </div>
                </form>
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>Tanggal</th><th>Pegawai</th><th>Masuk</th><th>Pulang</th><th>Status</th><th>Catatan</th><th>Aksi</th></tr></thead>
                        <tbody>
                        <?php if (empty($allHistory)): ?>
                            <tr class="empty-row"><td colspan="7"><?= icon('calendar', 34) ?>Tidak ada data absensi.</td></tr>
                        <?php else: foreach ($allHistory as $h): ?>
                            <tr>
                                <td class="cell-main"><?= e($h['tanggal']) ?></td>
                                <td>
                                    <div class="cell-main"><?= e($h['user_nama']) ?></div>
                                    <div class="cell-sub"><?= e($h['username']) ?></div>
                                </td>
                                <td class="mono"><?= $jam($h['jam_masuk']) ?></td>
                                <td class="mono"><?= $jam($h['jam_pulang']) ?></td>
                                <td><span class="badge tone-<?= statusTone($h['status']) ?>"><?= e($h['status']) ?></span></td>
                                <td class="cell-sub"><?= e($h['catatan'] ?: '-') ?></td>
                                <td>
                                    <button type="button" class="btn btn-tone tone-sky" data-edit-modal="editModal"
                                            data-record="<?= e(json_encode(['absen_id' => $h['id'], 'status' => $h['status'], 'catatan' => $h['catatan'], 'user_nama' => $h['user_nama']])) ?>"><?= icon('edit', 14) ?> Ubah</button>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Rekap bulanan -->
        <div class="tab-panel" data-panel="rekap" id="rekap">
            <div class="card">
                <div class="card-head">
                    <div>
                        <h3 class="card-title"><span class="title-icon bg-tone tone-green"><?= icon('chart', 18) ?></span>Rekap <?= $namaBulan[(int)date('n', $awalBulan)] ?> <?= date('Y', $awalBulan) ?></h3>
                        <p class="card-sub"><?= $hariKerja ?> hari kerja (Senin-Jumat) sampai hari ini · persentase = hadir ÷ hari kerja</p>
                    </div>
                    <div class="cal-nav">
                        <a href="absen.php?bulan=<?= $bulanSebelum ?>#rekap" class="btn btn-soft btn-sm" aria-label="Bulan sebelumnya"><?= icon('back', 14) ?></a>
                        <a href="absen.php#rekap" class="btn btn-soft btn-sm">Bulan ini</a>
                        <a href="absen.php?bulan=<?= $bulanSesudah ?>#rekap" class="btn btn-soft btn-sm" aria-label="Bulan berikutnya"><?= icon('arrow', 14) ?></a>
                    </div>
                </div>
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>Pegawai</th><th>Hadir</th><th>Izin</th><th>Sakit</th><th>Total Jam</th><th>Kehadiran</th></tr></thead>
                        <tbody>
                        <?php if (empty($rekap)): ?>
                            <tr class="empty-row"><td colspan="6"><?= icon('users', 34) ?>Belum ada pegawai.</td></tr>
                        <?php else: foreach ($rekap as $r): ?>
                            <?php $persen = $hariKerja > 0 ? min(100, (int)round($r['Hadir'] / $hariKerja * 100)) : 0; ?>
                            <tr>
                                <td>
                                    <div class="cell-main"><?= e($r['nama']) ?></div>
                                    <div class="cell-sub"><?= e($r['username']) ?></div>
                                </td>
                                <td><span class="badge tone-green"><?= $r['Hadir'] ?> hari</span></td>
                                <td><span class="badge tone-yellow"><?= $r['Izin'] ?></span></td>
                                <td><span class="badge tone-pink"><?= $r['Sakit'] ?></span></td>
                                <td class="mono"><?= floor($r['detik'] / 3600) ?> j <?= floor(($r['detik'] % 3600) / 60) ?> m</td>
                                <td style="min-width:150px">
                                    <div class="progress"><div class="progress-bar" data-width="<?= $persen ?>"></div></div>
                                    <div class="cell-sub"><?= $persen ?>%</div>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
</div>
</main>

<?php if (isAdmin()): ?>
<div class="modal" id="editModal">
    <div class="modal-panel tone-sky">
        <div class="modal-head">
            <h3><span class="title-icon bg-tone"><?= icon('edit', 18) ?></span>Ubah Status Absensi</h3>
            <button type="button" class="modal-close" data-close-modal><?= icon('x', 16) ?></button>
        </div>
        <form method="POST" class="modal-body">
            <input type="hidden" name="action" value="admin_update_absen">
            <input type="hidden" name="absen_id">
            <p class="hint" style="margin:0 0 18px">Pegawai: <b data-fill="user_nama"></b></p>
            <div class="field">
                <label class="label">Status</label>
                <select name="status" class="select">
                    <?php foreach ($statusList as $s): ?><option value="<?= $s ?>"><?= $s ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label class="label">Catatan</label>
                <textarea name="catatan" class="textarea" rows="3"></textarea>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-soft" data-close-modal>Batal</button>
                <button type="submit" class="btn btn-sky">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require __DIR__ . '/layout/foot.php'; ?>
