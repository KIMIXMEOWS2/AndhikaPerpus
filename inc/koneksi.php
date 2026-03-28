<?php 
$host = 'localhost'; 
$user = 'root'; 
$pass = '';
$db = 'db_perpus_xirpl1_19'; 
$koneksi = mysqli_connect($host, $user, $pass, $db); 
if (!$koneksi) { die('Koneksi gagal: ' . mysqli_connect_error()); }
?>