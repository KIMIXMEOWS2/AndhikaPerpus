<?php
session_start();
include "inc/koneksi.php";

if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

$user = $_SESSION['username'];

/**
 * LOGIKA CEK DUA TABEL (Agar Admin & Member terbaca)
 */
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$user'");
$tampil = mysqli_fetch_array($query);

if (!$tampil) {
    $query = mysqli_query($koneksi, "SELECT * FROM tbl_anggota WHERE username='$user'");
    $tampil = mysqli_fetch_array($query);
}

// Tentukan level (apakah dari tabel users atau tbl_anggota)
$level_user = $tampil['level'] ?? $tampil['akses'] ?? 'Anggota';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Perpustakaan Digital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="dashboard.css">
</head>

<body>

    <div class="topbar">
        <div class="topbar-left">
            <h1 class="topbar-title">DASHBOARD PERPUSTAKAAN</h1>
        </div>
        <div class="topbar-right">
            <div class="status-container">
                <span class="pulse-lamp"></span>
                <span class="system-status"><?php echo strtoupper($level_user); ?> ACTIVE</span>
            </div>
            <div class="user-pill">
                <i class="fas fa-user-circle"></i>
                <span><?php echo strtoupper($tampil['username'] ?? 'USER'); ?></span>
            </div>
        </div>
    </div>

    <div class="sidebar">
        <div class="sidebar-branding">
            <p><?php echo ($level_user == 'Admin') ? 'Admin Control' : 'Member Area'; ?></p>
        </div>

        <ul>
            <li><a href="?page=information"><i class="fas fa-info-circle"></i> Information</a></li>
            <li><a href="?page=awal"><i class="fas fa-home"></i> Dashboard</a></li>
            
            <?php if ($level_user == 'Admin') : ?>
            <li><a href="?page=buku"><i class="fas fa-book"></i> BUKU</a></li>
            <?php endif; ?>

            <li><a href="?page=katalog"><i class="fas fa-th-large"></i> KATALOG</a></li>
            
            <?php if ($level_user == 'Admin') : ?>
                <li><a href="?page=kategori"><i class="fas fa-list"></i> Kategori</a></li>
                <li><a href="?page=penerbit"><i class="fas fa-print"></i> Penerbit</a></li>
                <li><a href="?page=anggota"><i class="fas fa-users"></i> Anggota</a></li>
            <?php endif; ?>    
                
            <li><a href="?page=peminjaman"><i class="fas fa-user-friends"></i> Peminjaman</a></li>
            
            <?php if ($level_user == 'Admin') : ?>
                <li><a href="?page=approval"><i class="fas fa-check-circle"></i> Approval</a></li>
            <?php endif; ?>

            <li><a href="?page=profile"><i class="fas fa-user-shield"></i> Profile</a></li>

            <hr style="border: 0.5px solid rgba(0, 210, 255, 0.1); margin: 15px 20px;">
            <li>

                <a href="logout.php" onclick="openLogoutModal(event)" style="color: #ff4d4d;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <div class="main-wrapper">
        <?php
        $page = $_GET['page'] ?? 'awal';
        if ($page == 'awal') :
        ?>
            <div class="dashboard-header">
                <h1>Selamat Datang, <?php echo strtoupper($tampil['username'] ?? 'USER'); ?>!</h1>
                <p>Status Akses: <b style="color:#00f2ff;"><?php echo strtoupper($level_user); ?></b></p>
            </div>
        <?php endif; ?>

        <div class="dashboard-content">
            <?php
            // switch case tetap seperti milikmu, tidak diubah
            switch ($page) {
                
                // Awal Dashboard     
                case 'awal': include "awal.php"; break;

                // Information Page
                case 'information': include "information.php"; break;
                
                // Buku Management
                case 'buku': include "buku/view_buku.php"; break;
                case 'tambah_buku': include "buku/form_tambah_buku.php"; break;
                case 'edit_buku': include "buku/edit_buku.php"; break;

                // Katalog untuk Member
                case 'katalog': include "katalog.php"; break;
                
                // Detail Buku untuk Member
                case 'detail_buku': include "detail_buku.php"; break;

                // Proses Request Peminjaman untuk Member
                case 'proses_request': include "proses_request.php"; break;

                // Process Approval for Admin
                case 'approval': include "persetujuan/approval.php"; break;
                case 'proses_approve': include "persetujuan/proses_approve.php"; break;

                // Kategori Management
                case 'kategori': include "kategori/view_kategori.php"; break;
                case 'tambah_kategori': include "kategori/form_tambah_kategori.php"; break;
                case 'edit_kategori': include "kategori/edit_kategori.php"; break;
                
                // Penerbit Management
                case 'penerbit': include "penerbit/view_penerbit.php"; break;
                case 'tambah_penerbit': include "penerbit/form_tambah_penerbit.php"; break;
                case 'edit_penerbit': include "penerbit/edit_penerbit.php"; break;
               
                // Anggota Management
                case 'anggota': include "anggota/view_anggota.php"; break;
                case 'tambah_anggota': include "anggota/form_tambah_anggota.php"; break;
                case 'edit_anggota': include "anggota/edit_anggota.php"; break;
                
                // Peminjaman Management
                case 'peminjaman': include "peminjaman/view_peminjaman.php"; break;
                case 'tambah_peminjaman': include "peminjaman/form_tambah_peminjaman.php"; break;
                case 'profile': include "profile.php"; break;

                // Change Password Page
                case 'change_password': include "password/change_password.php"; break;
                
                // Default Page (Jika halaman tidak ditemukan)
                default:
                    echo "<div class='dashboard-header' style='border-color: #ff4d4d;'>
                            <h2 style='color: #ff4d4d;'><i class='fas fa-exclamation-triangle'></i> Halaman tidak ditemukan!</h2>
                          </div>";
                    break;
            }
            ?>
        </div>
    </div>

    <div id="logoutModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <i class="fas fa-power-off pulse-icon"></i>
                <h2>TERMINATE SESSION?</h2>
            </div>
            <p>Apakah Anda yakin ingin keluar dari sistem?</p>
            <div class="modal-buttons">
                <button onclick="closeLogoutModal()" class="btn-cancel">CANCEL</button>
                <a href="logout.php" class="btn-confirm">LOGOUT SYSTEM</a>
            </div>
        </div>
    </div>

    <script>
        function openLogoutModal(event) {
            event.preventDefault();
            document.getElementById('logoutModal').classList.add('active');
        }
        function closeLogoutModal() {
            document.getElementById('logoutModal').classList.remove('active');
        }
    </script>

</body>
</html>