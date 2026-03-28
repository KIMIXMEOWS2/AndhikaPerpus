<?php 
include '../inc/koneksi.php'; 

// Ambil data dari form Edit
$id_kategori = $_POST['id_kategori']; 
$kategori    = $_POST['kategori']; 

// Query Update
$sql = "UPDATE tbl_kategori SET kategori = '$kategori' WHERE id_kategori = '$id_kategori'";

if (mysqli_query($koneksi, $sql)) { 
    // Berhasil: Kembali ke dashboard halaman kategori
    header("location:../dashboard.php?page=kategori");
} else { 
    // Gagal: Tampilkan alert error
    echo "<script>
            alert('Gagal update: " . mysqli_error($koneksi) . "');
            window.location='../dashboard.php?page=kategori';
          </script>";
}
?>