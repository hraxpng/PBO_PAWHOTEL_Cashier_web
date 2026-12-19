<?php
// Pesan notifikasi (flash) dan pengalihan WhatsApp
$flash = getFlash();
if ($flash):
    $flashTones = [
        'success' => ['green', 'check', 'Berhasil!'],
        'danger'  => ['pink', 'error', 'Perhatian!'],
        'warning' => ['yellow', 'warning', 'Peringatan!'],
        'info'    => ['sky', 'info', 'Informasi'],
    ];
    [$ft, $fi, $fl] = $flashTones[$flash['type']] ?? $flashTones['info'];
?>
<div class="flash tone-<?= $ft ?>" role="alert" <?= $flash['type'] === 'success' ? 'data-autohide' : '' ?>>
    <span class="flash-icon"><?= icon($fi, 24) ?></span>
    <div class="flash-body">
        <strong><?= $fl ?></strong>
        <span><?= e($flash['message']) ?></span>
    </div>
    <button type="button" class="flash-close" aria-label="Tutup"><?= icon('x', 16) ?></button>
</div>
<?php endif; ?>

<?php $waRedirectUrl = getWaRedirect(); if ($waRedirectUrl): ?>
<div class="flash flash-wa tone-green" data-wa-url="<?= e($waRedirectUrl) ?>">
    <span class="flash-icon"><?= icon('whatsapp', 26) ?></span>
    <div class="flash-body">
        <strong>Kirim kabar ke WhatsApp pemilik</strong>
        <span>Mengarahkan ke WhatsApp... Jika pop-up diblokir browser, klik tombol di samping.</span>
    </div>
    <a href="<?= e($waRedirectUrl) ?>" target="_blank" class="btn btn-mint btn-sm"><?= icon('whatsapp', 15) ?> Buka WhatsApp</a>
</div>
<?php endif; ?>
