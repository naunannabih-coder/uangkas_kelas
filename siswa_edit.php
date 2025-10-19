<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role']!=='admin') { header("Location: login.php"); exit; }
include "db.php";

$id = (int)($_GET['id'] ?? 0);
$cur = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM siswa WHERE id=$id"));
if (!$cur) { die("Data tidak ditemukan"); }

$msg_err = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $nim   = $_POST['nim'];
  $nama  = $_POST['nama'];
  $kelas = $_POST['kelas'];
  $jk    = $_POST['jenis_kelamin'];

  if ($nim==='' || $nama==='' || $kelas==='' || ($jk!=='L' && $jk!=='P')) {
    $msg_err = "Isi data dengan lengkap ya.";
  } else {
    $st = mysqli_prepare($koneksi, "UPDATE siswa SET nim=?, nama=?, kelas=?, jenis_kelamin=? WHERE id=?");
    mysqli_stmt_bind_param($st, "ssssi", $nim, $nama, $kelas, $jk, $id);
    $ok = mysqli_stmt_execute($st);
    if ($ok) { header("Location: siswa_index.php"); exit; }
    else { $msg_err = "Gagal update: ".mysqli_error($koneksi); }
  }
}
?>
<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Edit Siswa</title>
    <style>
      :root{
        --coffee:#c49a6c; --coffee-dark:#a67c52; --ink:#3e2c19;
        --paper:#fff8ef; --card:#fffdf9; --line:#e8d9c5; --radius:14px;
      }
      *{box-sizing:border-box}
      body{font-family:Poppins,system-ui,sans-serif;background-color:#F0DAC2;color:var(--ink);margin:0;padding:40px 16px}
      .page{max-width:720px;margin:0 auto}
      h2{margin:0 0 8px;text-align:center;font-size:32px}
      .back{display:inline-flex;gap:8px;margin:8px 0 24px;color:var(--coffee);font-weight:600;text-decoration:none}
      .back:hover{color:var(--coffee-dark)} .back::before{content:"←"}

      .card{background:var(--card);border:1px solid var(--line);border-radius:var(--radius);
            box-shadow:0 10px 28px rgba(0,0,0,.08);padding:28px;animation:fade .25s ease}
      @keyframes fade{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}

      .form-grid{display:grid;grid-template-columns:120px 1fr;gap:16px 20px}
      @media(max-width:560px){.form-grid{grid-template-columns:1fr;gap:10px}}
      label{font-weight:600;padding-top:8px;text-align:left}
      input[type=text], select{
        width:100%;padding:12px 14px;border:1px solid var(--line);border-radius:10px;background:#fffaf3;transition:.2s;
      }
      input:focus, select:focus{
        outline:none;border-color:var(--coffee-dark);box-shadow:0 0 0 4px rgba(166,124,82,.15);background:#fff8ec;
      }
      select{
        appearance:none; -webkit-appearance:none; -moz-appearance:none;
        background-image: linear-gradient(45deg, transparent 50%, var(--coffee) 50%),
                          linear-gradient(135deg, var(--coffee) 50%, transparent 50%),
                          linear-gradient(to right, transparent, transparent);
        background-position: calc(100% - 22px) calc(1.1em), calc(100% - 16px) calc(1.1em), 0 0;
        background-size: 6px 6px, 6px 6px, 100%;
        background-repeat: no-repeat;
      }

      .actions{display:flex;justify-content:center;margin-top:22px}
      .btn{background:var(--coffee);color:#fff;border:none;padding:12px 20px;border-radius:10px;font-weight:700;cursor:pointer;
           box-shadow:0 8px 18px rgba(196,154,108,.25);transition:.08s transform,.2s background}
      .btn:hover{background:var(--coffee-dark);transform:translateY(-1px)}
      .btn:active{transform:translateY(0)}

      .alert{margin:0 0 18px;padding:12px 14px;border-radius:10px;font-weight:600}
      .alert.err{background:#fff0f0;color:#b01515;border:1px solid #ffd0d0}
    </style>
  </head>
  <body>
    <div class="page">
      <h2>Edit Siswa</h2>
      <a href="siswa_index.php" class="back">Kembali</a>

      <?php if($msg_err): ?><div class="alert err"><?= htmlspecialchars($msg_err) ?></div><?php endif; ?>

      <div class="card">
        <form method="post">
          <div class="form-grid">
            <label for="nim">NIM</label>
            <input id="nim" name="nim" type="text" value="<?=htmlspecialchars($cur['nim'])?>" required>

            <label for="nama">Nama</label>
            <input id="nama" name="nama" type="text" value="<?=htmlspecialchars($cur['nama'])?>" required>

            <label for="kelas">Kelas</label>
            <input id="kelas" name="kelas" type="text" value="<?=htmlspecialchars($cur['kelas'])?>" required>

            <label for="jenis_kelamin">Jenis Kelamin</label>
            <select id="jenis_kelamin" name="jenis_kelamin" required>
              <option value="L" <?= $cur['jenis_kelamin']=='L'?'selected':''; ?>>Laki-laki</option>
              <option value="P" <?= $cur['jenis_kelamin']=='P'?'selected':''; ?>>Perempuan</option>
            </select>
          </div>

          <div class="actions">
            <button type="submit" class="btn">Update</button>
          </div>
        </form>
      </div>
    </div>
  </body>
</html>
