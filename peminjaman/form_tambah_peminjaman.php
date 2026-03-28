<div class="dashboard-header" style="background: rgba(13, 17, 23, 0.4); padding: 30px; border: 1px solid rgba(255, 140, 0, 0.3); border-radius: 15px; margin-bottom: 25px; position: relative;">
    <div style="position: absolute; top: 0; left: 0; width: 20px; height: 20px; border-left: 3px solid #ff8c00; border-top: 3px solid #ff8c00;"></div>
    <h1 style="color: #ff8c00; font-family: 'Orbitron'; letter-spacing: 2px; text-shadow: 0 0 10px rgba(255,140,0,0.5);">INITIALIZE LOAN</h1>
    <p style="color: #8b949e; font-family: 'Rajdhani';">Pencatatan peminjaman aset pustaka baru.</p>
</div>

<div class="form-frame" style="background: rgba(13, 17, 23, 0.6); border: 1px solid rgba(255, 140, 0, 0.2); border-radius: 15px; padding: 35px; max-width: 800px; margin: 0 auto; font-family: 'Rajdhani';">
    <form method="POST" action="peminjaman/simpan_peminjaman.php">
        
        <label style="display: block; color: #ff8c00; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 8px;">TARGET MEMBER</label>

<?php if ($_SESSION['level'] == 'Admin') : ?>
    <select name="id_anggota" required style="width: 100%; padding: 12px; background: #0d1117; border: 1px solid #30363d; border-radius: 5px; color: white; margin-bottom: 25px;">
        <option value="">-- SELECT BORROWER --</option>
        <?php
        $anggota = mysqli_query($koneksi, "SELECT id_anggota, nama_anggota FROM tbl_anggota");
        while($a = mysqli_fetch_assoc($anggota)) {
            echo "<option value='$a[id_anggota]'>$a[nama_anggota]</option>";
        }
        ?>
    </select>
<?php else : ?>
    <div style="width: 100%; padding: 12px; background: rgba(255,140,0,0.1); border: 1px solid #ff8c00; border-radius: 5px; color: white; margin-bottom: 25px;">
        <span style="color: #ff8c00; font-size: 12px; font-family: 'Orbitron';">LOGGED IN AS:</span> 
        <strong style="margin-left: 10px; font-family: 'Rajdhani'; letter-spacing: 1px;">
            <?= $_SESSION['nama']; ?>
        </strong>
        
        <input type="hidden" name="id_anggota" value="<?= $_SESSION['id_anggota']; ?>">
    </div>
<?php endif; ?>

        <label style="display: block; color: #ff8c00; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 8px;">ASSET SELECTION</label>
        <select name="id_buku" required style="width: 100%; padding: 12px; background: #0d1117; border: 1px solid #30363d; border-radius: 5px; color: white; margin-bottom: 25px;">
            <option value="">-- SELECT BOOK --</option>
            <?php
            // Hanya tampilkan buku yang stoknya masih ada (jumlah_buku > 0)
            $buku = mysqli_query($koneksi, "SELECT id_buku, judul_buku, jumlah_buku FROM tbl_buku WHERE jumlah_buku > 0");
            while($b = mysqli_fetch_assoc($buku)) {
                echo "<option value='$b[id_buku]'>$b[judul_buku] (Stock: $b[jumlah_buku])</option>";
            }
            ?>
        </select>

        <div style="background: rgba(255, 140, 0, 0.05); border-left: 3px solid #ff8c00; padding: 15px; margin-bottom: 30px;">
            <p style="margin: 0; font-size: 13px; color: #ff8c00;">
                <i class="fas fa-info-circle"></i> Durasi pinjam standar adalah <strong>7 hari</strong>. 
                Sistem akan menghitung tanggal kembali secara otomatis.
            </p>
        </div>

        <button type="submit" style="width: 100%; padding: 15px; background: #ff8c00; color: black; border: none; border-radius: 5px; font-family: 'Orbitron'; font-weight: bold; cursor: pointer; transition: 0.3s; box-shadow: 0 0 15px rgba(255, 140, 0, 0.2);">
            CONFIRM & DEPLOY
        </button>
    </form>
</div>