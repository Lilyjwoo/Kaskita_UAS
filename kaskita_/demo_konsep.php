<?php
// Halaman ini disiapkan sebagai tempat menunjukkan contoh konsep OOP saat presentasi.
require_once __DIR__ . '/includes/bootstrap.php';
$currentPage = 'demo';
$pageTitle = 'Demo Konsep PBO';
require __DIR__ . '/includes/header.php';

// Objek dibuat dari class yang berbeda, tetapi semuanya memiliki induk class Pengguna.
$daftarPengguna = [
    new Bendahara('BND-01', 'Contoh Bendahara', 'Bendahara Kelas 3A'),
    new Mahasiswa('2530521008', 'Contoh Mahasiswa', '3A'),
    new Mahasiswa('2530521012', 'Contoh Mahasiswa Lain', '3A'),
];
?>
<section class="page-intro">
    <div><p class="eyebrow">BAHAN PRESENTASI</p><h2>Penerapan Konsep OOP</h2><p class="muted">Contoh hasil pemanggilan class dan method yang digunakan dalam aplikasi KasKita.</p></div>
</section>

<article class="card demo-section">
    <div class="section-heading"><div><h2>1. Abstraction, Inheritance, Encapsulation, dan Polymorphism</h2><p class="muted">Contoh hubungan class Pengguna, Bendahara, dan Mahasiswa.</p></div></div>
    <div class="demo-result"><strong>Abstraction:</strong> <code>abstract class Pengguna</code> menjadi kerangka umum. Class ini tidak dibuat menjadi objek secara langsung.</div>
    <div class="demo-result"><strong>Inheritance:</strong> <code>Bendahara extends Pengguna</code> dan <code>Mahasiswa extends Pengguna</code> berarti kedua class mewarisi atribut serta method dari Pengguna.</div>
    <div class="demo-result"><strong>Encapsulation:</strong> atribut <code>protected</code> pada Pengguna dan atribut <code>private</code> pada class lain membatasi akses langsung terhadap data.</div>
    <div class="demo-result"><strong>Polymorphism:</strong> kedua class turunan memiliki method <code>ringkasanPeran()</code> dengan hasil yang berbeda.</div>
    <?php foreach ($daftarPengguna as $user): ?>
        <div class="demo-result"><strong><?= e($user->identitasBaku()) ?></strong><br><?= e($user->ringkasanPeran()) ?></div>
    <?php endforeach; ?>
    <div class="demo-result"><strong>Final:</strong> method <code>identitasBaku()</code> diberi kata kunci <code>final</code>, sehingga class turunan tidak dapat menimpa method tersebut.</div>
</article>

<article class="card demo-section">
    <div class="section-heading"><div><h2>2. Constructor, Destructor, dan Static</h2><p class="muted">Menjelaskan siklus hidup objek dan anggota milik class.</p></div></div>
    <div class="demo-result"><strong>Constructor:</strong> <code>__construct()</code> dijalankan otomatis saat objek dibuat, misalnya ketika objek Bendahara, Mahasiswa, atau Database dibuat.</div>
    <div class="demo-result"><strong>Destructor:</strong> <code>__destruct()</code> dijalankan ketika objek dilepas atau siklus request berakhir.</div>
    <div class="demo-result"><strong>Static:</strong> <code>Pengguna::$logObjek</code> dan <code>Database::$logSiklus</code> merupakan properti milik class yang dapat diakses tanpa mengambil properti dari satu objek tertentu.</div>
</article>

<article class="card demo-section">
    <div class="section-heading"><div><h2>3. Method Magic __call()</h2><p class="muted">Menangani pemanggilan method yang tidak didefinisikan secara langsung.</p></div></div>
    <?php if ($pembayaranModel !== null): ?>
        <?php
        // __call() pada Pembayaran meneruskan pemanggilan berdasarkan nama dan jumlah argumen.
        $hasilSemua = $pembayaranModel->hitungRingkasan();
        $jumlahLunas = $pembayaranModel->hitungRingkasan('lunas');
        $jumlahBelumLunas = $pembayaranModel->hitungRingkasan('belum_lunas');
        ?>
        <div class="demo-result"><strong><code>hitungRingkasan()</code> tanpa argumen:</strong> total kas masuk <?= e(rupiah($hasilSemua['total_kas'])) ?> dari <?= (int) $hasilSemua['total_transaksi'] ?> transaksi.</div>
        <div class="demo-result"><strong><code>hitungRingkasan('lunas')</code>:</strong> <?= $jumlahLunas ?> transaksi lunas.</div>
        <div class="demo-result"><strong><code>hitungRingkasan('belum_lunas')</code>:</strong> <?= $jumlahBelumLunas ?> transaksi belum lunas.</div>
        <p class="helper-note">Catatan: PHP tidak mendukung overloading berdasarkan perbedaan signature seperti beberapa bahasa lain. Pada contoh ini, method magic <code>__call()</code> menangani pemanggilan method yang tidak tersedia secara langsung.</p>
    <?php else: ?>
        <p class="muted">Contoh __call() membutuhkan koneksi database yang aktif.</p>
    <?php endif; ?>
</article>

<article class="card demo-section">
    <div class="section-heading"><div><h2>4. Kolaborasi Antarobjek</h2><p class="muted">Class Pembayaran meminta bantuan class TagihanKas untuk mengevaluasi status tagihan.</p></div></div>
    <div class="demo-result">Di dalam <code>Pembayaran</code>, objek <code>TagihanKas</code> disimpan sebagai properti. Ketika transaksi dihitung, class Pembayaran memanggil method <code>evaluasiPembayaranDari()</code> milik TagihanKas.</div>
    <p class="helper-note">PHP tidak memiliki kata kunci <code>friend</code> seperti C++. Contoh ini merupakan kerja sama antarobjek melalui method dan parameter bertipe objek, bukan penerapan fitur friend bawaan PHP.</p>
</article>

<article class="card demo-section">
    <div class="section-heading"><div><h2>5. Log Constructor dan Destructor</h2><p class="muted">Contoh log dibuat saat objek diproses.</p></div></div>
    <?php
    // Objek contoh dilepas agar log destructor-nya tercatat sebelum daftar log ditampilkan.
    unset($daftarPengguna);
    foreach (array_merge(Database::$logSiklus, Pengguna::$logObjek) as $log):
    ?>
        <div class="log-line"><?= e($log) ?></div>
    <?php endforeach; ?>
</article>
<?php require __DIR__ . '/includes/footer.php'; ?>
