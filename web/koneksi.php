<?php
// Dipakai oleh semua halaman: koneksi database, cek login, dan tampilan.
require_once __DIR__ . '/config.php';

const NAMA_COOKIE = 'tiket_login';

// Membuka koneksi ke database server
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAMA . ';charset=utf8mb4',
                DB_USER,
                DB_PASSWORD,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_TIMEOUT => 5,
                ]
            );
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            exit('Server ' . NOMOR_SERVER . ' gagal terhubung ke database.');
        }
    }
    return $pdo;
}

// Mencegah kode HTML dari input pengguna ikut dijalankan browser
function aman(?string $teks): string
{
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

// Mencari siapa yang sedang login. Tiket login disimpan di database,
// sehingga web-1 dan web-2 sama-sama mengenali pengguna yang sama.
function pengguna(): ?array
{
    $tiket = $_COOKIE[NAMA_COOKIE] ?? '';
    if (!is_string($tiket) || $tiket === '') {
        return null;
    }
    $q = db()->prepare(
        'SELECT a.* FROM sesi_login s JOIN anggota a ON a.id = s.anggota_id
         WHERE s.tiket = ? AND s.berlaku_sampai > NOW()'
    );
    $q->execute([hash('sha256', $tiket)]);
    return $q->fetch() ?: null;
}

// Halaman yang memanggil fungsi ini hanya bisa dibuka setelah login
function wajib_login(): array
{
    $user = pengguna();
    if ($user === null) {
        header('Location: login.php');
        exit;
    }
    return $user;
}

function header_halaman(string $judul, ?array $user = null): void
{
    header('Cache-Control: no-store');
    ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="data:,">
<title><?= aman($judul) ?> - Tubes Komputasi Awan</title>
<style><?php readfile(__DIR__ . '/gaya.css'); ?></style>
</head>
<body class="server-<?= NOMOR_SERVER ?>">
<header>
  <strong>Tubes Komputasi Awan</strong>
  <?php if ($user): ?>
  <nav>
    <a href="index.php">Menu Utama</a>
    <a href="anggota.php">Anggota</a>
    <a href="bukutamu.php">Buku Tamu</a>
    <a href="logout.php">Keluar</a>
  </nav>
  <?php endif; ?>
</header>
<div class="penanda">Dilayani oleh <b>SERVER <?= NOMOR_SERVER ?></b></div>
<main>
<h1><?= aman($judul) ?></h1>
<?php
}

function footer_halaman(): void
{
    echo "</main>\n</body>\n</html>";
}
