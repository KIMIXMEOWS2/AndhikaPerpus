<?php
$jumlah_buku = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tbl_buku"));
$jumlah_kategori = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tbl_kategori"));
$jumlah_penerbit = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tbl_penerbit"));
$jumlah_anggota = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tbl_anggota"));

// LOGIKA DINAMIS PEMINJAMAN
if ($_SESSION['level'] == 'Admin') {
    // Admin: Hitung SEMUA baris di tabel peminjaman
    $sql_pinjam = "SELECT * FROM tbl_peminjaman";
} else {
    // Member: Hitung hanya baris yang ID Anggotanya cocok dengan session dia
    $id_log = $_SESSION['id_anggota'];
    $sql_pinjam = "SELECT * FROM tbl_peminjaman WHERE id_anggota = '$id_log'";
}

$jumlah_peminjaman = mysqli_num_rows(mysqli_query($koneksi, $sql_pinjam));
?>

<div class="stats-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
    
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-book"></i></div>
        <div class="stat-info">
            <h3>DATA BUKU</h3>
            <p class="stat-number"><?php echo $jumlah_buku; ?></p>
        </div>
    </div>

    <!-- Hanya tampilkan statistik tambahan untuk Admin -->
    <?php if ($_SESSION['level'] == 'Admin') : ?>
    <div class="stat-card">
        <div class="stat-icon" style="color: #ff00ff; border-color: #ff00ff;"><i class="fas fa-list"></i></div>
        <div class="stat-info">
            <h3>KATEGORI</h3>
            <p class="stat-number"><?php echo $jumlah_kategori; ?></p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="color: #39ff14; border-color: #39ff14;"><i class="fas fa-print"></i></div>
        <div class="stat-info">
            <h3>PENERBIT</h3>
            <p class="stat-number"><?php echo $jumlah_penerbit; ?></p>
        </div>
    </div>
    <?php endif; ?>

    <div class="stat-card">
        <div class="stat-icon" style="color: #ffbf00; border-color: #ffbf00;"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <h3>ANGGOTA</h3>
            <p class="stat-number"><?php echo $jumlah_anggota; ?></p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="color: #ff8c00; border-color: #ff8c00;">
            <i class="fas fa-book-reader"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo ($_SESSION['level'] == 'Admin') ? "PEMINJAMAN" : "PINJAMAN SAYA"; ?></h3>
            <p class="stat-number"><?php echo $jumlah_peminjaman; ?></p>
        </div>
    </div>

</div> 



