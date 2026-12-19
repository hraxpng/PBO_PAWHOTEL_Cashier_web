# Revisi cadangan UAS PBO — 16 Desember 2026

Basis: versi redesign awal PawHotel. CSS, JS, foto, layout, lima modul, dan rumus OOP dipertahankan. Versi ini bukan implementasi 13 revisi desain/fitur Claude.

- Check-Out menyelesaikan pembayaran dan mengosongkan kandang tanpa menghapus data pemilik/hewan.
- Riwayat, nota dan laporan tetap memakai snapshot transaksi; filter tanggal CSV dan laporan konsisten (periode menginap beririsan dengan periode filter, bukan tanggal pembayaran).
- Check-In menolak transaksi aktif Menginap/Siap Diambil, termasuk pemesanan kandang ganda. SQLite mendukung status Siap Diambil.
- Tarif dasar dapat diatur melalui Paket Layanan dengan kategori Penitipan (satu paket tarif dasar). Default Rp30.000/hari tetap dipakai jika paket belum ada. Untuk MySQL lama jalankan database/migrations/01_tarif_penitipan.sql atau buat paket Penitipan lewat menu Paket Layanan. Jangan impor ulang skema seed ke database yang berisi data tanpa backup.
- Validasi tanggal, berat/umur, nominal dan role diperkuat. Password akun web lama dimigrasikan menjadi hash ketika berhasil login, akun baru menggunakan hash. Akun demo lama tetap memakai password yang sama. Versi Python lama bukan target revisi; autentikasi Python lama mungkin tidak mendukung hash web jika memakai SQLite yang sama.
- Class User, Pemilik, Layanan, Kandang dan Transaksi juga dipakai di controller; class Hewan dan rumus polymorphism tetap.

## Pengujian
41 file PHP lolos lint, 4 file JS lolos pemeriksaan sintaks, 4 kasus tarif OOP lulus, validasi tanggal/nominal lulus. Pengujian SQL dengan salinan SQLite: status aktif, pembayaran, master data, status kandang, dan query laporan. Driver PDO MySQL/SQLite tidak tersedia di lingkungan pengujian; pengujian end-to-end PHP melalui browser dan MySQL belum dilakukan. Uji kembali seluruh modul di XAMPP sebelum pengumpulan.

## Instalasi
Konfigurasi default MySQL tetap. Gunakan database/schema.sql untuk instalasi baru; jika database sudah ada, backup terlebih dahulu lalu gunakan migrasi yang relevan. Jangan menimpa database produksi dengan pawhotel.db bawaan. Jalankan website seperti sebelumnya.

## Revisi tampilan 18 Desember 2026
- Dashboard admin: Tips Harian dihapus; Menu Utama diganti kartu menu berwarna (kartu besar untuk Check-In/Check-Out). Dashboard pegawai ditata ulang: ringkasan, kartu menu, daftar hewan menginap dan check-out terakhir.
- Kandang: kartu berwarna per status (Kosong hijau, Terisi merah) dengan kartu ringkasan yang bisa diklik sebagai filter. Setelah check-out, kandang otomatis kembali **Kosong** (sesuai rubrik). Pegawai hanya melihat; tambah/ubah/hapus khusus admin.
- Absensi pegawai: jam digital, tombol besar Absen Masuk/Pulang, status hari ini, jam masuk/pulang, durasi, riwayat pribadi. Admin tidak absen, hanya memantau.
- Absensi admin: jumlah hadir/izin/sakit/belum absen, kalender kehadiran (klik tanggal), riwayat seluruh pegawai dengan filter nama dan periode, rekap bulanan.
- Landing page: tombol "Masuk Petugas" menjadi "Login".
- Pengujian: 75 pemeriksaan otomatis di MySQL lulus; alur check-out gabungan juga diuji di SQLite (salinan pawhotel.db, data lama utuh).

## Revisi Check-Out & Kasir
- Pencarian berdasarkan nama pelanggan, nama hewan, atau nomor transaksi (boleh `12` atau `#0012`).
- Antrean dipisah: **Siap diambil** dan **Masih dirawat**.
- Beberapa hewan milik satu pelanggan bisa digabung dalam satu tagihan dan satu nota (`NOTA-00001`). Tabel baru `invoices` dan kolom `transactions.invoice_id`.
- Metode pembayaran Tunai / Transfer / QRIS (pencatatan manual; non-tunai dicatat sebesar tagihan, tanpa kembalian).
- Tombol nominal cepat dan kembalian otomatis tetap ada.
- Migrasi: otomatis saat aplikasi dibuka (MySQL dan SQLite). Untuk MySQL manual: `database/migrations/02_nota_gabungan.sql`.
- Folder `classes/` diganti nama menjadi `models/` agar sesuai rubrik (isi tidak berubah, ditambah `Nota.php`).
