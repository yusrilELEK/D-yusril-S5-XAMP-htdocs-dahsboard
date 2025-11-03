<?php
session_start();
if (!isset($_SESSION['username'])) header("Location: ../index.php");
include '../config.php';
$id = intval($_GET['id']);
if (isset($_POST['update'])) {
    $u = mysqli_real_escape_string($conn, $_POST['username']);
    $p = mysqli_real_escape_string($conn, $_POST['password']);
    $n = mysqli_real_escape_string($conn, $_POST['nama_admin']);
    $e = mysqli_real_escape_string($conn, $_POST['email']);
    mysqli_query($conn, "UPDATE admin SET username='$u', password='$p', nama_admin='$n', email='$e' WHERE id_admin=$id");
    header("Location: index.php"); exit;
}
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM admin WHERE id_admin=$id"));
?>
<!DOCTYPE html><html><body>
  <h2>Edit Admin</h2>
  <form method="post">
    Username: <input name="username" value="<?=htmlspecialchars($row['username'])?>"><br>
    Password: <input name="password" value="<?=htmlspecialchars($row['password'])?>"><br>
    Nama: <input name="nama_admin" value="<?=htmlspecialchars($row['nama_admin'])?>"><br>
    Email: <input name="email" value="<?=htmlspecialchars($row['email'])?>"><br>
    <button name="update">Update</button>
  </form>
  <a href="index.php">Kembali</a>
</body></html>

