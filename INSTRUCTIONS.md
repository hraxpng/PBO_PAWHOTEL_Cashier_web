# 🐾 Panduan Lengkap PawHotel & Salon — Web Admin Panel (PHP & Database)

> **Sistem Informasi Manajemen Penitipan & Salon Hewan Berbasis Pemrograman Berorientasi Objek (OOP) PHP & Database**

Dokumen ini berisi instruksi lengkap langkah demi langkah (*step-by-step*) untuk menjalankan aplikasi di lingkungan **localhost**, memahami struktur arsitektur sistem, mengoperasikan seluruh fitur admin panel, serta petunjuk implementasi konsep OOP (*Object-Oriented Programming*).

---

## 📑 Daftar Isi
1. [Ringkasan Proyek & Transformasi UI/UX](#1-ringkasan-proyek--transformasi-uiux)
2. [Cara Menjalankan di Localhost (Sebelum Deploy)](#2-cara-menjalankan-di-localhost-sebelum-deploy)
   - [Metode 1: Menjalankan dengan PHP Built-in Server (Praktis & Cepat)](#metode-1-php-built-in-server-rekomendasi-tercepat)
   - [Metode 2: Menjalankan dengan XAMPP (Apache & MySQL)](#metode-2-menggunakan-xampp-apache--mysql)
3. [Akun Login Sistem](#3-akun-login-sistem)
4. [Panduan Langkah demi Langkah untuk Semua Fitur](#4-panduan-langkah-demi-langkah-untuk-semua-fitur)
   - [Fitur 1: Autentikasi & Hak Akses Berbasis Role (Login/Logout)](#fitur-1-autentikasi--hak-akses-role)
   - [Fitur 2: Dashboard Overview & Peta Okupansi Kandang Real-Time](#fitur-2-dashboard-overview--kpi-real-time)
   - [Fitur 3: Manajemen Pegawai / Users (Khusus Administrator)](#fitur-3-manajemen-pegawai--users)
   - [Fitur 4: Manajemen Data Pemilik Hewan (Owners)](#fitur-4-manajemen-data-pemilik-hewan)
   - [Fitur 5: Manajemen Data Hewan Peliharaan (Pets)](#fitur-5-manajemen-data-hewan-peliharaan)
   - [Fitur 6: Manajemen Paket Layanan Salon & Grooming](#fitur-6-manajemen-paket-layanan-salon--grooming)
   - [Fitur 7: Manajemen Status Kandang & Kamar Hewan (Cages)](#fitur-7-manajemen-status-kandang)
   - [Fitur 8: Transaksi Check-In & Kalkulator Tarif Otomatis (Polymorphism)](#fitur-8-transaksi-check-in--kalkulator-polymorphism)
   - [Fitur 9: Check-Out Kasir, Update Status Salon, & Kembalian](#fitur-9-check-out-kasir--pelunasan)
   - [Fitur 10: Cetak Nota / Invoice Pembayaran Resmi](#fitur-10-cetak-nota--invoice-resmi)
   - [Fitur 11: Laporan Pendapatan, Filter Tanggal, & Ekspor CSV](#fitur-11-laporan-pendapatan--ekspor-csv)
5. [Penerapan Konsep OOP (Pemrograman Berorientasi Objek)](#5-penerapan-konsep-oop)
6. [Struktur Berkas Proyek](#6-struktur-berkas-proyek)
7. [Petunjuk Deployment ke Web Hosting Production](#7-petunjuk-deployment-ke-web-hosting-production)

---

## 1. Ringkasan Proyek & Transformasi UI/UX

Aplikasi ini sebelumnya merupakan aplikasi desktop Python Tkinter sederhana. Seluruh sistem kini telah dikonstruksi ulang menjadi **Web Admin Panel Modern berbasis PHP murni dengan arsitektur OOP dan dukungan database ganda (SQLite & MySQL)**.

### Perbandingan Transformasi:
| Aspek | Aplikasi Lama (Python Desktop) | Aplikasi Baru (Web Admin Panel PHP) |
|---|---|---|
| **Platform** | Desktop GUI (`tkinter`) | Web Application responsif (Desktop, Tablet, Mobile) |
| **Tampilan UI/UX** | Grid tombol abu-abu standar Tkinter | CSS custom bertema cerah & colorful, navbar dropdown, KPI Stats Card animasi, donut chart SVG, dialog konfirmasi bawaan |
| **Kalkulator Biaya** | Dihitung statis di dialog Tkinter | Kalkulator interaktif *live update* di browser secara instan |
| **Kasir & Nota** | Teks pesan biasa di popup | Kasir check-out dengan preset uang tunai, kalkulasi kembalian, dan cetak Nota/Invoice resmi (`window.print()`) |
| **Database** | SQLite lokal manual | Dual Support: **SQLite (Zero Config)** dan **MySQL / MariaDB (XAMPP / cPanel)** |
| **Keamanan Akses** | Dialog login terpisah | Session Authentication berbasis Role (Admin & Pegawai) |

---

## 2. Cara Menjalankan di Localhost (Sebelum Deploy)

Aplikasi telah disiapkan agar dapat langsung dijalankan dan diuji di komputer lokal Anda dengan dua pilihan metode yang sangat mudah:

### Metode 1: PHP Built-in Server (Rekomendasi Tercepat)
Metode ini **tidak membutuhkan instalasi MySQL** karena aplikasi secara default menggunakan SQLite bawaan PHP (`pawhotel.db`).

1. **Jalankan Skrip Otomatis**:
   - Di Windows: Cukup klik ganda berkas `run-server.bat`.
   - Di Linux / macOS: Jalankan perintah `./run-server.sh` di terminal.
2. Skrip akan otomatis mendeteksi PHP, menyalakan web server pada `http://localhost:8000`, dan membuka peramban Anda.
3. Atau, jalankan secara manual melalui terminal/PowerShell di folder proyek:
   ```bash
   php -S localhost:8000
   ```
4. Buka peramban (browser) dan akses:
   ```text
   http://localhost:8000/login.php
   ```

---

### Metode 2: Menggunakan XAMPP (Apache & MySQL)
Jika Anda menggunakan XAMPP untuk pengembangan lokal:

1. **Salin Folder Proyek**:
   Pindahkan folder `PawHotel` ke folder `htdocs` XAMPP Anda:
   ```text
   C:\xampp\htdocs\PawHotel
   ```
2. **Jalankan XAMPP Control Panel**:
   - Klik tombol **Start** pada modul **Apache**.
   - Klik tombol **Start** pada modul **MySQL** (jika ingin menggunakan basis data MySQL).
3. **Impor Basis Data MySQL (Opsional)**:
   - Buka phpMyAdmin di peramban: `http://localhost/phpmyadmin`
   - Buat database baru bernama `pawhotel_db`
   - Klik tab **Import**, pilih berkas `database/schema.sql` dari folder proyek, lalu klik **Import**.
   - Buka berkas `config/database.php`, lalu ubah pengaturan driver menjadi:
     ```php
     define('DB_DRIVER', 'mysql');
     define('DB_HOST', '127.0.0.1');
     define('DB_NAME', 'pawhotel_db');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     ```
   *(Catatan: Jika tetap ingin menggunakan SQLite pada XAMPP Apache, biarkan `define('DB_DRIVER', 'sqlite');` — sistem akan langsung bekerja tanpa perlu konfigurasi MySQL)*.
4. **Buka Aplikasi di Peramban**:
   ```text
   http://localhost/PawHotel/login.php
   ```

---

## 3. Akun Login Sistem

Sistem dilengkapi dua jenis hak akses (Role) dengan kredensial bawaan:

| Role | Username | Password | Hak Akses Fitur |
|---|---|---|---|
| **Admin** | `admin` | `admin123` | **Akses Penuh**: Kelola Pegawai, Kelola Pemilik, Kelola Hewan, Layanan, Kandang, Check-In, Check-Out, Laporan & Ekspor CSV. |
| **Pegawai** | `pegawai` | `pegawai123` | **Akses Operasional**: Kelola Pemilik, Hewan, Layanan, Kandang, Check-In, Check-Out, Laporan. *(Menu Kelola Pegawai disembunyikan)*. |

> **Tips Kemudahan:** Pada halaman `login.php`, terdapat tombol pintas **1-Klik Demo ("Admin" & "Pegawai")** untuk mengisi username dan password secara instan tanpa mengetik manual.

---

## 4. Panduan Langkah demi Langkah untuk Semua Fitur

### Fitur 1: Autentikasi & Hak Akses Role
1. Buka halaman `login.php`.
2. Klik tombol contoh akun **Admin** atau **Pegawai** (atau ketik manual kredensial).
3. Klik tombol **Masuk Sekarang**.
4. Sistem akan memvalidasi kecocokan username dan password, menyimpan data sesi pengguna, dan mengarahkan Anda ke Dashboard.
5. Untuk keluar dari sesi, klik menu **Keluar Sistem** di bagian bawah sidebar atau ikon power di kanan atas navbar, lalu konfirmasi logout.

---

### Fitur 2: Dashboard Overview & KPI Real-Time
1. Akses menu **Dashboard** (`index.php`).
2. Perhatikan 4 kartu metrik utama:
   - **Hewan Terdaftar**: Jumlah total pasien hewan peliharaan beserta rincian per jenis (Kucing, Anjing, Kelinci).
   - **Sedang Menginap**: Jumlah transaksi aktif yang menempati kandang saat ini.
   - **Okupansi Kandang**: Persentase keterisian kamar kandang dilengkapi visual *progress bar*.
   - **Total Pendapatan**: Akumulasi nominal uang kas dari transaksi yang telah selesai di-checkout.
3. **Peta Okupansi Kandang**: Kotak hijau menandakan kandang *Kosong (Siap Huni)*, sedangkan kotak merah muda menandakan kandang *Terisi (menampilkan nama hewan dan tanggal keluar)*.
4. **Grafik Distribusi**: Diagram donat animasi (SVG murni) memperlihatkan perbandingan populasi Kucing, Anjing, dan Kelinci.
5. **Tabel Antrean Menginap**: Menampilkan transaksi aktif terkini lengkap dengan tombol pintas ke kasir check-out.

---

### Fitur 3: Manajemen Pegawai & Users
*(Hanya dapat diakses jika login sebagai Admin)*

1. Akses menu **Kelola Pegawai** (`users.php`).
2. **Menambah Pegawai**:
   - Klik tombol **Tambah Pegawai**.
   - Isi Nama Lengkap, Username, Password, dan pilih Role (`Admin` atau `Pegawai`).
   - Klik **Simpan Data**.
3. **Mengubah Pegawai**:
   - Klik tombol **Ubah** pada baris pegawai yang dituju.
   - Perbarui nama, username, atau role. *(Kosongkan kolom password jika tidak ingin mengganti password)*.
   - Klik **Simpan Perubahan**.
4. **Menghapus Pegawai**:
   - Klik tombol **Hapus**.
   - Sistem memiliki proteksi keamanan: Akun admin yang sedang aktif login tidak dapat dihapus untuk mencegah terkunci (*lockout*).

---

### Fitur 4: Manajemen Data Pemilik Hewan
1. Akses menu **Data Pemilik** (`pemilik.php`).
2. **Pencarian Cepat**: Ketik nama atau nomor telepon pada kotak pencarian untuk menyaring data secara instan.
3. **Menambah Pemilik**:
   - Klik tombol **Tambah Pemilik**.
   - Isi Nama Lengkap, Nomor Telepon/WhatsApp, dan Alamat Lengkap.
   - Klik **Simpan Pemilik**.
4. **WhatsApp Direct Link**:
   - Klik pada nomor telepon pemilik untuk membuka obrolan WhatsApp secara otomatis (`wa.me`).
5. **Proteksi Integritas Data**:
   - Pemilik yang masih memiliki data hewan peliharaan terdaftar tidak dapat dihapus secara sembarangan hingga hewan miliknya dialihkan atau dihapus terlebih dahulu.

---

### Fitur 5: Manajemen Data Hewan Peliharaan
1. Akses menu **Data Hewan** (`hewan.php`).
2. **Penyaringan (Filter)**: Pilih jenis hewan (*Kucing, Anjing, Kelinci*) pada dropdown untuk melihat kelompok spesifik.
3. **Menambah Pasien Hewan**:
   - Klik tombol **Tambah Hewan**.
   - Pilih Pemilik dari dropdown.
   - Masukkan Nama Hewan, Jenis Hewan (`Kucing`, `Anjing`, atau `Kelinci`), Ras, Umur (tahun), dan Berat Badan (kg).
   - Klik **Simpan Hewan**.
4. **Penerapan Aturan Objek (OOP Validation)**:
   - Form secara otomatis memeriksa berat badan dan umur hewan sesuai kelas model turunan OOP. Hewan jenis Anjing dengan berat > 10 kg akan diberi tanda khusus *Large breed*.

---

### Fitur 6: Manajemen Paket Layanan Salon & Grooming
1. Akses menu **Paket Layanan / Salon** (`layanan.php`).
2. **Daftar Layanan**: Menampilkan paket mandi, potong kuku, treatment jamur, dan paket lengkap beserta harga resmi.
3. **Menambah Layanan**:
   - Klik tombol **Tambah Layanan**.
   - Isi Nama Layanan (cth: *Mandi Aromaterapi*), Kategori (cth: *Grooming*), Harga (Rp), dan Deskripsi fasilitas.
   - Klik **Simpan Layanan**.
4. **Ubah & Hapus**: Tersedia tombol aksi untuk memperbarui tarif layanan sewaktu-waktu.

---

### Fitur 7: Manajemen Status Kandang
1. Akses menu **Status Kandang** (`kandang.php`).
2. Menampilkan grid visual kamar kandang dengan nomor kamar, peruntukan jenis hewan, dan status (*Kosong* atau *Terisi*).
3. **Menambah Kandang Baru**:
   - Klik tombol **Tambah Kandang**.
   - Isi Nomor/Kode Kandang (cth: `K-04`, `A-03`), Jenis Hewan yang diizinkan, dan Status awal.
   - Klik **Simpan Kandang**.
4. **Proteksi Pengosongan**:
   - Kandang yang sedang ditempati oleh hewan menginap aktif tidak dapat diubah statusnya menjadi "Kosong" sebelum transaksi tersebut diselesaikan di kasir check-out.

---

### Fitur 8: Transaksi Check-In & Kalkulator Polymorphism
1. Akses menu **Check-In Hewan** (`checkin.php`).
2. **Pilih Pasien Hewan**:
   - Pilih hewan pada dropdown. Sistem akan menampilkan rincian jenis, umur, berat badan, dan aturan tarif OOP di kartu ringkasan.
3. **Pilih Kandang Kosong**:
   - Sistem secara cerdas menyaring kandang yang hanya cocok dengan jenis hewan tersebut (misal: Anjing hanya dapat memilih kandang Anjing).
4. **Pilih Paket Salon (Opsional)**:
   - Pilih paket layanan grooming tambahan jika diinginkan.
5. **Tentukan Tanggal**:
   - Masukkan Tanggal Masuk dan Rencana Tanggal Keluar.
6. **Kalkulasi Biaya Interaktif (*Live OOP Pricing Calculator*)**:
   - Sistem secara otomatis menghitung durasi menginap (hari).
   - Menerapkan rumus **Polymorphism**:
     - **Kucing**: Tarif normal Rp 30.000 / hari $\times$ hari.
     - **Anjing**: Tarif dasar Rp 30.000 / hari, ditambah Rp 25.000 / hari jika berat badan $> 10\text{ kg}$ (Total Rp 55.000 / hari).
     - **Kelinci**: Diskon Rp 5.000 / hari dari tarif dasar (Total Rp 25.000 / hari).
   - Menambahkan biaya paket salon (jika ada).
   - Menampilkan total estimasi tagihan secara langsung di layar.
7. Klik tombol **Proses Check-In**. Status kandang otomatis berubah menjadi `Terisi`, dan transaksi aktif dicatat.

---

### Fitur 9: Check-Out Kasir & Pelunasan
1. Akses menu **Check-Out & Kasir** (`checkout.php`).
2. Klik tiket hewan yang ingin di-checkout dari daftar antrean sebelah kiri.
3. **Pembaruan Status Salon**:
   - Jika transaksi menyertakan paket grooming, staf dapat mengubah status salon (`Belum Diproses` $\rightarrow$ `Dalam Proses` $\rightarrow$ `Selesai Grooming`) lalu klik **Update**.
4. **Pelunasan Kasir**:
   - Periksa rincian biaya menginap, biaya salon, dan total tagihan akhir.
   - Masukkan **Jumlah Pembayaran Tunai** (tersedia tombol pintas uang pas, 50k, 100k, 200k, 500k).
   - Sistem akan langsung menghitung nominal **Kembalian Pelanggan** secara otomatis.
5. Klik **Selesaikan Check-Out & Cetak Nota**:
   - Transaksi berpindah status menjadi `Selesai`.
   - Kandang otomatis dikosongkan kembali (`Kosong`) agar siap dihuni pasien baru.
   - Sistem langsung mengarahkan Anda ke halaman cetak nota/invoice.

---

### Fitur 10: Cetak Nota / Invoice Resmi
1. Halaman `invoice.php` menampilkan tanda bukti pembayaran dengan tata letak profesional:
   - Kop resmi PawHotel & Salon beserta alamat dan kontak.
   - Nomor Invoice otomatis (`#INV-0000X`).
   - Rincian lengkap pemilik dan identitas hewan.
   - Rincian tagihan per pos (biaya sewa kamar per hari + biaya salon).
   - Nominal bayar dan kembalian.
2. Klik tombol **Cetak Nota**:
   - Format cetak (*print stylesheet*) otomatis menyembunyikan tombol navigasi dan mencetak tanda terima rapi pada printer struk atau kertas A4/PDF.

---

### Fitur 11: Laporan Pendapatan & Ekspor CSV
1. Akses menu **Laporan & Keuangan** (`laporan.php`).
2. **Filter Fleksibel**:
   - Atur rentang tanggal (Mulai Tanggal s/d Sampai Tanggal).
   - Saring status transaksi (*Semua, Selesai, atau Sedang Menginap*).
   - Klik **Filter**.
3. **Ringkasan Finansial**:
   - Menghitung **Total Omset Selesai**, **Pemasukan Kamar Inap**, dan **Pemasukan Salon Grooming** secara otomatis.
4. **Ekspor Data ke Excel/CSV**:
   - Klik tombol **Ekspor CSV** untuk mengunduh berkas laporan dalam format `.csv` yang dapat langsung dibuka di Microsoft Excel atau Google Sheets.
5. **Cetak Laporan**:
   - Klik tombol **Cetak Laporan** untuk mencetak rekapitulasi transaksi ke media cetak atau PDF.

---

## 5. Penerapan Konsep OOP

Sistem ini dibangun dengan mematuhi prinsip-prinsip utama Pemrograman Berorientasi Objek (*Object-Oriented Programming*):

### 1. Encapsulation (Enkapsulasi)
Seluruh properti dalam kelas model bersifat `private` dan hanya dapat diakses atau diubah melalui metode *getter* dan *setter*.
- Contoh berkas: `models/User.php`, `models/Pemilik.php`, `models/Layanan.php`, `models/Kandang.php`.

### 2. Abstraction (Abstraksi)
Diterapkan pada kelas abstrak `HewanPeliharaan` di berkas `models/Hewan.php`. Kelas ini mendefinisikan kontrak fungsi abstrak:
```php
abstract public function hitungBiaya(int $hargaDasar, int $lamaHari): int;
```
Fungsi ini mewajibkan seluruh kelas turunan untuk mengimplementasikan algoritma perhitungan biayanya sendiri.

### 3. Inheritance (Pewarisan)
Kelas turunan mewarisi atribut dan perilaku dari kelas induk `HewanPeliharaan`:
```php
class Kucing extends HewanPeliharaan { ... }
class Anjing extends HewanPeliharaan { ... }
class Kelinci extends HewanPeliharaan { ... }
```

### 4. Polymorphism (Polimorfisme)
Masing-masing kelas hewan memiliki cara perhitungan tarif penginapan yang berbeda meskipun menggunakan nama metode yang sama (`hitungBiaya`):
- **Kucing**: `(hargaDasar * lamaHari)`
- **Anjing**: `((hargaDasar + (berat > 10 ? 25000 : 0)) * lamaHari)`
- **Kelinci**: `(max(0, hargaDasar - 5000) * lamaHari)`

---

## 6. Struktur Berkas Proyek

```text
PawHotel/
├── config/
│   ├── ui.php              # Helper tampilan: ikon SVG, warna badge
│   ├── database.php        # Konfigurasi PDO database (SQLite & MySQL)
│   └── functions.php       # Fungsi pembantu, session auth, dan format rupiah
├── models/
│   ├── User.php            # Model OOP User / Pegawai (Encapsulation)
│   ├── Pemilik.php         # Model OOP Pemilik Hewan (Encapsulation)
│   ├── Hewan.php           # Model OOP Hewan, Kucing, Anjing, Kelinci (Inheritance & Polymorphism)
│   ├── Layanan.php         # Model OOP Paket Layanan Salon
│   ├── Kandang.php         # Model OOP Kamar Kandang
│   └── Transaksi.php       # Model OOP Transaksi Check-In & Check-Out
├── database/
│   └── schema.sql          # Skema database MySQL/MariaDB & data awal
├── views/web/              # Tampilan (View) halaman web, dipisah dari logika controller
│   ├── layout/
│   │   ├── head.php        # <head>, navbar dropdown, dan judul halaman
│   │   ├── flash.php       # Notifikasi flash message & pengalihan WhatsApp
│   │   └── foot.php        # Footer dan pemanggilan JavaScript
│   ├── dashboard.php       # Dashboard admin (lima modul utama, peta kandang)
│   ├── dashboard_pegawai.php
│   └── login.php, hewan.php, pemilik.php, layanan.php, kandang.php, users.php,
│       checkin.php, checkout.php, absen.php, laporan.php, invoice.php
├── assets/
│   ├── css/style.css       # Gaya tampilan aplikasi (tema cerah colorful)
│   ├── css/landing.css     # Gaya khusus landing page
│   ├── img/                # Foto hewan (lihat CREDITS.md)
│   └── js/                 # app.js (umum), landing.js (estimasi biaya, FAQ), checkin.js (kalkulator tarif), checkout.js (kembalian kasir)
├── landing.php             # Landing page publik (tanpa login), view: views/web/landing.php
├── index.php               # Controller dashboard (data ringkasan)
├── login.php               # Halaman login dengan tombol 1-klik akun demo
├── logout.php              # Penghancuran sesi login
├── users.php               # Kelola pegawai & administrator (CRUD)
├── pemilik.php             # Kelola data pelanggan/pemilik hewan (CRUD)
├── hewan.php               # Kelola data pasien hewan peliharaan (CRUD)
├── layanan.php             # Kelola paket grooming & tarif salon (CRUD)
├── kandang.php             # Kelola kamar kandang & status okupansi (CRUD)
├── checkin.php             # Formulir check-in & kalkulator live OOP
├── checkout.php            # Kasir pelunasan, progres salon, & hitung kembalian
├── invoice.php             # Nota pembayaran / invoice cetak resmi
├── laporan.php             # Laporan omset, audit transaksi, & ekspor CSV
├── pawhotel.db             # File database SQLite otomatis siap pakai
├── run-server.bat          # Skrip 1-klik jalankan server di Windows
├── run-server.sh           # Skrip jalankan server di Linux / macOS
└── INSTRUCTIONS.md         # Dokumentasi panduan lengkap ini
```

---

## 7. Petunjuk Deployment ke Web Hosting Production

Jika Anda ingin mempublikasikan aplikasi ini ke web hosting daring (cPanel, DirectAdmin, atau VPS):

1. **Unggah Berkas**:
   - Kompres seluruh isi folder proyek menjadi berkas `.zip`.
   - Buka cPanel **File Manager**, unggah ke folder `public_html` (atau subdomain).
   - Ekstrak berkas `.zip`.
2. **Setup Database MySQL di cPanel**:
   - Buka menu **MySQL Databases** di cPanel.
   - Buat database baru (misal: `u1234567_pawhotel`).
   - Buat pengguna database baru dan kaitkan dengan hak akses penuh (*All Privileges*).
   - Buka **phpMyAdmin**, pilih database tersebut, lalu klik tab **Import** dan pilih berkas `database/schema.sql`.
3. **Perbarui Pengaturan Database**:
   - Buka dan sunting berkas `config/database.php`:
     ```php
     define('DB_DRIVER', 'mysql');
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'u1234567_pawhotel');
     define('DB_USER', 'u1234567_petuser');
     define('DB_PASS', 'password_database_anda');
     ```
4. **Selesai**: Kunjungi domain Anda di peramban. Sistem siap digunakan secara online!
