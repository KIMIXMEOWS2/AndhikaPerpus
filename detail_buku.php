<?php
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tbl_buku WHERE id_buku = '$id'");
$buku = mysqli_fetch_assoc($query);
?>

<div style="display: flex; gap: 40px; background: rgba(13, 17, 23, 0.8); padding: 30px; border-radius: 20px; border: 1px solid #00f2ff;">
    <div style="flex: 1;">
        <img src="image/<?= $buku['foto']; ?>" style="width: 100%; border-radius: 10px; box-shadow: 0 0 20px rgba(0,242,255,0.4);">
    </div>

    <div style="flex: 2; color: white;">
        <h2 style="font-family: 'Orbitron'; color: #00f2ff;"><?= $buku['judul_buku']; ?></h2>
        <hr style="border: 0.5px solid #333; margin: 20px 0;">
        
        <p style="font-family: 'Rajdhani'; font-size: 18px; line-height: 1.8; color: #ccc;">
            <?= $buku['sinopsis_buku']; ?>
        </p>

        <div style="margin-top: 30px; padding: 20px; background: rgba(0,0,0,0.3); border-left: 5px solid #39ff14;">
            <span style="display:block; font-size: 12px; color: #888;">AVAILABILITY</span>
            <span style="font-family: 'Orbitron'; font-size: 20px; color: #39ff14;"><?= $buku['jumlah_buku']; ?> Units Ready</span>
        </div>

        <?php if ($buku['jumlah_buku'] > 0) : ?>
            <a href="?page=proses_request&id=<?= $buku['id_buku']; ?>" 
               style="margin-top: 30px; display: inline-block; background: #00f2ff; color: #000; padding: 15px 40px; border-radius: 5px; text-decoration: none; font-family: 'Orbitron'; font-weight: bold; box-shadow: 0 0 20px rgba(0, 242, 255, 0.5);">
               CONFIRM REQUEST LOAN
            </a>
        <?php else : ?>
            <p style="color: #ff3131; margin-top: 20px; font-family: 'Orbitron';">ASSET CURRENTLY UNAVAILABLE</p>
        <?php endif; ?>
    </div>
</div>