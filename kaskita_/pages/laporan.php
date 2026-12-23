<?php
// Laporan menyajikan hasil perhitungan yang sudah disediakan oleh model Pembayaran.
require_once __DIR__ . '/../includes/bootstrap.php';
$currentPage = 'laporan';
$pageTitle = 'Laporan';
require __DIR__ . '/../includes/header.php';

$jumlahMahasiswa = count($daftarMahasiswa);
$jumlahTagihan = count($daftarTagihan);
$persentaseLunas = (int) $statistik['total_transaksi'] > 0
    ? round(((int) $statistik['jumlah_lunas'] / (int) $statistik['total_transaksi']) * 100)
    : 0;
?>
<section class="page-intro">
    <div><p class="eyebrow">REKAPITULASI</p><h2>Laporan Kas Mahasiswa</h2><p class="muted">Ringkasan transaksi berdasarkan data yang tersimpan saat ini.</p></div>
    <button class="btn btn-outline" type="button" onclick="window.print()">Cetak Laporan</button>
</section>

<section class="stats-grid">
    <article class="stat-card stat-blue"><div class="stat-label">Total Kas Masuk</div><div class="stat-value"><?= e(rupiah($statistik['total_kas'])) ?></div><div class="stat-sub">Akumulasi seluruh transaksi</div></article>
    <article class="stat-card stat-green"><div class="stat-label">Jumlah Transaksi Lunas</div><div class="stat-value"><?= (int) $statistik['jumlah_lunas'] ?></div><div class="stat-sub">Transaksi dengan status lunas</div></article>
    <article class="stat-card stat-amber"><div class="stat-label">Jumlah Belum Lunas</div><div class="stat-value"><?= (int) $statistik['jumlah_belum_lunas'] ?></div><div class="stat-sub">Transaksi yang masih memiliki sisa</div></article>
    <article class="stat-card stat-purple"><div class="stat-label">Jenis Tagihan</div><div class="stat-value"><?= $jumlahTagihan ?></div><div class="stat-sub"><?= $jumlahMahasiswa ?> mahasiswa terdaftar</div></article>
</section>

<section class="content-grid report-grid">
    <article class="card">
        <div class="section-heading"><div><h2>Ringkasan Status Pembayaran</h2><p class="muted">Perbandingan berdasarkan jumlah transaksi.</p></div></div>
        <div class="progress-summary">
            <div class="progress-title"><strong>Lunas</strong><strong><?= $persentaseLunas ?>%</strong></div>
            <div class="progress-track"><div class="progress-fill" style="width: <?= $persentaseLunas ?>%"></div></div>
            <div class="report-legend"><span><i class="legend-dot dot-green"></i><?= (int) $statistik['jumlah_lunas'] ?> transaksi lunas</span><span><i class="legend-dot dot-amber"></i><?= (int) $statistik['jumlah_belum_lunas'] ?> belum lunas</span></div>
        </div>
    </article>
    <article class="card report-note"><h2>Catatan Laporan</h2><p class="muted">Status pembayaran dihitung oleh class <strong>Pembayaran</strong> dengan bantuan class <strong>TagihanKas</strong>. Status lunas diberikan ketika jumlah pembayaran mahasiswa untuk satu tagihan sudah mencapai nominal tagihan.</p><a class="text-link" href="riwayat.php">Periksa rincian transaksi →</a></article>
</section>

<article class="card report-table-card">
    <div class="section-heading"><div><h2>Rincian Transaksi</h2><p class="muted">Daftar seluruh pembayaran sebagai dasar laporan.</p></div></div>
    <div class="table-wrap"><table>
        <thead><tr><th>No.</th><th>Nama Mahasiswa</th><th>Tagihan</th><th>Tanggal</th><th>Jumlah</th><th>Status</th></tr></thead>
        <tbody>
        <?php if ($daftarPembayaran === []): ?><tr><td colspan="6" class="empty-state">Belum ada transaksi untuk dilaporkan.</td></tr>
        <?php else: foreach ($daftarPembayaran as $index => $row): ?>
            <tr><td><?= $index + 1 ?></td><td><?= e($row['nama_mahasiswa']) ?><small class="table-sub"><?= e($row['nim']) ?></small></td><td><?= e($row['judul_tagihan']) ?></td><td><?= e($row['tanggal_bayar']) ?></td><td class="amount"><?= e(rupiah($row['jumlah_bayar'])) ?></td><td><span class="badge <?= $row['status'] === 'lunas' ? 'badge-lunas' : 'badge-belum' ?>"><?= $row['status'] === 'lunas' ? 'Lunas' : 'Belum lunas' ?></span></td></tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table></div>
</article>
<?php require __DIR__ . '/../includes/footer.php'; ?>
