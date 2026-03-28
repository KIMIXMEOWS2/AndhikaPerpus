<div class="dashboard-header" style="background: rgba(13, 17, 23, 0.4); padding: 30px; border: 1px solid #ffbf00; border-radius: 15px; margin-bottom: 25px; position: relative;">
    <div style="position: absolute; top: 0; left: 0; width: 20px; height: 20px; border-left: 3px solid #ffbf00; border-top: 3px solid #ffbf00;"></div>
    <h1 style="color: #ffbf00; font-family: 'Orbitron'; letter-spacing: 2px;">SECURITY UPDATE</h1>
    <p style="color: #8b949e; font-family: 'Rajdhani';">Silakan masukkan password baru untuk mengamankan akun Anda.</p>
</div>

<div class="form-frame" style="background: rgba(13, 17, 23, 0.6); border: 1px solid rgba(255, 191, 0, 0.2); border-radius: 15px; padding: 35px; max-width: 500px; margin: 0 auto; font-family: 'Rajdhani';">
    <form method="POST" action="password/proses_change_password.php">
        <label style="display: block; color: #ffbf00; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 8px;">PASSWORD BARU</label>
        <input type="password" name="password_baru" placeholder=" Ketik password baru..." required 
               style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: white; margin-bottom: 20px;">

        <label style="display: block; color: #ffbf00; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 8px;">KONFIRMASI PASSWORD</label>
        <input type="password" name="konfirmasi_password" placeholder=" Ulangi password baru..." required 
               style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: white; margin-bottom: 30px;">

        <button type="submit" style="width: 100%; padding: 15px; background: #ffbf00; color: black; border: none; border-radius: 5px; font-family: 'Orbitron'; font-weight: bold; cursor: pointer; box-shadow: 0 0 20px rgba(255, 191, 0, 0.3);">UPDATE PASSWORD</button>
    </form>
</div>