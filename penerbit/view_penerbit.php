<div class="dashboard-header" style="background: rgba(13, 17, 23, 0.4); padding: 30px; border: 1px solid rgba(57, 255, 20, 0.3); border-radius: 15px; margin-bottom: 25px; position: relative; overflow: hidden;">
    <div style="position: absolute; top: 0; left: 0; width: 20px; height: 20px; border-left: 3px solid #39ff14; border-top: 3px solid #39ff14;"></div>
    
    <h1 style="color: #39ff14; font-family: 'Orbitron'; letter-spacing: 2px; text-shadow: 0 0 10px rgba(57,255,20,0.5); margin-bottom: 15px;">VENDOR PUBLISHER</h1>
    
    <a href="?page=tambah_penerbit" style="display: inline-block; text-decoration: none; padding: 10px 25px; background: #39ff14; color: #000; font-family: 'Orbitron'; font-weight: bold; font-size: 13px; border-radius: 5px; box-shadow: 0 0 15px rgba(57, 255, 20, 0.4); transition: 0.3s;">
        + REGISTER VENDOR
    </a>
</div>

<div class="table-frame" style="background: rgba(13, 17, 23, 0.6); border: 1px solid rgba(57, 255, 20, 0.2); border-radius: 15px; padding: 25px; overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse; font-family: 'Rajdhani', sans-serif; min-width: 800px;">
        <thead>
            <tr style="color: #39ff14; font-family: 'Orbitron'; font-size: 11px; text-transform: uppercase; border-bottom: 2px solid rgba(57, 255, 20, 0.5);">
                <th style="padding: 15px; text-align: left;">ID</th>
                <th style="padding: 15px; text-align: left;">Publisher</th>
                <th style="padding: 15px; text-align: left;">Contact (P)</th>
                <th style="padding: 15px; text-align: left;">Sales Name</th>
                <th style="padding: 15px; text-align: left;">Contact (S)</th>
                <th style="padding: 15px; text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody style="color: #e6edf3;">
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM tbl_penerbit");
            while($row = mysqli_fetch_array($query)){
            ?>
            <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.05); transition: 0.3s; background: rgba(255,255,255,0.02);">
                <td style="padding: 15px; color: #8b949e;"><?= $row['id_penerbit']; ?></td>
                <td style="padding: 15px; font-weight: bold; color: #fff;"><?= $row['nama_penerbit']; ?></td>
                <td style="padding: 15px; color: #39ff14;"><?= $row['notlp_penerbit']; ?></td>
                <td style="padding: 15px;"><?= $row['nama_sales']; ?></td>
                <td style="padding: 15px; color: #39ff14; font-size: 13px;"><?= $row['notlp_sales']; ?></td>
                <td style="padding: 15px; text-align: right;">
                    <a href="?page=edit_penerbit&id_penerbit=<?= $row['id_penerbit']; ?>" style="color: #39ff14; font-size: 18px; margin-right: 15px;"><i class="fas fa-edit"></i></a>
                    <a href="penerbit/hapus_penerbit.php?id_penerbit=<?= $row['id_penerbit']; ?>" style="color: #ff576c; font-size: 18px;" onclick="return confirm('Sistem: Yakin akan menghapus Data Vendor ini?')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>