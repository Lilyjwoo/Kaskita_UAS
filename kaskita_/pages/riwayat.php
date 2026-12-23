<?php
declare(strict_types=1);

// Halaman riwayat menampilkan ringkasan dan mengelola transaksi pembayaran.
require_once __DIR__ . '/../includes/bootstrap.php';

$currentPage = 'riwayat';
$pageTitle = 'Riwayat Pembayaran';

$keyword = trim((string) ($_GET['q'] ?? ''));
$filterStatus = trim((string) ($_GET['status'] ?? ''));

$dataDetail = null;
$evaluasiDetail = null;

// Mengambil detail transaksi yang dipilih.
if (isset($_GET['detail']) && $pembayaranModel !== null) {
    $dataDetail = $pembayaranModel->cari((int) $_GET['detail']);

    if ($dataDetail !== null) {
        $evaluasiDetail = $pembayaranModel->rincianEvaluasi($dataDetail);
    } else {
        $pesanError = 'Detail pembayaran tidak ditemukan.';
    }
}

// Menghitung jumlah mahasiswa dan jenis tagihan.
$jumlahMahasiswa = count($daftarMahasiswa);
$jumlahTagihan = count($daftarTagihan);

require __DIR__ . '/../includes/header.php';
?>

<section class="page-intro">
    <div>
        <p class="eyebrow">DATA TRANSAKSI</p>
        <h2>Riwayat Pembayaran</h2>
        <p class="muted">Pantau ringkasan kas dan kelola transaksi pembayaran mahasiswa.</p>
    </div>

    <button class="btn btn-outline" type="button" onclick="window.print()">
        Cetak Laporan
    </button>
</section>

<!-- Ringkasan laporan ditampilkan di atas daftar riwayat. -->
<section class="stats-grid">
    <article class="stat-card stat-blue">
        <div class="stat-label">Total Kas Masuk</div>
        <div class="stat-value"><?= e(rupiah($statistik['total_kas'])) ?></div>
        <div class="stat-sub">Akumulasi seluruh transaksi</div>
    </article>

    <article class="stat-card stat-green">
        <div class="stat-label">Jumlah Transaksi Lunas</div>
        <div class="stat-value"><?= (int) $statistik['jumlah_lunas'] ?></div>
        <div class="stat-sub">Transaksi dengan status lunas</div>
    </article>

    <article class="stat-card stat-amber">
        <div class="stat-label">Jumlah Belum Lunas</div>
        <div class="stat-value"><?= (int) $statistik['jumlah_belum_lunas'] ?></div>
        <div class="stat-sub">Transaksi yang masih memiliki sisa</div>
    </article>

    <article class="stat-card stat-purple">
        <div class="stat-label">Jenis Tagihan</div>
        <div class="stat-value"><?= $jumlahTagihan ?></div>
        <div class="stat-sub"><?= $jumlahMahasiswa ?> mahasiswa terdaftar</div>
    </article>
</section>

<article class="card">
    <div class="section-heading">
        <div>
            <h2>Daftar Riwayat Pembayaran</h2>
            <p class="muted">Cari, periksa, ubah, atau hapus transaksi yang sudah tercatat.</p>
        </div>

        <a class="btn btn-primary" href="pembayaran.php">
            ＋ Catat Pembayaran
        </a>
    </div>

    <form method="GET" action="riwayat.php" class="filter-bar">
        <input class="form-control search-input" type="search" name="q"
            placeholder="Cari NIM, nama mahasiswa, atau tagihan..." value="<?= e($keyword) ?>">

        <select class="form-control status-filter" name="status">
            <option value="">Semua Status</option>
            <option value="lunas" <?= $filterStatus === 'lunas' ? 'selected' : '' ?>>
                Lunas
            </option>
            <option value="belum_lunas" <?= $filterStatus === 'belum_lunas' ? 'selected' : '' ?>>
                Belum Lunas
            </option>
        </select>

        <button class="btn btn-primary" type="submit">Cari</button>

        <?php if ($keyword !== '' || $filterStatus !== ''): ?>
            <a class="btn btn-light" href="riwayat.php">Reset</a>
        <?php endif; ?>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Mahasiswa</th>
                    <th>Tagihan</th>
                    <th>Tanggal</th>
                    <th>Jumlah Bayar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($daftarPembayaran === []): ?>
                    <tr>
                        <td colspan="7" class="empty-state">
                            Tidak ada transaksi yang sesuai dengan pencarian.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarPembayaran as $index => $row): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <strong><?= e($row['nama_mahasiswa']) ?></strong>
                                <small class="table-sub">
                                    NIM: <?= e($row['nim']) ?> · Kelas <?= e($row['kelas']) ?>
                                </small>
                            </td>

                            <td>
                                <?= e($row['judul_tagihan']) ?>
                                <small class="table-sub">
                                    Target: <?= e(rupiah($row['nominal_tagihan'])) ?>
                                </small>
                            </td>

                            <td><?= e($row['tanggal_bayar']) ?></td>

                            <td class="amount">
                                <?= e(rupiah($row['jumlah_bayar'])) ?>
                            </td>

                            <td>
                                <span class="badge <?= $row['status'] === 'lunas' ? 'badge-lunas' : 'badge-belum' ?>">
                                    <?= $row['status'] === 'lunas' ? 'Lunas' : 'Belum lunas' ?>
                                </span>
                            </td>

                            <td>
                                <div class="aksi-group">
                                    <a class="btn btn-xs btn-outline" href="riwayat.php?detail=<?= (int) $row['id_bayar'] ?>">
                                        Detail
                                    </a>

                                    <a class="btn btn-xs btn-soft-warning"
                                        href="pembayaran.php?edit=<?= (int) $row['id_bayar'] ?>">
                                        Edit
                                    </a>

                                    <form method="POST" action="riwayat.php"
                                        onsubmit="return confirm('Yakin ingin menghapus transaksi ini?');">
                                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id_bayar" value="<?= (int) $row['id_bayar'] ?>">

                                        <button class="btn btn-xs btn-soft-danger" type="submit">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</article>

<?php if ($dataDetail !== null && $evaluasiDetail !== null): ?>
    <article class="card detail-card">
        <div class="section-heading">
            <div>
                <p class="eyebrow">RINCIAN TRANSAKSI</p>
                <h2>Detail Pembayaran #<?= (int) $dataDetail['id_bayar'] ?></h2>
            </div>

            <a class="btn btn-light" href="riwayat.php">Tutup Detail</a>
        </div>

        <div class="detail-grid">
            <div>
                <span class="detail-label">Nama Mahasiswa</span>
                <strong><?= e($dataDetail['nama_mahasiswa']) ?></strong>
                <small>NIM <?= e($dataDetail['nim']) ?> · Kelas <?= e($dataDetail['kelas']) ?></small>
            </div>

            <div>
                <span class="detail-label">Jenis Tagihan</span>
                <strong><?= e($dataDetail['judul_tagihan']) ?></strong>
                <small>Nominal tagihan <?= e(rupiah($evaluasiDetail['nominal_tagihan'])) ?></small>
            </div>

            <div>
                <span class="detail-label">Total Terbayar</span>
                <strong><?= e(rupiah($evaluasiDetail['total_terbayar'])) ?></strong>
                <small>Transaksi ini: <?= e(rupiah($dataDetail['jumlah_bayar'])) ?></small>
            </div>

            <div>
                <span class="detail-label">Sisa Tagihan</span>
                <strong><?= e(rupiah($evaluasiDetail['sisa_tagihan'])) ?></strong>
                <small>Status: <?= e(strtoupper($evaluasiDetail['status_otomatis'])) ?></small>
            </div>
        </div>

        <p class="detail-note">
            Keterangan: <?= e($dataDetail['keterangan'] ?: '-') ?>
            · Tanggal bayar: <?= e($dataDetail['tanggal_bayar']) ?>
        </p>
    </article>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>