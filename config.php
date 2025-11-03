<?php
// Konfigurasi koneksi database
$koneksi = mysqli_connect("localhost", "root", "", "dahsboard");

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
