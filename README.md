# 🐾 PawHotel & Salon — Web Admin Panel (PHP & Database)

Aplikasi **Web Admin Panel Modern** untuk manajemen penitipan (*pet hotel*) dan perawatan salon (*grooming*) hewan peliharaan, dibangun menggunakan **PHP Murni berorientasi objek (OOP)** dengan dukungan basis data ganda (**SQLite** dan **MySQL**).

---

## 🚀 Cara Menjalankan di Localhost

### Opsi 1: Paling Praktis (PHP Built-in Server — Zero Config)
Cukup jalankan berkas runner otomatis yang telah disediakan:
- **Windows**: Klik ganda pada berkas **`run-server.bat`**
- **Linux / macOS**: Jalankan di terminal:
  ```bash
  chmod +x run-server.sh
  ./run-server.sh
  ```
- Atau jalankan manual:
  ```bash
  php -S localhost:8000
  ```
- Buka browser ke: **[http://localhost:8000/login.php](http://localhost:8000/login.php)**

### Opsi 2: Menggunakan XAMPP (Apache / MySQL)
1. Pindahkan folder `PawHotel` ke `C:\xampp\htdocs\PawHotel`
2. Nyalakan modul **Apache** (dan **MySQL** jika menggunakan MySQL) di XAMPP Control Panel.
3. Buka browser ke: **[http://localhost/PawHotel/login.php](http://localhost/PawHotel/login.php)**

---

## 🔑 Akun Login Bawaan

| Role | Username | Password | Keterangan |
|---|---|---|---|
| **Admin** | `admin` | `admin123` | Akses penuh seluruh modul termasuk Kelola Pegawai |
| **Pegawai** | `pegawai` | `pegawai123` | Akses operasional harian (Check-In, Check-Out, Master Data) |

*(Halaman login juga menyediakan tombol **1-Klik Akun Contoh** untuk login instan).*

---

## 📖 Dokumentasi Lengkap Semua Fitur

Panduan detail langkah demi langkah (*step-by-step*) untuk seluruh fitur, kalkulator biaya OOP, cetak nota, dan ekspor laporan dapat dibaca di:
👉 **[INSTRUCTIONS.md](INSTRUCTIONS.md)**

---

## 🧩 Penerapan Konsep OOP (Pemrograman Berorientasi Objek)
- **Encapsulation (Enkapsulasi)**: Seluruh atribut model berstatus `private` dengan method *getter* & *setter* (`models/User.php`, `models/Pemilik.php`, `models/Layanan.php`, `models/Kandang.php`).
- **Abstraction (Abstraksi)**: Abstract class `HewanPeliharaan` (`models/Hewan.php`) dengan fungsi abstrak `abstract public function hitungBiaya($hargaDasar, $lamaHari);`.
- **Inheritance (Pewarisan)**: Kelas `Kucing`, `Anjing`, dan `Kelinci` mewarisi kelas `HewanPeliharaan`.
- **Polymorphism (Polimorfisme)**: Implementasi rumus perhitungan tarif berbeda untuk masing-masing hewan:
  - **Kucing**: Tarif normal Rp 30.000 / hari
  - **Anjing**: Tarif dasar Rp 30.000 / hari + Rp 25.000 / hari jika berat badan > 10 kg
  - **Kelinci**: Diskon Rp 5.000 / hari (Rp 25.000 / hari)

## Project Created by:
|---|---|---|---|
|'Lucky Ibrahim'|
|'Syahrul Al Bukhori Rachman'|
|'Ega Muhairini Prawesti'|
|'Andini Khairunnisa'|
|'Ahmad Irwansyah'|
|'Arifah Dwiyanti'|
