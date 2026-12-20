<?php
// Nota pembayaran (siap cetak), memuat satu atau beberapa hewan
require_once __DIR__ . '/../../config/ui.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota <?= e($kodeNota) ?> — PawHotel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body>
<div class="invoice-page">
    <div class="invoice-bar no-print">
        <a href="checkout.php" class="btn btn-secondary"><?= icon('back', 16) ?> Kembali</a>
        <button type="button" class="btn btn-primary" onclick="window.print()"><?= icon('printer', 16) ?> Cetak Nota</button>
    </div>

    <div class="invoice">
        <div class="invoice-top">
            <div class="invoice-brand">
                <span class="brand-icon"><?= icon('paw', 28) ?></span>
                <div>
                    <h1>PawHotel & Salon</h1>
                    <p>Penitipan & Grooming Hewan Kesayangan</p>
                </div>
            </div>
            <div class="invoice-no">
                <span class="stamp <?= $lunas ? 'paid' : 'unpaid' ?>"><?= $lunas ? 'LUNAS' : 'BELUM LUNAS' ?></span>
                <div class="mono">#<?= e($kodeNota) ?></div>
                <div><?= $tanggalNota ? 'Tanggal: ' . date('d M Y, H:i', strtotime($tanggalNota)) : 'Dicetak: ' . date('d M Y, H:i') ?></div>
            </div>
        </div>

        <div class="invoice-body">
            <div class="invoice-parties">
                <div class="party">
                    <span>Pemilik</span>
                    <strong><?= e($pelanggan['owner_nama']) ?></strong>
                    <div><?= e($pelanggan['owner_telepon']) ?></div>
                    <div><?= e($pelanggan['owner_alamat'] ?: '-') ?></div>
                </div>
                <div class="party">
                    <span>Hewan (<?= count($items) ?>)</span>
                    <div class="invoice-pets">
                    <?php foreach ($items as $it): ?>
                        <div><strong><?= e($it['pet_nama']) ?></strong> · <?= e($it['pet_jenis']) ?> (<?= e($it['pet_ras']) ?>), <?= e($it['pet_berat']) ?> kg · Kandang <?= e($it['cage_nomor']) ?></div>
                    <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Deskripsi</th><th>Periode</th><th class="text-center">Durasi</th><th>Subtotal</th></tr></thead>
                    <tbody>
                        <?php foreach ($items as $it): ?>
                        <tr>
                            <td><div class="cell-main">Penitipan <?= e($it['pet_nama']) ?></div><div class="cell-sub"><?= e($it['pet_jenis']) ?> · Kandang <?= e($it['cage_nomor']) ?></div></td>
                            <td><?= e($it['tanggal_masuk']) ?> s/d <?= e($it['tanggal_keluar']) ?></td>
                            <td class="text-center"><?= $it['lama_hari'] ?> hari</td>
                            <td class="cell-money"><?= formatRupiah($it['biaya_menginap']) ?></td>
                        </tr>
                        <?php if (!empty($it['service_nama'])): ?>
                        <tr>
                            <td><div class="cell-main"><?= e($it['service_nama']) ?></div><div class="cell-sub"><?= e($it['service_kategori']) ?> · <?= e($it['pet_nama']) ?></div></td>
                            <td>-</td>
                            <td class="text-center">1</td>
                            <td class="cell-money"><?= formatRupiah($it['biaya_layanan']) ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="invoice-sum">
                <div class="bill-total"><span>Total Tagihan</span><strong><?= formatRupiah($totalTagihan) ?></strong></div>
                <?php if ($lunas && $dibayar !== null): ?>
                    <div class="bill-row"><span>Metode pembayaran</span><b><?= e($metode) ?></b></div>
                    <div class="bill-row"><span><?= $metode === 'Tunai' ? 'Dibayar tunai' : 'Dibayar (' . e($metode) . ')' ?></span><b><?= formatRupiah($dibayar) ?></b></div>
                    <?php if ($metode === 'Tunai'): ?>
                    <div class="bill-row"><span>Kembalian</span><b><?= formatRupiah($kembalian) ?></b></div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="invoice-foot">Terima kasih sudah mempercayakan anabul Anda kepada kami.</div>
    </div>
</div>
</body>
</html>
