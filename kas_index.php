<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role']!=='admin') { header("Location: login.php"); exit; }
include "db.php";

$masuk  = mysqli_fetch_row(mysqli_query($koneksi,"SELECT COALESCE(SUM(jumlah),0) FROM kas_transaksi WHERE tipe='masuk'"))[0];
$keluar = mysqli_fetch_row(mysqli_query($koneksi,"SELECT COALESCE(SUM(jumlah),0) FROM kas_transaksi WHERE tipe='keluar'"))[0];
$saldo  = $masuk - $keluar;

$q = mysqli_query($koneksi, "
  SELECT kt.*, s.nama 
  FROM kas_transaksi kt
  LEFT JOIN siswa s ON s.id = kt.id_siswa
  ORDER BY tanggal DESC, id DESC
");
?>
<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Transaksi Kas</title>
    <style>
      :root {
        --coffee: #c49a6c;
        --coffee-dark: #a67c52;
        --paper: #fff8ef;
        --ink: #3e2c19;
        --card: #fffdf9;
        --line: #e8d9c5;
        --radius: 14px;
      }

      * { box-sizing: border-box; }

      body {
        font-family: "Poppins", sans-serif;
        background-color:#EFD7BD;
        color: var(--ink);
        margin: 0;
        padding: 40px 20px;
      }

      h2 {
        text-align: center;
        font-size: 32px;
        margin-bottom: 10px;
      }

      p a, .links a {
        color: var(--coffee);
        text-decoration: none;
        font-weight: 600;
        transition: 0.2s;
      }
      p a:hover, .links a:hover { color: var(--coffee-dark); text-decoration: underline; }

      .summary {
        max-width: 700px;
        margin: 0 auto 25px;
        background: var(--card);
        border-radius: var(--radius);
        padding: 16px;
        border: 1px solid var(--line);
        box-shadow: 0 8px 20px rgba(0,0,0,.06);
        font-weight: 600;
        text-align: center;
      }
      .summary span { display: inline-block; margin: 0 6px; }
      .summary .saldo { color: #0f7a3d; font-weight: 700; }

      table {
        border-collapse: collapse;
        margin: 0 auto;
        width: 90%;
        max-width: 1000px;
        background: var(--card);
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
      }
      th {
        background: var(--coffee);
        color: white;
        padding: 12px;
        text-transform: uppercase;
      }
      td {
        border-bottom: 1px solid var(--line);
        padding: 10px;
        font-size: 15px;
      }
      tr:hover { background: #fff2e0; }

      .links { text-align: center; margin-bottom: 15px; }

      .btn-add, .btn-link, .btn-del {
        display: inline-block;
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 4px 10px rgba(196,154,108,.25);
        transition: 0.2s;
        color: #fff !important;
      }
      .btn-add, .btn-link { background: var(--coffee); }
      .btn-add:hover, .btn-link:hover { background: var(--coffee-dark); transform: translateY(-2px); }

      /* tombol hapus warna “latte merah” */
      .btn-del {
        background: #d86b6b;
        box-shadow: 0 4px 10px rgba(216,107,107,.25);
      }
      .btn-del:hover { background: #bf5555; transform: translateY(-2px); }

      /* badge tipe */
      .chip {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 12px;
      }
      .chip-masuk { background:#e9f8ef; color:#0f7a3d; border:1px solid #bfe7cc; }
      .chip-keluar{ background:#fff0f0; color:#b01515; border:1px solid #ffd0d0; }

      /* rapihin kolom jumlah biar rata kanan */
      .num { text-align: right; white-space: nowrap; }
      .aksi { white-space: nowrap; text-align: center; }
    </style>
  </head>
  <body>
    <h2>Transaksi Kas</h2>

    <div class="summary">
      <span>Total Masuk: Rp<?=number_format($masuk,0,',','.')?></span> |
      <span>Total Keluar: Rp<?=number_format($keluar,0,',','.')?></span> |
      <span class="saldo">Saldo: Rp<?=number_format($saldo,0,',','.')?></span>
    </div>

    <div class="links">
      <a href="dashboard.php" class="btn-link">← Dashboard</a>
      <a href="kas_tambah.php" class="btn-add">+ Tambah Transaksi</a>
    </div>

    <table border="1" cellpadding="8" cellspacing="0">
      <tr>
        <th>Tanggal</th>
        <th>Bulan</th>
        <th>Nama</th>
        <th>Tipe</th>
        <th>Jumlah</th>
        <th>Keterangan</th>
        <th>Aksi</th>
      </tr>
      <?php while($r=mysqli_fetch_assoc($q)): ?>
        <tr>
          <td><?= htmlspecialchars($r['tanggal']) ?></td>
          <td><?= htmlspecialchars($r['bulan']) ?></td>
          <td><?= htmlspecialchars($r['nama'] ?? '-') ?></td>
          <td>
            <?php if($r['tipe']==='masuk'): ?>
              <span class="chip chip-masuk">MASUK</span>
            <?php else: ?>
              <span class="chip chip-keluar">KELUAR</span>
            <?php endif; ?>
          </td>
          <td class="num">Rp<?= number_format($r['jumlah'],0,',','.') ?></td>
          <td><?= htmlspecialchars($r['keterangan']) ?></td>
          <td class="aksi">
            <a class="btn-del" href="kas_hapus.php?id=<?= $r['id'] ?>"
               onclick="return confirm('Yakin mau hapus transaksi ini?')">🗑 Hapus</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </body>
</html>
