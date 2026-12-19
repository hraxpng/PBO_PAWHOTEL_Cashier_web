<?php
/**
 * Model Paket Layanan & Grooming
 * Menerapkan prinsip OOP: Encapsulation (Enkapsulasi)
 */

class Layanan {
    private ?int $id;
    private string $nama;
    private string $kategori;
    private int $harga;
    private string $deskripsi;

    public function __construct(string $nama, string $kategori, int $harga, string $deskripsi = '', ?int $id = null) {
        $this->id = $id;
        $this->nama = $nama;
        $this->kategori = $kategori;
        $this->harga = max(0, $harga);
        $this->deskripsi = $deskripsi;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function setNama(string $nama): void {
        $this->nama = $nama;
    }

    public function getKategori(): string {
        return $this->kategori;
    }

    public function setKategori(string $kategori): void {
        $this->kategori = $kategori;
    }

    public function getHarga(): int {
        return $this->harga;
    }

    public function setHarga(int $harga): void {
        $this->harga = max(0, $harga);
    }

    public function getDeskripsi(): string {
        return $this->deskripsi;
    }

    public function setDeskripsi(string $deskripsi): void {
        $this->deskripsi = $deskripsi;
    }
}
