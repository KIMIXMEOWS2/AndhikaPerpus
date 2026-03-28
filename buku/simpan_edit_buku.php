<?php 
// 1. Keluar satu folder untuk mencari koneksi
include '../inc/koneksi.php'; 

// 2. Ambil data dari form $_POST
$buku         = $_POST['id_buku']; 
$judul        = $_POST['judul_buku']; 
$sinopsis     = $_POST['sinopsis_buku']; 
$jumlah       = $_POST['jumlah_halaman']; 
$jumlah_buku  = $_POST['jumlah_buku']; 
$kategori     = $_POST['id_kategori']; 
$penerbit     = $_POST['id_penerbit']; 
$tahun        = $_POST['tahun_terbit']; 

// 3. Query Update
$query = "UPDATE tbl_buku SET 
            judul_buku = '$judul',
            sinopsis_buku = '$sinopsis',
            jumlah_halaman = '$jumlah',
            jumlah_buku = '$jumlah_buku',
            id_kategori = '$kategori',
            id_penerbit = '$penerbit',
            tahun_terbit = '$tahun'
          WHERE id_buku = '$buku'";

$result = mysqli_query($koneksi, $query);

// 4. Pengalihan Otomatis (Redirect)
if ($result) {
    // Berhasil: Kembali ke daftar buku di dashboard
    header("location:../dashboard.php?page=buku");
} else {
    // Gagal: Berikan peringatan alert ala browser
    echo "<script>
            alert('Update Gagal: " . mysqli_error($koneksi) . "');
            window.location='../dashboard.php?page=buku';
          </script>";
}
?>