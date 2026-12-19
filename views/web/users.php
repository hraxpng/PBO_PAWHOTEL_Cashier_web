<?php
// Kelola pegawai (khusus admin)
$pageLabel = 'Kontrol Sistem';
require __DIR__ . '/layout/head.php';
?>

<main class="page-body">
<div class="container">
    <?php require __DIR__ . '/layout/flash.php'; ?>

    <div class="card fade-up">
        <div class="toolbar">
            <form method="GET" class="filter-form">
                <div class="search-box">
                    <?= icon('search', 17) ?>
                    <input type="text" name="search" class="input" placeholder="Cari nama atau username..." value="<?= e($search) ?>">
                </div>
                <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
                <?php if ($search !== ''): ?><a href="users.php" class="btn btn-soft btn-sm">Reset</a><?php endif; ?>
            </form>
            <button type="button" class="btn btn-primary" data-open-modal="addModal"><?= icon('plus', 16) ?> Tambah Pegawai</button>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>ID</th><th>Nama</th><th>Username</th><th>Role</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php if (empty($users)): ?>
                    <tr class="empty-row"><td colspan="5"><?= icon('users', 34) ?>Data pegawai tidak ditemukan.</td></tr>
                <?php else: foreach ($users as $u): ?>
                    <?php
                    $adalahAdmin = $u['role'] === 'Admin';
                    $diriSendiri = (int)$u['id'] === (int)$currentUser['id'];
                    // Password tidak ikut dikirim ke form ubah
                    $record = ['id' => $u['id'], 'nama' => $u['nama'], 'username' => $u['username'], 'role' => $u['role']];
                    ?>
                    <tr>
                        <td class="cell-id">#<?= $u['id'] ?></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:12px">
                                <span class="avatar" style="background:<?= $adalahAdmin ? 'var(--grad-main)' : 'var(--grad-cool)' ?>"><?= e(strtoupper(substr($u['nama'], 0, 1))) ?></span>
                                <span class="cell-main"><?= e($u['nama']) ?><?= $diriSendiri ? ' <span class="badge tone-mint">Anda</span>' : '' ?></span>
                            </div>
                        </td>
                        <td class="mono"><?= e($u['username']) ?></td>
                        <td><span class="badge tone-<?= $adalahAdmin ? 'pink' : 'sky' ?>"><?= icon($adalahAdmin ? 'crown' : 'user', 13) ?> <?= e($u['role']) ?></span></td>
                        <td>
                            <div class="row-actions">
                                <button type="button" class="btn btn-tone tone-sky" data-edit-modal="editModal"
                                        data-record="<?= e(json_encode($record)) ?>"><?= icon('edit', 14) ?> Ubah</button>
                                <?php if (!$diriSendiri): ?>
                                <button type="button" class="btn btn-tone tone-pink" data-delete-form="deleteForm"
                                        data-id="<?= $u['id'] ?>" data-label="<?= e($u['nama']) ?>" data-kind="pegawai"><?= icon('trash', 14) ?> Hapus</button>
                                <?php endif; ?>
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

<div class="modal" id="addModal">
    <div class="modal-panel tone-violet">
        <div class="modal-head">
            <h3><span class="title-icon bg-tone"><?= icon('plus', 18) ?></span>Tambah Pegawai</h3>
            <button type="button" class="modal-close" data-close-modal><?= icon('x', 16) ?></button>
        </div>
        <form method="POST" class="modal-body">
            <input type="hidden" name="action" value="create">
            <div class="field">
                <label class="label">Nama Lengkap <span class="req">*</span></label>
                <input type="text" name="nama" class="input" required>
            </div>
            <div class="field-row field">
                <div>
                    <label class="label">Username <span class="req">*</span></label>
                    <input type="text" name="username" class="input" required>
                </div>
                <div>
                    <label class="label">Role <span class="req">*</span></label>
                    <select name="role" class="select">
                        <option value="Pegawai">Pegawai</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
            </div>
            <div class="field">
                <label class="label">Password <span class="req">*</span></label>
                <input type="password" name="password" class="input" required>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-soft" data-close-modal>Batal</button>
                <button type="submit" class="btn btn-sky">Simpan Pegawai</button>
            </div>
        </form>
    </div>
</div>

<div class="modal" id="editModal">
    <div class="modal-panel tone-sky">
        <div class="modal-head">
            <h3><span class="title-icon bg-tone"><?= icon('edit', 18) ?></span>Ubah Data Pegawai</h3>
            <button type="button" class="modal-close" data-close-modal><?= icon('x', 16) ?></button>
        </div>
        <form method="POST" class="modal-body">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id">
            <div class="field">
                <label class="label">Nama Lengkap <span class="req">*</span></label>
                <input type="text" name="nama" class="input" required>
            </div>
            <div class="field-row field">
                <div>
                    <label class="label">Username <span class="req">*</span></label>
                    <input type="text" name="username" class="input" required>
                </div>
                <div>
                    <label class="label">Role <span class="req">*</span></label>
                    <select name="role" class="select">
                        <option value="Pegawai">Pegawai</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
            </div>
            <div class="field">
                <label class="label">Password baru</label>
                <input type="password" name="password" class="input" placeholder="Kosongkan jika tidak diganti">
            </div>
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
