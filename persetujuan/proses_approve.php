<?php
// Ambil data dari URL
$id_pinjam = $_GET['id'];
$action = $_GET['action'];

if ($action == 'setuju') {
    // 1. Cari tahu buku apa yang dipinjam untuk mengurangi stok
    $ambil_data = mysqli_query($koneksi, "SELECT id_buku FROM tbl_peminjaman WHERE id_peminjam = '$id_pinjam'");
    $data = mysqli_fetch_assoc($ambil_data);
    $id_buku = $data['id_buku'];

    // 2. Update status jadi 'Dipinjam' dan set tanggal pinjam/deadline
    $tgl_pinjam = date('Y-m-d');
    $deadline = date('Y-m-d', strtotime('+7 days')); // Deadline 7 hari
    
    $update_status = mysqli_query($koneksi, "UPDATE tbl_peminjaman SET 
        status = 'Dipinjam', 
        tgl_pinjam = '$tgl_pinjam', 
        tgl_kembali = '$deadline' 
        WHERE id_peminjam = '$id_pinjam'");

    // 3. Kurangi stok buku
    $update_stok = mysqli_query($koneksi, "UPDATE tbl_buku SET jumlah_buku = jumlah_buku - 1 WHERE id_buku = '$id_buku'");

    if ($update_status && $update_stok) {
        echo "<script>alert('Aset Berhasil Disetujui!'); window.location='?page=approval';</script>";
    }

} elseif ($action == 'tolak') {
    // Jika ditolak, cukup ubah status saja
    $tolak = mysqli_query($koneksi, "UPDATE tbl_peminjaman SET status = 'Ditolak' WHERE id_peminjaman = '$id_pinjam'");
    
    if ($tolak) {
        echo "<script>alert('Permintaan Telah Ditolak.'); window.location='?page=approval';</script>";
    }
}
?>