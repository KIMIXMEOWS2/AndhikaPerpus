<div class="dashboard-header" style="background: rgba(13, 17, 23, 0.4); padding: 30px; border: 1px solid rgba(0, 210, 255, 0.3); border-radius: 15px; margin-bottom: 25px;">
    <h1 style="color: #f093fb; font-family: 'Orbitron'; text-shadow: 0 0 10px rgba(0,210,255,0.5);">REGISTER SECTOR</h1>
    <p style="color: #8b949e; font-family: 'Rajdhani';">Input data kategori baru ke dalam sistem arsip digital.</p>
</div>

<div class="form-container-match" style="background: rgba(13, 17, 23, 0.6); border: 1px solid rgba(0, 210, 255, 0.2); border-radius: 15px; padding: 40px; max-width: 600px; margin: 0 auto;">
    <form method="POST" action="kategori/simpan_kategori.php">
        <div style="margin-bottom: 25px;">
            <label style="display: block; color: #f093fb; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 10px; letter-spacing: 1px;">ID KATEGORI</label>
            <input type="text" name="id_kategori" placeholder="Contoh: KT01" required 
                   style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: white; outline: none;">
        </div>

        <div style="margin-bottom: 30px;">
            <label style="display: block; color: #f093fb; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 10px; letter-spacing: 1px;">NAMA KATEGORI</label>
            <input type="text" name="kategori" placeholder="Input Nama Kategori..." required 
                   style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: white; outline: none;">
        </div>

        <button type="submit" style="width: 100%; padding: 15px; background: #f093fb; color: #fff; border: none; border-radius: 5px; font-family: 'Orbitron'; font-weight: bold; cursor: pointer; box-shadow: 0 0 20px rgba(240,147,251,0.3);">
            SAVE CATEGORY
        </button>
    </form>
</div>