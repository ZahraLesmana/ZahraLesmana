<?php
include "db.php";
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

// Hapus dokumen
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $result = $conn->query("SELECT file_path FROM dokumen WHERE id=$id");
    $file = $result->fetch_assoc();
    if ($file && file_exists($file['file_path'])) {
        unlink($file['file_path']);
    }
    $conn->query("DELETE FROM dokumen WHERE id=$id");
    header("Location: semua.php");
    exit;
}

// Search dokumen
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $dokumen = $conn->query("
        SELECT d.*, k.nama_kategori 
        FROM dokumen d 
        LEFT JOIN kategori k ON d.kategori_id=k.id 
        WHERE d.nama_dokumen LIKE '%$search%' 
           OR d.keterangan LIKE '%$search%' 
           OR k.nama_kategori LIKE '%$search%'
        ORDER BY d.created_at DESC
    ");
} else {
    $dokumen = $conn->query("SELECT d.*, k.nama_kategori FROM dokumen d LEFT JOIN kategori k ON d.kategori_id=k.id ORDER BY d.created_at DESC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Semua Dokumen</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Styling scrollbar biar lebih kecil */
    .scrollbar::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    .scrollbar::-webkit-scrollbar-thumb {
      background-color: #22c55e; /* hijau */
      border-radius: 9999px;
    }
    .scrollbar::-webkit-scrollbar-track {
      background-color: #374151; /* abu gelap */
    }
  </style>
</head>
<body class="bg-gray-900 text-white flex">

  <!-- Sidebar -->
  <?php include "sidebar.php"; ?>

  <!-- Konten -->
  <div class="flex-1 p-10 pl-64 ml-5">
    <h1 class="text-3xl font-bold text-green-400 mb-6">📑 Semua Dokumen</h1>

    <!-- Search Bar -->
    <form method="GET" class="mb-6 flex gap-2 w-full max-w-md ">
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" 
        placeholder="Cari dokumen..."
        class="flex-1 px-4 py-2 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-green-400">
      <button type="submit" 
        class="bg-green-500 hover:bg-green-600 px-4 rounded-lg text-white font-medium">
        Cari
      </button>
    </form>

    <!-- Tabel Dokumen Scroll -->
    <div class="overflow-x-auto overflow-y-auto max-h-[500px] ml-1 rounded-lg shadow-lg scrollbar">
      <table class="w-full text-left border-collapse bg-gray-800">
        <thead class="sticky top-0 bg-gray-700 text-green-400">
          <tr>
            <th class="p-3">Nama Dokumen</th>
            <th class="p-3">Kategori</th>
            <th class="p-3">Tanggal</th>
            <th class="p-3">Keterangan</th>
            <th class="p-3">File</th>
            <th class="p-3">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($dokumen->num_rows > 0): ?>
            <?php while($row = $dokumen->fetch_assoc()): ?>
              <tr class="border-b border-gray-600 hover:bg-gray-700">
                <td class="p-3"><?= $row['nama_dokumen'] ?></td>
                <td class="p-3"><?= $row['nama_kategori'] ?></td>
                <td class="p-3"><?= $row['tanggal'] ?></td>
                <td class="p-3"><?= $row['keterangan'] ?></td>
                <td class="p-3">
                  <a href="<?= $row['file_path'] ?>" target="_blank" class="text-green-400 hover:underline">Lihat PDF</a>
                </td>
                <td class="p-3">
                  <a href="semua.php?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus dokumen ini?')" 
                     class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded">Hapus</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="p-4 text-center text-gray-400">Tidak ada dokumen ditemukan.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
