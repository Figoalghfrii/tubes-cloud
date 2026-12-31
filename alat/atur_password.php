<?php
// Mengisi password login website untuk semua anggota.
// Cukup dijalankan SEKALI dari terminal web-1:
//   sudo php ~/tubes-cloud/alat/atur_password.php
if (PHP_SAPI !== 'cli') {
    exit;
}
require '/var/www/html/koneksi.php';

echo 'Password login website (minimal 8 karakter): ';
$password = trim((string) fgets(STDIN));
if (strlen($password) < 8) {
    exit("Terlalu pendek, ulangi lagi.\n");
}
$q = db()->prepare('UPDATE anggota SET password = ?');
$q->execute([password_hash($password, PASSWORD_DEFAULT)]);
echo 'Selesai. Password diisi untuk ' . $q->rowCount() . " anggota.\n";
