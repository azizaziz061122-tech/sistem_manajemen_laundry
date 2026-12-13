<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/LaundrySystem.php';

$db = (new Database())->connect();
$app = new LaundrySystem($db);
$page = $_GET['page'] ?? 'dashboard';
$message = '';
$error = '';

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action === 'add_customer') {
            $app->addCustomer($_POST['nama'] ?? '', $_POST['no_hp'] ?? '', $_POST['alamat'] ?? '');
            header("Location: index.php?page=pelanggan&success=customer");
            exit;
        } elseif ($action === 'update_customer') {
            $app->updateCustomer((int)($_POST['id'] ?? 0), $_POST['nama'] ?? '', $_POST['no_hp'] ?? '', $_POST['alamat'] ?? '');
            header("Location: index.php?page=pelanggan&success=updated");
            exit;
        } elseif ($action === 'delete_customer') {
            $app->deleteCustomer((int)($_POST['id'] ?? 0));
            header("Location: index.php?page=pelanggan&success=deleted");
            exit;
        } elseif ($action === 'add_transaction') {
            $kode = $app->addTransaction(
                (int)($_POST['pelanggan_id'] ?? 0),
                (int)($_POST['layanan_id'] ?? 0),
                (float)($_POST['berat'] ?? 0)
            );
            header("Location: index.php?page=transaksi&success=" . urlencode($kode));
            exit;
        } elseif ($action === 'update_status') {
            $app->updateStatus((int)$_POST['id'], $_POST['status'] ?? '');
            header("Location: index.php?page=transaksi&success=status");
            exit;
        }
    }
} catch (Throwable $ex) {
    $error = $ex->getMessage();
}

$stats = $app->getStats();
$customers = $app->getCustomers();
$services = $app->getServices();
$transactions = $app->getTransactions();

$success = $_GET['success'] ?? '';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Manajemen Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">LaundryKu</a>
        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Dashboard</a>
            <a class="nav-link" href="index.php?page=pelanggan">Pelanggan</a>
            <a class="nav-link" href="index.php?page=transaksi">Transaksi</a>
        </div>
    </div>
</nav>

<main class="container py-4">
    <h2 class="mb-3">Sistem Manajemen Laundry</h2>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success">
            <?php
            if ($success === 'customer') echo "Pelanggan berhasil ditambahkan.";
            elseif ($success === 'updated') echo "Data pelanggan berhasil diperbarui.";
            elseif ($success === 'deleted') echo "Pelanggan berhasil dihapus.";
            elseif ($success === 'status') echo "Status transaksi berhasil diperbarui.";
            else echo "Transaksi berhasil dibuat. Kode: " . e($success);
            ?>
        </div>
    <?php endif; ?>

    <?php if ($page === 'dashboard'): ?>
        <div class="row g-3">
            <div class="col-md-4"><div class="card shadow-sm"><div class="card-body">
                <div class="text-muted">Jumlah Pelanggan</div><h3><?= $stats['pelanggan'] ?></h3>
            </div></div></div>
            <div class="col-md-4"><div class="card shadow-sm"><div class="card-body">
                <div class="text-muted">Jumlah Transaksi</div><h3><?= $stats['transaksi'] ?></h3>
            </div></div></div>
            <div class="col-md-4"><div class="card shadow-sm"><div class="card-body">
                <div class="text-muted">Total Pendapatan</div><h3><?= $app->rupiah($stats['pendapatan']) ?></h3>
            </div></div></div>
        </div>
        <div class="card mt-4 shadow-sm"><div class="card-body">
            <h5>Selamat datang!</h5>
            <p class="mb-0">Gunakan menu Pelanggan untuk mengelola pelanggan dan menu Transaksi untuk mencatat cucian.</p>
        </div></div>

    <?php elseif ($page === 'pelanggan'): ?>
        <div class="card shadow-sm mb-4"><div class="card-body">
            <h5>Tambah Pelanggan</h5>
            <form method="post" class="row g-3">
                <input type="hidden" name="action" value="add_customer">
                <div class="col-md-4"><label class="form-label">Nama</label><input name="nama" class="form-control" required></div>
                <div class="col-md-4"><label class="form-label">Nomor HP</label><input name="no_hp" class="form-control" required></div>
                <div class="col-md-4"><label class="form-label">Alamat</label><input name="alamat" class="form-control"></div>
                <div class="col-12"><button class="btn btn-primary">Simpan Pelanggan</button></div>
            </form>
        </div></div>
        <div class="card shadow-sm"><div class="card-body">
            <h5>Data Pelanggan</h5>
            <div class="table-responsive"><table class="table table-striped">
                <thead><tr><th>No</th><th colspan="3">Data pelanggan (ubah lalu klik Edit)</th><th>Aksi</th></tr></thead><tbody>
                <?php $no = 1; foreach ($customers as $c): ?>
                    <tr>
                        <td><?= $no++ ?></td><td colspan="3"><form method="post" class="row g-1">
                            <input type="hidden" name="action" value="update_customer"><input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <div class="col-md-3"><input name="nama" class="form-control form-control-sm" value="<?= e($c['nama']) ?>" required></div>
                            <div class="col-md-3"><input name="no_hp" class="form-control form-control-sm" value="<?= e($c['no_hp']) ?>" required></div>
                            <div class="col-md-4"><input name="alamat" class="form-control form-control-sm" value="<?= e($c['alamat']) ?>"></div>
                            <div class="col-md-2"><button class="btn btn-sm btn-warning">Edit</button></div></form></td>
                        <td><form method="post" onsubmit="return confirm('Hapus pelanggan ini?')">
                            <input type="hidden" name="action" value="delete_customer">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$customers): ?><tr><td colspan="5" class="text-center">Belum ada pelanggan.</td></tr><?php endif; ?>
                </tbody>
            </table></div>
        </div></div>

    <?php elseif ($page === 'transaksi'): ?>
        <div class="card shadow-sm mb-4"><div class="card-body">
            <h5>Tambah Transaksi Laundry</h5>
            <form method="post" class="row g-3">
                <input type="hidden" name="action" value="add_transaction">
                <div class="col-md-4"><label class="form-label">Pelanggan</label>
                    <select name="pelanggan_id" class="form-select" required>
                        <option value="">Pilih pelanggan</option>
                        <?php foreach ($customers as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= e($c['nama']) ?> - <?= e($c['no_hp']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4"><label class="form-label">Layanan</label>
                    <select name="layanan_id" class="form-select" required>
                        <option value="">Pilih layanan</option>
                        <?php foreach ($services as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= e($s['nama_layanan']) ?> (<?= $app->rupiah((float)$s['harga_per_kg']) ?>/kg)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4"><label class="form-label">Berat (kg)</label><input type="number" name="berat" min="0.1" max="1000" step="0.1" class="form-control" required></div>
                <div class="col-12"><button class="btn btn-primary">Simpan Transaksi</button></div>
            </form>
        </div></div>

        <div class="card shadow-sm"><div class="card-body">
            <h5>Riwayat Transaksi</h5>
            <div class="table-responsive"><table class="table table-striped align-middle">
                <thead><tr><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Layanan</th><th>Berat</th><th>Total</th><th>Status</th><th>Ubah Status</th><th>Bukti</th></tr></thead><tbody>
                <?php foreach ($transactions as $t): ?>
                    <tr>
                        <td><?= e($t['kode_transaksi']) ?></td>
                        <td><?= e($t['tanggal']) ?></td>
                        <td><?= e($t['nama_pelanggan']) ?></td>
                        <td><?= e($t['nama_layanan']) ?></td>
                        <td><?= e($t['berat']) ?> kg</td>
                        <td><?= $app->rupiah((float)$t['total']) ?></td>
                        <td><span class="badge text-bg-info"><?= e($t['status']) ?></span></td>
                        <td><form method="post" class="d-flex gap-2">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="id" value="<?= $t['id'] ?>">
                            <select name="status" class="form-select form-select-sm">
                                <?php foreach (['Menunggu','Diproses','Selesai','Diambil'] as $st): ?>
                                    <option value="<?= $st ?>" <?= $t['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn-sm btn-outline-primary">Simpan</button>
                        </form></td><td><a class="btn btn-sm btn-outline-secondary" target="_blank" href="cetak.php?id=<?= (int)$t['id'] ?>">Cetak</a></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$transactions): ?><tr><td colspan="9" class="text-center">Belum ada transaksi.</td></tr><?php endif; ?>
                </tbody>
            </table></div>
        </div></div>
    <?php else: ?>
        <div class="alert alert-warning">Halaman tidak ditemukan. <a href="index.php">Kembali ke dashboard</a>.</div>
    <?php endif; ?>
    <p class="text-muted small mt-4">Aplikasi UAS Pemrograman Web 2 - Sistem Manajemen Laundry</p>
</main>
</body>
</html>
