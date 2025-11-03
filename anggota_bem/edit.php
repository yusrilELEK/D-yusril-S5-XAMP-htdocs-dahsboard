<?php
session_start();
if (!isset($_SESSION['username'])) header("Location: ../index.php");
include '../config.php';
$id = intval($_GET['id']);
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $jab = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    $prodi = mysqli_real_escape_string($koneksi, $_POST['prodi']);
    $angk = mysqli_real_escape_string($koneksi, $_POST['angkatan']);
    mysqli_query($koneksi, "UPDATE anggota_bem SET nama='$nama', nim='$nim', jabatan='$jab', prodi='$prodi', angkatan='$angk' WHERE id_anggota=$id");
    header("Location: index.php"); exit;
}
$row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM anggota_bem WHERE id_anggota=$id"));
?>
<!DOCTYPE html><html><body>
  <h2>Edit Anggota</h2>
  <form method="post">
    Nama:<input name="nama" value="<?=htmlspecialchars($row['nama'])?>"><br>
    NIM:<input name="nim" value="<?=htmlspecialchars($row['nim'])?>"><br>
    Jabatan:<input name="jabatan" value="<?=htmlspecialchars($row['jabatan'])?>"><br>
    Prodi:<input name="prodi" value="<?=htmlspecialchars($row['prodi'])?>"><br>
    Angkatan:<input name="angkatan" type="number" value="<?=htmlspecialchars($row['angkatan'])?>"><br>
    <button name="update">Update</button>
  </form>
  <a href="index.php">Kembali</a>
</body></html>

