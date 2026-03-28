<?php
if ($_SESSION['level'] !== 'Admin') {
    echo "<script>alert('Halaman ini khusus Admin!'); window.location='?page=profile';</script>";
    exit;
}
?>

<div class="dashboard-header" style="background: rgba(13, 17, 23, 0.4); padding: 30px; border: 1px solid rgba(255, 191, 0, 0.3); border-radius: 15px; margin-bottom: 25px;">
    <h1 style="color: #ffbf00; font-family: 'Orbitron'; letter-spacing: 2px;">MEMBER DATABASE</h1>
    <a href="?page=tambah_anggota" style="display: inline-block; padding: 10px 20px; background: #ffbf00; color: black; text-decoration: none; border-radius: 5px; font-family: 'Orbitron'; font-size: 12px;">+ ADD MEMBER</a>
</div>

<div style="background: rgba(13, 17, 23, 0.6); border: 1px solid rgba(255, 191, 0, 0.2); border-radius: 15px; padding: 20px;">
    <table style="width: 100%; border-collapse: collapse; font-family: 'Rajdhani'; color: white;">
        <thead>
            <tr style="color: #ffbf00; border-bottom: 2px solid #ffbf00;">
                <th style="padding: 15px; text-align: left;">ID</th>
                <th style="padding: 15px; text-align: left;">NAMA</th>
                <th style="padding: 15px; text-align: left;">ALAMAT</th>
                <th style="padding: 15px; text-align: left;">TELEPON</th>
                <th style="padding: 15px; text-align: left;">EMAIL</th>
                <th style="padding: 15px; text-align: right;">AKSI</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $q = mysqli_query($koneksi, "SELECT * FROM tbl_anggota");
            while($row = mysqli_fetch_assoc($q)){
            ?>
            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                <td style="padding: 15px;"><?= $row['id_anggota']; ?></td>
                <td style="padding: 15px;"><?= $row['nama_anggota']; ?></td>
                <td style="padding: 15px;"><?= $row['alamat']; ?></td>
                <td style="padding: 15px;"><?= $row['notlp']; ?></td>
                <td style="padding: 15px;"><?= $row['email']; ?></td>
                <td style="padding: 15px; text-align: right;">
                    <a href="?page=edit_anggota&id=<?= $row['id_anggota']; ?>" style="color: #ffbf00; margin-right: 10px;"><i class="fas fa-edit"></i></a>
                    <a href="anggota/hapus_anggota.php?id=<?= $row['id_anggota']; ?>" style="color: #f5576c;" onclick="return confirm('Hapus anggota?')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>