<div class="dashboard-header">
    <h1 style="color: #00d2ff; font-family: 'Orbitron'; text-shadow: 0 0 10px rgba(0,210,255,0.5);">UPLOAD NEW ASSET</h1>
    <p style="color: #c9d1d9; font-family: 'Rajdhani';">Otorisasi pendaftaran data ke pangkalan data pusat.</p>
</div>

<div class="form-container-futuristic" style="
    background: rgba(22, 27, 34, 0.6); 
    backdrop-filter: blur(15px); 
    padding: 35px; 
    border-radius: 15px; 
    border: 1px solid rgba(0, 210, 255, 0.3); 
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
    max-width: 850px; 
    margin: 20px auto;
    font-family: 'Rajdhani', sans-serif;">

    <form method="POST" action="buku/simpan_buku.php">

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; margin-bottom: 25px;">
            <div class="input-group">
                <label style="display: block; color: #00d2ff; font-family: 'Orbitron'; font-size: 11px; letter-spacing: 1px; margin-bottom: 10px;">ID ASSET</label>
                <input type="text" name="id_buku" placeholder="SERIAL-XXX" required 
                       style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid rgba(0,210,255,0.2); border-radius: 5px; color: #fff; outline: none;">
            </div>
            <div class="input-group">
                <label style="display: block; color: #00d2ff; font-family: 'Orbitron'; font-size: 11px; letter-spacing: 1px; margin-bottom: 10px;">JUDUL ASSET</label>
                <input type="text" name="judul_buku" placeholder="Judul Buku..." required 
                       style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid rgba(0,210,255,0.2); border-radius: 5px; color: #fff; outline: none;">
            </div>
        </div>

        <div class="input-group" style="margin-bottom: 25px;">
            <label style="display: block; color: #00d2ff; font-family: 'Orbitron'; font-size: 11px; letter-spacing: 1px; margin-bottom: 10px;">DATA LOG / SINOPSIS</label>
            <textarea name="sinopsis_buku" placeholder="Input deskripsi sistem..." required 
                      style="width: 100%; height: 100px; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid rgba(0,210,255,0.2); border-radius: 5px; color: #fff; resize: none; outline: none;"></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
            <div class="input-group">
                <label style="display: block; color: #00d2ff; font-family: 'Orbitron'; font-size: 11px; letter-spacing: 1px; margin-bottom: 10px;">HALAMAN</label>
                <input type="number" name="jumlah_halaman" required 
                       style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid rgba(0,210,255,0.2); border-radius: 5px; color: #fff;">
            </div>
            <div class="input-group">
                <label style="display: block; color: #00d2ff; font-family: 'Orbitron'; font-size: 11px; letter-spacing: 1px; margin-bottom: 10px;">UNIT STOK</label>
                <input type="number" name="jumlah_buku" required 
                       style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid rgba(0,210,255,0.2); border-radius: 5px; color: #39ff14; font-weight: bold;">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
            <div class="input-group">
                <label style="display: block; color: #00d2ff; font-family: 'Orbitron'; font-size: 11px; letter-spacing: 1px; margin-bottom: 10px;">SEKTOR KATEGORI</label>
                <select name="id_kategori" required 
                        style="width: 100%; padding: 12px; background: #0d1117; border: 1px solid rgba(0,210,255,0.2); border-radius: 5px; color: #fff;">
                    <option value="">-- PILIH SEKTOR --</option>
                    <?php
                    $kategori = mysqli_query($koneksi, "SELECT * FROM tbl_kategori");
                    while ($row = mysqli_fetch_assoc($kategori)) {
                        echo "<option value='{$row['id_kategori']}'>{$row['kategori']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="input-group">
                <label style="display: block; color: #00d2ff; font-family: 'Orbitron'; font-size: 11px; letter-spacing: 1px; margin-bottom: 10px;">VENDOR PENERBIT</label>
                <select name="id_penerbit" required 
                        style="width: 100%; padding: 12px; background: #0d1117; border: 1px solid rgba(0,210,255,0.2); border-radius: 5px; color: #fff;">
                    <option value="">-- PILIH VENDOR --</option>
                    <?php
                    $penerbit = mysqli_query($koneksi, "SELECT * FROM tbl_penerbit");
                    while ($row = mysqli_fetch_assoc($penerbit)) {
                        echo "<option value='{$row['id_penerbit']}'>{$row['nama_penerbit']}</option>";
                    }
                    ?>
                </select>
            </div>
        </div>

        <div class="input-group" style="margin-bottom: 35px;">
            <label style="display: block; color: #00d2ff; font-family: 'Orbitron'; font-size: 11px; letter-spacing: 1px; margin-bottom: 10px;">TAHUN TERBIT</label>
            <input type="number" name="tahun_terbit" placeholder="YYYY" required 
                   style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid rgba(0,210,255,0.2); border-radius: 5px; color: #fff;">
        </div>

        <button type="submit" class="btn-save-futuristic" style="
            width: 100%; 
            padding: 15px; 
            background: linear-gradient(45deg, #00d2ff, #3a7bd5); 
            color: black; 
            border: none; 
            border-radius: 5px; 
            font-family: 'Orbitron'; 
            font-weight: bold; 
            letter-spacing: 2px;
            cursor: pointer; 
            transition: 0.3s;
            box-shadow: 0 0 15px rgba(0, 210, 255, 0.4);">
            <i class="fas fa-microchip"></i> EXECUTE UPLOAD
        </button>
    </form>
</div>