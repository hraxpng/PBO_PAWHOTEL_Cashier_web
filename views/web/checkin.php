<?php
// Check-in: form pendaftaran inap dengan kalkulator tarif otomatis
$pageLabel = 'Operasional';
$pageScripts = ['checkin.js'];
require __DIR__ . '/layout/head.php';
?>

<main class="page-body">
<div class="container">
    <?php require __DIR__ . '/layout/flash.php'; ?>

    <form method="POST" id="checkinForm" data-harga-dasar="<?= $hargaDasarHari ?>" class="grid layout-main mb-24">
        <!-- Form -->
        <div class="card fade-up">
            <div class="card-head">
                <div>
                    <h3 class="card-title"><span class="title-icon bg-tone tone-pink"><?= icon('login', 18) ?></span>Form Check-In</h3>
                    <p class="card-sub">Lengkapi data hewan, kandang, dan jadwal menginap</p>
                </div>
            </div>

            <div class="field">
                <label class="label" for="pet_select">Hewan <span class="req">*</span></label>
                <select name="pet_id" id="pet_select" class="select" required>
                    <option value="">-- Pilih hewan --</option>
                    <?php foreach ($petsAvailable as $p): ?>
                        <option value="<?= $p['id'] ?>"
                                data-nama="<?= e($p['nama']) ?>" data-jenis="<?= e($p['jenis']) ?>" data-ras="<?= e($p['ras']) ?>"
                                data-umur="<?= $p['umur'] ?>" data-berat="<?= $p['berat_kg'] ?>" data-pemilik="<?= e($p['owner_nama']) ?>"
                                data-tone="<?= speciesMeta($p['jenis'])['tone'] ?>">
                            <?= e($p['nama']) ?> — <?= e($p['jenis']) ?> (<?= e($p['owner_nama']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (empty($petsAvailable)): ?><p class="hint">Semua hewan sedang menginap atau belum ada data hewan.</p><?php endif; ?>
            </div>

            <div class="pet-info" id="petInfoCard">
                <strong id="infoPetName"></strong>
                <div class="info-line" id="infoPetSpecies"></div>
                <div class="info-line" id="infoPetOwner"></div>
                <div class="info-rule" id="infoRuleText"></div>
            </div>

            <div class="field">
                <label class="label" for="cage_select">Kandang kosong <span class="req">*</span></label>
                <select name="cage_id" id="cage_select" class="select" required>
                    <option value="">-- Pilih kandang --</option>
                    <?php foreach ($cagesEmpty as $c): ?>
                        <option value="<?= $c['id'] ?>" data-jenis="<?= e($c['jenis_hewan']) ?>"><?= e($c['nomor']) ?> — <?= e($c['jenis_hewan']) ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="hint">Daftar kandang menyesuaikan jenis hewan yang dipilih.</p>
            </div>

            <div class="field">
                <label class="label" for="service_select">Layanan salon (opsional)</label>
                <select name="service_id" id="service_select" class="select">
                    <option value="" data-harga="0">Tanpa layanan</option>
                    <?php foreach ($servicesList as $s): ?>
                        <option value="<?= $s['id'] ?>" data-harga="<?= $s['harga'] ?>"><?= e($s['nama']) ?> — <?= formatRupiah($s['harga']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field-row field">
                <div>
                    <label class="label" for="tanggal_masuk">Tanggal masuk <span class="req">*</span></label>
                    <input type="date" name="tanggal_masuk" id="tanggal_masuk" class="input" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div>
                    <label class="label" for="tanggal_keluar">Tanggal keluar <span class="req">*</span></label>
                    <input type="date" name="tanggal_keluar" id="tanggal_keluar" class="input" value="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                </div>
            </div>

            <div class="form-foot">
                <small><?= icon('info', 15) ?> Kandang otomatis berstatus Terisi setelah check-in.</small>
                <button type="submit" class="btn btn-primary btn-lg"><?= icon('check', 18) ?> Proses Check-In</button>
            </div>
        </div>

        <!-- Kalkulator -->
        <aside class="card fade-up" style="position:sticky;top:96px">
            <h3 class="card-title" style="margin-bottom:6px"><span class="title-icon bg-tone tone-violet"><?= icon('wallet', 18) ?></span>Estimasi Biaya</h3>
            <p class="card-sub" style="margin-bottom:14px">Dihitung otomatis dari jenis hewan dan durasi</p>
            <div class="calc-row"><span>Durasi menginap</span><b id="calcDays">1 Hari</b></div>
            <div class="calc-row"><span>Tarif per hari</span><b id="calcRatePerDay"><?= formatRupiah($hargaDasarHari) ?></b></div>
            <div class="calc-row"><span>Subtotal kamar</span><b id="calcRoomSubtotal"><?= formatRupiah($hargaDasarHari) ?></b></div>
            <div class="calc-row"><span>Layanan salon</span><b id="calcServiceFee">Rp 0</b></div>
            <div class="calc-total">
                <span>Total estimasi</span>
                <strong id="calcGrandTotal"><?= formatRupiah($hargaDasarHari) ?></strong>
                <p>Tagihan final dihitung ulang oleh sistem saat disimpan.</p>
            </div>
        </aside>
    </form>

    <!-- Daftar check-in aktif -->
    <section class="card fade-up">
        <div class="card-head">
            <div>
                <h3 class="card-title"><span class="title-icon bg-tone tone-orange"><?= icon('bed', 18) ?></span>Sedang Menginap</h3>
                <p class="card-sub"><?= count($activeCheckins) ?> tiket aktif</p>
            </div>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Tiket</th><th>Hewan</th><th>Kandang</th><th>Periode</th><th>Layanan</th><th>Total</th></tr></thead>
                <tbody>
                <?php if (empty($activeCheckins)): ?>
                    <tr class="empty-row"><td colspan="6"><?= icon('coffee', 34) ?>Belum ada hewan yang menginap.</td></tr>
                <?php else: foreach ($activeCheckins as $a): ?>
                    <tr>
                        <td class="cell-id">#<?= str_pad($a['id'], 4, '0', STR_PAD_LEFT) ?></td>
                        <td>
                            <div class="pet-line">
                                <?= petAvatar($a['pet_jenis'], (int)$a['pet_id'], 40) ?>
                                <div>
                                    <div class="cell-main"><?= e($a['pet_nama']) ?></div>
                                    <div class="cell-sub"><?= e($a['pet_jenis']) ?> · <?= e($a['owner_nama']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td><span class="chip"><?= e($a['cage_nomor']) ?></span></td>
                        <td><?= e($a['tanggal_masuk']) ?> s/d <?= e($a['tanggal_keluar']) ?> <span class="cell-sub">(<?= $a['lama_hari'] ?> hari)</span></td>
                        <td><?= e($a['service_nama'] ?? '-') ?></td>
                        <td class="cell-money"><?= formatRupiah($a['total_biaya']) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
</main>

<?php require __DIR__ . '/layout/foot.php'; ?>
