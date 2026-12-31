<?php
require 'koneksi.php';
$user = wajib_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isi = trim((string) ($_POST['isi'] ?? ''));
    if ($isi !== '') {
        // Kolom "server" mencatat web server mana yang menyimpan pesan
        $q = db()->prepare('INSERT INTO buku_tamu (nama, isi, server) VALUES (?, LEFT(?, 255), ?)');
        $q->execute([$user['nama'], $isi, NOMOR_SERVER]);
    }
    header('Location: bukutamu.php');
    exit;
}
$pesan = db()->query('SELECT * FROM buku_tamu ORDER BY id DESC LIMIT 20')->fetchAll();

header_halaman('Buku Tamu', $user);
?>
<form method="post">
  <label for="isi">Tulis pesan</label>
  <textarea id="isi" name="isi" rows="2" maxlength="255" required></textarea>
  <button>Kirim</button>
</form>
<table>
  <tr><th>Nama</th><th>Pesan</th><th>Disimpan lewat</th><th>Waktu</th></tr>
  <?php foreach ($pesan as $p): ?>
  <tr>
    <td><?= aman($p['nama']) ?></td><td><?= aman($p['isi']) ?></td>
    <td>Server <?= (int) $p['server'] ?></td><td><?= aman($p['waktu']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<?php footer_halaman();
