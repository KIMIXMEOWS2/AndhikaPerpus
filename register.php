<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Cyber Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #0d1117;
            font-family: 'Rajdhani', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: white;
        }
        .register-container {
            width: 700px;
            padding: 40px;
            background: rgba(13, 17, 23, 0.9);
            border: 2px solid #00d2ff;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 210, 255, 0.3);
        }
        h2 {
            text-align: center;
            font-family: 'Orbitron', sans-serif;
            color: #00d2ff;
            letter-spacing: 2px;
            margin-bottom: 30px;
            text-shadow: 0 0 10px rgba(0, 210, 255, 0.5);
        }
        .form-group { 
            margin-bottom: 20px; 
            position: relative; /* Kunci agar ikon mata tidak melayang liar */
        }
        label { 
            display: block; 
            color: #00d2ff; 
            font-size: 12px; 
            margin-bottom: 8px; 
            font-family: 'Orbitron'; 
        }
        input, textarea {
            width: 100%;
            padding: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 210, 255, 0.3);
            border-radius: 5px;
            color: white;
            box-sizing: border-box;
            font-family: 'Rajdhani';
            font-size: 16px;
        }
        input:focus, textarea:focus { 
            outline: none; 
            border-color: #00d2ff; 
            background: rgba(0, 210, 255, 0.1);
            box-shadow: 0 0 10px rgba(0, 210, 255, 0.5);
        }
        .btn-register {
            width: 100%;
            padding: 15px;
            background: transparent;
            border: 2px solid #00d2ff;
            color: #00d2ff;
            font-family: 'Orbitron';
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s ease-in-out;
            letter-spacing: 2px;
        }
        .btn-register:hover { 
            background: #00d2ff; 
            color: #000; 
            box-shadow: 0 0 25px #00d2ff; 
        }
        .login-link { 
            text-align: center; 
            margin-top: 25px; 
            font-size: 14px; 
        }
        .login-link a { 
            color: #00d2ff; 
            text-decoration: none; 
            font-weight: bold; 
            transition: 0.3s;
        }
        .login-link a:hover {
            text-shadow: 0 0 10px #00d2ff;
        }
        /* Style khusus ikon mata */
        #togglePassword {
            position: absolute;
            right: 15px;
            top: 42px; /* Disesuaikan agar pas di tengah input password */
            cursor: pointer;
            color: #00d2ff;
            opacity: 0.7;
            transition: 0.3s;
        }
        #togglePassword:hover {
            opacity: 1;
            text-shadow: 0 0 8px #00d2ff;
        }
    </style>
</head>
<body>

<div class="register-container">
    <h2>NEW ACCESS</h2>
    <form action="proses_register.php" method="POST">
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            
            <div>
                <div class="form-group">
                    <label>FULL NAME</label>
                    <input type="text" name="nama_anggota" placeholder="Your full name" required>
                </div>
                <div class="form-group">
                    <label>USERNAME</label>
                    <input type="text" name="username" placeholder="Choose username" required>
                </div>
                <div class="form-group">
                    <label>PASSWORD</label>
                    <input type="password" name="password" id="pass_input" placeholder="Min. 6 characters" required>
                    <i class="fas fa-eye" id="togglePassword"></i>
                </div>
            </div>

            <div>
                <div class="form-group">
                    <label>EMAIL</label>
                    <input type="email" name="email" placeholder="example@mail.com" required>
                </div>
                <div class="form-group">
                    <label>CONTACT (WA)</label>
                    <input type="text" name="notlp" placeholder="08xxx" required>
                </div>
                <div class="form-group">
                    <label>ADDRESS</label>
                    <textarea name="alamat" rows="5" placeholder="Your current address" required style="resize: none;"></textarea>
                </div>
            </div>

        </div>
        
        <button type="submit" name="register" class="btn-register">INITIALIZE ACCOUNT</button>
    </form>
    
    <div class="login-link">
        Already have access? <a href="login.php">Login</a>
    </div>
</div>

<script>
    // Script untuk toggle password
    document.addEventListener('DOMContentLoaded', function () {
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#pass_input');

        togglePassword.addEventListener('click', function () {
            // Cek tipe saat ini
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Ganti icon (eye / eye-slash)
            this.classList.toggle('fa-eye-slash');
        });
    });
</script>

</body>
</html>