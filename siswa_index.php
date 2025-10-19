<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role']!=='admin') { header("Location: login.php"); exit; }
include "db.php";

$q = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY nama");
?>
<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Data Siswa</title>
    <style>
      body {
        font-family: "Poppins", sans-serif;
        background-color:#EFD7BD;
        color: #3e2c19;
        text-align: center;
        height: 600px;
        background-position: center;
        background-size: cover;
        background-repeat: repeat;
      }
      h2 {
        color: #3e2c19;
        margin-top: 40px;
        font-size: 28px;
      }
      a {
        color: #c49a6c;
        text-decoration: none;
        font-weight: 600;
        transition: 0.2s;
      }
      a:hover {
        color: #a67c52;
        text-decoration: underline;
      }
      table {
        margin: 30px auto;
        border-collapse: collapse;
        width: 80%;
        background-color: #fffdf9;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      }
      th {
        background-color: #c49a6c;
        color: #fff;
        padding: 12px;
        text-transform: uppercase;
      }
      td {
        border-bottom: 1px solid #e0c8a7;
        padding: 10px;
      }
      tr:hover {
        background-color: #fff1dc;
      }
      td a {
        background-color: #c49a6c;
        color: white;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 14px;
        margin: 0 2px;
        text-decoration: none;
        transition: 0.2s;
      }
      td a:hover {
        background-color: #a67c52;
      }
      td:nth-child(4) {
        font-weight: bold;
        color: #5a3b1e;
      }
    </style>
  </head>
  <body>
    <h2>Data Siswa</h2>
    <p>
      <a href="dashboard.php">← Dashboard</a> |
      <a href="siswa_tambah.php">+ Tambah Siswa</a>
    </p>

    <table border="1" cellpadding="8" cellspacing="0">
      <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Jenis Kelamin</th>
        <th>Aksi</th>
      </tr>
      <?php while($r=mysqli_fetch_assoc($q)): ?>
      <tr>
        <td><?= htmlspecialchars($r['nim']) ?></td>
        <td><?= htmlspecialchars($r['nama']) ?></td>
        <td><?= htmlspecialchars($r['kelas']) ?></td>
        <td><?= $r['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
        <td>
          <a href="siswa_edit.php?id=<?= $r['id'] ?>">Edit</a> |
          <a href="siswa_hapus.php?id=<?= $r['id'] ?>" onclick="return confirm('Yakin mau hapus data ini?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </body>
</html>
