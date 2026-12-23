<?php
declare(strict_types=1);

// Halaman ini mengelola data master tagihan kas.
require_once __DIR__ . '/../includes/bootstrap.php';

$currentPage = 'tagihan';
$pageTitle = 'Tagihan Kas';

// Mengambil data tagihan yang dipilih untuk diedit.
$tagihanEdit = null;
$idEdit = (int) ($_GET['edit'] ?? 0);

if ($idEdit > 0 && $tagihanModel !== null) {
    $tagihanEdit = $tagihanModel->cariById($idEdit);

    if ($tagihanEdit === null) {
        $pesanError = 'Data tagihan yang akan diedit tidak ditemukan.';
    }
}

require __DIR__ . '/../includes/header.php';
?>

<section class="page-intro">
    <div>
        <p class="eyebrow">DATA MASTER</p>
        <h2>Kelola Tagihan Kas</h2>
        <p class="muted">Buat dan kelola jenis tagihan beserta nominal dan tanggal jatuh temponya.</p>
    </div>
    <span class="count-pill"><?= count($daftarTagihan) ?> jenis tagihan</span>
</section>

<section class="content-grid form-list-grid">
    <article class="card form-card">
        <div class="section-heading">
            <div>
                <h2><?= $tagihanEdit !== null ? 'Edit Tagihan' : 'Tambah Tagihan' ?></h2>
                <p class="muted">
                    <?= $tagihanEdit !== null ? 'Perbarui informasi tagihan.' : 'Tentukan nama dan nominal tagihan.' ?>
                </p>
            </div>
        </div>

        <?php if ($tagihanEdit !== null): ?>
            <!-- Form edit mengirim ID tagihan untuk memperbarui data yang dipilih. -->
            <form method="POST" action="tagihan.php" class="form-stack">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="aksi" value="ubah_tagihan">
                <input type="hidden" name="id_tagihan" value="<?= (int) $tagihanEdit['id_tagihan'] ?>">

                <div class="form-group">
                    <label for="judul_tagihan">Nama Tagihan</label>
                    <input class="form-control" type="text" id="judul_tagihan" name="judul_tagihan" maxlength="100"
                        value="<?= e($tagihanEdit['judul_tagihan']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="nominal">Nominal (Rupiah)</label>
                    <input class="form-control" type="number" id="nominal" name="nominal" min="1" max="10000000" step="1"
                        value="<?= e($tagihanEdit['nominal']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="jatuh_tempo">Tanggal Jatuh Tempo</label>
                    <input class="form-control" type="date" id="jatuh_tempo" name="jatuh_tempo"
                        value="<?= e($tagihanEdit['jatuh_tempo']) ?>" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Simpan Perubahan</button>
                <a href="tagihan.php" class="btn btn-secondary btn-block">Batal Edit</a>
            </form>
        <?php else: ?>
            <!-- Form tambah menggunakan method tambah() pada class TagihanKas. -->
            <form method="POST" action="tagihan.php" class="form-stack">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="aksi" value="tambah_tagihan">

                <div class="form-group">
                    <label for="judul_tagihan">Nama Tagihan</label>
                    <input class="form-control" type="text" id="judul_tagihan" name="judul_tagihan" maxlength="100"
                        placeholder="Contoh: Kas Bulan Januari" required>
                </div>

                <div class="form-group">
                    <label for="nominal">Nominal (Rupiah)</label>
                    <input class="form-control" type="number" id="nominal" name="nominal" min="1" max="10000000" step="1"
                        placeholder="50000" required>
                </div>

                <div class="form-group">
                    <label for="jatuh_tempo">Tanggal Jatuh Tempo</label>
                    <input class="form-control" type="date" id="jatuh_tempo" name="jatuh_tempo"
                        value="<?= e(date('Y-m-d')) ?>" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Simpan Tagihan</button>
            </form>
        <?php endif; ?>

        <p class="helper-note">Nominal tagihan maksimal Rp 10.000.000 sesuai validasi pada class TagihanKas.</p>
    </article>

    <article class="card">
        <div class="section-heading">
            <div>
                <h2>Daftar Tagihan</h2>
                <p class="muted">Jenis tagihan yang tersedia untuk pembayaran.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Tagihan</th>
                        <th>Nominal</th>
                        <th>Jatuh Tempo</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($daftarTagihan === []): ?>
                        <tr>
                            <td colspan="5" class="empty-state">Belum ada jenis tagihan.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($daftarTagihan as $index => $tagihan): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><strong><?= e($tagihan['judul_tagihan']) ?></strong></td>
                                <td class="amount"><?= e(rupiah($tagihan['nominal'])) ?></td>
                                <td><?= e($tagihan['jatuh_tempo']) ?></td>
                                <td>
                                    <div class="aksi-group">
                                        <a href="tagihan.php?edit=<?= (int) $tagihan['id_tagihan'] ?>"
                                            class="btn btn-xs btn-soft-warning">
                                            Edit
                                        </a>

                                        <form method="POST" action="tagihan.php"
                                            onsubmit="return confirm('Yakin ingin menghapus tagihan ini?');">
                                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                            <input type="hidden" name="aksi" value="hapus_tagihan">
                                            <input type="hidden" name="id_tagihan" value="<?= (int) $tagihan['id_tagihan'] ?>">

                                            <button type="submit" class="btn btn-xs btn-soft-danger">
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
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>