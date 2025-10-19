<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role']!=='admin') { header("Location: login.php"); exit; }
include "db.php";

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id_siswa = isset($_POST['id_siswa']) && $_POST['id_siswa'] !== '' ? (int)$_POST['id_siswa'] : null;
  $tanggal  = $_POST['tanggal'] ?? '';
  $bulan_awal = $_POST['bulan'] ?? '';
  $tipe     = $_POST['tipe'] ?? 'masuk';
  $jumlah   = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 0;
  $ket      = $_POST['keterangan'] ?? '';

  // Ambil tarif kas per bulan
  $tarif = (int)(mysqli_fetch_row(mysqli_query($koneksi, 
            "SELECT nilai FROM app_setting WHERE kunci='tarif_per_bulan'"))[0] ?? 0);

  if ($tipe === 'masuk' && $id_siswa && $tarif > 0) {
    // Hitung berapa bulan yang tertutup
    $sisa = $jumlah;
    $bulan = $bulan_awal;
    $count = 0;

    while ($sisa > 0) {
      $bayar_bulan_ini = min($sisa, $tarif);
      $sisa -= $bayar_bulan_ini;

      $st = mysqli_prepare($koneksi,
        "INSERT INTO kas_transaksi (id_siswa, tanggal, bulan, tipe, jumlah, keterangan)
         VALUES (?, ?, ?, 'masuk', ?, ?)"
      );
      mysqli_stmt_bind_param($st, "issis", $id_siswa, $tanggal, $bulan, $bayar_bulan_ini, $ket);
      mysqli_stmt_execute($st);
      $count++;

      // Geser ke bulan berikutnya (format YYYY-MM)
      $bulan_next = date('Y-m', strtotime($bulan . '-01 +1 month'));
      $bulan = $bulan_next;
    }

    $msg = '<div class="alert ok">✅ Transaksi berhasil! Pembayaran dicatat untuk '.$count.' bulan ke depan.</div>';
    $_POST = [];

  } else {
    // kalau tipe keluar atau tanpa siswa, simpan biasa aja
    $st = mysqli_prepare(
      $koneksi,
      "INSERT INTO kas_transaksi(id_siswa,tanggal,bulan,tipe,jumlah,keterangan)
       VALUES (?,?,?,?,?,?)"
    );
    mysqli_stmt_bind_param($st,"isssis", $id_siswa, $tanggal, $bulan_awal, $tipe, $jumlah, $ket);
    $ok = mysqli_stmt_execute($st);

    if ($ok) {
      $msg = '<div class="alert ok">✅ Transaksi berhasil ditambahkan!</div>';
      $_POST = [];
    } else {
      $msg = '<div class="alert err">❌ Gagal menambahkan transaksi: '.htmlspecialchars(mysqli_error($koneksi)).'</div>';
    }
  }
}
?>
<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Tambah Transaksi Kas</title>
    <style>
      :root {
        --coffee:#c49a6c; --coffee-dark:#a67c52;
        --paper:#fff8ef; --card:#fffdf9; --line:#e8d9c5;
        --ink:#3e2c19; --placeholder:#b9a28d; --radius:14px;
      }
      *{ box-sizing:border-box; }
      body{ font-family:"Poppins",sans-serif; background-color:#F0DAC2; color:var(--ink); margin:0; padding:40px 16px; }
      h2{ text-align:center; font-size:32px; margin-bottom:10px; }
      .page{ max-width:700px; margin:0 auto; }
      a.back{ display:inline-flex; align-items:center; gap:6px; color:var(--coffee); font-weight:600; text-decoration:none; margin-bottom:20px; }
      a.back::before{ content:"←"; font-weight:700; }
      a.back:hover{ color:var(--coffee-dark); }

      .card{ background:var(--card); border:1px solid var(--line); border-radius:var(--radius);
             padding:28px; box-shadow:0 10px 28px rgba(0,0,0,.08); animation:fade .25s ease; }
      @keyframes fade{ from{opacity:0;transform:translateY(6px)} to{opacity:1;transform:none} }

      .alert{ margin:0 0 18px; padding:12px 14px; border-radius:10px; font-weight:600; text-align:center; }
      .alert.ok{ background:#e9f8ef; color:#0f7a3d; border:1px solid #bfe7cc; box-shadow:0 4px 10px rgba(15,122,61,.1); }
      .alert.err{ background:#fff0f0; color:#b01515; border:1px solid #ffd0d0; box-shadow:0 4px 10px rgba(176,21,21,.08); }

      label{ font-weight:600; margin-top:10px; display:block; }
      input[type="text"], input[type="number"], input[type="date"], input[type="month"], select, textarea{
        width:100%; padding:12px 14px; border:1px solid var(--line); border-radius:10px;
        background:#fffaf3; font-size:14px; margin-top:6px; transition:border .2s, box-shadow .2s, background .2s;
      }
      input::placeholder{ color:var(--placeholder); }
      input:focus, select:focus, textarea:focus{
        outline:none; border-color:var(--coffee-dark); box-shadow:0 0 0 4px rgba(166,124,82,.15); background:#fff8ec;
      }
      .radio-group{ display:flex; gap:20px; margin-top:8px; align-items:center; }
      .radio-group label{ font-weight:normal; }

      .actions{ text-align:center; margin-top:24px; }
      .btn{ background:var(--coffee); color:#fff; border:none; padding:12px 22px; border-radius:10px; font-weight:700;
            cursor:pointer; transition:.2s; box-shadow:0 8px 18px rgba(196,154,108,.25); }
      .btn:hover{ background:var(--coffee-dark); transform:translateY(-1px); }
      .btn:active{ transform:translateY(0); box-shadow:0 4px 10px rgba(196,154,108,.2); }
    </style>
    <script>
      function toggleSiswa() {
        const tipeMasuk = document.querySelector('input[value="masuk"]').checked;
        document.getElementById('id_siswa').disabled = !tipeMasuk;
      }
    </script>
  </head>
  <body>
    <div class="page">
      <h2>Tambah Transaksi Kas</h2>
      <a href="kas_index.php" class="back">Daftar Transaksi</a>

      <?= $msg ?>

      <div class="card">
        <form method="post">
          <label for="id_siswa">Nama Siswa (kosongkan jika pengeluaran)</label>
          <select name="id_siswa" id="id_siswa">
            <option value="">-- Pilih siswa --</option>
            <?php
            $qs = mysqli_query($koneksi,"SELECT id,nama,nim FROM siswa ORDER BY nama");
            while($s=mysqli_fetch_assoc($qs)):
            ?>
              <option value="<?= $s['id'] ?>" <?= (($_POST['id_siswa'] ?? '') == $s['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($s['nama']).' ('.$s['nim'].')' ?>
              </option>
            <?php endwhile; ?>
          </select>

          <label for="tanggal">Tanggal</label>
          <input type="date" id="tanggal" name="tanggal" value="<?= htmlspecialchars($_POST['tanggal'] ?? '') ?>" required>

          <label for="bulan">Mulai Bulan (YYYY-MM)</label>
          <input type="month" id="bulan" name="bulan" value="<?= htmlspecialchars($_POST['bulan'] ?? date('Y-m')) ?>" required>

          <label>Tipe</label>
          <div class="radio-group" onchange="toggleSiswa()">
            <label><input type="radio" name="tipe" value="masuk"  <?= (($_POST['tipe'] ?? 'masuk')==='masuk') ? 'checked' : '' ?>> Masuk</label>
            <label><input type="radio" name="tipe" value="keluar" <?= (($_POST['tipe'] ?? '')==='keluar') ? 'checked' : '' ?>> Keluar</label>
          </div>

          <label for="jumlah">Jumlah (Rp)</label>
          <input type="number" id="jumlah" name="jumlah" min="0" step="1000" value="<?= htmlspecialchars($_POST['jumlah'] ?? '') ?>" required>

          <label for="keterangan">Keterangan</label>
          <input type="text" id="keterangan" name="keterangan" placeholder="Contoh: Bayar kas Oktober" 
                 value="<?= htmlspecialchars($_POST['keterangan'] ?? '') ?>">

          <div class="actions">
            <button type="submit" class="btn">Simpan</button>
          </div>
        </form>
      </div>
    </div>
    <script>toggleSiswa();</script>
  </body>
</html>
