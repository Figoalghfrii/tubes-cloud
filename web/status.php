<?php
// Dibuka oleh Load Balancer untuk memeriksa apakah web server ini hidup.
require 'config.php';
header('Content-Type: text/plain');
echo 'SERVER ' . NOMOR_SERVER . "\n";
