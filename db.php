<?php
// koneksi ke database lokal (XAMPP)
$koneksi = mysqli_connect("localhost", "root", "", "uangkas_project");

// cek koneksi
if (!$koneksi) {
  die("Koneksi gagal: " . mysqli_connect_error());
}

// biar tau kalo udah nyambung
// echo "Koneksi berhasil!";
?>
