<?php
session_start();
include 'inc/koneksi.php';

$error_msg = ""; 

if (isset($_POST['login'])) {
    // 1. Ambil input dari form
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password_input = $_POST['password']; // Password yang diketik user (misal: 112234)

    // 2. Cari di tbl_anggota berdasarkan username saja
    // Catatan: Pastikan nama tabelnya 'tbl_anggota', bukan 'users'
    $query = "SELECT * FROM tbl_anggota WHERE username='$username'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) === 1) {
        $data = mysqli_fetch_assoc($result);

        // 3. VERIFIKASI: Cek apakah input cocok dengan hash di database
        if (password_verify($password_input, $data['password'])) {
            
            // Login sukses! Simpan data ke session
            $_SESSION['username']   = $data['username'];
            $_SESSION['nama']       = $data['nama_anggota'];
            $_SESSION['id_anggota'] = $data['id_anggota'];
            $_SESSION['level']      = $data['level']; // Simpan level (Admin/Anggota)

            header("Location: dashboard.php");
            exit;
        } else {
            $error_msg = "Password yang anda masukkan salah!";
        }
    } else {
        $error_msg = "Username tidak ditemukan!";
    } 
}
?>

<!DOCTYPE html> 
<html> 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<head> 
    <title>Form Login</title> 
    <link rel="stylesheet" href="login.css">
</head> 
<body> 

<div class="container">
    <h2><b>Form Login</b></h2> 


    <!-- Form login -->
    <form method="POST">
        <label><b>Username:</b></label>
        <input type="text" name="username" placeholder="masukan username anda" required>

        <div style="position: relative; margin-bottom: 20px;">
            <label><b>Password:</b></label>
            <input type="password" name="password" id="pass_input" placeholder="masukan password anda" required>

            <i class="fas fa-eye" id="togglePassword" 
            style="position: absolute; right: 15px; top: 40px; cursor: pointer; color: #00f2ff;"></i>
        </div>
        
    
     <!-- Tampilkan pesan error jika ada -->
     <?php if ($error_msg !== "") : ?>
        <div class="alert error">
            <i class="fas fa-exclamation-triangle"></i> <?php echo $error_msg; ?>
        </div>
     <?php endif; ?>

    <!-- Tombol submit -->
        <button type="submit" name="login"><b>Login</b></button> 
    </form> <br>

    <a>Belum punya akun? <a href="register.php" style="color: #00f2ff; font-weight: bold;">Register</a></a>

</div>

<div> 

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#pass_input');

    togglePassword.addEventListener('click', function (e) {
        // Switch antara tipe password dan text
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        
        // Toggle icon mata (eye vs eye-slash)
        this.classList.toggle('fa-eye-slash');
    });
</script>

</body> 
</html>