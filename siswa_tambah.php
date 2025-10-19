<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role']!=='admin') { header("Location: login.php"); exit; }
include "db.php";

/*
  Pastikan kolom di tabel siswa:
  - nim
  - nama
  - kelas
  - jenis_kelamin ENUM('L','P')
*/

$msg_ok = $msg_err = '';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  // ambil input
  $nim    = $_POST['nim'];
  $nama   = $_POST['nama'];
  $kelas  = $_POST['kelas'];
  $jk     = $_POST['jenis_kelamin']; // 'L' atau 'P'

  // validasi simpel
  if ($nim === '' || $nama === '' || $kelas === '' || ($jk !== 'L' && $jk !== 'P')) {
    $msg_err = "Isi data dengan lengkap ya.";
  } else {
    // INSERT ke database
    $st = mysqli_prepare($koneksi, "INSERT INTO siswa(nim, nama, kelas, jenis_kelamin) VALUES(?,?,?,?)");
    mysqli_stmt_bind_param($st, "ssss", $nim, $nama, $kelas, $jk);
    $ok = mysqli_stmt_execute($st);

    if ($ok) {
      $msg_ok = "Berhasil tambah siswa.";
      $_POST = [];
    } else {
      $msg_err = "Gagal: " . mysqli_error($koneksi);
    }
  }
}
?>
<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Tambah Siswa</title>
    <style>
      :root{
        --coffee:#c49a6c; --coffee-dark:#a67c52; --ink:#3e2c19;
        --paper:#fff8ef; --card:#fffdf9; --line:#e8d9c5; --placeholder:#b9a28d; --radius:14px;
      }
      *{box-sizing:border-box}
      body{font-family:"Poppins",system-ui,-apple-system,sans-serif;
        /* background-image:url("assets/sepuh.png"); */
        background-color:#EFD7BD;
      background-position: center;
  background-size: cover;
  height: 600px;
        color:var(--ink);margin:0;padding:40px 16px}
      .page{max-width:720px;margin:0 auto}
      h2{text-align:center;font-size:32px;margin:0 0 8px;letter-spacing:.3px}
      .back{display:inline-flex;align-items:center;gap:8px;margin:8px 0 24px;color:var(--coffee);text-decoration:none;font-weight:600}
      .back:hover{color:var(--coffee-dark)} .back::before{content:"←";font-weight:700}

      .card{background:var(--card);border:1px solid var(--line);border-radius:14px;box-shadow:0 10px 28px rgba(0,0,0,.08);padding:28px;animation:fade .25s ease}
      @keyframes fade{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}

      .form-grid{display:grid;grid-template-columns:120px 1fr;gap:16px 20px}
      @media(max-width:560px){.form-grid{grid-template-columns:1fr;gap:10px}}
      label{font-weight:600;padding-top:8px;text-align:left}

      input[type="text"], select{
        width:100%; padding:12px 14px; border:1px solid var(--line); border-radius:10px;
        background:#fffaf3; font-size:14px; transition:border .2s, box-shadow .2s, background .2s;
      }
      input::placeholder{color:var(--placeholder)}
      input:focus, select:focus{
        outline:none; border-color:var(--coffee-dark); box-shadow:0 0 0 4px rgba(166,124,82,.15); background:#fff8ec;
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
           transition:transform .08s ease, background .2s ease, box-shadow .2s ease; box-shadow:0 8px 18px rgba(196,154,108,.25)}
      .btn:hover{background:var(--coffee-dark);transform:translateY(-1px)}
      .btn:active{transform:translateY(0);box-shadow:0 4px 10px rgba(196,154,108,.2)}

      .alert{margin:0 0 18px;padding:12px 14px;border-radius:10px;font-weight:600}
      .alert.ok{background:#e9f8ef;color:#0f7a3d;border:1px solid #bfe7cc}
      .alert.err{background:#fff0f0;color:#b01515;border:1px solid #ffd0d0}
    </style>
  </head>
  <body>
    <div class="page">
      <h2>Tambah Siswa</h2>
      <a class="back" href="siswa_index.php">Kembali</a>

      <?php if($msg_ok): ?><div class="alert ok"><?= htmlspecialchars($msg_ok) ?></div><?php endif; ?>
      <?php if($msg_err): ?><div class="alert err"><?= htmlspecialchars($msg_err) ?></div><?php endif; ?>

      <div class="card">
        <form method="post">
          <div class="form-grid">
            <label for="nama">Nama</label>
            <input id="nama" name="nama" type="text" placeholder="Misal: Aun" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>

            <label for="nim">NIM</label>
            <input id="nim" name="nim" type="text" placeholder="Misal: 12345" value="<?= htmlspecialchars($_POST['nim'] ?? '') ?>" required>

            <label for="kelas">Kelas</label>
            <input id="kelas" name="kelas" type="text" placeholder="Misal: A,B,C" value="<?= htmlspecialchars($_POST['kelas'] ?? '') ?>" required>

            <label for="jenis_kelamin">Jenis Kelamin</label>
            <select id="jenis_kelamin" name="jenis_kelamin" required>
              <option value="">-- Pilih --</option>
              <option value="L" <?= (($_POST['jenis_kelamin'] ?? '')==='L')?'selected':''; ?>>Laki-laki</option>
              <option value="P" <?= (($_POST['jenis_kelamin'] ?? '')==='P')?'selected':''; ?>>Perempuan</option>
            </select>
          </div>

          <div class="actions">
            <button type="submit" class="btn">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </body>
</html>
