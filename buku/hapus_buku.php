<?php 
// 1. Keluar folder buku untuk cari koneksi
include '../inc/koneksi.php'; 

// 2. Ambil ID dari URL
$buku = $_GET['id_buku'];

if (!$buku) {
    echo "<script>alert('ID Buku tidak ditemukan!'); window.location='../dashboard.php?page=buku';</script>";
    exit;
}

// 3. Query Hapus
$query = "DELETE FROM tbl_buku WHERE id_buku='$buku'";

// 4. Eksekusi
if (mysqli_query($koneksi, $query)) {
    // Jika berhasil, langsung balik ke dashboard bagian buku
    header("location:../dashboard.php?page=buku");
} else {
    // Jika gagal, tampilkan pesan error
    echo "Gagal menghapus: " . mysqli_error($koneksi);
    echo "<br><a href='../dashboard.php?page=buku'>Kembali</a>";
}
?>
