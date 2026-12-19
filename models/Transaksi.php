<?php
/**
 * Model Transaksi Penitipan & Salon
 * Menerapkan prinsip OOP: Encapsulation (Enkapsulasi)
 */

class Transaksi {
    private ?int $id;
    private int $petId;
    private int $cageId;
    private ?int $serviceId;
    private string $tanggalMasuk;
    private string $tanggalKeluar;
    private int $lamaHari;
    private int $biayaMenginap;
    private int $biayaLayanan;
    private int $totalBiaya;
    private string $status;
    private string $statusLayanan;
    private ?int $jumlahBayar;
    private ?int $kembalian;

    public function __construct(
        int $petId,
        int $cageId,
        string $tanggalMasuk,
        string $tanggalKeluar,
        int $lamaHari,
        int $biayaMenginap,
        int $biayaLayanan = 0,
        int $totalBiaya = 0,
        ?int $serviceId = null,
        string $status = 'Menginap',
        string $statusLayanan = 'Belum Diproses',
        ?int $jumlahBayar = null,
        ?int $kembalian = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->petId = $petId;
        $this->cageId = $cageId;
        $this->serviceId = $serviceId;
        $this->tanggalMasuk = $tanggalMasuk;
        $this->tanggalKeluar = $tanggalKeluar;
        $this->lamaHari = $lamaHari;
        $this->biayaMenginap = $biayaMenginap;
        $this->biayaLayanan = $biayaLayanan;
        $this->totalBiaya = $totalBiaya ?: ($biayaMenginap + $biayaLayanan);
        $this->status = $status;
        $this->statusLayanan = $statusLayanan;
        $this->jumlahBayar = $jumlahBayar;
        $this->kembalian = $kembalian;
    }

    public function getId(): ?int { return $this->id; }
    public function getPetId(): int { return $this->petId; }
    public function getCageId(): int { return $this->cageId; }
    public function getServiceId(): ?int { return $this->serviceId; }
    public function getTanggalMasuk(): string { return $this->tanggalMasuk; }
    public function getTanggalKeluar(): string { return $this->tanggalKeluar; }
    public function getLamaHari(): int { return $this->lamaHari; }
    public function getBiayaMenginap(): int { return $this->biayaMenginap; }
    public function getBiayaLayanan(): int { return $this->biayaLayanan; }
    public function getTotalBiaya(): int { return $this->totalBiaya; }
    public function getStatus(): string { return $this->status; }
    public function getStatusLayanan(): string { return $this->statusLayanan; }
    public function getJumlahBayar(): ?int { return $this->jumlahBayar; }
    public function getKembalian(): ?int { return $this->kembalian; }

    public function setStatus(string $status): void { $this->status = $status; }
    public function setStatusLayanan(string $statusLayanan): void { $this->statusLayanan = $statusLayanan; }
    public function setPembayaran(int $jumlahBayar, int $kembalian): void {
        $this->jumlahBayar = $jumlahBayar;
        $this->kembalian = $kembalian;
        $this->status = 'Selesai';
    }
}
