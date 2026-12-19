<?php
/**
 * Model Pemilik Hewan
 * Menerapkan prinsip OOP: Encapsulation (Enkapsulasi)
 */

class Pemilik {
    private ?int $id;
    private string $nama;
    private string $telepon;
    private string $alamat;

    public function __construct(string $nama, string $telepon, string $alamat = '', ?int $id = null) {
        $this->id = $id;
        $this->nama = $nama;
        $this->telepon = $telepon;
        $this->alamat = $alamat;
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

    public function getTelepon(): string {
        return $this->telepon;
    }

    public function setTelepon(string $telepon): void {
        $this->telepon = $telepon;
    }

    public function getAlamat(): string {
        return $this->alamat;
    }

    public function setAlamat(string $alamat): void {
        $this->alamat = $alamat;
    }
}
