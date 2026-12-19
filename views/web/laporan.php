<?php
// Laporan transaksi dan pendapatan (khusus admin)
$pageLabel = 'Kontrol Sistem';
require __DIR__ . '/layout/head.php';

$persenKamar = $totalOmset > 0 ? round($totalKamar / $totalOmset * 100) : 0;
$persenSalon = $totalOmset > 0 ? 100 - $persenKamar : 0;
$exportUrl = 'laporan.php?export=csv&start_date=' . urlencode($startDate) . '&end_date=' . urlencode($endDate) . '&status=' . urlencode($filterStatus);
?>

<main class="page-body">
<div class="container">
    <?php require __DIR__ . '/layout/flash.php'; ?>

    <!-- Filter -->
    <form method="GET" class="card filter-card fade-up">
        <div class="filter-grid">
            <div>
                <label class="label">Dari tanggal</label>
                <input type="date" name="start_date" class="input" value="<?= e($startDate) ?>">
            </div>
            <div>
                <label class="label">Sampai tanggal</label>
                <input type="date" name="end_date" class="input" value="<?= e($endDate) ?>">
            </div>
            <div>
                <label class="label">Status</label>
                <select name="status" class="select">
                    <option value="">Semua status</option>
                    <option value="Menginap" <?= $filterStatus === 'Menginap' ? 'selected' : '' ?>>Menginap</option>
                    <option value="Selesai" <?= $filterStatus === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                </select>
            </div>
            <div class="actions">
                <button type="submit" class="btn btn-primary"><?= icon('search', 15) ?> Terapkan</button>
                <a href="<?= e($exportUrl) ?>" class="btn btn-mint"><?= icon('download', 15) ?> CSV</a>
            </div>
        </div>
    </form>

    <!-- Total omset (sorotan utama) -->
    <section class="omset-hero fade-up mb-24">
        <span class="omset-glow g1"></span>
        <span class="omset-glow g2"></span>
        <div class="omset-main">
            <span class="omset-label"><?= icon('wallet', 18) ?> Total Omset</span>
            <div class="omset-number" <?= counterAttr($totalOmset, 'Rp ') ?>>Rp 0</div>
            <p class="omset-period"><?= icon('calendar', 14) ?> <?= e($startDate) ?> s/d <?= e($endDate) ?> · <?= count($reports) ?> transaksi</p>
        </div>
        <div class="omset-split">
            <div class="split-bar on-dark">
                <i style="background:#7DD3FC" data-width="<?= $persenKamar ?>"></i>
                <i style="background:#FDA4CF" data-width="<?= $persenSalon ?>"></i>
            </div>
            <div class="omset-legend">
                <span><i style="background:#7DD3FC"></i> Kamar <b><?= $persenKamar ?>%</b></span>
                <span><i style="background:#FDA4CF"></i> Salon <b><?= $persenSalon ?>%</b></span>
            </div>
        </div>
    </section>

    <!-- Ringkasan lain -->
    <section class="grid grid-3 mb-24">
        <div class="card stat-card tone-sky fade-up">
            <div class="stat-top"><span class="stat-label">Pendapatan Kamar</span><span class="stat-icon bg-tone"><?= icon('bed', 22) ?></span></div>
            <div class="stat-number is-money" <?= counterAttr($totalKamar, 'Rp ') ?>>Rp 0</div>
            <p class="stat-note"><b><?= $persenKamar ?>%</b> dari total omset</p>
        </div>
        <div class="card stat-card tone-pink fade-up">
            <div class="stat-top"><span class="stat-label">Pendapatan Salon</span><span class="stat-icon bg-tone"><?= icon('scissors', 22) ?></span></div>
            <div class="stat-number is-money" <?= counterAttr($totalSalon, 'Rp ') ?>>Rp 0</div>
            <p class="stat-note"><b><?= $persenSalon ?>%</b> dari total omset</p>
        </div>
        <div class="card stat-card tone-orange fade-up">
            <div class="stat-top"><span class="stat-label">Transaksi</span><span class="stat-icon bg-tone"><?= icon('receipt', 22) ?></span></div>
            <div class="stat-number" <?= counterAttr(count($reports)) ?>>0</div>
            <p class="stat-note"><b><?= $countSelesai ?></b> selesai · <b><?= $countMenginap ?></b> menginap</p>
        </div>
    </section>

    <!-- Tabel -->
    <section class="card fade-up">
        <div class="card-head">
            <div>
                <h3 class="card-title"><span class="title-icon bg-tone tone-violet"><?= icon('chart', 18) ?></span>Riwayat Transaksi</h3>
                <p class="card-sub"><?= e($startDate) ?> s/d <?= e($endDate) ?></p>
            </div>
            <button type="button" class="btn btn-secondary btn-sm no-print" onclick="window.print()"><?= icon('printer', 15) ?> Cetak</button>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Tiket</th><th>Hewan & Pemilik</th><th>Kandang</th><th>Periode Inap</th><th>Layanan Salon</th><th>Total</th><th>Status</th><th>Nota</th></tr>
                </thead>
                <tbody>
                <?php if (empty($reports)): ?>
                    <tr class="empty-row"><td colspan="8"><?= icon('receipt', 34) ?>Tidak ada transaksi pada periode ini.</td></tr>
                <?php else: foreach ($reports as $r): ?>
                    <tr>
                        <td class="cell-id">#<?= str_pad($r['id'], 4, '0', STR_PAD_LEFT) ?></td>
                        <td>
                            <div class="cell-main"><?= e($r['pet_nama']) ?></div>
                            <div class="cell-sub"><?= speciesBadge($r['pet_jenis']) ?> <?= e($r['owner_nama']) ?></div>
                        </td>
                        <td><span class="chip"><?= e($r['cage_nomor']) ?></span></td>
                        <td>
                            <div><?= e($r['tanggal_masuk']) ?> s/d <?= e($r['tanggal_keluar']) ?></div>
                            <div class="cell-sub"><?= $r['lama_hari'] ?> hari</div>
                        </td>
                        <td>
                            <div><?= e($r['service_nama'] ?? 'Tanpa layanan') ?></div>
                            <?php if ($r['biaya_layanan'] > 0): ?><div class="cell-sub"><?= formatRupiah($r['biaya_layanan']) ?></div><?php endif; ?>
                        </td>
                        <td class="cell-money"><?= formatRupiah($r['total_biaya']) ?></td>
                        <td><span class="badge tone-<?= statusTone($r['status']) ?>"><?= e($r['status']) ?></span></td>
                        <td><a href="invoice.php?id=<?= $r['id'] ?>" class="btn btn-tone tone-sky" target="_blank"><?= icon('receipt', 14) ?> Nota</a></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
</main>

<?php require __DIR__ . '/layout/foot.php'; ?>
