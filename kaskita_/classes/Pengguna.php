<?php
declare(strict_types=1);

/**
 * Class induk untuk semua jenis pengguna.
 * Kata kunci abstract menunjukkan bahwa class ini menjadi kerangka,
 * bukan class yang dibuat menjadi objek secara langsung.
 */
abstract class Pengguna
{
    // protected: data dapat digunakan oleh class ini dan class turunannya.
    protected string $idPengguna;
    protected string $nama;
    // static: satu tempat penyimpanan log yang dimiliki class, bukan tiap objek.
    public static array $logObjek = [];

    // Constructor otomatis dijalankan ketika objek class turunan dibuat.
    public function __construct(string $idPengguna, string $nama)
    {
        $this->setIdPengguna($idPengguna);
        $this->setNama($nama);
        self::$logObjek[] = "[Pengguna] Objek '{$this->nama}' diinisialisasi.";
    }

    // Setter mengatur nilai properti melalui validasi, bukan mengubahnya sembarangan.
    public function setIdPengguna(string $idPengguna): void
    {
        $idPengguna = trim($idPengguna);
        if ($idPengguna === '') {
            throw new InvalidArgumentException('ID pengguna tidak boleh kosong.');
        }
        $this->idPengguna = $idPengguna;
    }

    // Nama juga divalidasi melalui setter agar tidak berisi teks kosong.
    public function setNama(string $nama): void
    {
        $nama = trim($nama);
        if ($nama === '') {
            throw new InvalidArgumentException('Nama pengguna tidak boleh kosong.');
        }
        $this->nama = $nama;
    }

    // Getter memberikan akses terkontrol untuk membaca nilai properti.
    public function getIdPengguna(): string
    {
        return $this->idPengguna;
    }

    // Getter nama dipakai ketika identitas pengguna perlu ditampilkan.
    public function getNama(): string
    {
        return $this->nama;
    }

    // final: method ini tidak boleh ditimpa (override) oleh class turunan.
    final public function identitasBaku(): string
    {
        return "{$this->idPengguna} - {$this->nama}";
    }

    // Setiap class turunan wajib membuat versi ringkasan perannya sendiri.
    abstract public function ringkasanPeran(): string;

    // Destructor berjalan saat objek dilepas atau request PHP berakhir.
    public function __destruct()
    {
        self::$logObjek[] = "[Pengguna] Objek '{$this->nama}' selesai digunakan (__destruct).";
    }
}
