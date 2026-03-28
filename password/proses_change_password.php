<?php
session_start();
include "../inc/koneksi.php";

if (isset($_POST['password_baru'])) {
    $id_user = $_SESSION['id_anggota']; // ID diambil dari session, BUKAN dari URL/Post
    $pass_baru = $_POST['password_baru'];
    $konfirmasi = $_POST['konfirmasi_password'];

    // 1. Cek apakah password dan konfirmasi cocok
    if ($pass_baru !== $konfirmasi) {
        echo "<script>alert('Password tidak cocok! Silakan ulangi.'); window.history.back();</script>";
        exit;
    }

    // 2. Hash password
    $password_aman = password_hash($pass_baru, PASSWORD_DEFAULT);

    // 3. Update ke database
    $update = mysqli_query($koneksi, "UPDATE tbl_anggota SET password = '$password_aman' WHERE id_anggota = '$id_user'");

    if ($update) {
        echo "<script>alert('Password Berhasil Diganti!'); window.location='../dashboard.php?page=profile';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate password.'); window.history.back();</script>";
    }
}
?>