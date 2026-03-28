<?php 
// 1. Hubungkan koneksi (keluar satu folder)
include '../inc/koneksi.php'; 

// 2. Ambil ID dari URL
$id_penerbit = $_GET['id_penerbit'];

if (isset($id_penerbit)) {
    // 3. Jalankan perintah hapus
    $query = "DELETE FROM tbl_penerbit WHERE id_penerbit = '$id_penerbit'";
    
    if (mysqli_query($koneksi, $query)) {
        // Jika berhasil, langsung kembali ke tabel penerbit di dashboard
        header("location:../dashboard.php?page=penerbit");
    } else {
        // Jika gagal karena relasi database atau error lainnya
        echo "<script>
                alert('Gagal menghapus: " . mysqli_error($koneksi) . "');
                window.location='../dashboard.php?page=penerbit';
              </script>";
    }
} else {
    // Jika diakses tanpa ID, balikkan ke dashboard
    header("location:../dashboard.php?page=penerbit");
}
?>