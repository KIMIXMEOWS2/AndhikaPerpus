<?php
// Cari ID anggota terbesar dari tabel
$query_id = mysqli_query($koneksi, "SELECT max(id_anggota) as max_id FROM tbl_anggota");
$data_id = mysqli_fetch_array($query_id);
$id_terakhir = $data_id['max_id']; // Contoh: AG003

// Mengambil angka dari ID terakhir (posisi ke-3 setelah 'AG')
$urutan = (int) substr($id_terakhir, 2, 3);
$urutan++; // Tambah 1 menjadi 4

// Membentuk kembali ID baru (AG + format 3 digit angka)
$huruf = "AG";
$id_baru = $huruf . sprintf("%03s", $urutan); // Hasilnya: AG004
?>

<div class="dashboard-header" style="background: rgba(13, 17, 23, 0.4); padding: 30px; border: 1px solid rgba(255, 191, 0, 0.3); border-radius: 15px; margin-bottom: 25px; position: relative;">
    <div style="position: absolute; top: 0; left: 0; width: 20px; height: 20px; border-left: 3px solid #ffbf00; border-top: 3px solid #ffbf00;"></div>
    <h1 style="color: #ffbf00; font-family: 'Orbitron'; letter-spacing: 2px; text-shadow: 0 0 10px rgba(255,191,0,0.5);">REGISTER NEW MEMBER</h1>
</div>

<div class="form-frame" style="background: rgba(13, 17, 23, 0.6); border: 1px solid rgba(255, 191, 0, 0.2); border-radius: 15px; padding: 35px; max-width: 800px; margin: 0 auto; font-family: 'Rajdhani';">
    <form method="POST" action="anggota/simpan_anggota.php">
        <label style="display: block; color: #ffbf00; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 8px;">ID ANGGOTA</label>
        <input type="text" name="id_anggota" value="<?php echo $id_baru; ?>" readonly style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: white; margin-bottom: 20px;">

        <label style="display: block; color: #ffbf00; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 8px;">NAMA LENGKAP</label>
        <input type="text" name="nama_anggota" placeholder=" Nama Lengkap Kamu" required style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: white; margin-bottom: 20px;">

        <label style="display: block; color: #ffbf00; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 8px;">USERNAME</label>
        <input type="text" name="username" placeholder=" Username untuk login" required style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: white; margin-bottom: 20px;">

        <label style="display: block; color: #ffbf00; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 8px;">PASSWORD DEFAULT</label>
        <input type="password" name="password" placeholder=" Password sementara" required style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: white; margin-bottom: 30px;">

        <label style="display: block; color: #ffbf00; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 8px;">ALAMAT</label>
        <textarea name="alamat" placeholder=" Alamat Lengkap Kamu" required style="width: 100%; height: 80px; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: white; margin-bottom: 20px; resize: none;"></textarea>

        <label style="display: block; color: #ffbf00; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 8px;">NO. TELEPON</label>
        <input type="number" placeholder=" Nomor Telepon Kamu" name="notlp" required style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: white; margin-bottom: 30px;">

        <label style="display: block; color: #ffbf00; font-family: 'Orbitron'; font-size: 10px; margin-bottom: 8px;">EMAIL</label>
        <input type="email" placeholder=" Email yang aktif digunakan" name="email" required style="width: 100%; padding: 12px; background: rgba(0,0,0,0.3); border: 1px solid #30363d; border-radius: 5px; color: white; margin-bottom: 30px;">

        <button type="submit" style="width: 100%; padding: 15px; background: #ffbf00; color: black; border: none; border-radius: 5px; font-family: 'Orbitron'; font-weight: bold; cursor: pointer; box-shadow: 0 0 20px rgba(255, 191, 0, 0.3);">SAVE MEMBER DATA</button>
    </form>
</div>