<?php
declare(strict_types=1);

// Menyiapkan session, class, koneksi database, dan data untuk halaman.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Bendahara.php';
require_once __DIR__ . '/../classes/Mahasiswa.php';
require_once __DIR__ . '/../classes/TagihanKas.php';
require_once __DIR__ . '/../classes/Pembayaran.php';

/** Mengamankan teks sebelum ditampilkan ke HTML. */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Mengubah angka ke format mata uang Rupiah. */
function rupiah(float|int|string|null $angka): string
{
    return 'Rp ' . number_format((float) ($angka ?? 0), 0, ',', '.');
}

/** Mengarahkan pengguna ke halaman tertentu. */
function redirectTo(string $path): void
{
    header('Location: ' . $path);
    exit;
}

// Membuat token keamanan untuk memeriksa pengiriman form.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$pesanSukses = (string) ($_SESSION['flash_success'] ?? '');
$pesanError = (string) ($_SESSION['flash_error'] ?? '');

unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$bendaharaAktif = new Bendahara(
    'BND-01',
    'Bendahara Kelompok 6',
    'Bendahara Kelas 3A'
);

$database = null;
$pdo = null;
$mahasiswaModel = null;
$tagihanModel = null;
$pembayaranModel = null;

$daftarMahasiswa = [];
$daftarTagihan = [];
$daftarPembayaran = [];
$semuaPembayaran = [];

$statistik = [
    'total_kas' => 0,
    'total_transaksi' => 0,
    'jumlah_tagihan' => 0,
    'jumlah_pembayaran_masuk' => 0,
];

// Membuat koneksi database dan objek model.
try {
    $database = new Database();
    $pdo = $database->getKoneksi();

    $mahasiswaModel = new Mahasiswa(
        '000000',
        'Master Mahasiswa',
        '3A',
        $pdo
    );

    $tagihanModel = new TagihanKas($pdo);
    $pembayaranModel = new Pembayaran($pdo, $tagihanModel);

} catch (PDOException $exception) {
    $pesanError = 'Koneksi database gagal. Pastikan Apache dan MySQL aktif serta database db_kaskita_ sudah dibuat.';
}

// Memproses form yang dikirim menggunakan metode POST.
if (
    ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'
    && $pembayaranModel !== null
) {
    $aksi = (string) ($_POST['aksi'] ?? '');
    $idBayarUntukRedirect = (int) ($_POST['id_bayar'] ?? 0);

    try {
        // Memeriksa token keamanan sebelum memproses form.
        $token = (string) ($_POST['csrf_token'] ?? '');

        if (!hash_equals($_SESSION['csrf_token'], $token)) {
            throw new RuntimeException(
                'Token keamanan tidak valid. Muat ulang halaman lalu coba kembali.'
            );
        }

        // Memanggil method model sesuai tindakan yang dipilih pada form.
        switch ($aksi) {
            case 'tambah_mahasiswa':
                $mahasiswaModel->tambah(
                    (string) ($_POST['nim'] ?? ''),
                    (string) ($_POST['nama'] ?? ''),
                    (string) ($_POST['kelas'] ?? '')
                );

                $_SESSION['flash_success'] = 'Data mahasiswa berhasil ditambahkan.';
                $tujuan = '../pages/mahasiswa.php';
                break;

            case 'ubah_mahasiswa':
                $mahasiswaModel->ubah(
                    (int) ($_POST['id_mahasiswa'] ?? 0),
                    (string) ($_POST['nim'] ?? ''),
                    (string) ($_POST['nama'] ?? ''),
                    (string) ($_POST['kelas'] ?? '')
                );

                $_SESSION['flash_success'] = 'Data mahasiswa berhasil diperbarui.';
                $tujuan = '../pages/mahasiswa.php';
                break;

            case 'hapus_mahasiswa':
                $mahasiswaModel->hapus(
                    (int) ($_POST['id_mahasiswa'] ?? 0)
                );

                $_SESSION['flash_success'] = 'Data mahasiswa berhasil dihapus.';
                $tujuan = '../pages/mahasiswa.php';
                break;

            case 'tambah_tagihan':
                $tagihanModel->tambah(
                    (string) ($_POST['judul_tagihan'] ?? ''),
                    (float) ($_POST['nominal'] ?? 0),
                    (string) ($_POST['jatuh_tempo'] ?? '')
                );

                $_SESSION['flash_success'] = 'Jenis tagihan kas berhasil ditambahkan.';
                $tujuan = '../pages/tagihan.php';
                break;

            case 'ubah_tagihan':
                $tagihanModel->ubah(
                    (int) ($_POST['id_tagihan'] ?? 0),
                    (string) ($_POST['judul_tagihan'] ?? ''),
                    (float) ($_POST['nominal'] ?? 0),
                    (string) ($_POST['jatuh_tempo'] ?? '')
                );

                $_SESSION['flash_success'] = 'Data tagihan berhasil diperbarui.';
                $tujuan = '../pages/tagihan.php';
                break;

            case 'hapus_tagihan':
                $tagihanModel->hapus(
                    (int) ($_POST['id_tagihan'] ?? 0)
                );

                $_SESSION['flash_success'] = 'Data tagihan berhasil dihapus.';
                $tujuan = '../pages/tagihan.php';
                break;

            case 'tambah':
                $hasil = $pembayaranModel->tambah(
                    (int) ($_POST['id_mahasiswa'] ?? 0),
                    (int) ($_POST['id_tagihan'] ?? 0),
                    (string) ($_POST['tanggal_bayar'] ?? ''),
                    (float) ($_POST['jumlah_bayar'] ?? 0),
                    (string) ($_POST['keterangan'] ?? '')
                );

                $labelStatus = $hasil['status_otomatis'] === 'lunas'
                    ? 'LUNAS'
                    : 'BELUM LUNAS';

                $_SESSION['flash_success'] =
                    'Pembayaran berhasil dicatat. Status otomatis: '
                    . $labelStatus . '.';

                $tujuan = '../pages/riwayat.php';
                break;

            case 'ubah':
                $hasil = $pembayaranModel->ubah(
                    $idBayarUntukRedirect,
                    (int) ($_POST['id_mahasiswa'] ?? 0),
                    (int) ($_POST['id_tagihan'] ?? 0),
                    (string) ($_POST['tanggal_bayar'] ?? ''),
                    (float) ($_POST['jumlah_bayar'] ?? 0),
                    (string) ($_POST['keterangan'] ?? '')
                );

                $labelStatus = $hasil['status_otomatis'] === 'lunas'
                    ? 'LUNAS'
                    : 'BELUM LUNAS';

                $_SESSION['flash_success'] =
                    'Perubahan pembayaran berhasil disimpan. Status otomatis: '
                    . $labelStatus . '.';

                $tujuan = '../pages/riwayat.php';
                break;

            case 'hapus':
                $pembayaranModel->hapus($idBayarUntukRedirect);

                $_SESSION['flash_success'] = 'Data pembayaran berhasil dihapus.';
                $tujuan = '../pages/riwayat.php';
                break;

            default:
                throw new InvalidArgumentException(
                    'Jenis tindakan tidak dikenal.'
                );
        }

    } catch (InvalidArgumentException | RuntimeException $exception) {
        $_SESSION['flash_error'] = $exception->getMessage();

        $tujuan = match ($aksi) {
            'tambah_mahasiswa', 'ubah_mahasiswa', 'hapus_mahasiswa'
                => '../pages/mahasiswa.php',

            'tambah_tagihan', 'ubah_tagihan', 'hapus_tagihan'
                => '../pages/tagihan.php',

            'ubah' => '../pages/pembayaran.php?edit=' . $idBayarUntukRedirect,
            'tambah' => '../pages/pembayaran.php',

            default => '../pages/riwayat.php',
        };

    } catch (PDOException $exception) {
        $_SESSION['flash_error'] =
            'Data tidak dapat diproses. Periksa kembali data yang dipilih dan hubungan antar tabel.';

        $tujuan = match ($aksi) {
            'tambah_mahasiswa', 'ubah_mahasiswa', 'hapus_mahasiswa'
                => '../pages/mahasiswa.php',

            'tambah_tagihan', 'ubah_tagihan', 'hapus_tagihan'
                => '../pages/tagihan.php',

            default => '../pages/riwayat.php',
        };

    } catch (Throwable $exception) {
        $_SESSION['flash_error'] =
            'Terjadi kesalahan sistem. Silakan periksa kembali data dan konfigurasi aplikasi.';

        $tujuan = '../index.php';
    }

    // Mengarahkan ulang halaman agar form tidak terkirim kembali saat browser di-refresh.
    redirectTo($tujuan);
}

// Mengambil data dari database untuk ditampilkan pada halaman.
if (
    $mahasiswaModel !== null
    && $tagihanModel !== null
    && $pembayaranModel !== null
) {
    try {
        $daftarMahasiswa = $mahasiswaModel->semua();
        $daftarTagihan = $tagihanModel->semua();

        // Mengambil seluruh pembayaran untuk kebutuhan dashboard.
        $semuaPembayaran = $pembayaranModel->semua();

        // Mengambil pembayaran sesuai pencarian dan filter halaman.
        $daftarPembayaran = $pembayaranModel->semua(
            trim((string) ($_GET['q'] ?? '')),
            trim((string) ($_GET['status'] ?? ''))
        );

        // Mengambil ringkasan pembayaran.
        $statistik = $pembayaranModel->hitungRingkasan();

        // Menghitung seluruh tagihan yang sudah dibuat.
        $statistik['jumlah_tagihan'] = count($daftarTagihan);

        // Menghitung seluruh transaksi pembayaran yang tercatat.
        $statistik['jumlah_pembayaran_masuk'] = count($semuaPembayaran);

    } catch (Throwable $exception) {
        if ($pesanError === '') {
            $pesanError = 'Data dari database belum dapat dimuat. Periksa struktur tabel database.';
        }
    }
}