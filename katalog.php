<div class="search-container" style="margin-bottom: 30px; display: flex; gap: 15px;">
    <form method="GET" action="" style="display: flex; gap: 10px; width: 100%;">
        <input type="hidden" name="page" value="katalog">
        
        <input type="text" name="cari" placeholder="Search asset title..." 
               value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>"
               style="flex: 2; padding: 12px; background: rgba(13, 17, 23, 0.8); border: 1px solid #00f2ff; border-radius: 8px; color: white; font-family: 'Rajdhani';">

        <select name="kategori" style="flex: 1; padding: 12px; background: rgba(13, 17, 23, 0.8); border: 1px solid #00f2ff; border-radius: 8px; color: white; font-family: 'Rajdhani';">
            <option value="">All Categories</option>
            <?php 
            $kat_query = mysqli_query($koneksi, "SELECT * FROM tbl_kategori");
            while($k = mysqli_fetch_assoc($kat_query)) :
            ?>
                <option value="<?= $k['id_kategori']; ?>" <?= (isset($_GET['kategori']) && $_GET['kategori'] == $k['id_kategori']) ? 'selected' : ''; ?>>
                    <?= $k['kategori']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit" style="padding: 10px 25px; background: #00f2ff; color: black; border: none; border-radius: 8px; font-family: 'Orbitron'; font-weight: bold; cursor: pointer;">
            FILTER
        </button>
        
        <a href="?page=katalog" style="padding: 10px 15px; background: #ff3131; color: white; text-decoration: none; border-radius: 8px; font-family: 'Orbitron'; font-size: 11px; display: flex; align-items: center;">RESET</a>
    </form>
</div>

<div class="dashboard-header" style="margin-bottom: 30px;">
    <h2 style="color: #00f2ff; font-family: 'Orbitron'; letter-spacing: 2px;">ASSET REPOSITORY</h2>
    <p style="color: #888; font-family: 'Rajdhani';">Select an asset to initialize a loan request.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 350px)); gap: 25px;">
    <?php
    // 1. Ambil data filter dari URL
    $cari = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, $_GET['cari']) : '';
    $kategori = isset($_GET['kategori']) ? mysqli_real_escape_string($koneksi, $_GET['kategori']) : '';

    // 2. Bangun Query
    $sql = "SELECT * FROM tbl_buku WHERE 1=1";
    if ($cari != '') {
        $sql .= " AND judul_buku LIKE '%$cari%'";
    }
    if ($kategori != '') {
        $sql .= " AND id_kategori = '$kategori'";
    }
    $sql .= " ORDER BY id_buku DESC";

    $query = mysqli_query($koneksi, $sql);

    // 3. Cek apakah hasil ada
    if (mysqli_num_rows($query) == 0) {
        echo "<div style='grid-column: 1/-1; text-align: center; padding: 50px; color: #ff3131; font-family: \"Orbitron\"; border: 1px dashed #ff3131; border-radius: 15px;'>
                <i class='fas fa-search-minus' style='font-size: 40px; margin-bottom: 15px;'></i><br>
                NO ASSET MATCHES YOUR SEARCH CRITERIA
              </div>";
    }

    // 4. Looping Data
    while ($buku = mysqli_fetch_assoc($query)) :
        $lokasi_foto = "image/" . $buku['foto'];
        if (!empty($buku['foto']) && file_exists($lokasi_foto)) {
            $gambar_final = $lokasi_foto;
        } else {
            $gambar_final = "image/default_cover.png"; 
        }
    ?>
    
    <div class="card-buku" style="background: rgba(13, 17, 23, 0.6); border: 1px solid rgba(0, 242, 255, 0.2); border-radius: 15px; overflow: hidden; position: relative; transition: 0.3s; display: flex; flex-direction: column;">
        
        <div style="position: absolute; top: 10px; right: 10px; background: rgba(57, 255, 20, 0.2); color: #39ff14; padding: 5px 10px; border-radius: 5px; font-size: 10px; border: 1px solid #39ff14; z-index: 2; font-family: 'Orbitron';">
            Available : <?= $buku['jumlah_buku']; ?>
        </div>

        <div style="height: 250px; width: 100%; position: relative; overflow: hidden; background: #000;">
            <img src="<?= $gambar_final; ?>" style="width: 100%; height: 100%; object-fit: cover; filter: brightness(0.8) contrast(1.1);">
            <div style="position: absolute; bottom: 0; left: 0; width: 100%; height: 60%; background: linear-gradient(to bottom, transparent, rgba(13,17,23,1));"></div>
        </div>

        <div style="padding: 20px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <h4 style="color: #00f2ff; font-family: 'Orbitron'; margin-bottom: 10px; font-size: 16px; line-height: 1.4; text-shadow: 0 0 5px rgba(0,242,255,0.3);">
                    <?= $buku['judul_buku']; ?>
                </h4>
                <p style="color: #888; font-size: 12px; height: 40px; overflow: hidden; margin-bottom: 20px; line-height: 1.6; font-family: 'Rajdhani';">
                    <?= $buku['sinopsis_buku']; ?>
                </p>
            </div>

            <?php if ($buku['jumlah_buku'] > 0) : ?>
                <a href="?page=detail_buku&id=<?= $buku['id_buku']; ?>" 
                   style="display: block; text-align: center; background: #00f2ff; color: #000; padding: 12px; border-radius: 5px; text-decoration: none; font-family: 'Orbitron'; font-size: 11px; font-weight: bold;">
                   VIEW DETAILS
                </a>
            <?php else : ?>
                <button disabled style="width: 100%; padding: 12px; background: #222; color: #555; border: 1px solid #333; border-radius: 5px; font-family: 'Orbitron'; font-size: 11px; cursor: not-allowed;">
                    OUT OF STOCK
                </button>
            <?php endif; ?>
        </div>
    </div>
    <?php endwhile; ?>
</div>