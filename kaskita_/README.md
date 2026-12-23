# UAS PBO — KasKita

Aplikasi web PHP Native dan MySQL untuk pengelolaan pembayaran kas mahasiswa.

## Menjalankan aplikasi

Lihat petunjuk lengkap pada [`kaskita-pbo/README.txt`](kaskita-pbo/README.txt). Aplikasi menggunakan PHP 8.0 atau lebih baru, PDO MySQL, dan database MySQL.

## Halaman aplikasi

- Dashboard
- Data Mahasiswa
- Tagihan Kas
- Input Pembayaran
- Riwayat Pembayaran
- Laporan
- Demo Konsep PBO

## Bahan presentasi

Panduan penerapan empat pilar OOP, penjelasan struktur folder, alur pembayaran, contoh kalimat presentasi, dan kemungkinan pertanyaan tersedia di [`kaskita-pbo/PANDUAN_PRESENTASI_OOP.md`](kaskita-pbo/PANDUAN_PRESENTASI_OOP.md).

## Catatan database

File `kaskita-pbo/database/schema.sql` berisi perintah `DROP TABLE` dan data awal. Impor file tersebut hanya saat menyiapkan database baru karena mengimpor ulangnya akan menghapus tabel beserta data sebelumnya.
