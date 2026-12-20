-- Jalankan sekali pada database MySQL yang sudah digunakan. Tidak menghapus data.
USE pawhotel_db;
INSERT INTO services (nama, kategori, harga, deskripsi)
SELECT 'Tarif Dasar Penitipan', 'Penitipan', 30000, 'Tarif dasar per hari sebelum penyesuaian jenis hewan.'
WHERE NOT EXISTS (SELECT 1 FROM services WHERE LOWER(TRIM(kategori)) = 'penitipan');
