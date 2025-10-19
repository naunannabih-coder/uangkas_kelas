<?php
session_start();
include "db.php";

if (isset($_POST['login'])) {
  $u = $_POST['username'];
  $p = $_POST['password'];

  // ambil data user
  $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$u' AND password='$p'");
  $user = mysqli_fetch_assoc($query);

  if ($user) {
    // set session lengkap
    $_SESSION['user'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['id_siswa'] = $user['id_siswa']; // buat halaman user

    // arahkan sesuai role
    if ($user['role'] === 'admin') {
      header("Location: dashboard.php");
    } else {
      header("Location: dashboard_user.php");
    }
    exit;
  } else {
    $error = "Username atau password salah!";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
 <link rel="stylesheet" href="assets/style.css">
  <title>Login Kas Kelas</title>
</head>
<body>
  <h2>Login Kas Kelas E</h2>
  <?php if (!empty($error)): ?>
  <div style="
    background:#ffe5e5;
    color:#b30000;
    border:1px solid #ffb3b3;
    border-radius:10px;
    padding:10px 16px;
    text-align:center;
    font-weight:600;
    margin:10px auto 20px;
    width:250px;
    box-shadow:0 4px 10px rgba(255,0,0,0.1);
    animation:shake 0.3s ease;
  ">
    ⚠️ <?= htmlspecialchars($error) ?>
  </div>
  <style>
    @keyframes shake {
      0%{transform:translateX(0)}
      25%{transform:translateX(-5px)}
      50%{transform:translateX(5px)}
      75%{transform:translateX(-5px)}
      100%{transform:translateX(0)}
    }
  </style>
<?php endif; ?>

  <form method="POST">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit" name="login">Login</button>
  </form>
</body>
</html>
