<?php 
// 1. Keluar satu folder untuk mencari koneksi database
include '../inc/koneksi.php'; 

// 2. Ambil data dari form POST
$id_kategori = $_POST['id_kategori']; 
$kategori    = $_POST['kategori']; 

// 3. Query Insert Data
$sql = "INSERT INTO tbl_kategori (id_kategori, kategori)
        VALUES ('$id_kategori', '$kategori')";

// 4. Eksekusi dan Pengalihan (Redirect)
if (mysqli_query($koneksi, $sql)) { 
    // Jika berhasil, langsung kembali ke dashboard halaman kategori
    header("location:../dashboard.php?page=kategori");
} else { 
    // Jika gagal, tampilkan alert agar user tahu penyebabnya
    echo "<script>
            alert('Gagal menyimpan: " . mysqli_error($koneksi) . "');
            window.location='../dashboard.php?page=kategori';
          </script>";
}
?>