<?php
session_start();
if (!isset($_SESSION['username'])) header("Location: ../index.php");
include '../config.php';
$id = intval($_GET['id']);
mysqli_query($koneksi, "DELETE FROM anggota_bem WHERE id_anggota=$id");
header("Location: index.php"); exit;
?>

