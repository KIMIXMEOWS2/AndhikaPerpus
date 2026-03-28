<?php
// Jangan pakai $_GET['id'] agar tidak bisa diintip orang lain
// Pakailah ID dari Session yang sudah login
$id_saya = $_SESSION['id_anggota']; 

$query = mysqli_query($koneksi, "SELECT * FROM tbl_anggota WHERE id_anggota = '$id_saya'");
$tampil = mysqli_fetch_assoc($query);

// Cek jika data memang tidak ada (proteksi tambahan)
if (!$tampil) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}
?>

<div class="profile-container" style="max-width: 600px; margin: 0 auto; font-family: 'Rajdhani';">
    
    <div style="background: rgba(0, 210, 255, 0.1); border: 1px solid #00d2ff; border-radius: 15px 15px 0 0; padding: 20px; display: flex; align-items: center; gap: 20px; position: relative; overflow: hidden;">
        <div style="position: absolute; top: 0; right: 0; width: 50px; height: 50px; background: linear-gradient(45deg, transparent 50%, #00d2ff 50%); opacity: 0.3;"></div>
        
        <div style="width: 80px; height: 80px; background: #0d1117; border: 2px solid #00d2ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 15px rgba(0, 210, 255, 0.5);">
            <span style="font-family: 'Orbitron'; font-size: 30px; color: #00d2ff;"><?= substr($tampil['nama_anggota'], 0, 1); ?></span>
        </div>

        <div>
            <h2 style="margin: 0; font-family: 'Orbitron'; color: #00d2ff; letter-spacing: 1px; font-size: 1.5rem;">USER PROFILE</h2>
            <span style="background: #00ff00; color: #000; padding: 2px 10px; border-radius: 10px; font-size: 10px; font-weight: bold; font-family: 'Orbitron';">STATUS: <?= strtoupper($tampil['level']); ?></span>
        </div>
    </div>

    <div style="background: rgba(13, 17, 23, 0.8); border: 1px solid rgba(0, 210, 255, 0.3); border-top: none; border-radius: 0 0 15px 15px; padding: 30px; backdrop-filter: blur(10px);">
        
        <!-- USERNAME KAMUHH -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div style="border-left: 2px solid #ffbf00; padding-left: 15px;">
                <label style="color: #ffbf00; font-size: 11px; font-family: 'Orbitron'; display: block;">USERNAME</label>
                <span style="color: #00d2ff; font-size: 18px; font-weight: 600;"><?= $tampil['username']; ?></span>
            </div>
        
        <!-- ID DATABASE KAMU RAWR  -->
            <div style="border-left: 2px solid #ffbf00; padding-left: 15px;">
                <label style="color: #ffbf00; font-size: 11px; font-family: 'Orbitron'; display: block;">DATABASE ID</label>
                <span style="color: #00d2ff; font-size: 18px; font-weight: bold;">#<?= $tampil['id_anggota']; ?></span>
            </div>

        <!-- NAMA KAMUH  -->
            <div style="border-left: 2px solid #ffbf00; padding-left: 15px; grid-column: span 2;">
                <label style="color: #ffbf00; font-size: 11px; font-family: 'Orbitron'; display: block;">FULL NAME</label>
                <span style="color: #00ff4c; font-size: 18px; font-weight: 600;"><?= $tampil['nama_anggota']; ?></span>
            </div>
        
        <!-- NO. TELEPON KAMUH -->
            <div style="border-left: 2px solid #ffbf00; padding-left: 15px;">
                <label style="color: #ffbf00; font-size: 11px; font-family: 'Orbitron'; display: block;">PHONE NUMBER</label>
                <span style="color: #fff; font-size: 18px; font-weight: 600;"><?= $tampil['notlp']; ?></span>
            </div>
        
        <!-- ALAMAT JIR -->
            <div style="border-left: 2px solid #ffbf00; padding-left: 15px; grid-column: span 2;">
                <label style="color: #ffbf00; font-size: 11px; font-family: 'Orbitron'; display: block;">ADDRESS</label>
                <span style="color: #fff; font-size: 16px; font-weight: 600;"><?= $tampil['alamat']; ?></span>
            </div>

        <!-- EMAIL LU  -->
            <div style="border-left: 2px solid #ffbf00; padding-left: 15px; grid-column: span 2;">
                <label style="color: #ffbf00; font-size: 11px; font-family: 'Orbitron'; display: block;">EMAIL ADDRESS</label>
                <span style="color: #fff; font-size: 18px; font-weight: 600;"><?= $tampil['email']; ?></span>
            </div>
        </div>


        <!-- TOMBOL AKSI JIR -->
        <div style="margin-top: 40px; display: flex; gap: 10px;">
            <a href="?page=change_password" style="flex: 1; text-align: center; padding: 12px; background: transparent; border: 1px solid #ffbf00; color: #ffbf00; border-radius: 5px; text-decoration: none; font-family: 'Orbitron'; font-size: 11px; transition: 0.3s;" onmouseover="this.style.background='rgba(255,191,0,0.1)'" onmouseout="this.style.background='transparent'"> <i class="fas fa-key"></i> CHANGE PASSWORD</a>
            
            <a href="?page=edit_anggota&id=<?= $tampil['id_anggota']; ?>" style="flex: 1; text-align: center; padding: 12px; background: #00d2ff; border: none; color: #000; border-radius: 5px; text-decoration: none; font-family: 'Orbitron'; font-size: 11px; font-weight: bold; box-shadow: 0 0 15px rgba(0, 210, 255, 0.3);"><i class="fas fa-edit"></i> EDIT PROFILE</a>
        </div>
    </div>
</div>
