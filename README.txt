SISTEM MANAJEMEN LAUNDRY - UAS PEMROGRAMAN WEB 2

KEBUTUHAN:
- XAMPP (Apache dan MySQL)
- PHP 8 atau lebih baru
- Browser
- VS Code (opsional)

CARA INSTALASI:
1. Ekstrak folder sistem_manajemen_laundry.
2. Salin folder tersebut ke C:\xampp\htdocs\
3. Jalankan Apache dan MySQL dari XAMPP Control Panel.
4. Buka http://localhost/phpmyadmin
5. Pilih menu Import, pilih file database.sql, lalu klik Import/Go.
6. Buka http://localhost/sistem_manajemen_laundry/
7. Tambahkan pelanggan terlebih dahulu.
8. Buka menu Transaksi, pilih pelanggan dan layanan, masukkan berat, lalu simpan.

KONEKSI DATABASE:
File config/Database.php memakai:
Host: localhost
Database: db_laundry
Username: root
Password: kosong
Jika MySQL Anda memakai password, ubah property $password.

STRUKTUR:
- config/Database.php: koneksi database dengan PDO.
- classes/LaundrySystem.php: class utama dan proses OOP.
- index.php: tampilan, form, dan alur aplikasi.
- database.sql: membuat database dan tabel.

CONTOH UJI:
1. Tambahkan pelanggan: Ali, 08123456789, Jambi.
2. Tambahkan transaksi: Cuci Reguler, 3 kg.
3. Total otomatis: 3 x Rp7.000 = Rp21.000.
4. Ubah status menjadi Diproses, lalu Selesai, lalu Diambil.

CATATAN:
Ini versi dasar untuk demonstrasi UAS. Uji semua fitur dan pahami kode sebelum presentasi.

FITUR: Data pelanggan dapat diedit dari tabel. Tombol Cetak pada riwayat transaksi membuka bukti transaksi untuk dicetak.
