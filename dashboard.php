<?php
session_start();
include 'config.php';

// CEK LOGIN
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    * {
        margin: 0; padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        background: #f4f6fc;
        display: flex;
        height: 100vh;
        overflow: hidden;
    }

    /* SIDEBAR */
    .sidebar {
        width: 240px;
        background: #222;
        color: #fff;
        transition: width 0.3s ease;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .sidebar.minimized {
        width: 70px;
    }

    .sidebar h3 {
        text-align: center;
        padding: 20px 0;
        font-size: 22px;
        background: #111;
        letter-spacing: 1px;
    }

    .menu {
        list-style: none;
        padding: 0;
    }

    .menu li {
        padding: 15px 20px;
        display: flex;
        align-items: center;
        transition: 0.3s;
        cursor: pointer;
    }

    .menu li:hover {
        background: #333;
    }

    .menu li i {
        font-size: 18px;
        width: 25px;
    }

    .menu li a {
        color: #fff;
        text-decoration: none;
        margin-left: 10px;
        white-space: nowrap;
    }

    .sidebar.minimized li a {
        display: none;
    }

    /* CONTENT AREA */
    .content {
        flex: 1;
        padding: 25px;
        position: relative;
    }

    .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fff;
        padding: 15px 25px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .toggle-btn {
        background: #4e54c8;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 8px 10px;
        cursor: pointer;
        transition: 0.3s;
    }

    .toggle-btn:hover {
        background: #6c63ff;
    }

    h2 {
        margin-top: 25px;
        color: #333;
    }

    .stats {
        display: flex;
        gap: 20px;
        margin-top: 20px;
    }

    .card {
        background: #fff;
        border-radius: 15px;
        padding: 20px;
        flex: 1;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        text-align: center;
    }

    .card i {
        font-size: 35px;
        color: #4e54c8;
        margin-bottom: 10px;
    }

    .card h4 {
        color: #333;
        margin-bottom: 5px;
    }

    .logout {
        text-align: center;
        padding: 15px 0;
        background: #111;
    }

    .logout a {
        color: #f66;
        text-decoration: none;
        font-weight: bold;
    }

</style>
</head>
<body>
    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <div>
            <h3><i class="fa-solid fa-gauge"></i> <span class="title">Dashboard</span></h3>
            <ul class="menu">
                <li><i class="fa-solid fa-user-shield"></i><a href="admin/index.php">Admin</a></li>
                <li><i class="fa-solid fa-users"></i><a href="anggota_bem/index.php">Anggota BEM</a></li>
                <li><i class="fa-solid fa-user"></i><a href="user/index.php">User</a></li>
                <li><i class="fa-solid fa-calendar-check"></i><a href="kegiatan/index.php">Kegiatan</a></li>
                <li><i class="fa-solid fa-folder-open"></i><a href="dokumen_kegiatan/index.php">Dokumen</a></li>
            </ul>
        </div>
        <div class="logout">
            <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </div>

    <!-- KONTEN -->
    <div class="content">
        <div class="topbar">
            <button class="toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
            <p><b><?=htmlspecialchars($_SESSION['username'])?></b> (<?=htmlspecialchars($_SESSION['role'])?>)</p>
        </div>

        <h2>Selamat datang, <?=htmlspecialchars($_SESSION['username'])?>!</h2>

        <?php
            $cntA = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM anggota_bem"));
            $cntK = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM kegiatan"));
            $cntD = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM dokumen"));
        ?>

        <div class="stats">
            <div class="card">
                <i class="fa-solid fa-users"></i>
                <h4>Anggota BEM</h4>
                <p><b><?=$cntA?></b> orang</p>
            </div>
            <div class="card">
                <i class="fa-solid fa-calendar-check"></i>
                <h4>Kegiatan</h4>
                <p><b><?=$cntK?></b> aktif</p>
            </div>
            <div class="card">
                <i class="fa-solid fa-file-lines"></i>
                <h4>Dokumen</h4>
                <p><b><?=$cntD?></b> berkas</p>
            </div>
        </div>
    </div>

<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("minimized");
}
</script>
</body>
</html>
