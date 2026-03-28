<div class="dashboard-header" style="background: rgba(13, 17, 23, 0.4); padding: 30px; border: 1px solid rgba(240, 147, 251, 0.3); border-radius: 15px; margin-bottom: 25px; position: relative; overflow: hidden;">
    <div style="position: absolute; top: 0; left: 0; width: 20px; height: 20px; border-left: 3px solid #f093fb; border-top: 3px solid #f093fb;"></div>
    
    <h1 style="color: #f093fb; font-family: 'Orbitron'; letter-spacing: 2px; text-shadow: 0 0 10px rgba(240,147,251,0.5); margin-bottom: 15px;">DATABASE CATEGORY</h1>
    
    <a href="?page=tambah_kategori" style="display: inline-block; text-decoration: none; padding: 10px 25px; background: linear-gradient(45deg, #f093fb, #d442f5); color: #fff; font-family: 'Orbitron'; font-weight: bold; font-size: 13px; border-radius: 5px; box-shadow: 0 0 15px rgba(240, 147, 251, 0.4); transition: 0.3s;">
        + ADD CATEGORY
    </a>
</div>

<div class="table-frame" style="background: rgba(13, 17, 23, 0.6); border: 1px solid rgba(240, 147, 251, 0.2); border-radius: 15px; padding: 25px;">
    <table style="width: 100%; border-collapse: collapse; font-family: 'Rajdhani', sans-serif;">
        <thead>
            <tr style="color: #f093fb; font-family: 'Orbitron'; font-size: 11px; text-transform: uppercase; border-bottom: 1px solid rgba(240, 147, 251, 0.5);">
                <th style="padding: 15px; text-align: left; letter-spacing: 1px;">ID KATEGORI</th>
                <th style="padding: 15px; text-align: left; letter-spacing: 1px;">KATEGORI</th>
                <th style="padding: 15px; text-align: right; letter-spacing: 1px;">AKSI</th>
            </tr>
        </thead>
        <tbody style="color: #e6edf3;">
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM tbl_kategori");
            while($row = mysqli_fetch_assoc($query)){
            ?>
            <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.05); transition: 0.3s;">
                <td style="padding: 15px; font-weight: 500; color: #f093fb;"><?= $row['id_kategori']; ?></td>
                <td style="padding: 15px;"><?= $row['kategori']; ?></td>
                <td style="padding: 15px; text-align: right;">
                    <a href="?page=edit_kategori&id_kategori=<?= $row['id_kategori']; ?>" style="color: #f093fb; font-size: 18px; margin-right: 15px; transition: 0.3s;"><i class="fas fa-edit"></i></a>
                    <a href="kategori/hapus_kategori.php?id_kategori=<?= $row['id_kategori']; ?>" style="color: #f5576c; font-size: 18px;" onclick="return confirm('Yakin hapus data?')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>