<?php
// Mengambil ID dari URL
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tbl_anggota WHERE id_anggota = '$id'");
$data = mysqli_fetch_assoc($query);
?>

<div class="dashboard-header" style="background: rgba(13, 17, 23, 0.4); padding: 30px; border: 1px solid rgba(255, 191, 0, 0.3); border-radius: 15px; margin-bottom: 25px; position: relative;">
    <div style="position: absolute; top: 0; left: 0; width: 20px; height: 20px; border-left: 3px solid #ffbf00; border-top: 3px solid #ffbf00;"></div>
    <h1 style="color: #ffbf00; font-family: 'Orbitron'; letter-spacing: 2px; text-shadow: 0 0 10px rgba(255,191,0,0.5);">EDIT MEMBER DATA</h1>
    <p style="color: #8b949e; font-family: 'Rajdhani';">Modifikasi otorisasi identitas anggota.</p>
</div>

<div class="form-frame" style="background: rgba(13, 17, 23, 0.6); border: 1px solid rgba(255, 191, 0, 0.2); border-radius: 15px; padding: 35px; max-width: 800px; margin: 0 auto; font-family: 'Rajdhani';">
    <form method="POST" action="anggota/simpan_edit_anggota.php">
        
        <label style="display: block; color: #ffbf00; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 8px;">ID ANGGOTA</label>
        <input type="text" name="id_anggota" value="<?php echo $data['id_anggota']; ?>" readonly 
               style="width: 100%; padding: 12px; background: rgba(255,191,0,0.05); border: 1px solid rgba(255,191,0,0.3); border-radius: 5px; color: #ffbf00; margin-bottom: 20px; outline: none;">

        <label style="display: block; color: #ffbf00; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 8px;">NAMA LENGKAP</label>
        <input type="text" name="nama_anggota" value="<?= $data['nama_anggota']; ?>" required 
               style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: white; margin-bottom: 20px;">

        <label style="display: block; color: #ffbf00; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 8px;">USERNAME</label>
        <input type="text" name="username" value="<?= $data['username']; ?>" required 
               style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: white; margin-bottom: 20px;">


        <?php if ($_SESSION['level'] == 'Admin') : ?>

        <label style="display: block; color: #ffbf00; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 8px;">PASSWORD BARU <span style="color: #8b949e; text-transform: none;">  (Isi jika ingin mengganti)  </span></label>
        <input type="password" name="password" placeholder=" Kosongkan jika tidak ingin diubah" 
               style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: white; margin-bottom: 20px;">
       
        <?php endif; ?>


        <label style="display: block; color: #ffbf00; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 8px;">ALAMAT</label>
        <textarea name="alamat" required 
                  style="width: 100%; height: 80px; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: white; margin-bottom: 20px; resize: none;"><?= $data['alamat']; ?></textarea>

        <label style="display: block; color: #ffbf00; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 8px;">NO. TELEPON</label>
        <input type="number" name="notlp" value="<?= $data['notlp']; ?>" required 
               style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: white; margin-bottom: 20px;">

        <label style="display: block; color: #ffbf00; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 8px;">EMAIL</label>
        <input type="email" name="email" value="<?= $data['email']; ?>" required 
               style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: white; margin-bottom: 30px;">

        <div style="display: flex; gap: 10px;">
            <button type="submit" style="flex: 2; padding: 15px; background: #ffbf00; color: black; border: none; border-radius: 5px; font-family: 'Orbitron'; font-weight: bold; cursor: pointer; box-shadow: 0 0 20px rgba(255, 191, 0, 0.3);">UPDATE DATABASE</button>
            <a href="?page=anggota" style="flex: 1; padding: 15px; background: transparent; color: #ffbf00; border: 1px solid #ffbf00; border-radius: 5px; text-decoration: none; text-align: center; font-family: 'Orbitron'; font-weight: bold; font-size: 12px; display: flex; align-items: center; justify-content: center;">CANCEL</a>
        </div>
    </form>
</div>