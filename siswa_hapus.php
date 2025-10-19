<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role']!=='admin') { header("Location: login.php"); exit; }
include "db.php";

$id = (int)($_GET['id'] ?? 0);
mysqli_query($koneksi, "DELETE FROM siswa WHERE id=$id");
header("Location: siswa_index.php");
exit;
