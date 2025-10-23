<?php
include "db.php";
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $username;
        header("Location: beranda.php");
        exit;
    } else {
        $message = "Username atau password salah!";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background: url("img/bg.png") no-repeat center center fixed;
      background-size: cover;
    }
    /* overlay gelap biar konten tetap jelas */
    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.6);
      z-index: 0;
    }
    .content {
      position: relative;
      z-index: 10;
    }
  </style>
</head>
<body class="flex items-center justify-center h-screen">
    
  <div class="content bg-gray-800/90 p-6 rounded-2xl shadow-lg w-96">
    <!-- Logo -->
    <div class="flex justify-center mb-6">
      <img src="img/pt.png" alt="Logo" class="w-32 h-32 object-contain"> <!-- ✅ Lebih gede banget -->
    </div>

    <h2 class="text-2xl font-bold text-green-400 mb-6 text-center">Login</h2>

    <?php if ($message): ?>
      <p class="text-red-400 text-center mb-4"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
      <input type="text" name="username" placeholder="Username"
        class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-green-400" required>
      <input type="password" name="password" placeholder="Password"
        class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-green-400" required>

      <button type="submit"
        class="w-full bg-green-500 hover:bg-green-600 text-white py-2 rounded-lg transition">Masuk</button>
    </form>

    <p class="text-gray-400 text-sm mt-4 text-center">Belum punya akun?
      <a href="register.php" class="text-green-400 hover:underline">Register</a>
    </p>
  </div>
</body>
</html>
