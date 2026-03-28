<?php 
// 1. Hubungkan ke database (keluar satu folder ke inc)
include '../inc/koneksi.php'; 

// 2. Tangkap data dari form POST
$id_penerbit    = $_POST['id_penerbit']; 
$penerbit       = $_POST['nama_penerbit']; 
$notlp_penerbit = $_POST['notlp_penerbit']; 
$sales          = $_POST['nama_sales']; 
$notlp_sales    = $_POST['notlp_sales']; 

// 3. Persiapkan Query SQL
$sql = "INSERT INTO tbl_penerbit (id_penerbit, nama_penerbit, notlp_penerbit, nama_sales, notlp_sales)
        VALUES ('$id_penerbit', '$penerbit', '$notlp_penerbit', '$sales', '$notlp_sales')";

// 4. Jalankan Query dan Redirect
if (mysqli_query($koneksi, $sql)) { 
    // Jika berhasil, langsung balik ke dashboard menu penerbit
    header("location:../dashboard.php?page=penerbit");
} else { 
    // Jika gagal, munculkan notifikasi error agar mudah didebug
    echo "<script>
            alert('Gagal registrasi vendor: " . mysqli_error($koneksi) . "');
            window.location='../dashboard.php?page=penerbit';
          </script>";
}
?>