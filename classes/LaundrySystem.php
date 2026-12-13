<?php
class LaundrySystem {
    private PDO $db;

    // Constructor menerima koneksi database.
    public function __construct(PDO $connection) {
        $this->db = $connection;
    }

    public function getStats(): array {
        return [
            'pelanggan' => (int)$this->db->query("SELECT COUNT(*) FROM pelanggan")->fetchColumn(),
            'transaksi' => (int)$this->db->query("SELECT COUNT(*) FROM transaksi")->fetchColumn(),
            'pendapatan' => (float)$this->db->query("SELECT COALESCE(SUM(total),0) FROM transaksi")->fetchColumn()
        ];
    }

    public function getCustomers(): array {
        return $this->db->query("SELECT * FROM pelanggan ORDER BY id DESC")->fetchAll();
    }

    public function addCustomer(string $nama, string $noHp, string $alamat): bool {
        if (trim($nama) === '' || trim($noHp) === '') {
            throw new InvalidArgumentException("Nama dan nomor HP wajib diisi.");
        }
        $stmt = $this->db->prepare(
            "INSERT INTO pelanggan (nama, no_hp, alamat) VALUES (?, ?, ?)"
        );
        return $stmt->execute([trim($nama), trim($noHp), trim($alamat)]);
    }

    public function updateCustomer(int $id, string $nama, string $noHp, string $alamat): bool {
        if ($id <= 0 || trim($nama) === '' || trim($noHp) === '') {
            throw new InvalidArgumentException("Data pelanggan tidak lengkap.");
        }
        $stmt = $this->db->prepare("UPDATE pelanggan SET nama=?, no_hp=?, alamat=? WHERE id=?");
        return $stmt->execute([trim($nama), trim($noHp), trim($alamat), $id]);
    }

    public function deleteCustomer(int $id): bool {
        // Jangan hapus pelanggan yang sudah memiliki transaksi.
        $check = $this->db->prepare("SELECT COUNT(*) FROM transaksi WHERE pelanggan_id = ?");
        $check->execute([$id]);
        if ((int)$check->fetchColumn() > 0) {
            throw new RuntimeException("Pelanggan sudah memiliki transaksi dan tidak dapat dihapus.");
        }
        $stmt = $this->db->prepare("DELETE FROM pelanggan WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getServices(): array {
        return $this->db->query("SELECT * FROM layanan ORDER BY id")->fetchAll();
    }

public function addTransaction(int $pelangganId, int $layananId, float $berat): string {

    // 1. Validasi input
    if ($pelangganId <= 0 || $layananId <= 0) {
        throw new InvalidArgumentException("Pilih pelanggan dan layanan.");
    }

    if ($berat <= 0 || $berat > 1000) {
        throw new InvalidArgumentException("Berat harus lebih dari 0 dan maksimal 1000 kg.");
    }

    // 2. Mengambil data pelanggan
    $stmt = $this->db->prepare(
        "SELECT nama, no_hp FROM pelanggan WHERE id = ?"
    );
    $stmt->execute([$pelangganId]);
    $pelanggan = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$pelanggan) {
        throw new RuntimeException("Pelanggan tidak ditemukan.");
    }

    // 3. Mengambil data layanan
    $stmt = $this->db->prepare(
        "SELECT nama, harga_per_kg FROM layanan WHERE id = ?"
    );
    $stmt->execute([$layananId]);
    $layanan = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$layanan) {
        throw new RuntimeException("Layanan tidak ditemukan.");
    }

    // 4. Menghitung total pembayaran
    $harga = (float) $layanan['harga_per_kg'];
    $total = $berat * $harga;

    // 5. Membuat kode transaksi
    $kode = "LY-" . date("YmdHis") . "-" . random_int(10, 99);

    // 6. Menyimpan transaksi
    $insert = $this->db->prepare(
        "INSERT INTO transaksi
        (kode_transaksi, tanggal, nama, no_hp, layanan, berat, harga, total, status)
        VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, ?)"
    );

    $insert->execute([
        $kode,
        $pelanggan['nama'],
        $pelanggan['no_hp'],
        $layanan['nama'],
        $berat,
        $harga,
        $total,
        'Menunggu'
    ]);

    // 7. Mengembalikan kode transaksi
    return $kode;
}

public function getTransactions(): array {
    $sql = "SELECT
                t.*,
                t.nama AS nama_pelanggan,
                t.layanan AS nama_layanan,
                t.harga AS harga_per_kg
            FROM transaksi t
            ORDER BY t.id DESC";

    return $this->db->query($sql)->fetchAll();
}

    public function updateStatus(int $id, string $status): bool {
        // Percabangan: hanya status yang diizinkan yang dapat disimpan.
        $allowed = ['Menunggu', 'Diproses', 'Selesai', 'Diambil'];
        if (!in_array($status, $allowed, true)) {
            throw new InvalidArgumentException("Status tidak valid.");
        }
        $stmt = $this->db->prepare("UPDATE transaksi SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function rupiah(float $angka): string {
        return "Rp " . number_format($angka, 0, ',', '.');
    }
}
