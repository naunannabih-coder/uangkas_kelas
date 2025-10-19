<?php
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <!-- <link rel="stylesheet" href="assets/style.css"> -->
  <title>Dashboard</title>
  <style>
    body {
      /* background-image: url("assets/sepuh.png"); */
      background-color:#EFD7BD;
       height: 600px;
  background-position: center;
  background-size: cover;
  background-repeat: no-repeat;
      font-family: "Poppins", sans-serif;
      text-align: center;
      margin: 0;
      padding: 40px;
      color: #3e2c19;
    }

    h2 {
      font-size: 36px;
      margin-bottom: 5px;
    }

    .role {
      font-size: 18px;
      color: #7b5e42;
      margin-bottom: 40px;
    }

    .top-right {
      position: absolute;
      top: 20px;
      right: 20px;
      display: flex;
      gap: 10px;
    }

    .btn {
      background: #c49a6c;
      color: white;
      border: none;
      padding: 10px 18px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 600;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      transition: 0.2s ease;
    }

    .btn:hover {
      background: #a67c52;
      transform: translateY(-2px);
    }

    .logout-btn {
      background: #e74c3c;
      border: none;
      color: white;
      padding: 10px 18px;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      transition: 0.2s ease;
    }

    .logout-btn:hover {
      background: #c0392b;
      transform: translateY(-2px);
    }

    .menu {
      margin-top: 80px;
      display: flex;
      flex-direction: column;
      gap: 15px;
      align-items: center;
    }
  </style>
</head>
<body>

  <div class="top-right">
    <a href="ganti_password.php" class="btn"> Ganti Password</a>
    <form action="logout.php" method="POST" style="display:inline;">
      <button type="submit" class="logout-btn"> Logout</button>
    </form>
  </div>

  <h2>Selamat datang, <?= htmlspecialchars($_SESSION['user']) ?>!</h2>
  <p class="role">Role: <?= htmlspecialchars($_SESSION['role']) ?></p>

  <div class="menu">
    <a href="siswa_index.php" class="btn">Kelola Data Siswa</a>
    <a href="kas_index.php" class="btn">Kelola Kas</a>
    <p><a href="status_pembayaran.php" class="btn btn-coffee">Status Pembayaran</a></p>

  </div>

</body>
</html>
