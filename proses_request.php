<?php
$id_buku = $_GET['id'];
$id_anggota = $_SESSION['id_anggota']; // Pastikan session user sudah ada
$tgl_pinjam = date('Y-m-d');

// Masukkan data ke tbl_peminjaman dengan status DEFAULT 'Pending' (sesuai ENUM tadi)
$insert = mysqli_query($koneksi, "INSERT INTO tbl_peminjaman (id_anggota, id_buku, tgl_pinjam) 
                                 VALUES ('$id_anggota', '$id_buku', '$tgl_pinjam')");

if ($insert) {
    echo "<script>alert('Request Sent! Waiting for Admin Approval.'); window.location='?page=katalog';</script>";
}
?>