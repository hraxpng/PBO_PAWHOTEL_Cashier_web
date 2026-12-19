<?php
/**
 * Model Hewan Peliharaan
 * Menerapkan prinsip OOP:
 * - Encapsulation (Enkapsulasi atribut privat dengan getter/setter)
 * - Abstraction (Abstract class HewanPeliharaan dengan abstract method hitungBiaya)
 * - Inheritance (Kucing, Anjing, Kelinci mewarisi HewanPeliharaan)
 * - Polymorphism (Masing-masing kelas turunan mengimplementasikan rumus hitungBiaya tersendiri)
 */

abstract class HewanPeliharaan {
    private ?int $id;
    private ?int $ownerId;
    private string $nama;
    private string $jenis;
    private string $ras;
    private int $umur;
    private float $beratKg;

    public function __construct(string $nama, string $jenis, string $ras, int $umur, float $beratKg, ?int $ownerId = null, ?int $id = null) {
        $this->id = $id;
        $this->ownerId = $ownerId;
        $this->nama = $nama;
        $this->jenis = $jenis;
        $this->ras = $ras;
        $this->umur = max(0, $umur);
        $this->beratKg = max(0.1, $beratKg);
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getOwnerId(): ?int {
        return $this->ownerId;
    }

    public function setOwnerId(int $ownerId): void {
        $this->ownerId = $ownerId;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function setNama(string $nama): void {
        $this->nama = $nama;
    }

    public function getJenis(): string {
        return $this->jenis;
    }

    public function getRas(): string {
        return $this->ras;
    }

    public function setRas(string $ras): void {
        $this->ras = $ras;
    }

    public function getUmur(): int {
        return $this->umur;
    }

    public function setUmur(int $umur): void {
        $this->umur = max(0, $umur);
    }

    public function getBeratKg(): float {
        return $this->beratKg;
    }

    public function setBeratKg(float $beratKg): void {
        $this->beratKg = max(0.1, $beratKg);
    }

    /**
     * Menghitung tarif penginapan sesuai jenis hewan (Polymorphic Method)
     * @param int $hargaDasar Tarif dasar per hari (Rp 30.000)
     * @param int $lamaHari Durasi menginap dalam hari
     * @return int Total biaya penitipan
     */
    abstract public function hitungBiaya(int $hargaDasar, int $lamaHari): int;
}

/**
 * Turunan Hewan: Kucing
 * Biaya menginap normal = hargaDasar * lamaHari
 */
class Kucing extends HewanPeliharaan {
    public function __construct(string $nama, string $ras, int $umur, float $beratKg, ?int $ownerId = null, ?int $id = null) {
        parent::__construct($nama, 'Kucing', $ras, $umur, $beratKg, $ownerId, $id);
    }

    public function hitungBiaya(int $hargaDasar, int $lamaHari): int {
        return (int)($hargaDasar * $lamaHari);
    }
}

/**
 * Turunan Hewan: Anjing
 * Jika berat > 10 kg, dikenakan biaya tambahan Rp 25.000 / hari
 */
class Anjing extends HewanPeliharaan {
    public function __construct(string $nama, string $ras, int $umur, float $beratKg, ?int $ownerId = null, ?int $id = null) {
        parent::__construct($nama, 'Anjing', $ras, $umur, $beratKg, $ownerId, $id);
    }

    public function hitungBiaya(int $hargaDasar, int $lamaHari): int {
        $tambahan = $this->getBeratKg() > 10.0 ? 25000 : 0;
        return (int)(($hargaDasar + $tambahan) * $lamaHari);
    }
}

/**
 * Turunan Hewan: Kelinci
 * Diberikan potongan khusus Rp 5.000 / hari dari harga dasar
 */
class Kelinci extends HewanPeliharaan {
    public function __construct(string $nama, string $ras, int $umur, float $beratKg, ?int $ownerId = null, ?int $id = null) {
        parent::__construct($nama, 'Kelinci', $ras, $umur, $beratKg, $ownerId, $id);
    }

    public function hitungBiaya(int $hargaDasar, int $lamaHari): int {
        $tarif = max(0, $hargaDasar - 5000);
        return (int)($tarif * $lamaHari);
    }
}

/**
 * Factory method untuk instansiasi objek hewan sesuai jenisnya
 */
function buatModelHewan(string $nama, string $jenis, string $ras, int $umur, float $beratKg, ?int $ownerId = null, ?int $id = null): HewanPeliharaan {
    switch ($jenis) {
        case 'Kucing':
            return new Kucing($nama, $ras, $umur, $beratKg, $ownerId, $id);
        case 'Anjing':
            return new Anjing($nama, $ras, $umur, $beratKg, $ownerId, $id);
        case 'Kelinci':
            return new Kelinci($nama, $ras, $umur, $beratKg, $ownerId, $id);
        default:
            throw new InvalidArgumentException("Jenis hewan tidak valid: harus Kucing, Anjing, atau Kelinci.");
    }
}
