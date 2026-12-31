<?php
// Salin file ini menjadi config.php di SETIAP web server, lalu sesuaikan isinya.
// config.php yang asli JANGAN di-upload ke GitHub karena berisi password.

const NOMOR_SERVER = 1;                  // web-1 isi 1, web-2 isi 2
const DB_HOST      = '172.31.0.0';       // private IP instance database
const DB_NAMA      = 'tubes_cloud';
const DB_USER      = 'webuser';
const DB_PASSWORD  = 'GANTI_PASSWORD';   // sama dengan password webuser di MySQL
