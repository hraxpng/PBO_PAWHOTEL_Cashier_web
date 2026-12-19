<?php
/**
 * Database Configuration
 * Mendukung SQLite (default, siap pakai tanpa konfigurasi tambahan)
 * dan MySQL / MariaDB (untuk XAMPP / cPanel / Production).
 */

// Pilihan driver: 'sqlite' atau 'mysql'
define('DB_DRIVER', 'mysql');

// Konfigurasi MySQL (hanya dipakai jika DB_DRIVER = 'mysql')
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'pawhotel_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Lokasi file database SQLite
define('SQLITE_FILE', __DIR__ . '/../pawhotel.db');

/**
 * Mendapatkan koneksi PDO ke database
 * @return PDO
 */
function getDBConnection() {
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    try {
        if (DB_DRIVER === 'sqlite') {
            $dbPath = SQLITE_FILE;
            $needsInit = !file_exists($dbPath) || filesize($dbPath) === 0;

            $pdo = new PDO("sqlite:" . $dbPath);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $pdo->exec("PRAGMA foreign_keys = ON;");

            if ($needsInit) {
                initializeSqliteDatabase($pdo);
            }
            ensureAttendanceTable($pdo);
            ensureTransactionHistorySchemaSqlite($pdo);
            ensureInvoiceSchemaSqlite($pdo);
        } else {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            ensureAttendanceTableMysql($pdo);
            ensureTransactionHistorySchemaMysql($pdo);
            ensureInvoiceSchemaMysql($pdo);
        }
        return $pdo;
    } catch (PDOException $e) {
        die("<div style='font-family:sans-serif;padding:20px;margin:20px;border-left:4px solid #ef4444;background:#fee2e2;color:#991b1b;'>
            <h3>Koneksi Database Gagal!</h3>
            <p>" . htmlspecialchars($e->getMessage()) . "</p>
            <p><strong>Tips:</strong> Jika menggunakan SQLite, pastikan ekstensi PDO SQLite aktif. Jika menggunakan MySQL, pastikan MySQL di XAMPP sudah berjalan dan database <code>" . DB_NAME . "</code> sudah di-import.</p>
        </div>");
    }
}

/**
 * Inisialisasi skema dan data awal SQLite secara otomatis
 * @param PDO $pdo
 */
function initializeSqliteDatabase(PDO $pdo) {
    $schema = "
    CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nama TEXT NOT NULL,
        username TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL,
        role TEXT NOT NULL DEFAULT 'Pegawai'
    );
    CREATE TABLE IF NOT EXISTS owners (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nama TEXT NOT NULL,
        telepon TEXT NOT NULL,
        alamat TEXT NOT NULL DEFAULT ''
    );
    CREATE TABLE IF NOT EXISTS pets (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        owner_id INTEGER NOT NULL,
        nama TEXT NOT NULL,
        jenis TEXT NOT NULL CHECK (jenis IN ('Kucing', 'Anjing', 'Kelinci')),
        ras TEXT NOT NULL,
        umur INTEGER NOT NULL CHECK (umur >= 0),
        berat_kg REAL NOT NULL CHECK (berat_kg > 0),
        FOREIGN KEY (owner_id) REFERENCES owners(id) ON DELETE RESTRICT
    );
    CREATE TABLE IF NOT EXISTS services (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nama TEXT NOT NULL,
        kategori TEXT NOT NULL,
        harga INTEGER NOT NULL CHECK (harga >= 0),
        deskripsi TEXT NOT NULL DEFAULT ''
    );
    CREATE TABLE IF NOT EXISTS cages (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nomor TEXT NOT NULL UNIQUE,
        jenis_hewan TEXT NOT NULL,
        status TEXT NOT NULL DEFAULT 'Kosong' CHECK (status IN ('Kosong', 'Terisi'))
    );
    CREATE TABLE IF NOT EXISTS transactions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        pet_id INTEGER NOT NULL,
        cage_id INTEGER NOT NULL,
        service_id INTEGER,
        tanggal_masuk TEXT NOT NULL,
        tanggal_keluar TEXT NOT NULL,
        lama_hari INTEGER NOT NULL CHECK (lama_hari > 0),
        biaya_menginap INTEGER NOT NULL,
        biaya_layanan INTEGER NOT NULL DEFAULT 0,
        total_biaya INTEGER NOT NULL,
        status TEXT NOT NULL DEFAULT 'Menginap' CHECK (status IN ('Menginap', 'Siap Diambil', 'Selesai')),
        status_layanan TEXT NOT NULL DEFAULT 'Belum Diproses',
        jumlah_bayar INTEGER,
        kembalian INTEGER,
        FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT,
        FOREIGN KEY (cage_id) REFERENCES cages(id) ON DELETE RESTRICT,
        FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL
    );
    ";
    $pdo->exec($schema);

    // Cek apakah data user sudah ada
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    if ((int)$stmt->fetchColumn() === 0) {
        $pdo->exec("
            INSERT INTO users (nama, username, password, role) VALUES
            ('Administrator', 'admin', 'admin123', 'Admin'),
            ('Pegawai Kasir', 'pegawai', 'pegawai123', 'Pegawai');

            INSERT INTO owners (nama, telepon, alamat) VALUES
            ('Ayu Lestari', '081234567890', 'Jl. Melati No. 10'),
            ('Budi Santoso', '082233445566', 'Jl. Kenanga No. 5');

            INSERT INTO pets (owner_id, nama, jenis, ras, umur, berat_kg) VALUES
            (1, 'Milo', 'Kucing', 'Domestik', 2, 4.2),
            (2, 'Bruno', 'Anjing', 'Golden Retriever', 3, 18.0),
            (1, 'Mochi', 'Kelinci', 'Mini Rex', 1, 1.5);

            INSERT INTO services (nama, kategori, harga, deskripsi) VALUES
            ('Mandi & Sisir', 'Grooming', 50000, 'Mandi, pengeringan, dan sisir bulu halus.'),
            ('Potong Kuku', 'Perawatan', 20000, 'Perawatan dan pemotongan kuku berkala.'),
            ('Paket Lengkap', 'Grooming', 85000, 'Mandi harum, sisir, dan potong kuku rapi.'),
            ('Tarif Dasar Penitipan', 'Penitipan', 30000, 'Tarif dasar per hari.');

            INSERT INTO cages (nomor, jenis_hewan, status) VALUES
            ('K-01', 'Kucing', 'Kosong'),
            ('K-02', 'Kucing', 'Kosong'),
            ('A-01', 'Anjing', 'Kosong'),
            ('A-02', 'Anjing', 'Kosong'),
            ('L-01', 'Kelinci', 'Kosong'),
            ('L-02', 'Kelinci', 'Kosong');
        ");
    }
}

/**
 * Pastikan tabel absensi tersedia pada database SQLite yang sudah ada
 * @param PDO $pdo
 */
function ensureAttendanceTable(PDO $pdo) {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS absensi (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            tanggal TEXT NOT NULL,
            jam_masuk TEXT,
            jam_pulang TEXT,
            status TEXT NOT NULL DEFAULT 'Hadir' CHECK (status IN ('Hadir', 'Izin', 'Sakit')),
            catatan TEXT DEFAULT '',
            created_at TEXT DEFAULT CURRENT_TIMESTAMP,
            UNIQUE(user_id, tanggal),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        );
    ");
}

/**
 * Pastikan tabel absensi tersedia pada database MySQL
 * @param PDO $pdo
 */
function ensureAttendanceTableMysql(PDO $pdo) {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `absensi` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT NOT NULL,
            `tanggal` DATE NOT NULL,
            `jam_masuk` TIME NULL,
            `jam_pulang` TIME NULL,
            `status` ENUM('Hadir', 'Izin', 'Sakit') NOT NULL DEFAULT 'Hadir',
            `catatan` TEXT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY `uniq_user_tanggal` (`user_id`, `tanggal`),
            CONSTRAINT `fk_absensi_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB;
    ");
}

/**
 * Pastikan kolom snapshot history checkout & status 'Siap Diambil' tersedia pada MySQL
 * serta pet_id nullable dengan ON DELETE SET NULL agar hewan & pemilik dapat dihapus pasca checkout.
 */
function ensureTransactionHistorySchemaMysql(PDO $pdo) {
    static $done = false;
    if ($done) return;
    $done = true;

    $cols = $pdo->query("SHOW COLUMNS FROM `transactions`")->fetchAll(PDO::FETCH_COLUMN);
    $addCols = [
        'pet_nama' => "ADD COLUMN `pet_nama` VARCHAR(150) NULL AFTER `service_id`",
        'pet_jenis' => "ADD COLUMN `pet_jenis` VARCHAR(50) NULL AFTER `pet_nama`",
        'pet_ras' => "ADD COLUMN `pet_ras` VARCHAR(100) NULL AFTER `pet_jenis`",
        'pet_berat' => "ADD COLUMN `pet_berat` DECIMAL(6,2) NULL AFTER `pet_ras`",
        'owner_nama' => "ADD COLUMN `owner_nama` VARCHAR(150) NULL AFTER `pet_berat`",
        'owner_telepon' => "ADD COLUMN `owner_telepon` VARCHAR(50) NULL AFTER `owner_nama`",
        'owner_alamat' => "ADD COLUMN `owner_alamat` TEXT NULL AFTER `owner_telepon`"
    ];
    foreach ($addCols as $col => $alterSql) {
        if (!in_array($col, $cols, true)) {
            $pdo->exec("ALTER TABLE `transactions` $alterSql");
        }
    }

    $statusType = $pdo->query("SHOW COLUMNS FROM `transactions` LIKE 'status'")->fetch();
    if ($statusType && strpos($statusType['Type'], 'Siap Diambil') === false) {
        $pdo->exec("ALTER TABLE `transactions` MODIFY COLUMN `status` ENUM('Menginap', 'Siap Diambil', 'Selesai') NOT NULL DEFAULT 'Menginap'");
    }

    $petCol = $pdo->query("SHOW COLUMNS FROM `transactions` LIKE 'pet_id'")->fetch();
    if ($petCol && strtoupper($petCol['Null']) === 'NO') {
        try {
            $pdo->exec("ALTER TABLE `transactions` DROP FOREIGN KEY `fk_trans_pets`");
        } catch (Exception $e) {}
        $pdo->exec("ALTER TABLE `transactions` MODIFY COLUMN `pet_id` INT NULL");
        try {
            $pdo->exec("ALTER TABLE `transactions` ADD CONSTRAINT `fk_trans_pets` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE SET NULL ON UPDATE CASCADE");
        } catch (Exception $e) {}
    }
}

/**
 * Pastikan kolom snapshot history checkout tersedia pada SQLite
 */
function ensureTransactionHistorySchemaSqlite(PDO $pdo) {
    static $done = false;
    if ($done) return;
    $done = true;

    $schema = $pdo->query("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = 'transactions'")->fetchColumn();
    if (strpos($schema, 'Siap Diambil') === false) {
        $newSchema = str_replace("'Menginap', 'Selesai'", "'Menginap', 'Siap Diambil', 'Selesai'", $schema);
        if ($newSchema === $schema) throw new RuntimeException('Skema status SQLite tidak dikenali. Cadangkan database dan lakukan migrasi manual.');
        $newSchema = preg_replace('/^CREATE TABLE\s+["`\[]?transactions["`\]]?/i', 'CREATE TABLE transactions_migrasi', $newSchema);
        $names = $pdo->query('PRAGMA table_info(transactions)')->fetchAll(PDO::FETCH_COLUMN, 1);
        $columns = implode(', ', array_map(fn($name) => '"' . str_replace('"', '""', $name) . '"', $names));
        $extras = $pdo->query("SELECT sql FROM sqlite_master WHERE tbl_name = 'transactions' AND type IN ('index','trigger') AND sql IS NOT NULL")->fetchAll(PDO::FETCH_COLUMN);
        $pdo->beginTransaction();
        try {
            $pdo->exec($newSchema);
            $pdo->exec("INSERT INTO transactions_migrasi ($columns) SELECT $columns FROM transactions");
            $pdo->exec('DROP TABLE transactions');
            $pdo->exec('ALTER TABLE transactions_migrasi RENAME TO transactions');
            foreach ($extras as $sql) $pdo->exec($sql);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
    $cols = $pdo->query("PRAGMA table_info(transactions)")->fetchAll(PDO::FETCH_COLUMN, 1);
    foreach (['pet_nama', 'pet_jenis', 'pet_ras', 'pet_berat', 'owner_nama', 'owner_telepon', 'owner_alamat'] as $col) {
        if (!in_array($col, $cols, true)) {
            $type = ($col === 'pet_berat') ? 'REAL' : 'TEXT';
            $pdo->exec("ALTER TABLE transactions ADD COLUMN $col $type");
        }
    }
}

/**
 * Tabel nota (invoices): satu nota bisa memuat beberapa transaksi milik satu pelanggan.
 * Data lama tidak diubah; transaksi lama tetap bisa dicetak lewat invoice.php?id=
 */
function ensureInvoiceSchemaMysql(PDO $pdo) {
    $pdo->exec("CREATE TABLE IF NOT EXISTS `invoices` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `pelanggan_nama` VARCHAR(150) NOT NULL,
        `pelanggan_telepon` VARCHAR(50) NULL,
        `pelanggan_alamat` TEXT NULL,
        `metode_bayar` ENUM('Tunai', 'Transfer', 'QRIS') NOT NULL DEFAULT 'Tunai',
        `total_tagihan` INT NOT NULL,
        `jumlah_bayar` INT NOT NULL,
        `kembalian` INT NOT NULL DEFAULT 0,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    $cols = $pdo->query("SHOW COLUMNS FROM `transactions`")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('invoice_id', $cols, true)) {
        $pdo->exec("ALTER TABLE `transactions` ADD COLUMN `invoice_id` INT NULL");
        $pdo->exec("ALTER TABLE `transactions` ADD CONSTRAINT `fk_trans_invoice` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE SET NULL ON UPDATE CASCADE");
    }
}

function ensureInvoiceSchemaSqlite(PDO $pdo) {
    $pdo->exec("CREATE TABLE IF NOT EXISTS invoices (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        pelanggan_nama TEXT NOT NULL,
        pelanggan_telepon TEXT,
        pelanggan_alamat TEXT,
        metode_bayar TEXT NOT NULL DEFAULT 'Tunai' CHECK (metode_bayar IN ('Tunai', 'Transfer', 'QRIS')),
        total_tagihan INTEGER NOT NULL,
        jumlah_bayar INTEGER NOT NULL,
        kembalian INTEGER NOT NULL DEFAULT 0,
        created_at TEXT DEFAULT CURRENT_TIMESTAMP
    )");
    $cols = array_column($pdo->query("PRAGMA table_info(transactions)")->fetchAll(), 'name');
    if (!in_array('invoice_id', $cols, true)) {
        $pdo->exec("ALTER TABLE transactions ADD COLUMN invoice_id INTEGER REFERENCES invoices(id) ON DELETE SET NULL");
    }
}
