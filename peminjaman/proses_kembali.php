<?php
include '../inc/koneksi.php';

$id_peminjam = $_GET['id'];
$id_buku     = $_GET['buku'];

// 1. Cek dulu statusnya di database, apakah benar masih 'Dipinjam'?
$cek = mysqli_query($koneksi, "SELECT status FROM tbl_peminjaman WHERE id_peminjam = '$id_peminjam'");
$data = mysqli_fetch_assoc($cek);

if ($data['status'] == 'Dipinjam') {
    // 2. Jika masih dipinjam, barulah update status dan tambah stok
    $update = mysqli_query($koneksi, "UPDATE tbl_peminjaman SET status = 'Kembali' WHERE id_peminjam = '$id_peminjam'");
    
    if ($update) {
        mysqli_query($koneksi, "UPDATE tbl_buku SET jumlah_buku = jumlah_buku + 1 WHERE id_buku = '$id_buku'");
    }
}

// 3. Langsung balik ke dashboard (kalau sudah 'Kembali', dia tidak akan masuk ke logika update stok di atas)
header("location:../dashboard.php?page=peminjaman");
?>