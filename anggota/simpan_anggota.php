<?php
include "../inc/koneksi.php";

$id      = $_POST['id_anggota'];
$nama  = mysqli_real_escape_string($koneksi, $_POST['nama_anggota']);
$alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$notlp   = $_POST['notlp'];
$email   = $_POST['email'];
$user  = mysqli_real_escape_string($koneksi, $_POST['username']);
$pass    = $_POST['password'];




// PROSES HASHING PASSWORD (WAJIB)
$password_aman = password_hash($pass, PASSWORD_DEFAULT);

$query = "INSERT INTO tbl_anggota (id_anggota, nama_anggota, alamat, no_telp, email, username, password, level) 
          VALUES ('$id', '$nama', '$alamat', '$notlp', '$email', '$user', '$password_aman', 'Anggota')";

$simpan = mysqli_query($koneksi, $query);

if ($simpan) {
    echo "<script>alert('Member Berhasil Didaftarkan!'); window.location='../dashboard.php?page=anggota';</script>";
} else {
    echo "<script>alert('Gagal Simpan Data!'); window.history.back();</script>";
}
?>