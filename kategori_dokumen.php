<?php
include "db.php";
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

// Ambil id kategori dari URL
if (!isset($_GET['id'])) {
    header("Location: kategori.php");
    exit;
}
$kategori_id = intval($_GET['id']);

// Ambil detail kategori
$kategori = $conn->query("SELECT * FROM kategori WHERE id=$kategori_id")->fetch_assoc();
if (!$kategori) {
    die("Kategori tidak ditemukan.");
}

// Ambil dokumen sesuai kategori
$dokumen = $conn->query("
    SELECT d.*, k.nama_kategori 
    FROM dokumen d 
    LEFT JOIN kategori k ON d.kategori_id=k.id 
    WHERE d.kategori_id=$kategori_id 
    ORDER BY d.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= $kategori['nama_kategori'] ?> - Dokumen</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white flex">

  <!-- Sidebar -->
  <?php include "sidebar.php"; ?>

  <!-- Konten -->
  <div class="flex-1 p-10 pl-64 ml-5">
    <h1 class="text-3xl font-bold text-green-400 mb-6">📂 <?= $kategori['nama_kategori'] ?></h1>

    <div class="overflow-x-auto bg-gray-800 rounded-lg shadow-lg">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-gray-700 text-green-400">
            <th class="p-3">Nama Dokumen</th>
            <th class="p-3">Tanggal</th>
            <th class="p-3">Keterangan</th>
            <th class="p-3">File</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($dokumen->num_rows > 0): ?>
            <?php while($row = $dokumen->fetch_assoc()): ?>
              <tr class="border-b border-gray-600 hover:bg-gray-700">
                <td class="p-3"><?= htmlspecialchars($row['nama_dokumen']) ?></td>
                <td class="p-3"><?= htmlspecialchars($row['tanggal']) ?></td>
                <td class="p-3"><?= htmlspecialchars($row['keterangan']) ?></td>
                <td class="p-3">
                  <a href="<?= $row['file_path'] ?>" target="_blank" class="text-green-400 hover:underline">Lihat PDF</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="4" class="p-4 text-center text-gray-400">Tidak ada dokumen di kategori ini.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
