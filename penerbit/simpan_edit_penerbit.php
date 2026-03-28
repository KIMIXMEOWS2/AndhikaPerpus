<?php 
// 1. Koneksi
include '../inc/koneksi.php'; 

// 2. Tangkap data POST
$id_penerbit    = $_POST['id_penerbit']; 
$penerbit       = $_POST['nama_penerbit']; 
$notlp_penerbit = $_POST['notlp_penerbit']; 
$sales          = $_POST['nama_sales']; 
$notlp_sales    = $_POST['notlp_sales']; 

// 3. Query Update semua kolom
$sql = "UPDATE tbl_penerbit SET 
            nama_penerbit  = '$penerbit', 
            notlp_penerbit = '$notlp_penerbit', 
            nama_sales     = '$sales', 
            notlp_sales    = '$notlp_sales' 
        WHERE id_penerbit  = '$id_penerbit'";

// 4. Eksekusi
if (mysqli_query($koneksi, $sql)) { 
    // Berhasil: Balik ke dashboard penerbit
    header("location:../dashboard.php?page=penerbit");
} else { 
    // Gagal: Notif alert
    echo "<script>
            alert('Gagal update data vendor: " . mysqli_error($koneksi) . "');
            window.location='../dashboard.php?page=penerbit';
          </script>";
}
?>