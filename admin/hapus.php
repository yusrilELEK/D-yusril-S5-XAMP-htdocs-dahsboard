<?php
session_start();
if (!isset($_SESSION['username'])) header("Location: ../index.php");
include '../config.php';
$id = intval($_GET['id']);
mysqli_query($conn, "DELETE FROM admin WHERE id_admin=$id");
header("Location: index.php"); exit;
?>

