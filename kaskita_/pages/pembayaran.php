<?php
// Form transaksi berada di halaman tersendiri agar tidak bercampur dengan data master.
require_once __DIR__ . '/../includes/bootstrap.php';
$currentPage = 'pembayaran';
$pageTitle = 'Input Pembayaran';

$dataEdit = null;
if (isset($_GET['edit']) && $pembayaranModel !== null) {
    $dataEdit = $pembayaranModel->cari((int) $_GET['edit']);
    if ($dataEdit === null) {
        $pesanError = 'Data pembayaran yang ingin diubah tidak ditemukan.';
    }
}

require __DIR__ . '/../includes/header.php';
?>
<section class="page-intro">
    <div><p class="eyebrow">TRANSAKSI KAS</p><h2><?= $dataEdit ? 'Ubah Pembayaran' : 'Catat Pembayaran Baru' ?></h2><p class="muted">Pilih mahasiswa dan tagihan, lalu masukkan jumlah yang dibayarkan.</p></div>
    <a class="btn btn-outline" href="riwayat.php">Lihat Riwayat Pembayaran</a>
</section>

<section class="card narrow-card">
    <?php if ($dataEdit): ?><div class="edit-notice">Sedang mengubah transaksi #<?= (int) $dataEdit['id_bayar'] ?>. Periksa kembali informasi sebelum menyimpan.</div><?php endif; ?>
    <?php if ($daftarMahasiswa === [] || $daftarTagihan === []): ?>
        <div class="empty-guidance"><h3>Data belum siap digunakan</h3><p class="muted">Tambahkan minimal satu mahasiswa dan satu tagihan sebelum mencatat pembayaran.</p><div class="button-row"><a class="btn btn-outline" href="mahasiswa.php">Tambah Mahasiswa</a><a class="btn btn-outline" href="tagihan.php">Tambah Tagihan</a></div></div>
    <?php else: ?>
        <form method="POST" action="pembayaran.php<?= $dataEdit ? '?edit=' . (int) $dataEdit['id_bayar'] : '' ?>" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
            <input type="hidden" name="aksi" value="<?= $dataEdit ? 'ubah' : 'tambah' ?>">
            <?php if ($dataEdit): ?><input type="hidden" name="id_bayar" value="<?= (int) $dataEdit['id_bayar'] ?>"><?php endif; ?>

            <div class="form-group"><label for="id_mahasiswa">Mahasiswa</label><select class="form-control" id="id_mahasiswa" name="id_mahasiswa" required><option value="">Pilih mahasiswa</option>
                <?php foreach ($daftarMahasiswa as $mhs): $selected = $dataEdit && (int) $dataEdit['id_mahasiswa'] === (int) $mhs['id_mahasiswa']; ?>
                    <option value="<?= (int) $mhs['id_mahasiswa'] ?>" <?= $selected ? 'selected' : '' ?>><?= e($mhs['nim'] . ' — ' . $mhs['nama'] . ' (' . $mhs['kelas'] . ')') ?></option>
                <?php endforeach; ?>
            </select></div>

            <div class="form-group"><label for="id_tagihan">Jenis Tagihan</label><select class="form-control" id="id_tagihan" name="id_tagihan" required><option value="">Pilih tagihan</option>
                <?php foreach ($daftarTagihan as $tagihan): $selected = $dataEdit && (int) $dataEdit['id_tagihan'] === (int) $tagihan['id_tagihan']; ?>
                    <option value="<?= (int) $tagihan['id_tagihan'] ?>" <?= $selected ? 'selected' : '' ?>><?= e($tagihan['judul_tagihan'] . ' — ' . rupiah($tagihan['nominal'])) ?></option>
                <?php endforeach; ?>
            </select></div>

            <div class="form-row">
                <div class="form-group"><label for="tanggal_bayar">Tanggal Pembayaran</label><input class="form-control" type="date" id="tanggal_bayar" name="tanggal_bayar" value="<?= e($dataEdit['tanggal_bayar'] ?? date('Y-m-d')) ?>" required></div>
                <div class="form-group"><label for="jumlah_bayar">Jumlah Dibayar (Rupiah)</label><input class="form-control" type="number" id="jumlah_bayar" name="jumlah_bayar" min="1" step="1" value="<?= e(isset($dataEdit['jumlah_bayar']) ? (string) (int) $dataEdit['jumlah_bayar'] : '') ?>" placeholder="Contoh: 25000" required></div>
            </div>
            <div class="form-group"><label for="keterangan">Keterangan (Opsional)</label><input class="form-control" type="text" id="keterangan" name="keterangan" maxlength="255" value="<?= e($dataEdit['keterangan'] ?? '') ?>" placeholder="Tunai, transfer, atau cicilan ke-1"></div>
            <div class="button-row"><button class="btn btn-primary" type="submit"><?= $dataEdit ? 'Simpan Perubahan' : 'Simpan Pembayaran' ?></button><?php if ($dataEdit): ?><a class="btn btn-light" href="riwayat.php">Batal</a><?php endif; ?></div>
        </form>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
