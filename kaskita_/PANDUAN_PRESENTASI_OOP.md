# Panduan Presentasi OOP KasKita

Dokumen ini berisi petunjuk singkat untuk menjelaskan susunan program dan contoh kode yang dapat ditunjukkan saat presentasi.

## 1. Gambaran umum aplikasi

KasKita digunakan untuk mengelola data mahasiswa, jenis tagihan kas, pembayaran, riwayat transaksi, dan laporan. Tampilan dibagi menjadi beberapa halaman agar setiap menu memiliki tugas yang jelas.

Alur sederhananya:

1. Bendahara memasukkan data mahasiswa pada menu **Data Mahasiswa**.
2. Bendahara membuat jenis tagihan pada menu **Tagihan Kas**.
3. Bendahara mencatat pembayaran pada menu **Input Pembayaran**.
4. Sistem menghitung total pembayaran mahasiswa untuk tagihan tersebut.
5. Sistem menentukan status **Lunas** apabila total pembayaran mencapai nominal tagihan. Jika belum mencapai nominal, statusnya **Belum Lunas**.
6. Bendahara dapat memeriksa, mencari, mengubah, atau menghapus transaksi dari menu **Riwayat Pembayaran**.
7. Ringkasan transaksi ditampilkan pada **Dashboard** dan **Laporan**.

## 2. Struktur folder dan tanggung jawab file

| File/folder | Tugas |
|---|---|
| `index.php` | Menampilkan dashboard dan ringkasan. |
| `pages/mahasiswa.php` | Form tambah dan tabel data mahasiswa. |
| `pages/tagihan.php` | Form tambah dan tabel tagihan. |
| `pages/pembayaran.php` | Form tambah atau ubah transaksi. |
| `pages/riwayat.php` | Pencarian, detail, edit, dan hapus pembayaran. |
| `pages/laporan.php` | Menampilkan ringkasan dan daftar transaksi untuk laporan. |
| `includes/bootstrap.php` | Menyiapkan session, class, koneksi, validasi POST, dan data yang diperlukan halaman. |
| `includes/header.php` | Menampilkan identitas aplikasi dan sidebar navigasi. |
| `includes/footer.php` | Menutup layout halaman. |
| `classes/Pengguna.php` | Class induk abstrak untuk jenis pengguna. |
| `classes/Bendahara.php` | Class bendahara yang mewarisi Pengguna. |
| `classes/Mahasiswa.php` | Class mahasiswa yang mewarisi Pengguna dan mengelola data mahasiswa. |
| `classes/TagihanKas.php` | Mengelola tagihan serta perhitungan sisa dan status tagihan. |
| `classes/Pembayaran.php` | Mengelola transaksi pembayaran dan ringkasan. |
| `config/Database.php` | Membuat dan menyediakan koneksi PDO. |

**Cara menjelaskan pemisahan halaman:**

"Setiap menu saya pisahkan ke file PHP masing-masing supaya tampilan dan tanggung jawabnya tidak menumpuk di satu halaman. Bagian `classes` tetap menangani proses data, sedangkan file dalam `pages` menampilkan form dan hasilnya. Header dan sidebar digunakan bersama supaya navigasi konsisten."

## 3. Empat pilar OOP

### A. Encapsulation (Enkapsulasi)

**Lokasi contoh:**
- `classes/Pengguna.php`: properti `$idPengguna` dan `$nama` menggunakan `protected`.
- `classes/Bendahara.php`: properti `$jabatan` menggunakan `private`.
- `classes/TagihanKas.php`: properti `$db` dan `$batasMaksimalNominal` menggunakan `private`.
- `classes/Pembayaran.php`: properti `$db` dan `$tagihanKas` menggunakan `private`.

**Penjelasan saat presentasi:**

"Enkapsulasi adalah pembatasan akses terhadap data di dalam class. Pada program ini saya menggunakan `private` dan `protected`. Contohnya, koneksi database pada class Pembayaran dibuat `private`, sehingga halaman lain tidak mengubahnya secara langsung. Data pengguna juga diatur melalui setter dan dibaca melalui getter."

Perbedaan access modifier:
- `public`: dapat diakses dari luar class.
- `protected`: dapat diakses dari class itu sendiri dan class turunannya.
- `private`: hanya dapat diakses dari class tempat properti atau method tersebut didefinisikan.

### B. Inheritance (Pewarisan)

**Lokasi contoh:**
- `classes/Bendahara.php`: `class Bendahara extends Pengguna`
- `classes/Mahasiswa.php`: `class Mahasiswa extends Pengguna`

**Penjelasan saat presentasi:**

"Inheritance adalah pewarisan. Bendahara dan Mahasiswa mewarisi atribut serta method umum dari class Pengguna. Dengan begitu, identitas dasar seperti ID dan nama tidak perlu ditulis ulang di setiap class. Kata kunci `extends` menunjukkan hubungan pewarisan tersebut."

### C. Polymorphism (Polimorfisme)

**Lokasi contoh:**
- `classes/Pengguna.php`: method abstrak `ringkasanPeran()`.
- `classes/Bendahara.php`: implementasi `ringkasanPeran()` untuk bendahara.
- `classes/Mahasiswa.php`: implementasi `ringkasanPeran()` untuk mahasiswa.
- `demo_konsep.php`: hasil pemanggilan kedua implementasi.

**Penjelasan saat presentasi:**

"Polimorfisme berarti satu nama method dapat memiliki perilaku berbeda sesuai objeknya. Di sini Bendahara dan Mahasiswa sama-sama memiliki method `ringkasanPeran()`, tetapi isi hasilnya berbeda. Bendahara menjelaskan tugas pengelolaan kas, sedangkan Mahasiswa menjelaskan peran sebagai pembayar kas."

### D. Abstraction (Abstraksi)

**Lokasi contoh:**
- `classes/Pengguna.php`: `abstract class Pengguna` dan `abstract public function ringkasanPeran(): string`.

**Penjelasan saat presentasi:**

"Abstraksi digunakan untuk membuat kerangka umum dan menyembunyikan detail yang belum perlu ditentukan pada class induk. Pengguna dijadikan abstract karena program tidak membuat pengguna umum secara langsung. Setiap class turunan wajib menyediakan isi method `ringkasanPeran()`."

## 4. Konsep OOP tambahan

| Konsep | Contoh di program | Penjelasan |
|---|---|---|
| Class dan object | `new Bendahara(...)`, `new Mahasiswa(...)` | Class adalah cetakan, object adalah hasil yang dibuat dari class. |
| Property | `$nama`, `$jabatan`, `$db` | Data atau atribut yang disimpan di dalam objek. |
| Method | `tambah()`, `semua()`, `ubah()`, `hapus()` | Fungsi yang dimiliki class. |
| Constructor | `__construct()` | Dijalankan otomatis saat objek dibuat. |
| Destructor | `__destruct()` | Dijalankan saat objek dilepas atau request berakhir. |
| `$this` | Digunakan di dalam method class | Mengacu pada objek yang sedang menjalankan method. |
| `parent::` | Constructor pada Bendahara dan Mahasiswa | Memanggil constructor milik class induk. |
| `final` | `Pengguna::identitasBaku()` | Method tidak dapat ditimpa oleh class turunan. |
| `static` | `Pengguna::$logObjek` | Properti dimiliki class dan dibagikan, bukan milik satu objek saja. |
| `__call()` | `Pembayaran::hitungRingkasan()` | Method magic yang menangani pemanggilan method yang tidak tersedia secara langsung. |

**Catatan penting tentang `__call()`:** PHP tidak mendukung overloading method berdasarkan perbedaan signature seperti beberapa bahasa lain. Contoh KasKita menggunakan magic method `__call()` untuk menangani pemanggilan `hitungRingkasan()` dengan nol atau satu argumen. Saat presentasi, sebut sebagai penanganan pemanggilan method dinamis melalui `__call()`, bukan sebagai salah satu dari empat pilar OOP.

**Catatan penting tentang friend:** PHP tidak memiliki kata kunci `friend` bawaan seperti C++. Hubungan antara class Pembayaran dan TagihanKas pada program ini adalah kolaborasi antarobjek melalui pemanggilan method dan parameter bertipe objek. Jangan menyebutnya sebagai fitur friend resmi PHP.

## 5. Contoh alur pembayaran yang mudah dijelaskan

1. Halaman `pages/pembayaran.php` menampilkan form.
2. Ketika tombol simpan ditekan, data dikirim menggunakan metode POST.
3. `includes/bootstrap.php` memeriksa token CSRF dan meneruskan data ke method `tambah()` milik objek Pembayaran.
4. Class `Pembayaran` memvalidasi ID mahasiswa, ID tagihan, tanggal, dan jumlah pembayaran.
5. Class `Pembayaran` menghitung akumulasi transaksi mahasiswa untuk tagihan yang sama.
6. Class `Pembayaran` bekerja sama dengan class `TagihanKas` melalui method `evaluasiPembayaranDari()`.
7. Class `TagihanKas` menghitung sisa tagihan dan menentukan status.
8. Hasil disimpan ke database, lalu halaman riwayat menampilkan transaksi terbaru.

**Kalimat penjelasan saat presentasi:**

"Saat bendahara mencatat pembayaran, halaman tidak langsung menjalankan query SQL sendiri. Data dikirim ke class Pembayaran. Class tersebut memvalidasi data, menghitung akumulasi pembayaran, lalu meminta class TagihanKas mengevaluasi apakah tagihan sudah lunas. Hasilnya disimpan ke database dan ditampilkan kembali pada halaman riwayat."

## 6. Pertanyaan yang mungkin diajukan

**Apa perbedaan class dan object?**

Class adalah rancangan atau cetakan. Object adalah bentuk nyata yang dibuat berdasarkan class tersebut. Contohnya, `Bendahara` merupakan class dan `$bendaharaAktif = new Bendahara(...)` menghasilkan objek.

**Mengapa menggunakan `private`?**

Supaya properti tertentu tidak dapat diubah langsung dari luar class. Perubahan dapat dikontrol melalui method yang disediakan.

**Apa perbedaan inheritance dan polymorphism?**

Inheritance adalah hubungan pewarisan antarclass. Polymorphism adalah kemampuan objek berbeda memberikan perilaku berbeda melalui method yang memiliki nama sama.

**Apa fungsi class Pengguna yang abstract?**

Sebagai kerangka umum untuk class Bendahara dan Mahasiswa. Class turunan wajib mengisi method abstrak yang ditetapkan.

**Di mana proses perhitungan status lunas dilakukan?**

Class Pembayaran menghitung akumulasi pembayaran dan bekerja sama dengan class TagihanKas. Class TagihanKas menghitung sisa tagihan dan menentukan status otomatis.

**Mengapa tampilan dibagi menjadi banyak halaman?**

Supaya tiap halaman memiliki fokus dan tanggung jawab yang jelas. Proses data tetap dikelola oleh class, sehingga pemisahan tampilan tidak menghilangkan penerapan OOP.

## 7. Urutan demo saat presentasi

1. Buka Dashboard dan jelaskan ringkasan.
2. Buka Data Mahasiswa dan tunjukkan form serta tabel.
3. Buka Tagihan Kas dan tunjukkan daftar nominal tagihan.
4. Buka Input Pembayaran dan jelaskan pemilihan mahasiswa serta tagihan.
5. Simpan pembayaran, lalu tunjukkan statusnya pada Riwayat Pembayaran.
6. Buka Detail untuk memperlihatkan total terbayar dan sisa tagihan.
7. Buka Demo Konsep PBO untuk menunjukkan contoh empat pilar dan konsep tambahan.
8. Tunjukkan folder `classes` ketika dosen bertanya tentang implementasi kode.

