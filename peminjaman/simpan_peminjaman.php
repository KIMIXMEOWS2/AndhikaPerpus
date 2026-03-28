<?php
include '../inc/koneksi.php';

// 1. Tangkap data dari form
$id_anggota = $_POST['id_anggota'];
$id_buku    = $_POST['id_buku'];
$tgl_pinjam = date('Y-m-d'); 
$tgl_kembali= date('Y-m-d', strtotime('+7 days')); 
$status     = "Dipinjam";
$denda      = "0";

// 2. CEK STOK BUKU TERLEBIH DAHULU
$cek_stok = mysqli_query($koneksi, "SELECT jumlah_buku FROM tbl_buku WHERE id_buku = '$id_buku'");
$data = mysqli_fetch_assoc($cek_stok);

if($data['jumlah_buku'] > 0) {
    // 3. JIKA STOK ADA, JALANKAN INSERT
    $query = "INSERT INTO tbl_peminjaman (id_anggota, id_buku, tgl_pinjam, tgl_kembali, status, denda) 
              VALUES ('$id_anggota', '$id_buku', '$tgl_pinjam', '$tgl_kembali', '$status', '$denda')";

    if(mysqli_query($koneksi, $query)) {
        // 4. KURANGI STOK BUKU (-1)
        mysqli_query($koneksi, "UPDATE tbl_buku SET jumlah_buku = jumlah_buku - 1 WHERE id_buku = '$id_buku'");
        
        // Lempar kembali ke dashboard
        header("location:../dashboard.php?page=peminjaman");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    // 5. JIKA STOK HABIS, BERI PERINGATAN
    echo "<script>
            alert('Maaf, stok buku ini sedang habis!');
            window.location='../dashboard.php?page=tambah_peminjaman';
          </script>";
}
?>