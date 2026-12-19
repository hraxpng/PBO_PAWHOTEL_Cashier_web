<?php
// Status kandang: kartu per kandang, filter status/jenis, tambah/ubah/hapus
$pageLabel = 'Operasional';
require __DIR__ . '/layout/head.php';

$jenisList = ['Kucing', 'Anjing', 'Kelinci'];
$statusList = ['Kosong', 'Terisi'];

// Tampilan tiap status: warna, ikon, dan teks pendek
$statusInfo = [
    'Kosong'            => ['green',  'check',   'Kosong',     'Siap dipakai'],
    'Terisi'            => ['red',    'paw',     'Terisi',     'Sedang dihuni'],
];
$today = strtotime(date('Y-m-d'));
?>

<main class="page-body">
<div class="container">
    <?php require __DIR__ . '/layout/flash.php'; ?>

    <!-- Ringkasan status (klik untuk menyaring) -->
    <section class="cage-summary fade-up">
        <?php foreach ($statusInfo as $nama => [$tone, $ico, $label, $ket]): ?>
            <a href="kandang.php?status=<?= urlencode($nama) ?>" class="cage-sum tone-<?= $tone ?> <?= $filterStatus === $nama ? 'is-active' : '' ?>">
                <span class="cage-sum-icon"><?= icon($ico, 24) ?></span>
                <div>
                    <b><?= $ringkasan[$nama] ?></b>
                    <span><?= e($label) ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </section>

    <div class="toolbar fade-up">
        <form method="GET" class="filter-form">
            <select name="status" class="select select-sm" onchange="this.form.submit()">
                <option value="">Semua status</option>
                <?php foreach ($statusList as $st): ?>
                    <option value="<?= e($st) ?>" <?= $filterStatus === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="jenis" class="select select-sm" onchange="this.form.submit()">
                <option value="">Semua jenis</option>
                <?php foreach ($jenisList as $j): ?>
                    <option value="<?= $j ?>" <?= $filterJenis === $j ? 'selected' : '' ?>><?= $j ?></option>
                <?php endforeach; ?>
            </select>
            <?php if ($filterStatus !== '' || $filterJenis !== ''): ?>
                <a href="kandang.php" class="btn btn-soft btn-sm">Reset</a>
            <?php endif; ?>
            <span class="meta-pill"><?= count($cages) ?> kandang ditampilkan</span>
        </form>
        <?php if ($bisaKelola): ?>
            <button type="button" class="btn btn-primary" data-open-modal="addModal"><?= icon('plus', 16) ?> Tambah Kandang</button>
        <?php endif; ?>
    </div>

    <?php if (empty($cages)): ?>
        <div class="card empty-state fade-up">
            <div class="empty-art"><?= icon('cage', 40) ?></div>
            <h3>Kandang tidak ditemukan</h3>
            <p>Coba ubah filter atau tambahkan kandang baru.</p>
        </div>
    <?php else: ?>
    <div class="cage-grid">
            <?php foreach ($cages as $c): ?>
            <?php
            $full = $c['status'] === 'Terisi';
            $sp = speciesMeta($c['jenis_hewan']);
            [$sTone, $sIcon, $sLabel, $sKet] = $statusInfo[$c['status']] ?? $statusInfo['Kosong'];
            ?>
            <article class="cage-card state-<?= $full ? 'full' : 'empty' ?> tone-<?= $sTone ?> fade-up">
                <div class="cage-banner">
                    <span class="cage-state"><?= icon($sIcon, 14) ?> <?= e($sLabel) ?></span>
                    <span class="cage-species"><?= icon($sp['icon'], 14) ?> <?= e($c['jenis_hewan']) ?></span>
                </div>

                <div class="cage-body">
                    <div class="cage-id">
                        <div class="cage-code"><?= e($c['nomor']) ?></div>
                        <span class="cage-emblem tone-<?= $sp['tone'] ?>" title="Kandang <?= e($c['jenis_hewan']) ?>"><?= icon($sp['icon'], 22) ?></span>
                    </div>

                    <?php if ($full): ?>
                        <div class="cage-guest">
                            <?= petAvatar($c['jenis_hewan'], (int)($c['pet_id'] ?? 0), 56) ?>
                            <div>
                                <strong><?= e($c['pet_nama'] ?? 'Hewan') ?></strong>
                                <span><?= e($c['pet_ras'] ?? '') ?></span>
                            </div>
                        </div>
                        <?php
                        $masuk = strtotime($c['tanggal_masuk'] ?? date('Y-m-d'));
                        $keluar = strtotime($c['tanggal_keluar'] ?? date('Y-m-d'));
                        $totalHari = max(1, (int)round(($keluar - $masuk) / 86400));
                        $sisa = (int)round(($keluar - $today) / 86400);
                        $persen = min(100, max(6, round(($totalHari - max(0, $sisa)) / $totalHari * 100)));
                        ?>
                        <div class="cage-owner"><?= icon('user', 13) ?> <?= e($c['owner_nama'] ?? '-') ?></div>
                        <div class="progress"><div class="progress-bar" data-width="<?= $persen ?>"></div></div>
                        <div class="cage-until"><?= $sisa > 0 ? 'Keluar ' . e($c['tanggal_keluar']) . ' · ' . $sisa . ' hari lagi' : 'Waktunya dijemput' ?></div>
                    <?php else: ?>
                        <div class="cage-state-art"><?= icon($sp['icon'], 38) ?></div>
                        <p class="cage-note"><b>Siap digunakan</b>Menunggu penghuni baru.</p>
                    <?php endif; ?>
                </div>

                <div class="cage-foot">
                    <?php if (!$full): ?>
                        <a href="checkin.php" class="btn btn-primary btn-sm"><?= icon('login', 14) ?> Check-In</a>
                    <?php else: ?>
                        <a href="checkout.php" class="btn btn-secondary btn-sm"><?= icon('receipt', 14) ?> Check-Out</a>
                    <?php endif; ?>

                    <?php if ($bisaKelola): ?>
                        <span class="row-actions">
                            <button type="button" class="btn btn-tone tone-sky btn-sm" data-edit-modal="editModal" title="Ubah"
                                    data-record="<?= e(json_encode(['id' => $c['id'], 'nomor' => $c['nomor'], 'jenis_hewan' => $c['jenis_hewan'], 'status' => $c['status']])) ?>"><?= icon('edit', 14) ?></button>
                            <button type="button" class="btn btn-tone tone-pink btn-sm" data-delete-form="deleteForm" title="Hapus"
                                    data-id="<?= $c['id'] ?>" data-label="<?= e($c['nomor']) ?>" data-kind="kandang"
                                    <?= $full ? 'data-blocked-text="Kandang ' . e($c['nomor']) . ' sedang dihuni. Selesaikan check-out terlebih dahulu."' : '' ?>><?= icon('trash', 14) ?></button>
                        </span>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
</main>

<?php if ($bisaKelola): ?>
<?php
// Isi bersama untuk form tambah dan ubah
function cageFormFields(array $jenisList): void { ?>
    <div class="field">
        <label class="label">Nomor Kandang <span class="req">*</span></label>
        <input type="text" name="nomor" class="input" placeholder="Contoh: K-05" required>
    </div>
    <div class="field-row field">
        <div>
            <label class="label">Jenis Hewan <span class="req">*</span></label>
            <select name="jenis_hewan" class="select" required>
                <?php foreach ($jenisList as $j): ?><option value="<?= $j ?>"><?= $j ?></option><?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="label">Status <span class="req">*</span></label>
            <select name="status" class="select" required>
                <option value="Kosong">Kosong</option>
                <option value="Terisi">Terisi</option>
            </select>
        </div>
    </div>
<?php } ?>

<div class="modal" id="addModal">
    <div class="modal-panel tone-mint">
        <div class="modal-head">
            <h3><span class="title-icon bg-tone"><?= icon('plus', 18) ?></span>Tambah Kandang</h3>
            <button type="button" class="modal-close" data-close-modal><?= icon('x', 16) ?></button>
        </div>
        <form method="POST" class="modal-body">
            <input type="hidden" name="action" value="create">
            <?php cageFormFields($jenisList); ?>
            <div class="modal-foot">
                <button type="button" class="btn btn-soft" data-close-modal>Batal</button>
                <button type="submit" class="btn btn-mint">Simpan Kandang</button>
            </div>
        </form>
    </div>
</div>

<div class="modal" id="editModal">
    <div class="modal-panel tone-sky">
        <div class="modal-head">
            <h3><span class="title-icon bg-tone"><?= icon('edit', 18) ?></span>Ubah Kandang</h3>
            <button type="button" class="modal-close" data-close-modal><?= icon('x', 16) ?></button>
        </div>
        <form method="POST" class="modal-body">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id">
            <?php cageFormFields($jenisList); ?>
            <div class="modal-foot">
                <button type="button" class="btn btn-soft" data-close-modal>Batal</button>
                <button type="submit" class="btn btn-sky">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<form method="POST" id="deleteForm" class="hidden">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id">
</form>

<?php endif; ?>

<?php require __DIR__ . '/layout/foot.php'; ?>
