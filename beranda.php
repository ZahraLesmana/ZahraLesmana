<?php
include "db.php";
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

// Ambil data jumlah dokumen per kategori untuk chart
$dataKategori = $conn->query("
    SELECT k.nama_kategori, COUNT(d.id) AS total
    FROM kategori k
    LEFT JOIN dokumen d ON k.id = d.kategori_id
    GROUP BY k.id
");

$labels = [];
$totals = [];
while ($row = $dataKategori->fetch_assoc()) {
    $labels[] = $row['nama_kategori'];
    $totals[] = $row['total'];
}

// Ambil 5 dokumen terbaru
$dokumenBaru = $conn->query("
    SELECT d.nama_dokumen, k.nama_kategori, d.tanggal
    FROM dokumen d
    LEFT JOIN kategori k ON d.kategori_id = k.id
    ORDER BY d.tanggal DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Beranda</title>
  
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-900 text-white flex">

  <!-- Sidebar -->
  <?php include "sidebar.php"; ?>

  <!-- Konten -->
  <div class="flex-1 p-10 pl-64 ml-5">
    <h1 class="text-3xl font-bold text-green-400 mb-8">🏠 Beranda</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      <!-- Chart Lingkaran -->
      <div class="bg-gray-800 p-6 rounded-xl shadow-lg">
        <h2 class="text-xl font-semibold mb-4">Distribusi Dokumen per Kategori</h2>
        <canvas id="kategoriChart"></canvas>
      </div>

      <!-- Tabel Dokumen Baru -->
      <div class="bg-gray-800 p-6 rounded-xl shadow-lg">
        <h2 class="text-xl font-semibold mb-4">📑 5 Dokumen Terbaru</h2>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse bg-gray-700 rounded-lg overflow-hidden">
            <thead>
              <tr class="bg-gray-600 text-green-400">
                <th class="p-3">Nama Dokumen</th>
                <th class="p-3">Kategori</th>
                <th class="p-3">Tanggal</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $dokumenBaru->fetch_assoc()): ?>
                <tr class="border-b border-gray-600 hover:bg-gray-600">
                  <td class="p-3"><?= htmlspecialchars($row['nama_dokumen']) ?></td>
                  <td class="p-3"><?= htmlspecialchars($row['nama_kategori']) ?></td>
                  <td class="p-3"><?= htmlspecialchars($row['tanggal']) ?></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script>
    const ctx = document.getElementById('kategoriChart').getContext('2d');
    new Chart(ctx, {
  type: 'pie',
  data: {
    labels: <?= json_encode($labels) ?>,
    datasets: [{
      label: 'Jumlah Dokumen',
      data: <?= json_encode($totals) ?>,
      backgroundColor: [
        '#22c55e', // hijau
        '#3b82f6', // biru
        '#a855f7', // ungu
        '#f97316', // oranye
        '#ef4444', // merah
        '#14b8a6', // teal
        '#eab308'  // kuning
      ],
      borderColor: '#1f2937',
      borderWidth: 2
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: {
        position: 'bottom',
        labels: { color: 'white' }
      }
    }
  }
});

  </script>
</body>
</html>
