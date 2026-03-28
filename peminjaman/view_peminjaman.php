<?php
// 1. Ambil data dari session
$user_sekarang = $_SESSION['username']; 
$level_sekarang = $_SESSION['level'];

// 2. Tentukan Query berdasarkan Level
if ($level_sekarang == 'Admin') {
    $query = "SELECT tbl_peminjaman.*, tbl_anggota.nama_anggota, tbl_buku.judul_buku 
              FROM tbl_peminjaman 
              JOIN tbl_anggota ON tbl_peminjaman.id_anggota = tbl_anggota.id_anggota 
              JOIN tbl_buku ON tbl_peminjaman.id_buku = tbl_buku.id_buku
              ORDER BY FIELD(status, 'Pending', 'Dipinjam', 'Kembali', 'Ditolak'), id_peminjam DESC";
} else {
    $query = "SELECT tbl_peminjaman.*, tbl_anggota.nama_anggota, tbl_buku.judul_buku 
              FROM tbl_peminjaman 
              JOIN tbl_anggota ON tbl_peminjaman.id_anggota = tbl_anggota.id_anggota 
              JOIN tbl_buku ON tbl_peminjaman.id_buku = tbl_buku.id_buku
              WHERE tbl_anggota.username = '$user_sekarang'
              ORDER BY FIELD(status, 'Pending', 'Dipinjam', 'Kembali', 'Ditolak'), id_peminjam DESC";
}

$q = mysqli_query($koneksi, $query);
?>


<div class="dashboard-header" style="background: rgba(13, 17, 23, 0.4); padding: 30px; border: 1px solid rgba(255, 140, 0, 0.3); border-radius: 15px; margin-bottom: 25px;">
    <h1 style="color: #ff8c00; font-family: 'Orbitron'; letter-spacing: 2px;">LOAN LOGS</h1>
    
    <?php if ($level_sekarang == 'Admin') : ?>
        <a href="?page=tambah_peminjaman" style="display: inline-block; padding: 10px 20px; background: #ff8c00; color: black; text-decoration: none; border-radius: 5px; font-family: 'Orbitron'; font-size: 12px; font-weight: bold;">
            <i class="fas fa-plus"></i> CREATE NEW LOAN
        </a>
    <?php endif; ?>
</div>


<div style="background: rgba(13, 17, 23, 0.6); border: 1px solid rgba(255, 140, 0, 0.2); border-radius: 15px; padding: 20px;">
    <table style="width: 100%; border-collapse: collapse; font-family: 'Rajdhani'; color: white;">
        <thead>
            <tr style="color: #ff8c00; border-bottom: 2px solid #ff8c00;">
                <th style="padding: 15px; text-align: left;">PEMINJAM</th>
                <th style="padding: 15px; text-align: left;">JUDUL BUKU</th>
                <th style="padding: 15px; text-align: left;">TGL PINJAM</th>
                <th style="padding: 15px; text-align: left;">DEADLINE</th>
                <th style="padding: 15px; text-align: left;">STATUS</th>
                <th style="padding: 15px; text-align: left;">DENDA</th>
                <th style="padding: 15px; text-align: right;">AKSI</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($q)){ 
                // Logika Warna Status
                $status_color = '#39ff14'; // Default Hijau (Kembali)
                if($row['status'] == 'Pending') $status_color = '#ff9d00'; // Oranye
                if($row['status'] == 'Dipinjam') $status_color = '#ff0000'; // Merah
                if($row['status'] == 'Ditolak') $status_color = '#666'; // Abu-abu
            ?>
            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                <td style="padding: 15px;"><?= $row['nama_anggota']; ?></td>
                <td style="padding: 15px;"><?= $row['judul_buku']; ?></td>
                <td style="padding: 15px; color: #eeff00;">
                    <?= ($row['status'] == 'Pending') ? '---' : $row['tgl_pinjam']; ?>
                </td>
                <td style="padding: 15px; color: #eeff00;">
                    <?php 
                        if($row['status'] == 'Pending') echo "<i style='color:#666'>Waiting Admin</i>";
                        else echo $row['tgl_kembali']; 
                    ?>
                </td>
                <td style="padding: 15px; color: <?= $status_color ?>; font-weight: bold;">
                    <?= strtoupper($row['status']); ?>
                </td>
                <td style="padding: 15px;">
                    <?php
                    $today = date('Y-m-d');
                    if($row['status'] == 'Dipinjam' && $today > $row['tgl_kembali']) {
                        $diff = (strtotime($today) - strtotime($row['tgl_kembali'])) / (60 * 60 * 24);
                        $denda = $diff * 2000; 
                        echo "<span style='color: #ff0000;'>Rp " . number_format($denda, 0, ',', '.') . "</span>";
                    } else {
                        echo "Rp 0";
                    }
                    ?>   
                </td>
                <td style="padding: 15px; text-align: right;">
                    <?php if ($row['status'] == 'Dipinjam') : ?>
                        <a href="peminjaman/proses_kembali.php?id=<?= $row['id_peminjam']; ?>&buku=<?= $row['id_buku']; ?>" 
                           onclick="return confirm('Apakah benar-benar akan dikembalikan?')"
                           style="padding: 5px 12px; background: #ff8c00; color: black; border-radius: 4px; font-weight: bold; text-decoration: none; font-size: 11px;">
                           RETURN ASSET
                        </a>
                    <?php elseif ($row['status'] == 'Pending') : ?>
                        <span style="color: #ff9d00; font-size: 11px; border: 1px solid #ff9d00; padding: 2px 5px;">ON REVIEW</span>
                    <?php else : ?>
                        <span style="color: #39ff14; font-size: 11px;">[ COMPLETED ]</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>