<?php
require 'koneksi.php';

$tiket = $_COOKIE[NAMA_COOKIE] ?? '';
if (is_string($tiket)) {
    db()->prepare('DELETE FROM sesi_login WHERE tiket = ?')->execute([hash('sha256', $tiket)]);
}
setcookie(NAMA_COOKIE, '', ['path' => '/', 'expires' => 1]);
header('Location: login.php');
