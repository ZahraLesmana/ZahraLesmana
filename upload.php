<?php
include "db.php";
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$message = "";
$type = "";

// Upload dokumen
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['upload'])) {
    $nama_dokumen = $_POST['nama_dokumen'];
    $kategori_id = $_POST['kategori_id'];
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];

    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = basename($_FILES["file"]["name"]);
    $targetFilePath = $targetDir . time() . "_" . $fileName;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    if ($fileType == "pdf") {
        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
            $stmt = $conn->prepare("INSERT INTO dokumen (nama_dokumen, kategori_id, tanggal, keterangan, file_path) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sisss", $nama_dokumen, $kategori_id, $tanggal, $keterangan, $targetFilePath);
            $stmt->execute();
            $stmt->close();
            $message = "Dokumen berhasil diupload!";
            $type = "success";
        } else {
            $message = "Gagal mengupload file.";
            $type = "error";
        }
    } else {
        $message = "Hanya file PDF yang diperbolehkan!";
        $type = "warning";
    }
}

// Ambil kategori
$kategori = $conn->query("SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Upload Dokumen</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white flex">

  <!-- Sidebar -->
  <?php include "sidebar.php"; ?>

  <!-- Konten -->
  <div class="flex-1 p-10 pl-64 ml-8">
    <h1 class="text-2xl font-bold text-green-400 mb-6">⬆️ Upload Dokumen</h1>

    <!-- Form Upload -->
    <div class="bg-gray-800 p-6 rounded-xl shadow-lg w-full">
      
      <!-- Alert kecil di dalam box -->
      <?php if (!empty($message)): ?>
        <div id="alert-box" 
          class="mb-4 px-3 py-2 rounded-md text-sm font-medium w-fit
          <?php if($type=='success'){echo 'bg-green-600 text-white';} ?>
          <?php if($type=='error'){echo 'bg-red-600 text-white';} ?>
          <?php if($type=='warning'){echo 'bg-yellow-500 text-black';} ?>">
          <?= $message ?>
        </div>
        <script>
          setTimeout(() => {
            const alertBox = document.getElementById("alert-box");
            if (alertBox) {
              alertBox.style.transition = "opacity 0.5s ease";
              alertBox.style.opacity = "0";
              setTimeout(() => alertBox.remove(), 500);
            }
          }, 3000); // hilang setelah 3 detik
        </script>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data" class="space-y-5">
        
        <!-- Nama Dokumen -->
        <div>
          <label class="block text-gray-300 mb-1">Nama Dokumen</label>
          <input type="text" name="nama_dokumen" required
            class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-green-400">
        </div>

        <!-- Kategori -->
        <div>
          <label class="block text-gray-300 mb-1">Kategori</label>
          <select name="kategori_id" required
            class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-green-400">
            <option value="">-- Pilih Kategori --</option>
            <?php while($row = $kategori->fetch_assoc()): ?>
              <option value="<?= $row['id'] ?>"><?= $row['nama_kategori'] ?></option>
            <?php endwhile; ?>
          </select>
        </div>

        <!-- Tanggal -->
        <div>
          <label class="block text-gray-300 mb-1">Tanggal</label>
          <input type="date" name="tanggal" required
            class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-green-400">
        </div>

        <!-- Keterangan -->
        <div>
          <label class="block text-gray-300 mb-1">Keterangan</label>
          <textarea name="keterangan" rows="3"
            class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-green-400"></textarea>
        </div>

        <!-- File Upload -->
        <div>
          <label class="block text-gray-300 mb-1">Upload File (PDF)</label>
          <input type="file" name="file" accept="application/pdf" required
            class="w-full text-sm text-gray-300 file:mr-3 file:py-2 file:px-4
                   file:rounded-lg file:border-0 file:font-semibold
                   file:bg-green-500 file:text-white hover:file:bg-green-600">
        </div>

        <!-- Tombol Submit -->
        <button type="submit" name="upload"
          class="w-full bg-green-500 hover:bg-green-600 text-white py-2 rounded-lg font-semibold transition">
          Upload Dokumen
        </button>
      </form>
    </div>
  </div>
</body>
</html>
