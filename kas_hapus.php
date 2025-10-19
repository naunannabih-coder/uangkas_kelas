<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role']!=='admin') { header("Location: login.php"); exit; }
include "db.php";

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
  $del = mysqli_query($koneksi, "DELETE FROM kas_transaksi WHERE id=$id");
}
header("Location: kas_index.php");
exit;
?>
