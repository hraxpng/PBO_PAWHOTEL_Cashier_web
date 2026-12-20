-- Nota gabungan + metode pembayaran. Jalankan sekali pada database MySQL lama (aplikasi juga menjalankannya otomatis).
-- Tidak menghapus data. Transaksi lama tetap bisa dicetak seperti biasa.
USE pawhotel_db;
CREATE TABLE IF NOT EXISTS invoices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pelanggan_nama VARCHAR(150) NOT NULL,
    pelanggan_telepon VARCHAR(50) NULL,
    pelanggan_alamat TEXT NULL,
    metode_bayar ENUM('Tunai', 'Transfer', 'QRIS') NOT NULL DEFAULT 'Tunai',
    total_tagihan INT NOT NULL,
    jumlah_bayar INT NOT NULL,
    kembalian INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
ALTER TABLE transactions ADD COLUMN invoice_id INT NULL;
ALTER TABLE transactions ADD CONSTRAINT fk_trans_invoice FOREIGN KEY (invoice_id) REFERENCES invoices (id) ON DELETE SET NULL ON UPDATE CASCADE;
