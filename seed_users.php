<?php
session_start();
include "db.php";

$made = 0;
$q = mysqli_query($koneksi, "SELECT id, nim, nama FROM siswa");
while($s = mysqli_fetch_assoc($q)){
  $u = $s['nim'];      // username = NIM
  $p = $s['nim'];      // password default = NIM
  $id_s = (int)$s['id'];

  // cek sudah ada akun user untuk siswa ini
  $cek = mysqli_query($koneksi, "SELECT 1 FROM users WHERE id_siswa=$id_s");
  if (!mysqli_fetch_row($cek)) {
    $st = mysqli_prepare($koneksi, "INSERT INTO users(username,password,role,id_siswa) VALUES (?,?, 'user', ?)");
    mysqli_stmt_bind_param($st, "ssi", $u, $p, $id_s);
    mysqli_stmt_execute($st);
    $made++;
  }
}

echo "✅ Berhasil membuat $made akun user dari tabel siswa.";
?>
