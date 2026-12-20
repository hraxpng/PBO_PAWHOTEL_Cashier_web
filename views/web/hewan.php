<?php
// Data hewan: daftar, cari, filter jenis, tambah/ubah/hapus
$pageLabel = 'Data Master';
require __DIR__ . '/layout/head.php';

$jenisList = ['Kucing', 'Anjing', 'Kelinci'];
?>

<main class="page-body">
<div class="container">
    <?php require __DIR__ . '/layout/flash.php'; ?>

    <div class="card fade-up">
        <div class="toolbar">
            <form method="GET" class="filter-form">
                <div class="search-box">
                    <?= icon('search', 17) ?>
                    <input type="text" name="search" class="input" placeholder="Cari nama, ras, atau pemilik..." value="<?= e($search) ?>">
                </div>
                <select name="jenis" class="select select-sm" onchange="this.form.submit()">
                    <option value="">Semua jenis</option>
                    <?php foreach ($jenisList as $j): ?>
                        <option value="<?= $j ?>" <?= $filterJenis === $j ? 'selected' : '' ?>><?= $j ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
                <?php if ($search !== '' || $filterJenis !== ''): ?>
                    <a href="hewan.php" class="btn btn-soft btn-sm">Reset</a>
                <?php endif; ?>
            </form>
            <button type="button" class="btn btn-primary" data-open-modal="addModal"><?= icon('plus', 16) ?> Tambah Hewan</button>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>ID</th><th>Hewan</th><th>Jenis & Ras</th><th>Umur</th><th>Berat</th><th>Pemilik</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                <?php if (empty($pets)): ?>
                    <tr class="empty-row"><td colspan="7"><?= icon('paw', 34) ?>Data hewan tidak ditemukan.</td></tr>
                <?php else: foreach ($pets as $pet): ?>
                    <?php $sp = speciesMeta($pet['jenis']); ?>
                    <tr>
                        <td class="cell-id">#<?= $pet['id'] ?></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:12px">
                                <?= petAvatar($pet['jenis'], (int)$pet['id'], 44) ?>
                                <span class="cell-main"><?= e($pet['nama']) ?></span>
                            </div>
                        </td>
                        <td>
                            <span class="badge tone-<?= $sp['tone'] ?>"><?= e($pet['jenis']) ?></span>
                            <div class="cell-sub"><?= e($pet['ras']) ?></div>
                        </td>
                        <td><?= $pet['umur'] ?> thn</td>
                        <td><?= $pet['berat_kg'] ?> kg</td>
                        <td>
                            <div class="cell-main"><?= e($pet['owner_nama']) ?></div>
                            <div class="cell-sub"><?= e($pet['owner_telepon']) ?></div>
                        </td>
                        <td>
                            <div class="row-actions">
                                <button type="button" class="btn btn-tone tone-sky" data-edit-modal="editModal"
                                        data-record="<?= e(json_encode($pet)) ?>"><?= icon('edit', 14) ?> Ubah</button>
                                <button type="button" class="btn btn-tone tone-pink" data-delete-form="deleteForm"
                                        data-id="<?= $pet['id'] ?>" data-label="<?= e($pet['nama']) ?>" data-kind="hewan"><?= icon('trash', 14) ?> Hapus</button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</main>

<?php
// Isi bersama untuk form tambah dan ubah
function petFormFields(array $ownersList, array $jenisList): void { ?>
    <div class="field">
        <label class="label">Pemilik <span class="req">*</span></label>
        <select name="owner_id" class="select" required>
            <option value="">-- Pilih pemilik --</option>
            <?php foreach ($ownersList as $o): ?>
                <option value="<?= $o['id'] ?>"><?= e($o['nama']) ?> (<?= e($o['telepon']) ?>)</option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field-row field">
        <div>
            <label class="label">Nama Hewan <span class="req">*</span></label>
            <input type="text" name="nama" class="input" placeholder="Contoh: Mochi" required>
        </div>
        <div>
            <label class="label">Jenis <span class="req">*</span></label>
            <select name="jenis" class="select" required>
                <?php foreach ($jenisList as $j): ?><option value="<?= $j ?>"><?= $j ?></option><?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="field">
        <label class="label">Ras <span class="req">*</span></label>
        <input type="text" name="ras" class="input" placeholder="Contoh: Persia, Golden Retriever" required>
    </div>
    <div class="field-row field">
        <div>
            <label class="label">Umur (tahun) <span class="req">*</span></label>
            <input type="number" name="umur" class="input" min="0" value="1" required>
        </div>
        <div>
            <label class="label">Berat (kg) <span class="req">*</span></label>
            <input type="number" name="berat_kg" class="input" min="0.1" step="0.1" value="1" required>
        </div>
    </div>
<?php } ?>

<!-- Modal tambah -->
<div class="modal" id="addModal">
    <div class="modal-panel tone-pink">
        <div class="modal-head">
            <h3><span class="title-icon bg-tone"><?= icon('plus', 18) ?></span>Tambah Hewan</h3>
            <button type="button" class="modal-close" data-close-modal><?= icon('x', 16) ?></button>
        </div>
        <form method="POST" class="modal-body">
            <input type="hidden" name="action" value="create">
            <?php petFormFields($ownersList, $jenisList); ?>
            <div class="modal-foot">
                <button type="button" class="btn btn-soft" data-close-modal>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Hewan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal ubah -->
<div class="modal" id="editModal">
    <div class="modal-panel tone-sky">
        <div class="modal-head">
            <h3><span class="title-icon bg-tone"><?= icon('edit', 18) ?></span>Ubah Data Hewan</h3>
            <button type="button" class="modal-close" data-close-modal><?= icon('x', 16) ?></button>
        </div>
        <form method="POST" class="modal-body">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id">
            <?php petFormFields($ownersList, $jenisList); ?>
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

<?php require __DIR__ . '/layout/foot.php'; ?>
