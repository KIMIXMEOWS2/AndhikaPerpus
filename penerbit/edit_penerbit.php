<?php 
// Karena diinclude dashboard.php, koneksi biasanya sudah ada. 
// Namun kita ambil ID dari URL untuk fetch data spesifik.
$id_edit = $_GET['id_penerbit']; 
$query = "SELECT * FROM tbl_penerbit WHERE id_penerbit = '$id_edit'";  
$result = mysqli_query($koneksi, $query);  
$row = mysqli_fetch_array($result);
?>  

<div class="dashboard-header" style="background: rgba(13, 17, 23, 0.4); padding: 30px; border: 1px solid rgba(57, 255, 20, 0.3); border-radius: 15px; margin-bottom: 25px; position: relative;">
    <div style="position: absolute; top: 0; left: 0; width: 20px; height: 20px; border-left: 3px solid #39ff14; border-top: 3px solid #39ff14;"></div>
    <h1 style="color: #39ff14; font-family: 'Orbitron'; letter-spacing: 2px; text-shadow: 0 0 10px rgba(57,255,20,0.5);">EDIT VENDOR LOG</h1>
    <p style="color: #8b949e; font-family: 'Rajdhani';">Sinkronisasi data vendor: <span style="color: #39ff14;"><?= $row['id_penerbit']; ?></span></p>
</div>

<div class="form-container-match" style="background: rgba(13, 17, 23, 0.6); border: 1px solid rgba(57, 255, 20, 0.2); border-radius: 15px; padding: 40px; max-width: 800px; margin: 0 auto; font-family: 'Rajdhani', sans-serif;">
    <form method="POST" action="penerbit/simpan_edit_penerbit.php">
        
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; margin-bottom: 25px;">
            <div>
                <label style="display: block; color: #39ff14; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 10px;">ID VENDOR</label>
                <input type="text" name="id_penerbit" value="<?= $row['id_penerbit']; ?>" readonly 
                       style="width: 100%; padding: 12px; background: rgba(255,255,255,0.05); border: 1px solid rgba(57, 255, 20, 0.5); border-radius: 5px; color: #888; outline: none;">
            </div>
            <div>
                <label style="display: block; color: #39ff14; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 10px;">NAMA PENERBIT</label>
                <input type="text" name="nama_penerbit" value="<?= $row['nama_penerbit']; ?>" required 
                       style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: white; outline: none;">
            </div>
        </div>

        <div style="margin-bottom: 25px;">
            <label style="display: block; color: #39ff14; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 10px;">NO. TELP PENERBIT</label>
            <input type="text" name="notlp_penerbit" value="<?= $row['notlp_penerbit']; ?>" required 
                   style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: #39ff14; outline: none;">
        </div>

        <hr style="border: 0; border-top: 1px solid rgba(57, 255, 20, 0.1); margin: 30px 0;">

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 35px;">
            <div>
                <label style="display: block; color: #39ff14; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 10px;">NAMA SALES</label>
                <input type="text" name="nama_sales" value="<?= $row['nama_sales']; ?>" required 
                       style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: white; outline: none;">
            </div>
            <div>
                <label style="display: block; color: #39ff14; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 10px;">NO. TELP SALES</label>
                <input type="text" name="notlp_sales" value="<?= $row['notlp_sales']; ?>" required 
                       style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: #39ff14; outline: none;">
            </div>
        </div>

        <button type="submit" style="width: 100%; padding: 15px; background: #39ff14; color: #000; border: none; border-radius: 5px; font-family: 'Orbitron'; font-weight: bold; cursor: pointer; box-shadow: 0 0 20px rgba(57, 255, 20, 0.3);">
            <i class="fas fa-sync-alt"></i> UPDATE VENDOR DATA
        </button>
    </form>
</div>