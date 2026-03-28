<?php
session_start();
include "../inc/koneksi.php";

// 1. Ambil & Sanitasi SEMUA data dari form
$id    = mysqli_real_escape_string($koneksi, $_POST['id_anggota']);
$nama  = mysqli_real_escape_string($koneksi, $_POST['nama_anggota']);
$user  = mysqli_real_escape_string($koneksi, $_POST['username']);
$telp  = mysqli_real_escape_string($koneksi, $_POST['notlp']); // Tambahan
$email = mysqli_real_escape_string($koneksi, $_POST['email']); // Tambahan
$alamat= mysqli_real_escape_string($koneksi, $_POST['alamat']); // Tambahan
$pass  = $_POST['password'];

$id_user_login = $_SESSION['id_anggota'];
$level_user    = $_SESSION['level'];

if ($level_user === 'Admin' || $id === $id_user_login) {

    // 2. Update SEMUA kolom yang ada
    $query_update = "UPDATE tbl_anggota SET 
                     nama_anggota = '$nama',
                     username     = '$user',
                     notlp        = '$telp',
                     email        = '$email',
                     alamat       = '$alamat'
                     WHERE id_anggota = '$id'";
    
    mysqli_query($koneksi, $query_update);

    // 3. Update password (hanya jika diisi)
    if (!empty($pass)) {
        $password_baru = password_hash($pass, PASSWORD_DEFAULT);
        mysqli_query($koneksi, "UPDATE tbl_anggota SET password = '$password_baru' WHERE id_anggota = '$id'");
    }

    // Redirect sesuai level
    if ($level_user === 'Admin') {
        echo "<script>alert('Data Berhasil Diupdate!'); window.location='../dashboard.php?page=anggota';</script>";
    } else {
        echo "<script>alert('Profil Berhasil Diperbarui!'); window.location='../dashboard.php?page=profile';</script>";
    }

} else {
    echo "<script>alert('Akses Ilegal!'); window.location='../index.php';</script>";
}
?>