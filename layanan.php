<?php
// Katalog layanan: admin bisa kelola, pegawai hanya melihat
$pageLabel = 'Data Master';
require __DIR__ . '/layout/head.php';

$bolehEdit = isAdmin();
?>

<main class="page-body">
<div class="container">
    <?php require __DIR__ . '/layout/flash.php'; ?>

    <div class="card fade-up">
        <div class="toolbar">
            <form method="GET" class="filter-form">
                <div class="search-box">
                    <?= icon('search', 17) ?>
                    <input type="text" name="search" class="input" placeholder="Cari nama atau kategori layanan..." value="<?= e($search) ?>">
                </div>
                <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
                <?php if ($search !== ''): ?><a href="layanan.php" class="btn btn-soft btn-sm">Reset</a><?php endif; ?>
            </form>
            <?php if ($bolehEdit): ?>
                <button type="button" class="btn btn-primary" data-open-modal="addModal"><?= icon('plus', 16) ?> Tambah Layanan</button>
            <?php else: ?>
                <span class="badge tone-gray"><?= icon('lock', 13) ?> Hanya lihat</span>
            <?php endif; ?>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th><th>Layanan</th><th>Kategori</th><th>Deskripsi</th><th>Harga</th>
                        <?php if ($bolehEdit): ?><th>Aksi</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($services)): ?>
                    <tr class="empty-row"><td colspan="<?= $bolehEdit ? 6 : 5 ?>"><?= icon('scissors', 34) ?>Layanan tidak ditemukan.</td></tr>
                <?php else: foreach ($services as $s): ?>
                    <tr>
                        <td class="cell-id">#<?= $s['id'] ?></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:12px">
                                <span class="title-icon bg-tone tone-<?= categoryTone($s['kategori']) ?>"><?= icon('scissors', 17) ?></span>
                                <span class="cell-main"><?= e($s['nama']) ?></span>
                            </div>
                        </td>
                        <td><span class="badge tone-<?= categoryTone($s['kategori']) ?>"><?= e($s['kategori']) ?></span></td>
                        <td class="cell-sub" style="max-width:280px"><?= e($s['deskripsi'] ?: '-') ?></td>
                        <td class="cell-money"><?= formatRupiah($s['harga']) ?></td>
                        <?php if ($bolehEdit): ?>
                        <td>
                            <div class="row-actions">
                                <button type="button" class="btn btn-tone tone-sky" data-edit-modal="editModal"
                                        data-record="<?= e(json_encode($s)) ?>"><?= icon('edit', 14) ?> Ubah</button>
                                <button type="button" class="btn btn-tone tone-pink" data-delete-form="deleteForm"
                                        data-id="<?= $s['id'] ?>" data-label="<?= e($s['nama']) ?>" data-kind="layanan"><?= icon('trash', 14) ?> Hapus</button>
                            </div>
                        </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</main>

<?php if ($bolehEdit): ?>
<?php
// Isi bersama untuk form tambah dan ubah
function serviceFormFields(): void { ?>
    <div class="field">
        <label class="label">Nama Layanan <span class="req">*</span></label>
        <input type="text" name="nama" class="input" placeholder="Contoh: Mandi Kutu" required>
    </div>
    <div class="field-row field">
        <div>
            <label class="label">Kategori <span class="req">*</span></label>
            <input type="text" name="kategori" class="input" placeholder="Grooming / Kesehatan / Penitipan" required>
        </div>
        <div>
            <label class="label">Harga (Rp) <span class="req">*</span></label>
            <input type="number" name="harga" class="input" min="0" step="1" placeholder="50000" required>
        </div>
    </div>
    <div class="field">
        <label class="label">Deskripsi</label>
        <textarea name="deskripsi" class="textarea" rows="3" placeholder="Keterangan singkat layanan"></textarea>
    </div>
<?php } ?>

<div class="modal" id="addModal">
    <div class="modal-panel tone-pink">
        <div class="modal-head">
            <h3><span class="title-icon bg-tone"><?= icon('plus', 18) ?></span>Tambah Layanan</h3>
            <button type="button" class="modal-close" data-close-modal><?= icon('x', 16) ?></button>
        </div>
        <form method="POST" class="modal-body">
            <input type="hidden" name="action" value="create">
            <?php serviceFormFields(); ?>
            <div class="modal-foot">
                <button type="button" class="btn btn-soft" data-close-modal>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Layanan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal" id="editModal">
    <div class="modal-panel tone-sky">
        <div class="modal-head">
            <h3><span class="title-icon bg-tone"><?= icon('edit', 18) ?></span>Ubah Layanan</h3>
            <button type="button" class="modal-close" data-close-modal><?= icon('x', 16) ?></button>
        </div>
        <form method="POST" class="modal-body">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id">
            <?php serviceFormFields(); ?>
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
