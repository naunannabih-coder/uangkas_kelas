<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role']!=='user') { header("Location: login.php"); exit; }
include "db.php";

/* --- ambil koneksi user -> siswa --- */
$id_siswa = (int)($_SESSION['id_siswa'] ?? 0);
if ($id_siswa <= 0) { die("Akun user belum terhubung ke data siswa. Hubungi admin ya."); }

$sis = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nama, nim, kelas FROM siswa WHERE id=$id_siswa"));

/* --- tarif per bulan --- */
$tarif = (int)(mysqli_fetch_row(mysqli_query($koneksi,
  "SELECT nilai FROM app_setting WHERE kunci='tarif_per_bulan'"))[0] ?? 0);

/* --- pilih bulan --- */
$bulan = $_GET['bulan'] ?? date('Y-m');
/* --- total kas keseluruhan --- */
$total_masuk = (int)mysqli_fetch_row(mysqli_query($koneksi,
  "SELECT COALESCE(SUM(jumlah),0) FROM kas_transaksi WHERE tipe='masuk'"
))[0];

$total_keluar = (int)mysqli_fetch_row(mysqli_query($koneksi,
  "SELECT COALESCE(SUM(jumlah),0) FROM kas_transaksi WHERE tipe='keluar'"
))[0];

$saldo_kas = $total_masuk - $total_keluar;


/* --- total yang sudah dibayar user di bulan terpilih --- */
$dibayar = (int)(mysqli_fetch_row(mysqli_query($koneksi, "
  SELECT COALESCE(SUM(jumlah),0) FROM kas_transaksi
  WHERE id_siswa=$id_siswa AND tipe='masuk' AND bulan='$bulan'
"))[0]);

$sisa   = max($tarif - $dibayar, 0);
$lunas  = ($sisa == 0);

/* --- transaksi kas kelas untuk transparansi (semua transaksi) --- */
$kas = mysqli_query($koneksi, "
  SELECT kt.tanggal, kt.bulan, kt.tipe, kt.jumlah, kt.keterangan, s.nama
  FROM kas_transaksi kt
  LEFT JOIN siswa s ON s.id = kt.id_siswa
  ORDER BY kt.tanggal DESC, kt.id DESC
");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard Saya</title>
  <style>
    :root{
      --coffee:#c49a6c; --coffee-dark:#a67c52; --paper:#fff8ef; --card:#fffdf9;
      --line:#e8d9c5; --ink:#3e2c19; --radius:14px;
      --ok:#0f7a3d; --warn:#b01515;
    }
    *{box-sizing:border-box}
    body{font-family:"Poppins",system-ui,sans-serif;background:var(--paper);color:var(--ink);margin:0;padding:32px 16px}
    .page{max-width:1000px;margin:0 auto}
    h2{margin:0 0 10px;font-size:30px;text-align:center}
    .muted{opacity:.85}

    .top{
      display:flex;flex-wrap:wrap;gap:10px;justify-content:space-between;align-items:center;margin:10px 0 18px;
    }
    .pill{
      background:var(--card); border:1px solid var(--line); border-radius:999px; padding:10px 14px; box-shadow:0 8px 18px rgba(0,0,0,.06);
      display:flex; gap:12px; align-items:center; flex-wrap:wrap;
    }
    .btn{display:inline-block;background:var(--coffee);color:#fff;text-decoration:none;border:none;border-radius:10px;padding:10px 16px;font-weight:700;box-shadow:0 8px 18px rgba(196,154,108,.25);transition:.2s;cursor:pointer}
    .btn:hover{background:var(--coffee-dark);transform:translateY(-1px)}
    .logout{background:#d86b6b;box-shadow:0 8px 18px rgba(216,107,107,.25)}
    .logout:hover{background:#bf5555}

    .card{background:var(--card);border:1px solid var(--line);border-radius:var(--radius);box-shadow:0 10px 28px rgba(0,0,0,.08);padding:18px;margin-bottom:10px}
    .status{
      display:grid;grid-template-columns:1.4fr 1fr;gap:14px;margin:14px 0 22px;
    }
    @media(max-width:800px){.status{grid-template-columns:1fr}}
    .big{font-size:26px;font-weight:800}
    .green{color:var(--ok)} .red{color:var(--warn)}
    .alert{padding:10px 12px;border-radius:10px;font-weight:600;margin-top:8px}
    .ok{background:#e9f8ef;color:#0f7a3d;border:1px solid #bfe7cc}
    .warn{background:#fff0f0;color:#b01515;border:1px solid #ffd0d0}

    table{width:100%;border-collapse:collapse;background:var(--card);border-radius:12px;overflow:hidden;box-shadow:0 4px 15px rgba(0,0,0,.08)}
    th{background:var(--coffee);color:#fff;text-transform:uppercase;padding:10px}
    td{border-bottom:1px solid var(--line);padding:10px}
    tr:hover{background:#fff2e0}
    .num{text-align:right;white-space:nowrap}

    .chip{
      display:inline-block;padding:4px 10px;border-radius:999px;font-weight:700;font-size:12px;
      border:1px solid transparent;
    }
    .chip-masuk{ background:#e9f8ef; color:#0f7a3d; border-color:#bfe7cc;}
    .chip-keluar{ background:#fff0f0; color:#b01515; border-color:#ffd0d0;}
    .right{ text-align:right; }
    form.inline{display:inline-flex;gap:8px;align-items:center}
    input[type=month]{padding:8px 10px;border:1px solid var(--line);border-radius:8px;background:#fffaf3}
  </style>
</head>
<body>
<div class="page">
  <h2>Dashboard Saya</h2>
<div style="text-align:right; margin-bottom:10px;">
  <a href="ganti_password.php"
     style="background:#c49a6c; color:white; text-decoration:none; padding:8px 14px;
            border-radius:8px; font-weight:600; font-size:14px; margin-right:8px;
            box-shadow:0 4px 10px rgba(0,0,0,.1);">
    🔑 Ganti Password
  </a>
  <a href="logout.php"
     style="background:#e74c3c; color:white; text-decoration:none; padding:8px 14px;
            border-radius:8px; font-weight:600; font-size:14px;
            box-shadow:0 4px 10px rgba(0,0,0,.1);">
     Logout
  </a>
</div>

  <div class="top">
    <div class="pill">
      <div class="muted">Halo, <b><?= htmlspecialchars($sis['nama']) ?></b> • NIM: <?= htmlspecialchars($sis['nim']) ?> • Kelas: <?= htmlspecialchars($sis['kelas']) ?></div>
    </div>
    <!-- <a href="logout.php" class="btn logout">Logout</a> -->
  </div>

  <!-- Status Tagihan -->
  <div class="status">
    <div class="card">
      <div class="muted">Tagihan kas bulan <b><?= htmlspecialchars($bulan) ?></b></div>
      <div class="big <?= $lunas ? 'green':'red' ?>">
        <?= $lunas ? '✅ LUNAS' : '❌ Belum Lunas' ?>
      </div>
      <div style="margin-top:6px">
        Tarif: <b>Rp<?= number_format($tarif,0,',','.') ?></b> •
        Dibayar: <b>Rp<?= number_format($dibayar,0,',','.') ?></b> •
        Sisa: <b>Rp<?= number_format($sisa,0,',','.') ?></b>
      </div>
      <?php if($lunas): ?>
        <div class="alert ok">Mantap! Kamu sudah memenuhi tagihan bulan ini 🎉</div>
      <?php else: ?>
        <div class="alert warn">Masih ada sisa ya. Jangan lupa setor biar tenang ✨</div>
      <?php endif; ?>
    </div>

    <div class="card right">
      <form method="get" class="inline">
        <label for="bulan" class="muted">Ganti bulan:</label>
        <input type="month" id="bulan" name="bulan" value="<?= htmlspecialchars($bulan) ?>">
        <button class="btn" type="submit">Lihat</button>
      </form>
    </div>
  </div>

  <div class="card" style="margin-top:20px; text-align:center;">
  <b>Total Masuk:</b> Rp<?= number_format($total_masuk,0,',','.') ?> &nbsp; |
  <b>Total Keluar:</b> Rp<?= number_format($total_keluar,0,',','.') ?> &nbsp; |
  <b style="color:green;">Saldo: Rp<?= number_format($saldo_kas,0,',','.') ?></b>
</div>

  <!-- Tabel Transparansi Kas Kelas -->
  <div class="card" style="margin-bottom:16px">
    <div class="muted" style="margin-bottom:8px"><b>Transparansi kas kelas</b> (semua transaksi; read-only)</div>
    <table>
      <tr>
        <th>Tanggal</th>
        <th>Bulan</th>
        <th>Nama</th>
        <th>Tipe</th>
        <th>Jumlah</th>
        <th>Keterangan</th>
      </tr>
      <?php if(mysqli_num_rows($kas)==0): ?>
        <tr><td colspan="6" style="text-align:center;opacity:.7">Belum ada transaksi</td></tr>
      <?php else: while($r=mysqli_fetch_assoc($kas)): ?>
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
        </tr>
      <?php endwhile; endif; ?>
    </table>
  </div>

</div>

</body>
</html>
