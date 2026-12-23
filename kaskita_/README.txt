============================================================
KASKITA - SISTEM PENGELOLAAN PEMBAYARAN KAS MAHASISWA
Kelompok 6 - Teknik Informatika UMMI (2026)
============================================================

A. CARA MENJALANKAN APLIKASI

1. Pastikan XAMPP sudah terpasang.
2. Salin folder 'kaskita-pbo' ke:
   C:\xampp\htdocs\kaskita-pbo
3. Buka XAMPP Control Panel, lalu jalankan Apache dan MySQL.
4. Buka phpMyAdmin melalui browser:
   http://localhost/phpmyadmin
5. Impor file database/schema.sql.
   File tersebut membuat database db_kaskita_pbo, tabel mahasiswa,
   tagihan_kas, pembayaran, serta beberapa data awal untuk pengujian.
6. Jika username, password, atau host MySQL berbeda, sesuaikan nilai
   default pada file config/Database.php.
7. Buka aplikasi melalui alamat:
   http://localhost/kaskita-pbo/

B. PEMBAGIAN HALAMAN

- index.php                 : Dashboard dan ringkasan data.
- pages/mahasiswa.php       : Tambah dan lihat data mahasiswa.
- pages/tagihan.php         : Tambah dan lihat jenis tagihan kas.
- pages/pembayaran.php      : Tambah atau ubah pembayaran.
- pages/riwayat.php         : Cari, lihat detail, ubah, dan hapus transaksi.
- pages/laporan.php         : Ringkasan dan rincian laporan pembayaran.
- demo_konsep.php           : Contoh penerapan konsep OOP untuk presentasi.

C. STRUKTUR PROGRAM

- classes/                  : Class untuk data dan proses aplikasi.
- config/                   : Pengaturan serta koneksi database.
- includes/                 : Persiapan aplikasi, header, sidebar, dan footer.
- pages/                    : Halaman fitur aplikasi.
- assets/                   : File CSS untuk tampilan.
- database/                 : Struktur tabel dan data awal.

D. FITUR

- Menambah dan melihat data mahasiswa.
- Menambah dan melihat jenis tagihan kas.
- Mencatat pembayaran mahasiswa.
- Menghitung status lunas/belum lunas berdasarkan akumulasi pembayaran.
- Mencari dan memfilter transaksi.
- Melihat detail transaksi dan sisa tagihan.
- Mengubah dan menghapus transaksi pembayaran.
- Melihat ringkasan serta rincian laporan.
- Menggunakan prepared statement PDO dan token CSRF pada form POST.

E. CATATAN

Aplikasi ini menggunakan PHP Native, PDO, MySQL, HTML, dan CSS.
Struktur database tetap menggunakan tiga tabel utama: mahasiswa,
tagihan_kas, dan pembayaran. Untuk penjelasan kode saat presentasi,
buka file PANDUAN_PRESENTASI_OOP.md.
