<?php
require 'koneksi.php';

if (pengguna()) {
    header('Location: index.php');
    exit;
}

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q = db()->prepare('SELECT * FROM anggota WHERE username = ?');
    $q->execute([trim((string) ($_POST['username'] ?? ''))]);
    $anggota = $q->fetch();

    if ($anggota && password_verify((string) ($_POST['password'] ?? ''), (string) $anggota['password'])) {
        // Login benar: buat tiket acak, simpan di database, titipkan ke browser
        $tiket = bin2hex(random_bytes(32));
        $q = db()->prepare(
            'INSERT INTO sesi_login (tiket, anggota_id, berlaku_sampai)
             VALUES (?, ?, NOW() + INTERVAL 2 HOUR)'
        );
        $q->execute([hash('sha256', $tiket), $anggota['id']]);
        setcookie(NAMA_COOKIE, $tiket, ['path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
        header('Location: index.php');
        exit;
    }
    $pesan = 'Username atau password salah.';
}

header_halaman('Login');
?>
<?php if ($pesan): ?><p class="salah"><?= aman($pesan) ?></p><?php endif; ?>
<form method="post">
  <label for="username">Username</label>
  <input id="username" name="username" required autofocus>
  <label for="password">Password</label>
  <input id="password" name="password" type="password" required>
  <button>Masuk</button>
</form>
<?php footer_halaman();
