<?php
declare(strict_types=1);

require_once __DIR__ . '/Pengguna.php';

/** Mengelola identitas dan data mahasiswa di database. */
class Mahasiswa extends Pengguna
{
    // Kelas dan koneksi database dikelola melalui method di dalam class.
    private string $kelas;
    private ?PDO $db;

    public function __construct(string $nim = '000000', string $nama = 'Mahasiswa', string $kelas = '3A', ?PDO $db = null)
    {
        parent::__construct($nim, $nama);
        $this->kelas = trim($kelas) !== '' ? trim($kelas) : '3A';
        $this->db = $db;
    }

    // Getter mengambil kelas mahasiswa.
    public function getKelas(): string
    {
        return $this->kelas;
    }

    // Menampilkan ringkasan identitas dan peran mahasiswa.
    public function ringkasanPeran(): string
    {
        return "Mahasiswa Kelas {$this->kelas}: {$this->identitasBaku()} — Membayar dan memantau status tagihan kas.";
    }

    // Menambahkan mahasiswa setelah memeriksa data yang dimasukkan.
    public function tambah(string $nim, string $nama, string $kelas): bool
    {
        if ($this->db === null) {
            throw new RuntimeException('Koneksi database belum diatur pada model Mahasiswa.');
        }

        $nim = trim($nim);
        $nama = trim($nama);
        $kelas = trim($kelas);

        if ($nim === '' || $nama === '' || $kelas === '') {
            throw new InvalidArgumentException('NIM, nama mahasiswa, dan kelas wajib diisi.');
        }

        $cek = $this->db->prepare("SELECT COUNT(*) FROM mahasiswa WHERE nim = :nim");
        $cek->execute([':nim' => $nim]);

        if ((int) $cek->fetchColumn() > 0) {
            throw new InvalidArgumentException("NIM '{$nim}' sudah terdaftar di sistem.");
        }

        $stmt = $this->db->prepare("INSERT INTO mahasiswa (nim, nama, kelas) VALUES (:nim, :nama, :kelas)");

        return $stmt->execute([
            ':nim'   => $nim,
            ':nama'  => $nama,
            ':kelas' => $kelas,
        ]);
    }

    // Mengubah data mahasiswa berdasarkan ID.
    public function ubah(int $idMahasiswa, string $nim, string $nama, string $kelas): bool
    {
        if ($this->db === null) {
            throw new RuntimeException('Koneksi database belum diatur pada model Mahasiswa.');
        }

        $nim = trim($nim);
        $nama = trim($nama);
        $kelas = trim($kelas);

        if ($idMahasiswa <= 0 || $nim === '' || $nama === '' || $kelas === '') {
            throw new InvalidArgumentException('ID, NIM, nama mahasiswa, dan kelas wajib diisi dengan benar.');
        }

        // Memastikan NIM tidak digunakan oleh mahasiswa lain.
        $cek = $this->db->prepare(
            "SELECT COUNT(*) FROM mahasiswa WHERE nim = :nim AND id_mahasiswa != :id"
        );
        $cek->execute([
            ':nim' => $nim,
            ':id'  => $idMahasiswa,
        ]);

        if ((int) $cek->fetchColumn() > 0) {
            throw new InvalidArgumentException("NIM '{$nim}' sudah digunakan mahasiswa lain.");
        }

        $stmt = $this->db->prepare(
            "UPDATE mahasiswa
             SET nim = :nim, nama = :nama, kelas = :kelas
             WHERE id_mahasiswa = :id"
        );

        return $stmt->execute([
            ':nim'   => $nim,
            ':nama'  => $nama,
            ':kelas' => $kelas,
            ':id'    => $idMahasiswa,
        ]);
    }


    // Menghapus mahasiswa jika belum memiliki riwayat pembayaran.
    public function hapus(int $idMahasiswa): bool
    {
        if ($this->db === null) {
            throw new RuntimeException('Koneksi database belum diatur pada model Mahasiswa.');
        }

        if ($idMahasiswa <= 0) {
            throw new InvalidArgumentException('ID mahasiswa tidak valid.');
        }

        // Memeriksa apakah mahasiswa masih memiliki riwayat pembayaran.
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM pembayaran WHERE id_mahasiswa = :id"
        );

        $stmt->execute([':id' => $idMahasiswa]);

        $jumlahPembayaran = (int) $stmt->fetchColumn();

        // Menolak penghapusan jika masih ada transaksi pembayaran.
        if ($jumlahPembayaran > 0) {
            throw new RuntimeException(
                'Mahasiswa tidak dapat dihapus karena masih memiliki riwayat pembayaran.'
            );
        }

        // Menghapus data mahasiswa jika tidak memiliki riwayat pembayaran.
        $stmt = $this->db->prepare(
            "DELETE FROM mahasiswa WHERE id_mahasiswa = :id"
        );

        return $stmt->execute([':id' => $idMahasiswa]);
    }


    // Mengambil seluruh mahasiswa untuk ditampilkan pada halaman.
    public function semua(): array
    {
        if ($this->db === null) {
            return [];
        }

        $stmt = $this->db->query(
            "SELECT id_mahasiswa, nim, nama, kelas FROM mahasiswa ORDER BY nama ASC"
        );

        return $stmt->fetchAll();
    }

    // Mencari mahasiswa berdasarkan ID.
    public function cariById(int $idMahasiswa): ?array
    {
        if ($this->db === null) {
            return null;
        }

        $stmt = $this->db->prepare(
            "SELECT id_mahasiswa, nim, nama, kelas FROM mahasiswa WHERE id_mahasiswa = :id"
        );
        $stmt->execute([':id' => $idMahasiswa]);

        $row = $stmt->fetch();

        return $row ?: null;
    }
}
