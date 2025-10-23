<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username   = trim($_POST['username']);
    $password   = trim($_POST['password']);
    $repassword = trim($_POST['repassword']);

    if ($password !== $repassword) {
        $message = "Password tidak cocok!";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $hashedPassword);

        if ($stmt->execute()) {
            header("Location: index.php?success=1");
            exit;
        } else {
            $message = "Username sudah terdaftar.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background: url("img/bg.png") no-repeat center center fixed;
      background-size: cover;
    }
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
  <!-- ✅ Card lebih besar -->
  <div class="content bg-gray-800/90 p-6 rounded-2xl shadow-lg w-[400px]"> 
     <!-- Logo -->
    <div class="flex justify-center mb-4">
      <img src="img/pt.png" alt="Logo" class="w-28 h-28 object-contain"> <!-- ✅ Logo diperbesar -->
    </div>

    <h2 class="text-2xl font-bold text-green-400 mb-5 text-center">Register</h2>

    <?php if ($message): ?>
      <p class="text-red-400 text-center mb-4"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
      <input type="text" name="username" placeholder="Username"
        class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white text-sm focus:outline-none focus:ring-2 focus:ring-green-400" required>
      <input type="password" name="password" placeholder="Password"
        class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white text-sm focus:outline-none focus:ring-2 focus:ring-green-400" required>
      <input type="password" name="repassword" placeholder="Re-Password"
        class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white text-sm focus:outline-none focus:ring-2 focus:ring-green-400" required>

      <button type="submit"
        class="w-full bg-green-500 hover:bg-green-600 text-white py-2 rounded-lg text-base transition">Daftar</button>
    </form>

    <p class="text-gray-400 text-sm mt-4 text-center">Sudah punya akun?
      <a href="index.php" class="text-green-400 hover:underline">Login</a>
    </p>
  </div>
</body>
</html>
