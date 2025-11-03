<?php
session_start();
if (!isset($_SESSION['username'])) header("Location: ../index.php");
include '../config.php';
$res = mysqli_query($koneksi, "SELECT u.*, a.nama as nama_anggota FROM user u LEFT JOIN anggota_bem a ON u.id_anggota=a.id_anggota");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data User</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #ffffff 0%, #e8e8e8 100%);
      color: #222;
      margin: 0;
      padding: 60px 40px;
    }
    h2 {
      text-align: center;
      letter-spacing: 1px;
      margin-bottom: 35px;
      color: #111;
      font-size: 28px;
      text-transform: uppercase;
    }
    .nav {
      text-align: center;
      margin-bottom: 30px;
    }
    .nav a {
      background: #000;
      color: #fff;
      text-decoration: none;
      padding: 10px 18px;
      border-radius: 8px;
      margin: 0 8px;
      font-weight: 500;
      transition: 0.3s;
      box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    .nav a:hover {
      background: #444;
      transform: translateY(-2px);
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 14px;
      overflow: hidden;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    thead {
      background: linear-gradient(90deg, #111 0%, #333 100%);
      color: #fff;
    }
    th, td {
      padding: 14px 12px;
      text-align: center;
    }
    th {
      font-weight: 600;
      letter-spacing: 0.5px;
      font-size: 15px;
    }
    tr:nth-child(even) {
      background-color: #f7f7f7;
    }
    tr:hover {
      background-color: #e9e9e9;
      transition: 0.2s;
    }
    td {
      color: #333;
      border-bottom: 1px solid #ddd;
    }
    .aksi a {
      color: #0077cc;
      text-decoration: none;
      font-weight: 500;
      margin: 0 4px;
      transition: 0.3s;
    }
    .aksi a:hover {
      color: #005fa3;
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <h2>Data User</h2>
  <div class="nav">
    <a href="tambah.php">+ Tambah User</a>
    <a href="../dashboard.php">Dashboard</a>
  </div>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Username</th>
        <th>Nama Lengkap</th>
        <th>Role</th>
        <th>Anggota BEM</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no=1; while($r=mysqli_fetch_assoc($res)){ ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($r['username']) ?></td>
          <td><?= htmlspecialchars($r['nama_lengkap']) ?></td>
          <td><?= htmlspecialchars($r['role']) ?></td>
          <td><?= htmlspecialchars($r['nama_anggota']) ?></td>
          <td class="aksi">
            <a href="edit.php?id=<?= $r['id_user'] ?>">Edit</a> | 
            <a href="hapus.php?id=<?= $r['id_user'] ?>" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</body>
</html>
