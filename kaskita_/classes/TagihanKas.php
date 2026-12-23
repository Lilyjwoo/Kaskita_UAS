<?php
declare(strict_types=1);

/** Mengelola data tagihan kas dan mengevaluasi status pembayarannya. */
class TagihanKas
{
    // Encapsulation: koneksi database dan batas nominal dikelola dari dalam class.
    private PDO $db;
    private float $batasMaksimalNominal = 10000000.0;

    // Constructor menerima koneksi database saat object dibuat.
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** Menambahkan tagihan kas baru. */
    public function tambah(
        string $judulTagihan,
        float $nominal,
        string $jatuhTempo
    ): bool {
        $judulTagihan = trim($judulTagihan);

        if ($judulTagihan === '') {
            throw new InvalidArgumentException('Judul tagihan tidak boleh kosong.');
        }

        if ($nominal <= 0 || $nominal > $this->batasMaksimalNominal) {
            throw new InvalidArgumentException('Nominal tagihan tidak valid.');
        }

        if (!$this->tanggalValid($jatuhTempo)) {
            throw new InvalidArgumentException('Tanggal jatuh tempo tidak valid.');
        }

        $stmt = $this->db->prepare(
            "INSERT INTO tagihan_kas (judul_tagihan, nominal, jatuh_tempo)
             VALUES (:judul, :nominal, :jatuh_tempo)"
        );

        return $stmt->execute([
            ':judul' => $judulTagihan,
            ':nominal' => $nominal,
            ':jatuh_tempo' => $jatuhTempo,
        ]);
    }

    /** Mengubah data tagihan sekaligus menyesuaikan status pembayaran. */
    public function ubah(
        int $idTagihan,
        string $judulTagihan,
        float $nominal,
        string $jatuhTempo
    ): bool {
        $judulTagihan = trim($judulTagihan);

        if ($idTagihan <= 0) {
            throw new InvalidArgumentException('ID tagihan tidak valid.');
        }

        if ($judulTagihan === '') {
            throw new InvalidArgumentException('Judul tagihan tidak boleh kosong.');
        }

        if ($nominal <= 0 || $nominal > $this->batasMaksimalNominal) {
            throw new InvalidArgumentException('Nominal tagihan tidak valid.');
        }

        if (!$this->tanggalValid($jatuhTempo)) {
            throw new InvalidArgumentException('Tanggal jatuh tempo tidak valid.');
        }

        try {
            $this->db->beginTransaction();

            // Mengambil mahasiswa yang memiliki riwayat pembayaran pada tagihan ini.
            $stmtMahasiswa = $this->db->prepare(
                "SELECT DISTINCT id_mahasiswa
                 FROM pembayaran
                 WHERE id_tagihan = :id_tagihan"
            );

            $stmtMahasiswa->execute([
                ':id_tagihan' => $idTagihan,
            ]);

            $daftarIdMahasiswa = $stmtMahasiswa->fetchAll(PDO::FETCH_COLUMN);

            // Memperbarui data tagihan.
            $stmtUpdate = $this->db->prepare(
                "UPDATE tagihan_kas
                 SET judul_tagihan = :judul,
                     nominal = :nominal,
                     jatuh_tempo = :jatuh_tempo
                 WHERE id_tagihan = :id_tagihan"
            );

            $stmtUpdate->execute([
                ':judul' => $judulTagihan,
                ':nominal' => $nominal,
                ':jatuh_tempo' => $jatuhTempo,
                ':id_tagihan' => $idTagihan,
            ]);

            // Menyiapkan query untuk menghitung total pembayaran setiap mahasiswa.
            $stmtTotal = $this->db->prepare(
                "SELECT COALESCE(SUM(jumlah_bayar), 0)
                 FROM pembayaran
                 WHERE id_mahasiswa = :id_mahasiswa
                   AND id_tagihan = :id_tagihan"
            );

            // Menyiapkan query untuk memperbarui status seluruh transaksi mahasiswa.
            $stmtStatus = $this->db->prepare(
                "UPDATE pembayaran
                 SET status = :status
                 WHERE id_mahasiswa = :id_mahasiswa
                   AND id_tagihan = :id_tagihan"
            );

            foreach ($daftarIdMahasiswa as $idMahasiswa) {
                $idMahasiswa = (int) $idMahasiswa;

                $stmtTotal->execute([
                    ':id_mahasiswa' => $idMahasiswa,
                    ':id_tagihan' => $idTagihan,
                ]);

                $totalTerbayar = (float) $stmtTotal->fetchColumn();

                // Status mengikuti nominal tagihan terbaru.
                $status = $totalTerbayar >= $nominal
                    ? 'lunas'
                    : 'belum_lunas';

                $stmtStatus->execute([
                    ':status' => $status,
                    ':id_mahasiswa' => $idMahasiswa,
                    ':id_tagihan' => $idTagihan,
                ]);
            }

            $this->db->commit();

            return true;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    /** Menghapus tagihan yang belum memiliki riwayat pembayaran. */
    public function hapus(int $idTagihan): bool
    {
        if ($idTagihan <= 0) {
            throw new InvalidArgumentException('ID tagihan tidak valid.');
        }

        $stmtCek = $this->db->prepare(
            "SELECT COUNT(*)
             FROM pembayaran
             WHERE id_tagihan = :id_tagihan"
        );

        $stmtCek->execute([
            ':id_tagihan' => $idTagihan,
        ]);

        if ((int) $stmtCek->fetchColumn() > 0) {
            throw new RuntimeException(
                'Tagihan tidak dapat dihapus karena sudah memiliki riwayat pembayaran.'
            );
        }

        $stmtHapus = $this->db->prepare(
            "DELETE FROM tagihan_kas
             WHERE id_tagihan = :id_tagihan"
        );

        return $stmtHapus->execute([
            ':id_tagihan' => $idTagihan,
        ]);
    }

    /** Memeriksa apakah tanggal benar-benar valid. */
    private function tanggalValid(string $tanggal): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            return false;
        }

        [$tahun, $bulan, $hari] = array_map('intval', explode('-', $tanggal));

        return checkdate($bulan, $hari, $tahun);
    }

    /** Mengambil seluruh data tagihan kas. */
    public function semua(): array
    {
        $stmt = $this->db->query(
            "SELECT *
             FROM tagihan_kas
             ORDER BY id_tagihan DESC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Mengambil satu data tagihan berdasarkan ID. */
    public function cariById(int $idTagihan): ?array
    {
        if ($idTagihan <= 0) {
            return null;
        }

        $stmt = $this->db->prepare(
            "SELECT *
             FROM tagihan_kas
             WHERE id_tagihan = :id_tagihan
             LIMIT 1"
        );

        $stmt->execute([
            ':id_tagihan' => $idTagihan,
        ]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data ?: null;
    }

    /**
     * Menghitung sisa tagihan dan status pembayaran.
     * Validasi ini digunakan untuk memastikan pembayaran baru
     * tidak melebihi nominal tagihan.
     */
    public function evaluasiPembayaranDari(
        Pembayaran $pembayaran,
        int $idTagihan,
        float $totalTerbayar
    ): array {
        $tagihan = $this->cariById($idTagihan);

        if ($tagihan === null) {
            throw new RuntimeException('Data tagihan tidak ditemukan.');
        }

        $nominalTagihan = (float) $tagihan['nominal'];

        if ($totalTerbayar < 0) {
            throw new InvalidArgumentException('Total pembayaran tidak valid.');
        }

        if ($totalTerbayar > $this->batasMaksimalNominal) {
            throw new InvalidArgumentException('Total pembayaran melebihi batas maksimal.');
        }

        if ($totalTerbayar > $nominalTagihan) {
            throw new InvalidArgumentException(
                'Total pembayaran tidak boleh melebihi nominal tagihan.'
            );
        }

        $sisaTagihan = max(0, $nominalTagihan - $totalTerbayar);

        $statusOtomatis = $sisaTagihan <= 0.001
            ? 'lunas'
            : 'belum_lunas';

        return [
            'nominal_tagihan' => $nominalTagihan,
            'total_terbayar' => $totalTerbayar,
            'sisa_tagihan' => $sisaTagihan,
            'status_otomatis' => $statusOtomatis,
        ];
    }
}
