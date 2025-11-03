<?php
session_start();
if (!isset($_SESSION['username'])) header("Location: ../index.php");
include '../config.php';
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_kegiatan']);
    $mulai = $_POST['tanggal_mulai'];
    $selesai = $_POST['tanggal_selesai'];
    $desk = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $pj = mysqli_real_escape_string($koneksi, $_POST['penanggung_jawab']);
    mysqli_query($koneksi, "INSERT INTO kegiatan (nama_kegiatan,tanggal_mulai,tanggal_selesai,deskripsi,penanggung_jawab) VALUES ('$nama','$mulai','$selesai','$desk','$pj')");
    header("Location: index.php"); exit;
}
?>
<!DOCTYPE html><html><body>
  <h2>Tambah Kegiatan</h2>
  <form method="post">
    Nama: <input name="nama_kegiatan" required><br>
    Tanggal Mulai: <input name="tanggal_mulai" type="date" required><br>
    Tanggal Selesai: <input name="tanggal_selesai" type="date"><br>
    Penanggung Jawab: <input name="penanggung_jawab"><br>
    Deskripsi:<br><textarea name="deskripsi"></textarea><br>
    <button name="simpan">Simpan</button>
  </form>
  <a href="index.php">Kembali</a>
</body></html>

