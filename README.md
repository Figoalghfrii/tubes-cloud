# Tugas Besar Komputasi Awan

Website profil kelompok di AWS: 1 Application Load Balancer, 2 web server EC2, dan 1 database server EC2.

- `web/` : kode website (disalin ke `/var/www/html` di web-1 dan web-2)
- `database/setup.sql` : database, tabel, dan data awal
- `alat/atur_password.php` : mengisi password login anggota

Password database hanya ada di `web/config.php` pada server dan tidak disimpan di repository ini.
