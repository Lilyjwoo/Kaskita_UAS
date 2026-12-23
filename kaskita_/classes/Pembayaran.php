<?php
declare(strict_types=1);

/** Class untuk memproses transaksi pembayaran, validasi, pencarian, dan ringkasan. */
class Pembayaran
{
    // Encapsulation: koneksi dan objek tagihan dikelola di dalam class.
    private PDO $db;
    private TagihanKas $tagihanKas;

    // Constructor menerima koneksi dan objek TagihanKas.
    public function __construct(PDO $db, TagihanKas $tagihanKas)
    {
        $this->db = $db;
        $this->tagihanKas = $tagihanKas;
    }

    // Menghitung seluruh pembayaran mahasiswa untuk satu tagihan.
    private function totalSudahDibayar(
        int $idMahasiswa,
        int $idTagihan,
        ?int $kecualiIdBayar = null
    ): float {
        $sql = "SELECT COALESCE(SUM(jumlah_bayar), 0)
                FROM pembayaran
                WHERE id_mahasiswa = :mhs
                AND id_tagihan = :tgh";

        $params = [
            ':mhs' => $idMahasiswa,
            ':tgh' => $idTagihan,
        ];

        if ($kecualiIdBayar !== null) {
            $sql .= " AND id_bayar != :kecuali";
            $params[':kecuali'] = $kecualiIdBayar;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (float) $stmt->fetchColumn();
    }

    // Memeriksa input dan menghitung status pembayaran baru.
    private function validasiDanHitungStatus(
        int $idMahasiswa,
        int $idTagihan,
        string $tanggalBayar,
        float $jumlahBayar,
        ?int $kecualiIdBayar = null
    ): array {
        if ($idMahasiswa <= 0) {
            throw new InvalidArgumentException('Mahasiswa wajib dipilih.');
        }

        if ($idTagihan <= 0) {
            throw new InvalidArgumentException('Tagihan kas wajib dipilih.');
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalBayar)) {
            throw new InvalidArgumentException('Format tanggal pembayaran tidak valid.');
        }

        if ($jumlahBayar <= 0) {
            throw new InvalidArgumentException('Jumlah bayar harus lebih dari Rp 0.');
        }

        $cekMhs = $this->db->prepare(
            "SELECT COUNT(*) FROM mahasiswa WHERE id_mahasiswa = :id"
        );

        $cekMhs->execute([':id' => $idMahasiswa]);

        if ((int) $cekMhs->fetchColumn() === 0) {
            throw new InvalidArgumentException('Referensi mahasiswa tidak ditemukan di database.');
        }

        $sudahBayarSebelumnya = $this->totalSudahDibayar(
            $idMahasiswa,
            $idTagihan,
            $kecualiIdBayar
        );

        $akumulasiBayar = $sudahBayarSebelumnya + $jumlahBayar;

        // Memastikan total pembayaran baru tidak melebihi nominal tagihan.
        $tagihan = $this->tagihanKas->cariById($idTagihan);

        if ($tagihan === null) {
            throw new InvalidArgumentException('Tagihan kas tidak ditemukan.');
        }

        if ($akumulasiBayar > (float) $tagihan['nominal']) {
            throw new InvalidArgumentException(
                'Total pembayaran melebihi nominal tagihan.'
            );
        }

        // TagihanKas menghitung sisa dan status pembayaran.
        return $this->tagihanKas->evaluasiPembayaranDari(
            $this,
            $idTagihan,
            $akumulasiBayar
        );
    }

    // Menyamakan status semua cicilan berdasarkan nominal tagihan terbaru.
    private function sinkronkanStatusTagihanMahasiswa(
        int $idMahasiswa,
        int $idTagihan
    ): void {
        $tagihan = $this->tagihanKas->cariById($idTagihan);

        if ($tagihan === null) {
            return;
        }

        $total = $this->totalSudahDibayar($idMahasiswa, $idTagihan);

        if ($total <= 0) {
            return;
        }

        $status = $total >= (float) $tagihan['nominal']
            ? 'lunas'
            : 'belum_lunas';

        $stmt = $this->db->prepare(
            "UPDATE pembayaran
             SET status = :status
             WHERE id_mahasiswa = :mhs
             AND id_tagihan = :tgh"
        );

        $stmt->execute([
            ':status' => $status,
            ':mhs' => $idMahasiswa,
            ':tgh' => $idTagihan,
        ]);
    }

    // CREATE: menyimpan transaksi baru setelah data lolos validasi.
    public function tambah(
        int $idMahasiswa,
        int $idTagihan,
        string $tanggalBayar,
        float $jumlahBayar,
        string $keterangan = ''
    ): array {
        $evaluasi = $this->validasiDanHitungStatus(
            $idMahasiswa,
            $idTagihan,
            $tanggalBayar,
            $jumlahBayar
        );

        $sql = "INSERT INTO pembayaran
                (id_mahasiswa, id_tagihan, tanggal_bayar, jumlah_bayar, status, keterangan)
                VALUES
                (:id_mahasiswa, :id_tagihan, :tanggal_bayar, :jumlah_bayar, :status, :keterangan)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':id_mahasiswa' => $idMahasiswa,
            ':id_tagihan' => $idTagihan,
            ':tanggal_bayar' => $tanggalBayar,
            ':jumlah_bayar' => $jumlahBayar,
            ':status' => $evaluasi['status_otomatis'],
            ':keterangan' => trim($keterangan),
        ]);

        $this->sinkronkanStatusTagihanMahasiswa($idMahasiswa, $idTagihan);

        return $evaluasi;
    }

    // READ: mengambil daftar pembayaran beserta data mahasiswa dan tagihan.
    public function semua(string $keyword = '', string $filterStatus = ''): array
    {
        $sql = "SELECT p.*, m.nim, m.nama AS nama_mahasiswa, m.kelas,
                       t.judul_tagihan, t.nominal AS nominal_tagihan, t.jatuh_tempo
                FROM pembayaran p
                INNER JOIN mahasiswa m ON p.id_mahasiswa = m.id_mahasiswa
                INNER JOIN tagihan_kas t ON p.id_tagihan = t.id_tagihan
                WHERE 1=1";

        $params = [];

        if (trim($keyword) !== '') {
            $sql .= " AND (m.nama LIKE :kw1 OR m.nim LIKE :kw2 OR t.judul_tagihan LIKE :kw3)";

            $like = '%' . trim($keyword) . '%';

            $params[':kw1'] = $like;
            $params[':kw2'] = $like;
            $params[':kw3'] = $like;
        }

        if (in_array($filterStatus, ['lunas', 'belum_lunas'], true)) {
            $sql .= " AND p.status = :status";
            $params[':status'] = $filterStatus;
        }

        $sql .= " ORDER BY p.id_bayar DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    // READ satu data: mencari transaksi berdasarkan ID pembayaran.
    public function cari(int $idBayar): ?array
    {
        $sql = "SELECT p.*, m.nim, m.nama AS nama_mahasiswa, m.kelas,
                       t.judul_tagihan, t.nominal AS nominal_tagihan, t.jatuh_tempo
                FROM pembayaran p
                INNER JOIN mahasiswa m ON p.id_mahasiswa = m.id_mahasiswa
                INNER JOIN tagihan_kas t ON p.id_tagihan = t.id_tagihan
                WHERE p.id_bayar = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $idBayar]);

        $row = $stmt->fetch();

        return $row ?: null;
    }

    // UPDATE: memperbarui transaksi dan menyinkronkan status pembayaran.
    public function ubah(
        int $idBayar,
        int $idMahasiswa,
        int $idTagihan,
        string $tanggalBayar,
        float $jumlahBayar,
        string $keterangan = ''
    ): array {
        $dataLama = $this->cari($idBayar);

        if ($idBayar <= 0 || $dataLama === null) {
            throw new InvalidArgumentException('Data pembayaran yang akan diubah tidak ditemukan.');
        }

        $evaluasi = $this->validasiDanHitungStatus(
            $idMahasiswa,
            $idTagihan,
            $tanggalBayar,
            $jumlahBayar,
            $idBayar
        );

        $sql = "UPDATE pembayaran
                SET id_mahasiswa = :id_mahasiswa,
                    id_tagihan = :id_tagihan,
                    tanggal_bayar = :tanggal_bayar,
                    jumlah_bayar = :jumlah_bayar,
                    status = :status,
                    keterangan = :keterangan
                WHERE id_bayar = :id_bayar";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':id_mahasiswa' => $idMahasiswa,
            ':id_tagihan' => $idTagihan,
            ':tanggal_bayar' => $tanggalBayar,
            ':jumlah_bayar' => $jumlahBayar,
            ':status' => $evaluasi['status_otomatis'],
            ':keterangan' => trim($keterangan),
            ':id_bayar' => $idBayar,
        ]);

        // Menyinkronkan status pada data lama dan data baru.
        $this->sinkronkanStatusTagihanMahasiswa(
            (int) $dataLama['id_mahasiswa'],
            (int) $dataLama['id_tagihan']
        );

        $this->sinkronkanStatusTagihanMahasiswa(
            $idMahasiswa,
            $idTagihan
        );

        return $evaluasi;
    }

    // DELETE: menghapus transaksi lalu menghitung ulang status transaksi terkait.
    public function hapus(int $idBayar): bool
    {
        if ($idBayar <= 0) {
            throw new InvalidArgumentException('ID pembayaran tidak valid.');
        }

        $dataLama = $this->cari($idBayar);

        $stmt = $this->db->prepare(
            "DELETE FROM pembayaran WHERE id_bayar = :id"
        );

        $hasil = $stmt->execute([':id' => $idBayar]);

        if ($dataLama !== null) {
            $this->sinkronkanStatusTagihanMahasiswa(
                (int) $dataLama['id_mahasiswa'],
                (int) $dataLama['id_tagihan']
            );
        }

        return $hasil;
    }

    // Menghasilkan total kas masuk dan jumlah transaksi berdasarkan status.
    public function ringkasanStatistik(): array
    {
        $sql = "SELECT
                    COALESCE(SUM(jumlah_bayar), 0) AS total_kas,
                    COUNT(*) AS total_transaksi,
                    SUM(CASE WHEN status = 'lunas' THEN 1 ELSE 0 END) AS jumlah_lunas,
                    SUM(CASE WHEN status = 'belum_lunas' THEN 1 ELSE 0 END) AS jumlah_belum_lunas
                FROM pembayaran";

        $stmt = $this->db->query($sql);

        return $stmt->fetch() ?: [
            'total_kas' => 0,
            'total_transaksi' => 0,
            'jumlah_lunas' => 0,
            'jumlah_belum_lunas' => 0,
        ];
    }

    // Menghitung rincian pembayaran menggunakan nominal tagihan terbaru.
    public function rincianEvaluasi(array $detailRow): array
    {
        $tagihan = $this->tagihanKas->cariById(
            (int) $detailRow['id_tagihan']
        );

        if ($tagihan === null) {
            throw new InvalidArgumentException('Tagihan kas tidak ditemukan.');
        }

        $totalAkumulasi = $this->totalSudahDibayar(
            (int) $detailRow['id_mahasiswa'],
            (int) $detailRow['id_tagihan']
        );

        $nominalTagihan = (float) $tagihan['nominal'];
        $sisa = max(0, $nominalTagihan - $totalAkumulasi);

        return [
            'judul_tagihan' => $tagihan['judul_tagihan'],
            'nominal_tagihan' => $nominalTagihan,
            'total_terbayar' => $totalAkumulasi,
            'sisa_tagihan' => $sisa,
            'status_otomatis' => $totalAkumulasi >= $nominalTagihan
                ? 'lunas'
                : 'belum_lunas',
        ];
    }

    /**
     * Magic method __call menangani pemanggilan method yang tidak tersedia langsung.
     * Contohnya hitungRingkasan() dan hitungRingkasan('lunas').
     */
    public function __call(string $name, array $arguments)
    {
        if ($name !== 'hitungRingkasan') {
            throw new BadMethodCallException(
                "Method '{$name}' tidak dikenali pada kelas Pembayaran."
            );
        }

        if (count($arguments) === 0) {
            return $this->ringkasanStatistik();
        }

        if (count($arguments) === 1 && is_string($arguments[0])) {
            $status = $arguments[0];

            if (!in_array($status, ['lunas', 'belum_lunas'], true)) {
                throw new InvalidArgumentException(
                    "Argumen status pada hitungRingkasan() harus 'lunas' atau 'belum_lunas'."
                );
            }

            $stmt = $this->db->prepare(
                "SELECT COUNT(*) FROM pembayaran WHERE status = :status"
            );

            $stmt->execute([':status' => $status]);

            return (int) $stmt->fetchColumn();
        }

        throw new InvalidArgumentException(
            'Jumlah atau tipe argumen untuk hitungRingkasan() tidak valid.'
        );
    }
}
