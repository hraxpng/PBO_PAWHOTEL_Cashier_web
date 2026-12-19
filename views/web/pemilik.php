<?php
// Data pemilik hewan: daftar, cari, tambah/ubah/hapus, hubungi lewat WhatsApp
$pageLabel = 'Data Master';
require __DIR__ . '/layout/head.php';

$pesanWa = rawurlencode('Halo Kak, info dari PawHotel, anabul Kakak sudah selesai dan siap dijemput ya. Mohon konfirmasi jam penjemputannya. Terima kasih!');
?>

<main class="page-body">
<div class="container">
    <?php require __DIR__ . '/layout/flash.php'; ?>

    <div class="card fade-up">
        <div class="toolbar">
            <form method="GET" class="filter-form">
                <div class="search-box">
                    <?= icon('search', 17) ?>
                    <input type="text" name="search" class="input" placeholder="Cari nama, telepon, atau alamat..." value="<?= e($search) ?>">
                </div>
                <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
                <?php if ($search !== ''): ?><a href="pemilik.php" class="btn btn-soft btn-sm">Reset</a><?php endif; ?>
            </form>
            <button type="button" class="btn btn-primary" data-open-modal="addModal"><?= icon('plus', 16) ?> Tambah Pemilik</button>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>ID</th><th>Pemilik</th><th>Kontak</th><th>Alamat</th><th>Hewan</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                <?php if (empty($owners)): ?>
                    <tr class="empty-row"><td colspan="6"><?= icon('users', 34) ?>Data pemilik tidak ditemukan.</td></tr>
                <?php else: foreach ($owners as $o): ?>
                    <?php $nomorWa = preg_replace('/^(0|62)/', '', preg_replace('/[^0-9]/', '', $o['telepon'])); ?>
                    <tr>
                        <td class="cell-id">#<?= $o['id'] ?></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:12px">
                                <span class="avatar"><?= e(strtoupper(substr($o['nama'], 0, 1))) ?></span>
                                <span class="cell-main"><?= e($o['nama']) ?></span>
                            </div>
                        </td>
                        <td>
                            <a href="https://wa.me/62<?= $nomorWa ?>?text=<?= $pesanWa ?>" target="_blank" class="owner-link">
                                <?= icon('whatsapp', 16) ?> <?= e($o['telepon']) ?>
                            </a>
                        </td>
                        <td class="cell-sub"><?= e($o['alamat'] ?: '-') ?></td>
                        <td><span class="badge tone-violet"><?= $o['jumlah_hewan'] ?> ekor</span></td>
                        <td>
                            <div class="row-actions">
                                <button type="button" class="btn btn-tone tone-sky" data-edit-modal="editModal"
                                        data-record="<?= e(json_encode($o)) ?>"><?= icon('edit', 14) ?> Ubah</button>
                                <button type="button" class="btn btn-tone tone-pink" data-delete-form="deleteForm"
                                        data-id="<?= $o['id'] ?>" data-label="<?= e($o['nama']) ?>" data-kind="pemilik"><?= icon('trash', 14) ?> Hapus</button>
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
function ownerFormFields(): void { ?>
    <div class="field">
        <label class="label">Nama Lengkap <span class="req">*</span></label>
        <input type="text" name="nama" class="input" placeholder="Nama pemilik" required>
    </div>
    <div class="field">
        <label class="label">Nomor Telepon / WhatsApp <span class="req">*</span></label>
        <input type="text" name="telepon" class="input" placeholder="08123456789" required>
    </div>
    <div class="field">
        <label class="label">Alamat</label>
        <textarea name="alamat" class="textarea" rows="3" placeholder="Alamat lengkap"></textarea>
    </div>
<?php } ?>

<div class="modal" id="addModal">
    <div class="modal-panel tone-sky">
        <div class="modal-head">
            <h3><span class="title-icon bg-tone"><?= icon('plus', 18) ?></span>Tambah Pemilik</h3>
            <button type="button" class="modal-close" data-close-modal><?= icon('x', 16) ?></button>
        </div>
        <form method="POST" class="modal-body">
            <input type="hidden" name="action" value="create">
            <?php ownerFormFields(); ?>
            <div class="modal-foot">
                <button type="button" class="btn btn-soft" data-close-modal>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Pemilik</button>
            </div>
        </form>
    </div>
</div>

<div class="modal" id="editModal">
    <div class="modal-panel tone-violet">
        <div class="modal-head">
            <h3><span class="title-icon bg-tone"><?= icon('edit', 18) ?></span>Ubah Data Pemilik</h3>
            <button type="button" class="modal-close" data-close-modal><?= icon('x', 16) ?></button>
        </div>
        <form method="POST" class="modal-body">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id">
            <?php ownerFormFields(); ?>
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
