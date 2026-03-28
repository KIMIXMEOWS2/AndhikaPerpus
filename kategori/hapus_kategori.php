<?php 
// Keluar satu folder untuk mencari koneksi
include '../inc/koneksi.php'; 

// Ambil ID dari URL
$id = $_GET['id_kategori'];

if (isset($id)) {
    // Query Hapus
    $query = "DELETE FROM tbl_kategori WHERE id_kategori = '$id'";
    
    if (mysqli_query($koneksi, $query)) {
        // Berhasil: Langsung balik ke dashboard halaman kategori
        header("location:../dashboard.php?page=kategori");
    } else {
        // Gagal: Tampilkan pesan error
        echo "<script>
                alert('Sistem Error: " . mysqli_error($koneksi) . "');
                window.location='../dashboard.php?page=kategori';
              </script>";
    }
} else {
    header("location:../dashboard.php?page=kategori");
}
?>