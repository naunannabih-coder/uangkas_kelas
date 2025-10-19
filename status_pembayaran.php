<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role']!=='admin') { 
  header("Location: login.php"); 
  exit; 
}
include "db.php";

// Ambil tarif per bulan
$tarif = (int)(mysqli_fetch_row(mysqli_query($koneksi,
  "SELECT nilai FROM app_setting WHERE kunci='tarif_per_bulan'"))[0] ?? 0);

// Ambil bulan dari input (kalau kosong pakai bulan sekarang)
$bulan = $_GET['bulan'] ?? date('Y-m');
$nama_bulan = date('F Y', strtotime($bulan . '-01'));

$q_siswa = mysqli_query($koneksi, "SELECT id, nama, kelas FROM siswa ORDER BY nama");
$total_lunas = 0;
$total_belum = 0;
$total_kas_bulan = 0;
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Status Pembayaran Kas</title>
  <style>
    :root {
      --coffee:#c49a6c; 
      --coffee-dark:#a67c52;
      --paper:#fff8ef; 
      --card:#fffdf9;
      --ink:#3e2c19; 
      --line:#e8d9c5;
      --radius:14px;
    }

    *{ box-sizing:border-box; }
    body{
      font-family:"Poppins",sans-serif;
      background-color:#EFD7BD;
      color:var(--ink);
      margin:0;
      padding:40px 16px;
    }
    h2{
      text-align:center;
      font-size:30px;
      margin-bottom:24px;
      font-weight:700;
    }
    .page{max-width:900px;margin:0 auto;}
    a.back{
      display:inline-flex;
      align-items:center;
      gap:6px;
      color:var(--coffee);
      font-weight:600;
      text-decoration:none;
      margin-bottom:20px;
    }
    a.back::before{content:"←";font-weight:700;}
    a.back:hover{color:var(--coffee-dark);}

    form{
      text-align:center;
      margin-bottom:25px;
    }
    input[type="month"], input[type="text"]{
      padding:8px 10px;
      border:1px solid var(--line);
      border-radius:8px;
      background:#fffaf3;
      font-size:14px;
      margin:4px;
    }
    button{
      background:var(--coffee);
      color:#fff;
      border:none;
      padding:8px 16px;
      border-radius:8px;
      font-weight:600;
      cursor:pointer;
      margin-left:6px;
    }
    button:hover{
      background:var(--coffee-dark);
    }

    table{
      width:100%;
      border-collapse:collapse;
      background:var(--card);
      border-radius:var(--radius);
      overflow:hidden;
      box-shadow:0 10px 25px rgba(0,0,0,.08);
    }
    thead{
      background:var(--coffee);
      color:#fff;
    }
    th, td{
      padding:12px 14px;
      text-align:center;
      border:1px solid var(--line);
    }
    tbody tr:nth-child(even){
      background:#fff5ea;
    }
    tbody tr:hover{
      background:#ffefd9;
    }
    th{
      text-transform:uppercase;
      font-size:14px;
      letter-spacing:.6px;
    }
    td{
      font-size:14px;
    }
    .lunas{
      color:#0f7a3d;
      font-weight:700;
    }
    .belum{
      color:#b01515;
      font-weight:700;
    }

    .summary {
      margin-top:25px;
      background:#fff4e4;
      padding:16px;
      border:1px solid var(--line);
      border-radius:var(--radius);
      text-align:center;
      box-shadow:0 6px 16px rgba(0,0,0,.05);
      font-weight:600;
    }
  </style>
</head>
<body>
<div class="page">
  <a href="dashboard.php" class="back">Kembali</a>
  <h2>Status Pembayaran Bulan <?= $nama_bulan ?></h2>

  <form method="get">
    <label for="bulan">Pilih Bulan:</label>
    <input type="month" id="bulan" name="bulan" value="<?= htmlspecialchars($bulan) ?>">
    <button type="submit">Lihat</button>
  </form>

  <!-- 🔍 Kotak Pencarian -->
  <div style="text-align:center; margin-bottom:16px;">
    <input type="text" id="search" placeholder="Cari nama siswa..." 
      style="padding:10px 14px; width:250px; border-radius:8px; border:1px solid #e8d9c5;">
  </div>

  <table>
    <thead>
      <tr>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Total Bayar Bulan Ini</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php while($s=mysqli_fetch_assoc($q_siswa)): 
        $bayar = (int)(mysqli_fetch_row(mysqli_query($koneksi,
          "SELECT COALESCE(SUM(jumlah),0) FROM kas_transaksi 
           WHERE id_siswa={$s['id']} AND tipe='masuk' AND bulan='$bulan'"))[0] ?? 0);
        $selisih = $tarif - $bayar;
        $total_kas_bulan += $bayar;
        if ($bayar >= $tarif) $total_lunas++; else $total_belum++;
      ?>
      <tr>
        <td><?= htmlspecialchars($s['nama']) ?></td>
        <td><?= htmlspecialchars($s['kelas']) ?></td>
        <td>Rp<?= number_format($bayar,0,',','.') ?></td>
        <td>
          <?php if($bayar >= $tarif): ?>
            <span class="lunas">Lunas ✅</span>
          <?php else: ?>
            <span class="belum">Belum Lunas ❌ (Kurang Rp<?= number_format($selisih,0,',','.') ?>)</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <div class="summary">
    Jumlah Siswa: <?= $total_lunas + $total_belum ?> |
    <span style="color:#0f7a3d;">Lunas: <?= $total_lunas ?></span> |
    <span style="color:#b01515;">Belum Lunas: <?= $total_belum ?></span><br>
    Total Kas Masuk Bulan Ini: <strong>Rp<?= number_format($total_kas_bulan,0,',','.') ?></strong>
  </div>
</div>

<script>
const searchInput = document.getElementById('search');
searchInput.addEventListener('keyup', () => {
  const filter = searchInput.value.toLowerCase();
  const rows = document.querySelectorAll('tbody tr');

  rows.forEach(row => {
    const nama = row.cells[0].textContent.toLowerCase();
    if (nama.includes(filter)) {
      row.style.display = '';
    } else {
      row.style.display = 'none';
    }
  });
});
</script>
</body>
</html>
