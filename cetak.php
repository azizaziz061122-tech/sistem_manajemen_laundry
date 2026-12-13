<?php
require_once __DIR__ . '/config/Database.php';
$db = (new Database())->connect();
$id = (int)($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT t.*, p.nama, p.no_hp, p.alamat, l.nama_layanan, l.harga_per_kg FROM transaksi t JOIN pelanggan p ON p.id=t.pelanggan_id JOIN layanan l ON l.id=t.layanan_id WHERE t.id=?");
$stmt->execute([$id]); $t = $stmt->fetch();
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
if (!$t) { die("Transaksi tidak ditemukan."); }
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Bukti Laundry</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="container py-5"><div class="card mx-auto" style="max-width:600px"><div class="card-body"><h3 class="text-center">LAUNDRYKU</h3><p class="text-center">Bukti Transaksi Laundry</p><hr><p><b>Kode:</b> <?= e($t['kode_transaksi']) ?><br><b>Tanggal:</b> <?= e($t['tanggal']) ?></p><p><b>Pelanggan:</b> <?= e($t['nama']) ?><br><b>No. HP:</b> <?= e($t['no_hp']) ?><br><b>Alamat:</b> <?= e($t['alamat']) ?></p><hr><p><b>Layanan:</b> <?= e($t['nama_layanan']) ?><br><b>Berat:</b> <?= e($t['berat']) ?> kg<br><b>Harga/kg:</b> Rp <?= number_format((float)$t['harga_per_kg'],0,',','.') ?><br><b>Total:</b> Rp <?= number_format((float)$t['total'],0,',','.') ?><br><b>Status:</b> <?= e($t['status']) ?></p><button class="btn btn-primary" onclick="window.print()">Cetak</button> <a class="btn btn-secondary" href="index.php?page=transaksi">Kembali</a></div></div></body></html>