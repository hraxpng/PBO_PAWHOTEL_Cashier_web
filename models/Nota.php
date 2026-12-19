<?php
/**
 * Model Nota Pembayaran
 * Satu nota memuat beberapa transaksi milik satu pelanggan.
 * Menerapkan prinsip OOP: Encapsulation (atribut private + getter)
 */

class Nota {
    public const METODE = ['Tunai', 'Transfer', 'QRIS'];

    private string $metode;
    private int $totalTagihan;
    private int $jumlahBayar;
    private int $kembalian;

    public function __construct(string $metode, int $totalTagihan, ?int $uangDiterima = null) {
        if (!in_array($metode, self::METODE, true)) {
            throw new InvalidArgumentException('Metode pembayaran harus Tunai, Transfer, atau QRIS.');
        }
        $this->metode = $metode;
        $this->totalTagihan = $totalTagihan;

        if ($metode === 'Tunai') {
            if ($uangDiterima === null || $uangDiterima < $totalTagihan) {
                throw new InvalidArgumentException('Uang yang diterima belum mencukupi total tagihan.');
            }
            $this->jumlahBayar = $uangDiterima;
        } else {
            // Transfer dan QRIS dicatat manual sebesar tagihan, jadi tanpa kembalian
            $this->jumlahBayar = $totalTagihan;
        }
        $this->kembalian = $this->jumlahBayar - $this->totalTagihan;
    }

    public function getMetode(): string { return $this->metode; }
    public function getTotalTagihan(): int { return $this->totalTagihan; }
    public function getJumlahBayar(): int { return $this->jumlahBayar; }
    public function getKembalian(): int { return $this->kembalian; }
}
