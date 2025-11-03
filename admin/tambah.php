<?php
session_start();
if (!isset($_SESSION['username'])) header("Location: ../index.php");
include '../config.php';
if (isset($_POST['simpan'])) {
    $u = mysqli_real_escape_string($conn, $_POST['username']);
    $p = mysqli_real_escape_string($conn, $_POST['password']);
    $n = mysqli_real_escape_string($conn, $_POST['nama_admin']);
    $e = mysqli_real_escape_string($conn, $_POST['email']);
    mysqli_query($conn, "INSERT INTO admin (username,password,nama_admin,email) VALUES ('$u','$p','$n','$e')");
    header("Location: index.php"); exit;
}
?>
<!DOCTYPE html><html><body>
  <h2>Tambah Admin</h2>
  <form method="post">
    Username: <input name="username" required><br>
    Password: <input name="password" required><br>
    Nama: <input name="nama_admin"><br>
    Email: <input name="email"><br>
    <button name="simpan">Simpan</button>
  </form>
  <a href="index.php">Kembali</a>
</body></html>

