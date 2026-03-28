<?php 
// Query data buku dengan JOIN kategori dan penerbit
$data = mysqli_query($koneksi, "
    SELECT b.*, k.kategori, p.nama_penerbit 
    FROM tbl_buku b
    LEFT JOIN tbl_kategori k ON b.id_kategori = k.id_kategori
    LEFT JOIN tbl_penerbit p ON b.id_penerbit = p.id_penerbit
");
?>

<div class="dashboard-header">
    <h1 style="color: #00d2ff; font-family: 'Orbitron';">DATABASE ASSET: BUKU</h1>
    <p>Manajemen koleksi buku dan log inventaris perpustakaan.</p>
</div>

<?php if ($_SESSION['level'] == 'Admin') : ?>
    <a href="?page=tambah_buku" class="btn-add">
        <i class="fas fa-plus"></i> ADD NEW ASSET
    </a>
<?php endif; ?>

<div class="table-container">
    <table> 
        <thead>
            <tr> 
                <th>ID BUKU</th> 
                <th>JUDUL BUKU</th> 
                <th>SINOPSIS</th> 
                <th>STOK</th> 
                <th>HALAMAN</th> 
                <th>KATEGORI</th> 
                <th>PENERBIT</th> 
                <th>TAHUN</th>
                <?php if ($_SESSION['level'] == 'Admin') : ?>
                    <th>AKSI</th>
                <?php endif; ?>
            </tr> 
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_array($data)) { ?> 
                <tr> 
                    <td style="font-family: 'Orbitron'; color: #00d2ff; font-size: 11px;">
                        <?php echo $row['id_buku']; ?>
                    </td>
                    
                    <td style="color: #fff; font-weight: bold;">
                        <?php echo $row['judul_buku']; ?>
                    </td>
                    
                   <td style="font-size: 12px; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                     <?php 
                      // Membersihkan karakter Enter agar tidak merusak JavaScript alert
                      $sinopsis_clean = str_replace(array("\r", "\n"), ' ', $row['sinopsis_buku']); 
                     ?>
                      <a href="javascript:void(0)" 
                        onclick="alert('SINOPSIS LENGKAP:\n\n<?php echo addslashes($sinopsis_clean); ?>')" 
                        style="color: #fff; text-decoration: none; cursor: pointer;">
                        <?php echo $row['sinopsis_buku']; ?>
                      </a>
                   </td>

                    <td style="color: #39ff14; font-weight: bold;">
                        <?php echo $row['jumlah_buku']; ?>
                    </td>

                    <td style="color: #ddff00; font-weight: bold;">
                        <?php echo $row['jumlah_halaman']; ?>
                    </td>
                    
                    <td>
                        <span style="border: 1px solid #00d2ff; padding: 2px 6px; border-radius: 4px; font-size: 10px; color: #00d2ff;">
                            <?php echo $row['kategori']; ?>
                        </span>
                    </td>
                    
                    <td><?php echo $row['nama_penerbit']; ?></td>
                    
                    <td><?php echo $row['tahun_terbit']; ?></td>

                    <?php if ($_SESSION['level'] == 'Admin') : ?>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <a href="?page=edit_buku&id_buku=<?php echo $row['id_buku']; ?>" class="btn-action btn-edit">
                                    <i class="fas fa-edit"></i>
                                </a> 
                                <a href="buku/hapus_buku.php?id_buku=<?php echo $row['id_buku']; ?>" 
                                   class="btn-action btn-delete" 
                                   onclick="return confirm('Yakin hapus data?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    <?php endif; ?>

                </tr> 
            <?php } ?> 
        </tbody>
    </table> 
</div>