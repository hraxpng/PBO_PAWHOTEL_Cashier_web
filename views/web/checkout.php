<?php
// Check-out: antrean hewan, status layanan, kasir, dan riwayat nota
$pageLabel = 'Operasional';
$pageScripts = ['checkout.js'];
require __DIR__ . '/layout/head.php';

$sel = $selectedTrans;
?>

<main class="page-body">
<div class="container">
    <?php require __DIR__ . '/layout/flash.php'; ?>

    <div class="cash-bar fade-up">
        <div class="cash-bar-main">
            <span class="stat-icon"><?= icon('wallet', 24) ?></span>
            <div>
                <span>Total pendapatan terkumpul</span>
                <h3 <?= counterAttr($totalPendapatanAll, 'Rp ') ?>>Rp 0</h3>
            </div>
        </div>
        <span class="meta-pill"><?= icon('bed', 15) ?> <?= count($semuaAktif) ?> hewan menunggu check-out</span>
    </div>

    <!-- Pencarian -->
    <form method="GET" class="card search-card fade-up" role="search">
        <span class="search-ico"><?= icon('search', 18) ?></span>
        <input type="search" name="q" value="<?= e($q) ?>" class="input" placeholder="Cari nama pelanggan, nama hewan, atau nomor transaksi (contoh: 12)" aria-label="Cari transaksi">
        <button type="submit" class="btn btn-primary"><?= icon('search', 16) ?> Cari</button>
        <?php if ($q !== ''): ?><a href="checkout.php" class="btn btn-soft">Reset</a><?php endif; ?>
    </form>

    <?php if (empty($activeTransactions)): ?>
        <div class="card empty-state mb-24 fade-up">
            <div class="empty-art"><?= icon($q !== '' ? 'search' : 'coffee', 42) ?></div>
            <?php if ($q !== ''): ?>
                <h3>Tidak ada hasil untuk "<?= e($q) ?>"</h3>
                <p>Periksa ejaan nama atau nomor transaksinya.</p>
                <a href="checkout.php" class="btn btn-primary">Tampilkan semua antrean</a>
            <?php else: ?>
                <h3>Tidak ada antrean check-out</h3>
                <p>Semua hewan sudah dijemput pemiliknya.</p>
                <a href="checkin.php" class="btn btn-primary"><?= icon('plus', 16) ?> Check-In Baru</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
    <div class="grid layout-side mb-24">
        <!-- Antrean -->
        <aside class="card fade-up">
            <?php
            $kelompok = [
                ['Siap Diambil', 'Siap diambil', 'green', 'check', $antreanSiap, 'Belum ada hewan yang siap diambil.'],
                ['Menginap', 'Masih dirawat', 'orange', 'bed', $antreanDirawat, 'Tidak ada hewan yang masih dirawat.'],
            ];
            foreach ($kelompok as [$stKey, $judul, $tone, $ico, $daftar, $kosong]): ?>
                <div class="queue-group">
                    <h3 class="queue-title tone-<?= $tone ?>"><span class="title-icon bg-tone"><?= icon($ico, 16) ?></span><?= $judul ?> <span class="count-pill"><?= count($daftar) ?></span></h3>
                    <div class="queue-list">
                    <?php if (empty($daftar)): ?>
                        <p class="queue-empty"><?= $kosong ?></p>
                    <?php endif; ?>
                    <?php foreach ($daftar as $item): ?>
                        <?php $jmlPemilik = count($hewanPerPelanggan[kunciPelanggan($item)] ?? []); ?>
                        <a href="checkout.php?trans_id=<?= $item['id'] ?><?= $q !== '' ? '&q=' . urlencode($q) : '' ?>" class="queue-item <?= (int)$item['id'] === $selectedTransId ? 'is-selected' : '' ?>">
                            <div class="queue-top">
                                <div class="pet-line">
                                    <?= petAvatar($item['pet_jenis'], (int)$item['pet_id'], 38) ?>
                                    <div>
                                        <strong><?= e($item['pet_nama']) ?></strong>
                                        <div class="queue-sub"><?= e($item['pet_jenis']) ?> · <?= e($item['owner_nama']) ?></div>
                                    </div>
                                </div>
                                <span class="mono queue-no">#<?= str_pad($item['id'], 4, '0', STR_PAD_LEFT) ?></span>
                            </div>
                            <div class="queue-bottom">
                                <span>Kandang <b><?= e($item['cage_nomor']) ?></b> · <?= e($item['tanggal_keluar']) ?><?= $jmlPemilik > 1 ? ' · <b>' . $jmlPemilik . ' hewan</b>' : '' ?></span>
                                <b><?= formatRupiah($item['total_biaya']) ?></b>
                            </div>
                        </a>
                    <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </aside>

        <!-- Detail & kasir -->
        <section class="stack">
            <div class="card fade-up">
                <div class="ticket-head">
                    <div class="pet-line" style="gap:18px">
                        <?= petAvatar($sel['pet_jenis'], (int)$sel['pet_id'], 76) ?>
                        <div>
                            <div class="ticket-no mono">Tiket #<?= str_pad($sel['id'], 4, '0', STR_PAD_LEFT) ?></div>
                            <h2><?= e($sel['pet_nama']) ?> <small><?= e($sel['pet_jenis']) ?> · <?= e($sel['pet_ras']) ?></small></h2>
                            <p>Pemilik: <b><?= e($sel['owner_nama']) ?></b> · <?= e($sel['owner_telepon']) ?></p>
                        </div>
                    </div>
                    <span class="chip">Kandang <?= e($sel['cage_nomor']) ?></span>
                </div>

                <!-- Status inap dan layanan -->
                <form method="POST" action="update_status.php" class="status-box">
                    <input type="hidden" name="trans_id" value="<?= $sel['id'] ?>">
                    <input type="hidden" name="redirect" value="checkout.php?trans_id=<?= $sel['id'] ?>">
                    <div class="status-grid">
                        <div>
                            <label class="label">Status menginap</label>
                            <select name="status" class="select">
                                <option value="Menginap" <?= $sel['status'] === 'Menginap' ? 'selected' : '' ?>>Menginap</option>
                                <option value="Siap Diambil" <?= $sel['status'] === 'Siap Diambil' ? 'selected' : '' ?>>Siap Diambil</option>
                            </select>
                        </div>
                        <?php if ($sel['service_id']): ?>
                        <div>
                            <label class="label">Grooming: <?= e($sel['service_nama']) ?></label>
                            <select name="status_layanan" class="select">
                                <?php foreach (['Belum Diproses', 'Dalam Proses', 'Selesai'] as $sl): ?>
                                    <option value="<?= $sl ?>" <?= $sel['status_layanan'] === $sl ? 'selected' : '' ?>><?= $sl ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php else: ?>
                        <div><label class="label">Layanan</label><div class="cell-sub" style="padding:12px 0">Tanpa layanan salon</div></div>
                        <?php endif; ?>
                        <button type="submit" class="btn btn-mint"><?= icon('whatsapp', 16) ?> Update & Kabari WA</button>
                    </div>
                </form>

                <!-- Rincian tagihan -->
                <div class="bill-row"><span>Periode inap</span><b><?= e($sel['tanggal_masuk']) ?> s/d <?= e($sel['tanggal_keluar']) ?> (<?= $sel['lama_hari'] ?> hari)</b></div>
                <div class="bill-row"><span>Biaya penitipan</span><b><?= formatRupiah($sel['biaya_menginap']) ?></b></div>
                <div class="bill-row"><span>Layanan <?= e($sel['service_nama'] ?? '') ?></span><b><?= formatRupiah($sel['biaya_layanan']) ?></b></div>
                <div class="bill-total"><span>Total tagihan</span><strong><?= formatRupiah($sel['total_biaya']) ?></strong></div>
            </div>

            <!-- Pembayaran: satu nota untuk semua hewan milik pelanggan ini yang dicentang -->
            <form method="POST" id="paymentForm" class="card fade-up">
                <h3 class="card-title" style="margin-bottom:6px"><span class="title-icon bg-tone tone-green"><?= icon('wallet', 18) ?></span>Pembayaran</h3>
                <p class="card-sub">Pemilik: <b><?= e($sel['owner_nama']) ?></b>. Centang hewan yang dibayar dalam satu nota.</p>
                <input type="hidden" name="action" value="checkout_payment">
                <input type="hidden" name="q" value="<?= e($q) ?>">

                <div class="pay-items">
                    <?php foreach ($hewanSatuNota as $h): ?>
                        <?php $cek = (int)$h['id'] === (int)$sel['id'] || $h['status'] === 'Siap Diambil'; ?>
                        <label class="pay-item">
                            <input type="checkbox" name="trans_ids[]" value="<?= $h['id'] ?>" data-total="<?= (int)$h['total_biaya'] ?>" <?= $cek ? 'checked' : '' ?>>
                            <span class="pay-item-body">
                                <strong><?= e($h['pet_nama']) ?></strong>
                                <small><?= e($h['pet_jenis']) ?> · Kandang <?= e($h['cage_nomor']) ?> · <?= e($h['status']) ?> · #<?= str_pad($h['id'], 4, '0', STR_PAD_LEFT) ?></small>
                            </span>
                            <b><?= formatRupiah($h['total_biaya']) ?></b>
                        </label>
                    <?php endforeach; ?>
                </div>
                <div class="bill-total"><span>Total nota (<span id="jumlahHewan">0</span> hewan)</span><strong id="totalNota">Rp 0</strong></div>

                <label class="label" style="margin-top:18px">Metode pembayaran</label>
                <div class="method-row">
                    <?php foreach (['Tunai' => 'wallet', 'Transfer' => 'receipt', 'QRIS' => 'sparkle'] as $m => $mi): ?>
                        <label class="method-opt">
                            <input type="radio" name="metode_bayar" value="<?= $m ?>" <?= $m === 'Tunai' ? 'checked' : '' ?>>
                            <span><?= icon($mi, 18) ?> <?= $m ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div id="cashBox">
                    <label class="label" for="jumlah_bayar" style="margin-top:18px">Uang diterima (Rp)</label>
                    <input type="number" name="jumlah_bayar" id="jumlah_bayar" class="input" min="0" step="1" placeholder="0">

                    <div class="cash-presets">
                        <button type="button" class="preset-btn" data-cash="pas">Uang pas</button>
                        <?php foreach ([50000, 100000, 200000, 500000] as $nominal): ?>
                            <button type="button" class="preset-btn" data-cash="<?= $nominal ?>"><?= formatRupiah($nominal) ?></button>
                        <?php endforeach; ?>
                    </div>

                    <div class="change-box"><span>Kembalian</span><strong id="kembalianDisplay">Rp 0</strong></div>
                </div>
                <p class="card-sub" id="manualNote" hidden>Pembayaran <b id="manualName"></b> dicatat manual sebesar total nota. Pastikan dana sudah masuk sebelum menekan tombol.</p>

                <button type="submit" class="btn btn-primary btn-lg btn-block" id="btnBayar"><?= icon('check', 18) ?> Lunasi & Check-Out</button>
            </form>
        </section>
    </div>
    <?php endif; ?>

    <!-- Riwayat -->
    <section class="card fade-up">
        <div class="card-head">
            <div>
                <h3 class="card-title"><span class="title-icon bg-tone tone-violet"><?= icon('receipt', 18) ?></span>Riwayat Check-Out</h3>
                <p class="card-sub"><?= $q !== '' ? 'Hasil pencarian' : '15 transaksi terakhir' ?>, klik nota untuk cetak ulang</p>
            </div>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Tiket</th><th>Hewan</th><th>Kandang</th><th>Periode</th><th>Total</th><th>Metode</th><th>Nota</th></tr></thead>
                <tbody>
                <?php if (empty($completedTransactions)): ?>
                    <tr class="empty-row"><td colspan="7"><?= icon('receipt', 34) ?>Belum ada transaksi selesai.</td></tr>
                <?php else: foreach ($completedTransactions as $d): ?>
                    <tr>
                        <td class="cell-id">#<?= str_pad($d['id'], 4, '0', STR_PAD_LEFT) ?></td>
                        <td><div class="cell-main"><?= e($d['pet_nama']) ?></div><div class="cell-sub"><?= speciesBadge($d['pet_jenis']) ?> <?= e($d['owner_nama']) ?></div></td>
                        <td><span class="chip"><?= e($d['cage_nomor']) ?></span></td>
                        <td><?= e($d['tanggal_masuk']) ?> s/d <?= e($d['tanggal_keluar']) ?></td>
                        <td class="cell-money"><?= formatRupiah($d['total_biaya']) ?></td>
                        <td><?= e($d['metode_bayar'] ?? 'Tunai') ?></td>
                        <td><a href="<?= !empty($d['invoice_id']) ? 'invoice.php?nota=' . (int)$d['invoice_id'] : 'invoice.php?id=' . (int)$d['id'] ?>" class="btn btn-tone tone-sky" target="_blank"><?= icon('printer', 14) ?> <?= !empty($d['invoice_id']) ? 'NOTA-' . str_pad($d['invoice_id'], 5, '0', STR_PAD_LEFT) : 'Nota' ?></a></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
</main>

<?php require __DIR__ . '/layout/foot.php'; ?>
