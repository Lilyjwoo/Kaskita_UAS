<?php
// Halaman dashboard hanya menampilkan ringkasan, bukan menampung semua form aplikasi.
require_once __DIR__ . '/includes/bootstrap.php';

$currentPage = 'dashboard';
$pageTitle = 'Dashboard';

require __DIR__ . '/includes/header.php';

// Mengambil lima transaksi pembayaran terbaru.
$pembayaranTerbaru = array_slice($daftarPembayaran, 0, 5);

// Menghitung jumlah tagihan yang masih aktif.
$jumlahTagihanAktif = count(array_filter(
    $daftarTagihan,
    fn($tagihan) => ($tagihan['status_tagihan'] ?? '') === 'aktif'
));

// Menghitung seluruh transaksi pembayaran yang sudah tercatat.
$jumlahPembayaranMasuk = count($daftarPembayaran);
?>

<section class="welcome-row">
    <div>
        <p class="eyebrow">RINGKASAN SISTEM</p>
        <h2>Selamat datang, Bendahara!</h2>
        <p class="muted">Pantau data kas, tagihan, dan pembayaran mahasiswa dari satu tempat.</p>
    </div>
    <a class="btn btn-primary" href="pages/pembayaran.php">＋ Catat Pembayaran</a>
</section>

<section class="stats-grid">
    <article class="stat-card stat-blue">
        <div class="stat-icon">Rp</div>
        <div class="stat-label">Total Kas Masuk</div>
        <div class="stat-value"><?= e(rupiah($statistik['total_kas'])) ?></div>
        <div class="stat-sub">Dari <?= (int) $statistik['total_transaksi'] ?> transaksi</div>
    </article>

   <article class="stat-card stat-green">
        <div class="stat-icon">▤</div>
        <div class="stat-label">Jumlah Tagihan</div>
        <div class="stat-value"><?= (int) $statistik['jumlah_tagihan'] ?></div>
        <div class="stat-sub">Total tagihan yang telah dibuat</div>
    </article>

    <article class="stat-card stat-amber">
        <div class="stat-icon">↗</div>
        <div class="stat-label">Riwayat Pembayaran Masuk</div>
        <div class="stat-value"><?= (int) $statistik['jumlah_pembayaran_masuk'] ?></div>
        <div class="stat-sub">Total transaksi yang tercatat</div>
    </article>

    <article class="stat-card stat-purple">
        <div class="stat-icon">♙</div>
        <div class="stat-label">Mahasiswa Terdaftar</div>
        <div class="stat-value"><?= count($daftarMahasiswa) ?></div>
        <div class="stat-sub">Data mahasiswa di sistem</div>
    </article>
</section>

<section class="content-grid dashboard-grid">
    <article class="card">
        <div class="section-heading">
            <div>
                <h2>Aktivitas Pembayaran Terbaru</h2>
                <p class="muted">Lima transaksi yang terakhir dicatat.</p>
            </div>
            <a class="text-link" href="pages/riwayat.php">Lihat semua</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Tagihan</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($pembayaranTerbaru === []): ?>
                        <tr>
                            <td colspan="4" class="empty-state">
                                Belum ada pembayaran yang dicatat.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pembayaranTerbaru as $row): ?>
                            <tr>
                                <td>
                                    <strong><?= e($row['nama_mahasiswa']) ?></strong>
                                    <small class="table-sub">NIM <?= e($row['nim']) ?></small>
                                </td>
                                <td><?= e($row['judul_tagihan']) ?></td>
                                <td class="amount"><?= e(rupiah($row['jumlah_bayar'])) ?></td>
                                <td>
                                    <span class="badge <?= $row['status'] === 'lunas' ? 'badge-lunas' : 'badge-belum' ?>">
                                        <?= $row['status'] === 'lunas' ? 'Lunas' : 'Belum lunas' ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </article>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>