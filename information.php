<div class="dashboard-header" style="background: rgba(13, 17, 23, 0.4); padding: 30px; border: 1px solid rgba(0, 210, 255, 0.3); border-radius: 15px; margin-bottom: 25px; position: relative;">
    <div style="position: absolute; top: 0; left: 0; width: 20px; height: 20px; border-left: 3px solid #00d2ff; border-top: 3px solid #00d2ff;"></div>
    <h1 style="color: #00d2ff; font-family: 'Orbitron'; letter-spacing: 2px; text-shadow: 0 0 10px rgba(0,210,255,0.5);">SYSTEM INFORMATION</h1>
    <p style="color: #8b949e; font-family: 'Rajdhani';">Protokol penggunaan dan status operasional Perpustakaan Digital.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; font-family: 'Rajdhani';">
    
    <div style="background: rgba(13, 17, 23, 0.6); border: 1px solid rgba(0, 210, 255, 0.2); padding: 25px; border-radius: 15px;">
        <h3 style="color: #ffbf00; font-family: 'Orbitron'; margin-top: 0;"><i class="fas fa-info-circle"></i> USER GUIDE</h3>
        <ul style="color: #ccc; line-height: 1.8; padding-left: 20px;">
            <li>Cari buku yang tersedia pada menu <b>Daftar Buku</b>.</li>
            <li>Datangi petugas perpustakaan untuk melakukan proses <b>Peminjaman</b> fisik.</li>
            <li>Pastikan mengembalikan buku sebelum <b>Tanggal Jatuh Tempo</b> untuk menghindari sanksi.</li>
            <li>Gunakan menu <b>Profile</b> untuk mengamankan akun dengan mengganti password secara berkala.</li>
        </ul>
    </div>

    <div style="background: rgba(13, 17, 23, 0.6); border: 1px solid rgba(255, 191, 0, 0.2); padding: 25px; border-radius: 15px;">
        <h3 style="color: #ffbf00; font-family: 'Orbitron'; margin-top: 0;"><i class="fas fa-exclamation-triangle"></i> PROTOCOLS</h3>
        <ul style="color: #ccc; line-height: 1.8; padding-left: 20px;">
            <li>Maksimal peminjaman buku adalah <b>3 eksemplar</b> per anggota.</li>
            <li>Durasi peminjaman standar adalah <b>7 hari</b> kalender.</li>
            <li>Keterlambatan akan dikenakan denda sesuai kebijakan sistem perpustakaan.</li>
            <li>Dilarang merusak atau menghilangkan kode barcode/label pada buku.</li>
        </ul>
    </div>

    <div style="background: rgba(13, 17, 23, 0.6); border: 1px solid rgba(0, 210, 255, 0.2); padding: 25px; border-radius: 15px; grid-column: span 1;">
        <h3 style="color: #00d2ff; font-family: 'Orbitron'; margin-top: 0;"><i class="fas fa-server"></i> SYSTEM STATUS</h3>
        <div style="display: flex; flex-direction: column; gap: 10px; color: #8b949e;">
            <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #30363d; padding-bottom: 5px;">
                <span>Database Engine</span>
                <span style="color: #00ff00;">ONLINE</span>
            </div>
            <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #30363d; padding-bottom: 5px;">
                <span>Encryption Level</span>
                <span style="color: #ffbf00;">BCRYPT-HASH</span>
            </div>
            <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #30363d; padding-bottom: 5px;">
                <span>Interface Theme</span>
                <span style="color: #00d2ff;">CYBER-GOLD</span>
            </div>
            <div style="display: flex; justify-content: space-between;">
                <span>System Access</span>
                <span style="color: #fff;"><?php echo strtoupper($_SESSION['level']); ?></span>
            </div>
        </div>
    </div>

</div>

<div style="margin-top: 25px; text-align: center; color: #586069; font-family: 'Orbitron'; font-size: 10px; letter-spacing: 3px;">
    SYSTEM VERSION 2.0.26 // NO DATA LEAK DETECTED
</div>