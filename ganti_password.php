<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
include "db.php";

$username = $_SESSION['user'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $old = $_POST['old_pass'] ?? '';
  $new = $_POST['new_pass'] ?? '';
  $confirm = $_POST['confirm_pass'] ?? '';

  // cek password lama
  $q = mysqli_query($koneksi, "SELECT password FROM users WHERE username='$username'");
  $row = mysqli_fetch_assoc($q);

  if (!$row || $row['password'] !== $old) {
    $msg = '<div class="alert err">❌ Password lama salah!</div>';
  } elseif ($new !== $confirm) {
    $msg = '<div class="alert err">⚠️ Konfirmasi password tidak cocok!</div>';
  } else {
    $newSafe = mysqli_real_escape_string($koneksi, $new);
    mysqli_query($koneksi, "UPDATE users SET password='$newSafe' WHERE username='$username'");
    $msg = '<div class="alert ok">✅ Password berhasil diubah!</div>';
  }
}
?>
<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Ganti Password</title>
    <style>
      :root {
        --coffee:#c49a6c; --coffee-dark:#a67c52;
        --paper:#fff8ef; --card:#fffdf9; --line:#e8d9c5;
        --ink:#3e2c19; --placeholder:#b9a28d; --radius:14px;
      }
      *{box-sizing:border-box;}
      body{font-family:"Poppins",sans-serif;background:var(--paper);color:var(--ink);margin:0;padding:40px 16px;}
      h2{text-align:center;font-size:28px;margin-bottom:10px;}
      .page{max-width:500px;margin:0 auto;}
      a.back{display:inline-flex;align-items:center;gap:6px;color:var(--coffee);font-weight:600;text-decoration:none;margin-bottom:20px;}
      a.back::before{content:"←";font-weight:700;}
      a.back:hover{color:var(--coffee-dark);}

      .card{background:var(--card);border:1px solid var(--line);border-radius:var(--radius);
             padding:28px;box-shadow:0 10px 28px rgba(0,0,0,.08);}
      label{font-weight:600;margin-top:10px;display:block;}
      input[type="password"]{
        width:100%;padding:12px 14px;border:1px solid var(--line);border-radius:10px;
        background:#fffaf3;font-size:14px;margin-top:6px;
      }
      .actions{text-align:center;margin-top:24px;}
      .btn{background:var(--coffee);color:#fff;border:none;padding:12px 22px;border-radius:10px;font-weight:700;
            cursor:pointer;transition:.2s;box-shadow:0 8px 18px rgba(196,154,108,.25);}
      .btn:hover{background:var(--coffee-dark);transform:translateY(-1px);}
      .alert{margin:0 0 18px;padding:12px 14px;border-radius:10px;font-weight:600;text-align:center;}
      .alert.ok{background:#e9f8ef;color:#0f7a3d;border:1px solid #bfe7cc;}
      .alert.err{background:#fff0f0;color:#b01515;border:1px solid #ffd0d0;}
    </style>
  </head>
  <body>
    <div class="page">
      <h2>Ganti Password</h2>
      <a href="<?= $_SESSION['role']==='admin' ? 'dashboard.php' : 'dashboard_user.php' ?>" class="back">Kembali</a>
      <?= $msg ?>
      <div class="card">
        <form method="post">
          <label>Password Lama</label>
          <input type="password" name="old_pass" required>

          <label>Password Baru</label>
          <input type="password" name="new_pass" required>

          <label>Konfirmasi Password Baru</label>
          <input type="password" name="confirm_pass" required>

          <div class="actions">
            <button type="submit" class="btn">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </body>
</html>
