<?php
include 'inc/koneksi.php';

if (isset($_POST['register'])) {
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama_anggota']);
    $user     = mysqli_real_escape_string($koneksi, $_POST['username']);
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $telp     = mysqli_real_escape_string($koneksi, $_POST['notlp']);
    $alamat   = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    
    // Enkripsi Password agar aman di database
    $pass     = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $level    = "Anggota"; // Otomatis jadi member

    // 1. Membuat ID Anggota Otomatis (Contoh: AG001)
    $query_id = mysqli_query($koneksi, "SELECT id_anggota FROM tbl_anggota ORDER BY id_anggota DESC LIMIT 1");
    $data     = mysqli_fetch_array($query_id);
    
    if ($data) {
        $no      = substr($data['id_anggota'], 2);
        $next_no = (int)$no + 1;
        $id_baru = "AG" . str_pad($next_no, 3, "0", STR_PAD_LEFT);
    } else {
        $id_baru = "AG001";
    }

    // 2. Cek apakah username sudah dipakai
    $cek_user = mysqli_query($koneksi, "SELECT * FROM tbl_anggota WHERE username = '$user'");
    if (mysqli_num_rows($cek_user) > 0) {
        echo "<script>alert('Username sudah ada, cari yang lain!'); window.history.back();</script>";
    } else {
        // 3. Simpan ke tbl_anggota (8 kolom sesuai database kamu)
        $sql = "INSERT INTO tbl_anggota (id_anggota, nama_anggota, username, password, level, alamat, notlp, email) 
                VALUES ('$id_baru', '$nama', '$user', '$pass', '$level', '$alamat', '$telp', '$email')";
        
        if (mysqli_query($koneksi, $sql)) {
            echo "<script>alert('Registrasi Berhasil! ID kamu: $id_baru'); window.location='login.php';</script>";
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    }
}
?>