<?php
session_start();
if (!isset($_SESSION['username'])) header("Location: ../index.php");
include '../config.php';
$angg = mysqli_query($koneksi, "SELECT * FROM anggota_bem");
if (isset($_POST['simpan'])) {
    $u = mysqli_real_escape_string($koneksi, $_POST['username']);
    $p = mysqli_real_escape_string($koneksi, $_POST['password']);
    $n = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $e = mysqli_real_escape_string($koneksi, $_POST['email']);
    $role = mysqli_real_escape_string($koneksi, $_POST['role']);
    $idangg = intval($_POST['id_anggota']) ?: "NULL";
    $sql = "INSERT INTO user (username,password,nama_lengkap,email,role,id_anggota) VALUES ('$u','$p','$n','$e','$role',".($idangg==="NULL"?"NULL":$idangg).")";
    mysqli_query($koneksi, $sql);
    header("Location: index.php"); exit;
}
?>
<!DOCTYPE html><html><body>
  <h2>Tambah User</h2>
  <form method="post">
    Username:<input name="username" required><br>
    Password:<input name="password" required><br>
    Nama Lengkap:<input name="nama_lengkap"><br>
    Email:<input name="email"><br>
    Role:<select name="role"><option>admin</option><option>anggota</option><option>tamu</option></select><br>
    Anggota (opsional): <select name="id_anggota"><option value="">--none--</option>
      <?php while($a=mysqli_fetch_assoc($angg)){ echo "<option value='{$a['id_anggota']}'>{$a['nama']}</option>"; } ?>
    </select><br>
    <button name="simpan">Simpan</button>
  </form>
  <a href="index.php">Kembali</a>
</body></html>

