<?php
session_start();
if (!isset($_SESSION['username'])) header("Location: ../index.php");
include '../config.php';
$id = intval($_GET['id']);
$r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT file_path FROM dokumen WHERE id_dokumen=$id"));
if ($r && !empty($r['file_path'])) {
    $p = realpath(__DIR__ . '/../../uploads/dokumen_kegiatan/') . DIRECTORY_SEPARATOR . $r['file_path'];
    if ($p && file_exists($p)) unlink($p);
}
mysqli_query($koneksi, "DELETE FROM dokumen WHERE id_dokumen=$id");
header("Location: index.php"); exit;
?>

