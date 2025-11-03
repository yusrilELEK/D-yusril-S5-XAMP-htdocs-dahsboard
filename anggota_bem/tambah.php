<?php
session_start();
if (!isset($_SESSION['username'])) header("Location: ../index.php");
include '../config.php';
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $jab = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    $prodi = mysqli_real_escape_string($koneksi, $_POST['prodi']);
    $angk = mysqli_real_escape_string($koneksi, $_POST['angkatan']);
    mysqli_query($koneksi, "INSERT INTO anggota_bem (nama,nim,jabatan,prodi,angkatan) VALUES ('$nama','$nim','$jab','$prodi','$angk')");
    header("Location: index.php"); exit;
}
?>
<!DOCTYPE html><html><body>
  <h2>Tambah Anggota</h2>
  <form method="post">
    Nama:<input name="nama" required><br>
    NIM:<input name="nim"><br>
    Jabatan:<input name="jabatan"><br>
    Prodi:<input name="prodi"><br>
    Angkatan:<input name="angkatan" type="number"><br>
    <button name="simpan">Simpan</button>
  </form>
  <a href="index.php">Kembali</a>
</body></html>

