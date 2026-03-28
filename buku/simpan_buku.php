<?php 
// Keluar satu folder untuk mencari koneksi karena file ini ada di dalam folder 'buku'
include '../inc/koneksi.php'; 

// Menangkap data dari form
$id_buku      = $_POST['id_buku']; 
$judul        = $_POST['judul_buku']; 
$sinopsis     = $_POST['sinopsis_buku']; 
$hal          = $_POST['jumlah_halaman']; 
$stok         = $_POST['jumlah_buku']; 
$id_kategori  = $_POST['id_kategori']; 
$id_penerbit  = $_POST['id_penerbit']; 
$tahun        = $_POST['tahun_terbit']; 

// Query Insert ke database
$sql = "INSERT INTO tbl_buku (id_buku, judul_buku, sinopsis_buku, jumlah_halaman, jumlah_buku, id_kategori, id_penerbit, tahun_terbit)
        VALUES ('$id_buku', '$judul', '$sinopsis', '$hal', '$stok', '$id_kategori', '$id_penerbit', '$tahun')";

// Eksekusi
if (mysqli_query($koneksi, $sql)) { 
    // Berhasil: Keluar folder lalu balik ke dashboard halaman buku
    header("location:../dashboard.php?page=buku");
} else { 
    // Gagal: Tampilkan pesan error
    echo "Gagal menyimpan: " . mysqli_error($koneksi);
    echo "<br><a href='../dashboard.php?page=tambah_buku'>Kembali ke Form</a>";
} 
?>