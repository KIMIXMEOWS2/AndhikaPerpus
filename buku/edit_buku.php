<?php 
// Karena file ini diinclude oleh dashboard.php, koneksi sudah ada dari index/dashboard
// Namun kita ambil data buku berdasarkan ID di URL
$id_buku_update = $_GET['id_buku']; 

$query = "SELECT * FROM tbl_buku WHERE id_buku = '$id_buku_update'";  
$result = mysqli_query($koneksi, $query);  
$row = mysqli_fetch_array($result);

// Ambil data kategori & penerbit untuk dropdown
$data_kategori = mysqli_query($koneksi, "SELECT * FROM tbl_kategori");
$data_penerbit = mysqli_query($koneksi, "SELECT * FROM tbl_penerbit");
?>  

<div class="dashboard-header">
    <h1 style="color: #00d2ff; font-family: 'Orbitron'; text-shadow: 0 0 10px rgba(0,210,255,0.5);">EDIT ASSET LOG</h1>
    <p style="color: #c9d1d9; font-family: 'Rajdhani';">Modifikasi data asset: <span style="color: #00d2ff;"><?= $row['id_buku']; ?></span></p>
</div>

<div class="form-container-futuristic" style="
    background: rgba(22, 27, 34, 0.6); 
    backdrop-filter: blur(15px); 
    padding: 35px; 
    border-radius: 15px; 
    border: 1px solid rgba(0, 210, 255, 0.3); 
    max-width: 850px; 
    margin: 20px auto;">

    <form method="POST" action="buku/simpan_edit_buku.php">

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; margin-bottom: 25px;">
            <div class="input-group">
                <label style="display: block; color: #00d2ff; font-family: 'Orbitron'; font-size: 11px; margin-bottom: 10px;">ID ASSET (READONLY)</label>
                <input type="text" name="id_buku" value="<?= $row['id_buku']; ?>" readonly 
                       style="width: 100%; padding: 12px; background: rgba(255,255,255,0.05); border: 1px solid rgba(0,210,255,0.5); border-radius: 5px; color: #888; outline: none;">
            </div>
            <div class="input-group">
                <label style="display: block; color: #00d2ff; font-family: 'Orbitron'; font-size: 11px; margin-bottom: 10px;">JUDUL ASSET</label>
                <input type="text" name="judul_buku" value="<?= $row['judul_buku']; ?>" required 
                       style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid rgba(0,210,255,0.2); border-radius: 5px; color: #fff;">
            </div>
        </div>

        <div class="input-group" style="margin-bottom: 25px;">
            <label style="display: block; color: #00d2ff; font-family: 'Orbitron'; font-size: 11px; margin-bottom: 10px;">DATA LOG / SINOPSIS</label>
            <textarea name="sinopsis_buku" required 
                      style="width: 100%; height: 100px; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid rgba(0,210,255,0.2); border-radius: 5px; color: #fff; resize: none;"><?= $row['sinopsis_buku']; ?></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
            <div class="input-group">
                <label style="display: block; color: #00d2ff; font-family: 'Orbitron'; font-size: 11px; margin-bottom: 10px;">JUMLAH HALAMAN</label>
                <input type="number" name="jumlah_halaman" value="<?= $row['jumlah_halaman']; ?>" required 
                       style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid rgba(0,210,255,0.2); border-radius: 5px; color: #fff;">
            </div>
            <div class="input-group">
                <label style="display: block; color: #00d2ff; font-family: 'Orbitron'; font-size: 11px; margin-bottom: 10px;">UNIT STOK</label>
                <input type="number" name="jumlah_buku" value="<?= $row['jumlah_buku']; ?>" required 
                       style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid rgba(0,210,255,0.2); border-radius: 5px; color: #39ff14;">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
            <div class="input-group">
                <label style="display: block; color: #00d2ff; font-family: 'Orbitron'; font-size: 11px; margin-bottom: 10px;">SEKTOR KATEGORI</label>
                <select name="id_kategori" required style="width: 100%; padding: 12px; background: #0d1117; border: 1px solid rgba(0,210,255,0.2); border-radius: 5px; color: #fff;">
                    <?php while ($k = mysqli_fetch_assoc($data_kategori)) {
                        $selected = ($k['id_kategori'] == $row['id_kategori']) ? 'selected' : '';
                        echo "<option value='{$k['id_kategori']}' $selected>{$k['kategori']}</option>";
                    } ?>
                </select>
            </div>
            <div class="input-group">
                <label style="display: block; color: #00d2ff; font-family: 'Orbitron'; font-size: 11px; margin-bottom: 10px;">VENDOR PENERBIT</label>
                <select name="id_penerbit" required style="width: 100%; padding: 12px; background: #0d1117; border: 1px solid rgba(0,210,255,0.2); border-radius: 5px; color: #fff;">
                    <?php while ($p = mysqli_fetch_assoc($data_penerbit)) {
                        $selected = ($p['id_penerbit'] == $row['id_penerbit']) ? 'selected' : '';
                        echo "<option value='{$p['id_penerbit']}' $selected>{$p['nama_penerbit']}</option>";
                    } ?>
                </select>
            </div>
        </div>

        <div class="input-group" style="margin-bottom: 35px;">
            <label style="display: block; color: #00d2ff; font-family: 'Orbitron'; font-size: 11px; margin-bottom: 10px;">TAHUN TERBIT</label>
            <input type="number" name="tahun_terbit" value="<?= $row['tahun_terbit']; ?>" required 
                   style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid rgba(0,210,255,0.2); border-radius: 5px; color: #fff;">
        </div>

        <button type="submit" style="
            width: 100%; 
            padding: 15px; 
            background: linear-gradient(45deg, #f093fb, #f5576c); 
            color: white; 
            border: none; 
            border-radius: 5px; 
            font-family: 'Orbitron'; 
            font-weight: bold; 
            cursor: pointer;
            box-shadow: 0 0 15px rgba(245, 87, 108, 0.4);">
            <i class="fas fa-sync-alt"></i> UPDATE DATA SYSTEM
        </button>
    </form>
</div>