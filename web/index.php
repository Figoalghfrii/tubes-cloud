<?php
require 'koneksi.php';
$user = wajib_login();

header_halaman('Menu Utama', $user);
?>
<p>Selamat datang, <b><?= aman($user['nama']) ?></b>.</p>
<table>
  <tr><th>Web server</th><td>Server <?= NOMOR_SERVER ?> (<?= aman(gethostname()) ?>)</td></tr>
  <tr><th>Database server</th><td><?= aman(DB_HOST) ?></td></tr>
  <tr><th>Waktu</th><td><?= aman(db()->query('SELECT NOW()')->fetchColumn()) ?> (dari database)</td></tr>
</table>
<p>Refresh halaman ini beberapa kali. Nomor server akan berganti, tetapi login tetap aktif.</p>
<?php footer_halaman();
