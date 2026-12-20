<?php
// kandang.php - CRUD Status Kandang (Cages)
require_once __DIR__ . '/config/functions.php';
require_once __DIR__ . '/models/Kandang.php';
requireLogin();

$pageTitle = 'Status Kandang';
$pageHeader = 'Manajemen & Status Kandang';
$pageSubHeader = 'Pantau kandang yang kosong dan terisi';
$bisaKelola = isAdmin();

$db = getDBConnection();

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Tambah, ubah, dan hapus hanya untuk admin
    if (!$bisaKelola) {
        setFlash('danger', 'Akses ditolak: hanya admin yang dapat mengubah data kandang.');
        header('Location: kandang.php');
        exit;
    }

    if ($action === 'create' || $action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $nomor = trim($_POST['nomor'] ?? '');
        $jenis_hewan = trim($_POST['jenis_hewan'] ?? '');
        $status = trim($_POST['status'] ?? 'Kosong');

        if (empty($nomor) || !in_array($jenis_hewan, ['Kucing', 'Anjing', 'Kelinci'], true) || !in_array($status, ['Kosong', 'Terisi'], true)) {
            setFlash('danger', 'Semua data kandang wajib diisi!');
        } else {
            try {
                if ($action === 'create') {
                    $stmt = $db->prepare("INSERT INTO cages (nomor, jenis_hewan, status) VALUES (?, ?, ?)");
                    $model = new Kandang($nomor, $jenis_hewan, $status);
                    $stmt->execute([$model->getNomor(), $model->getJenisHewan(), $model->getStatus()]);
                    setFlash('success', 'Kandang ' . htmlspecialchars($nomor) . ' berhasil ditambahkan.');
                } else {
                    // Cek apakah kandang sedang dipakai menginap jika status diubah jadi 'Kosong'
                    if ($status === 'Kosong') {
                        $activeTrans = (int)$db->query("SELECT COUNT(*) FROM transactions WHERE cage_id = $id AND status IN ('Menginap', 'Siap Diambil')")->fetchColumn();
                        if ($activeTrans > 0) {
                            setFlash('warning', 'Kandang tidak dapat diset "Kosong" karena sedang ditempati transaksi menginap aktif. Lakukan check-out terlebih dahulu.');
                            header('Location: kandang.php');
                            exit;
                        }
                    }
                    $stmt = $db->prepare("UPDATE cages SET nomor = ?, jenis_hewan = ?, status = ? WHERE id = ?");
                    $model = new Kandang($nomor, $jenis_hewan, $status, $id);
                    $stmt->execute([$model->getNomor(), $model->getJenisHewan(), $model->getStatus(), $model->getId()]);
                    setFlash('success', 'Data kandang berhasil diperbarui.');
                }
            } catch (PDOException $e) {
                if (strpos($e->getMessage(), 'UNIQUE') !== false || $e->getCode() == 23000) {
                    setFlash('danger', 'Nomor kandang "' . htmlspecialchars($nomor) . '" sudah digunakan.');
                } else {
                    setFlash('danger', 'Gagal memproses kandang: ' . $e->getMessage());
                }
            }
        }
        header('Location: kandang.php');
        exit;
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        try {
            $transCount = (int)$db->query("SELECT COUNT(*) FROM transactions WHERE cage_id = $id")->fetchColumn();
            if ($transCount > 0) {
                setFlash('danger', 'Kandang ini sudah pernah memiliki riwayat transaksi, tidak dapat dihapus untuk menjaga integritas data.');
            } else {
                $stmt = $db->prepare("DELETE FROM cages WHERE id = ?");
                $stmt->execute([$id]);
                setFlash('success', 'Kandang berhasil dihapus.');
            }
        } catch (PDOException $e) {
            setFlash('danger', 'Gagal menghapus kandang: ' . $e->getMessage());
        }
        header('Location: kandang.php');
        exit;
    }
}

// Ringkasan jumlah per status (tidak terpengaruh filter)
$ringkasan = ['Kosong' => 0, 'Terisi' => 0];
foreach ($db->query("SELECT status, COUNT(*) AS jumlah FROM cages GROUP BY status")->fetchAll() as $r) {
    $ringkasan[$r['status']] = (int)$r['jumlah'];
}

// Filter Status & Search
$filterStatus = trim($_GET['status'] ?? '');
$filterJenis = trim($_GET['jenis'] ?? '');

$sql = "
    SELECT c.*, 
           t.id as trans_id, 
           t.pet_id as pet_id,
           COALESCE(t.pet_nama, p.nama) as pet_nama,
           COALESCE(t.pet_ras, p.ras) as pet_ras,
           COALESCE(t.owner_nama, o.nama) as owner_nama,
           t.tanggal_masuk,
           t.tanggal_keluar
    FROM cages c
    LEFT JOIN transactions t ON t.cage_id = c.id AND t.status IN ('Menginap', 'Siap Diambil')
    LEFT JOIN pets p ON p.id = t.pet_id
    LEFT JOIN owners o ON o.id = p.owner_id
    WHERE 1=1
";
$params = [];

if (!empty($filterStatus)) {
    $sql .= " AND c.status = ?";
    $params[] = $filterStatus;
}
if (!empty($filterJenis)) {
    $sql .= " AND c.jenis_hewan = ?";
    $params[] = $filterJenis;
}

$sql .= " ORDER BY c.nomor ASC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$cages = $stmt->fetchAll();

require __DIR__ . '/views/web/kandang.php';
