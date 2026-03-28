<?php 
// Ambil ID dari URL yang dikirim oleh tombol edit di view_kategori
$id_edit = $_GET['id_kategori']; 

$query = "SELECT * FROM tbl_kategori WHERE id_kategori = '$id_edit'";  
$result = mysqli_query($koneksi, $query);  
$row = mysqli_fetch_array($result);
?>  

<div class="dashboard-header" style="background: rgba(13, 17, 23, 0.4); padding: 30px; border: 1px solid rgba(240, 147, 251, 0.3); border-radius: 15px; margin-bottom: 25px;">
    <h1 style="color: #f093fb; font-family: 'Orbitron'; text-shadow: 0 0 10px rgba(240, 147, 251, 0.5);">EDIT SECTOR LOG</h1>
    <p style="color: #8b949e; font-family: 'Rajdhani';">Modifikasi identitas sektor: <span style="color: #f093fb;"><?= $row['id_kategori']; ?></span></p>
</div>

<div class="form-container-match" style="background: rgba(13, 17, 23, 0.6); border: 1px solid rgba(240, 147, 251, 0.2); border-radius: 15px; padding: 40px; max-width: 600px; margin: 0 auto;">
    <form method="POST" action="kategori/simpan_edit_kategori.php">
        
        <div style="margin-bottom: 25px;">
            <label style="display: block; color: #f093fb; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 10px; letter-spacing: 1px;">ID SEKTOR (LOCKED)</label>
            <input type="text" name="id_kategori" value="<?= $row['id_kategori']; ?>" readonly 
                   style="width: 100%; padding: 12px; background: rgba(255,255,255,0.05); border: 1px solid rgba(240, 147, 251, 0.5); border-radius: 5px; color: #888; outline: none;">
        </div>

        <div style="margin-bottom: 30px;">
            <label style="display: block; color: #f093fb; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 10px; letter-spacing: 1px;">NAMA KATEGORI</label>
            <input type="text" name="kategori" value="<?= $row['kategori']; ?>" required 
                   style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid rgba(240, 147, 251, 0.2); border-radius: 5px; color: white; outline: none;">
        </div>

        <button type="submit" style="width: 100%; padding: 15px; background: linear-gradient(45deg, #f093fb, #f5576c); color: white; border: none; border-radius: 5px; font-family: 'Orbitron'; font-weight: bold; cursor: pointer; box-shadow: 0 0 20px rgba(245, 87, 108, 0.3);">
            UPDATE SECTOR
        </button>
    </form>
</div>