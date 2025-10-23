<?php
// sidebar.php
if (!isset($_SESSION)) {
    session_start();
}
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
?>

<!-- Sidebar -->
<div class="w-64 h-screen bg-gray-800 text-white flex flex-col fixed shadow-lg">
  <div class="p-6 border-b border-gray-700 flex items-center space-x-3">
  <img src="img/indag.png" alt="Logo" class="w-11 h-11"> <!-- Ganti path/to/logo.png sesuai lokasi file logo -->
  <div>
    <h1 class="text-xl font-bold text-green-400">DocuKeep</h1>
    <p class="text-xs text-gray-400">Halo, <?= $_SESSION['username'] ?> 👋</p>
  </div>
</div>


  <nav class="flex-1 px-4 py-6 space-y-2">
    <a href="beranda.php" class="block px-4 py-2 rounded-lg hover:bg-green-600 transition"> Beranda</a>
    <a href="upload.php" class="block px-4 py-2 rounded-lg hover:bg-green-600 transition">Upload Dokumen</a>
    <a href="semua.php" class="block px-4 py-2 rounded-lg hover:bg-green-600 transition"> Semua Dokumen</a>
    <a href="kategori.php" class="block px-4 py-2 rounded-lg hover:bg-green-600 transition">Kategori Dokumen</a>
    <a href="logout.php" class="block px-4 py-2 rounded-lg hover:bg-red-500 transition"> Logout</a>
  </nav>
</div>
