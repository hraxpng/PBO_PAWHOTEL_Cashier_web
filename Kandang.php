<?php
/**
 * Model Kandang (Cage)
 * Menerapkan prinsip OOP: Encapsulation (Enkapsulasi)
 */

class Kandang {
    private ?int $id;
    private string $nomor;
    private string $jenisHewan;
    private string $status;

    public function __construct(string $nomor, string $jenisHewan, string $status = 'Kosong', ?int $id = null) {
        $this->id = $id;
        $this->nomor = $nomor;
        $this->jenisHewan = $jenisHewan;
        $this->status = $status;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getNomor(): string {
        return $this->nomor;
    }

    public function setNomor(string $nomor): void {
        $this->nomor = $nomor;
    }

    public function getJenisHewan(): string {
        return $this->jenisHewan;
    }

    public function setJenisHewan(string $jenisHewan): void {
        $this->jenisHewan = $jenisHewan;
    }

    public function getStatus(): string {
        return $this->status;
    }

    public function setStatus(string $status): void {
        $this->status = $status;
    }
}
