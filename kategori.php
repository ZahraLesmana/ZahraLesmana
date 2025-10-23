<?php
include "db.php";
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

// Query: hitung total dan 'baru' (dokumen yang tanggal = hari ini)
$sql = "
    SELECT 
      k.id,
      k.nama_kategori,
      COUNT(d.id) AS total,
      SUM(CASE WHEN DATE(d.tanggal) = CURDATE() THEN 1 ELSE 0 END) AS baru
    FROM kategori k
    LEFT JOIN dokumen d ON k.id = d.kategori_id
    GROUP BY k.id
";

$kategori = $conn->query($sql);
if ($kategori === false) {
    // tampilkan error query (berguna saat debugging)
    die("Query error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kategori Dokumen</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white flex">

  <!-- Sidebar -->
  <?php include "sidebar.php"; ?>

  <!-- Konten -->
  <div class="flex-1 p-10 pl-64 ml-5">
    <h1 class="text-3xl font-bold text-green-400 mb-8">📂 Kategori Dokumen</h1>

    <!-- Grid kategori 2 kolom -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl">
      <?php while($row = $kategori->fetch_assoc()): ?>
        <?php
          // jika tabel kategori tidak punya kolom 'deskripsi', gunakan default kosong
          $deskripsi = $row['deskripsi'] ?? '';
        ?>
        <a href="kategori_dokumen.php?id=<?= htmlspecialchars($row['id']) ?>" 
           class="block bg-gray-800 hover:bg-green-600 transition p-6 rounded-xl shadow-lg">
          
          <!-- Header -->
          <div class="flex items-center space-x-2 mb-4">
            <div class="bg-green-500 p-2 rounded-lg">
              📄
            </div>
            <h2 class="text-xl font-semibold"><?= htmlspecialchars($row['nama_kategori']) ?></h2>
          </div>

          <!-- Deskripsi (opsional) -->
          <p class="text-gray-400 mb-4">
            <?= $deskripsi !== '' ? htmlspecialchars($deskripsi) : "Tidak ada deskripsi"; ?>
          </p>

          <!-- Statistik -->
          <div class="flex justify-between text-sm">
            <div class="text-center">
              <p class="text-green-400 text-lg font-bold">
                <?= intval($row['baru']) ?>
              </p>
              <p>BARU (hari ini)</p>
            </div>
            <div class="text-center">
              <p class="text-green-400 text-lg font-bold">
                <?= intval($row['total']) ?>
              </p>
              <p>TOTAL</p>
            </div>
            
          </div>
        </a>
      <?php endwhile; ?>
    </div>
  </div>
</body>
</html>
