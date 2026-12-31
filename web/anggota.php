<?php
require 'koneksi.php';
$user = wajib_login();
$daftar = db()->query('SELECT nama, nim, peran FROM anggota ORDER BY id')->fetchAll();

header_halaman('Profil Anggota Kelompok', $user);
?>
<table>
  <tr><th>Nama</th><th>NIM</th><th>Peran</th></tr>
  <?php foreach ($daftar as $a): ?>
  <tr><td><?= aman($a['nama']) ?></td><td><?= aman($a['nim']) ?></td><td><?= aman($a['peran']) ?></td></tr>
  <?php endforeach; ?>
</table>
<?php footer_halaman();
