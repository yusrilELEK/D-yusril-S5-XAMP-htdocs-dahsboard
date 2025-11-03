<?php
session_start();
if (!isset($_SESSION['username'])) header("Location: ../index.php");
include '../config.php';
$keg = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY nama_kegiatan");
$err = "";
if (isset($_POST['upload'])) {
    $id_kegiatan = intval($_POST['id_kegiatan']) ?: "NULL";
    $nama = mysqli_real_escape_string($conn, $_POST['nama_dokumen']);
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis_dokumen']);
    $tanggal = date('Y-m-d');

    $targetDir = realpath(__DIR__ . '/../../uploads/dokumen_kegiatan/');
    if ($targetDir === false) {
        // buat folder jika belum ada
        $base = __DIR__ . '/../../uploads/dokumen_kegiatan/';
        mkdir($base, 0777, true);
        $targetDir = realpath($base);
    }
    $file = $_FILES['file']['name'];
    $tmp = $_FILES['file']['tmp_name'];
    $safe = time() . "_" . preg_replace('/[^A-Za-z0-9_\-\.]/','_', $file);
    $target = $targetDir . DIRECTORY_SEPARATOR . $safe;

    if (move_uploaded_file($tmp, $target)) {
        $sql = "INSERT INTO dokumen (id_kegiatan, nama_dokumen, jenis_dokumen, tanggal_upload, file_path) VALUES (".($id_kegiatan==="NULL"?"NULL":$id_kegiatan).", '$nama', '$jenis', '$tanggal', '$safe')";
        mysqli_query($conn, $sql);
        header("Location: index.php"); exit;
    } else {
        $err = "Gagal upload file.";
    }
}
?>
<!DOCTYPE html><html><body>
  <h2>Upload Dokumen</h2>
  <?php if($err) echo "<p style='color:red;'>$err</p>"; ?>
  <form method="post" enctype="multipart/form-data">
    Nama Dokumen: <input name="nama_dokumen" required><br>
    Jenis Dokumen: <input name="jenis_dokumen"><br>
    Kegiatan (opsional):
    <select name="id_kegiatan">
      <option value="">-- none --</option>
      <?php while($k=mysqli_fetch_assoc($keg)){ echo "<option value='{$k['id_kegiatan']}'>{$k['nama_kegiatan']}</option>"; } ?>
    </select><br>
    File: <input type="file" name="file" required><br>
    <button name="upload">Upload</button>
  </form>
  <a href="index.php">Kembali</a>
</body></html>

