<h2 style="color: #00f2ff; font-family: 'Orbitron';">PENDING LOAN REQUESTS</h2>
<table border="1" style="width: 100%; color: white; border-collapse: collapse; font-family: 'Rajdhani'; background: rgba(13, 17, 23, 0.6);">
    <tr style="background: rgba(0, 242, 255, 0.2); font-family: 'Orbitron'; color: #00f2ff;">
        <th style="padding: 15px;">Anggota</th>
        <th>Asset Title</th>
        <th>Request Date</th>
        <th>Action</th>
    </tr>
    <?php
    // Ambil data yang statusnya Pending
    $query = mysqli_query($koneksi, "SELECT * FROM tbl_peminjaman 
             JOIN tbl_anggota ON tbl_peminjaman.id_anggota = tbl_anggota.id_anggota 
             JOIN tbl_buku ON tbl_peminjaman.id_buku = tbl_buku.id_buku 
             WHERE tbl_peminjaman.status = 'Pending'");
    
    if (mysqli_num_rows($query) == 0) {
        echo "<tr><td colspan='4' style='text-align:center; padding: 20px;'>NO PENDING REQUESTS FOUND</td></tr>";
    }

    while ($req = mysqli_fetch_assoc($query)) : 
    ?>
    <tr style="text-align: center; border-bottom: 1px solid rgba(0, 242, 255, 0.1);">
        <td style="padding: 15px;"><?= $req['nama_anggota']; ?></td>
        <td><?= $req['judul_buku']; ?></td>
        <td><?= $req['tgl_pinjam']; ?></td>
        
        <td style="padding: 15px;">
            <a href="?page=proses_approve&id=<?= $req['id_peminjam']; ?>&action=setuju" 
               style="background: #39ff14; color: #000; padding: 8px 15px; text-decoration: none; font-family: 'Orbitron'; font-size: 11px; font-weight: bold; border-radius: 3px; display: inline-block;">
               AGREE
            </a>
            
            <a href="?page=proses_approve&id=<?= $req['id_peminjam']; ?>&action=tolak" 
               style="background: #ff3131; color: #fff; padding: 8px 15px; text-decoration: none; font-family: 'Orbitron'; font-size: 11px; margin-left: 10px; border-radius: 3px; display: inline-block;">
               DECLINE
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>