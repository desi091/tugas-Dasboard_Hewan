<?php
session_start();
require 'config.php';

// Cek login
if (!isset($_SESSION['level'])) {
    header("Location: index.php");
    exit;
}

// Ambil data hewan berdasarkan ID
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM db_hewan WHERE Id = $id");
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        echo "<script>alert('Data tidak ditemukan!');window.location='hewan.php';</script>";
        exit;
    }
} else {
    header("Location: hewan.php");
    exit;
}

// Update data setelah form disubmit
if (isset($_POST['update'])) {
    $nama   = $_POST['nama'];
    $jenis  = $_POST['jenis'];
    $asal   = $_POST['asal'];
    $jumlah = $_POST['jumlah'];

    $query = "UPDATE db_hewan 
              SET Nama_hewan='$nama', Jenis_hewan='$jenis', Asal='$asal', Jumlah='$jumlah' 
              WHERE Id=$id";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil diupdate!');window.location='hewan.php';</script>";
    } else {
        echo "<script>alert('Gagal update data!');window.location='hewan.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Data Hewan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f3f4f6;
      font-family: 'Segoe UI', sans-serif;
    }
    .card {
      border-radius: 20px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }
    .card-header {
      border-radius: 20px 20px 0 0;
      background: linear-gradient(45deg, #111827, #374151);
      color: white;
    }
    .btn-custom {
      border-radius: 10px;
      padding: 10px 20px;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-7">
        <div class="card">
          <div class="card-header text-center">
            <h3>Edit Data Hewan 🐾</h3>
          </div>
          <div class="card-body p-4">
            <form method="POST">
              <div class="mb-3">
                <label class="form-label">Nama Hewan</label>
                <input type="text" name="nama" class="form-control" value="<?= $data['Nama_hewan']; ?>" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Jenis Hewan</label>
                <input type="text" name="jenis" class="form-control" value="<?= $data['Jenis_hewan']; ?>" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Asal Hewan</label>
                <input type="text" name="asal" class="form-control" value="<?= $data['Asal']; ?>" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Jumlah Hewan</label>
                <input type="number" name="jumlah" class="form-control" value="<?= $data['Jumlah']; ?>" required>
              </div>
              <div class="d-flex justify-content-between">
                <a href="hewan.php" class="btn btn-secondary btn-custom">⬅ Kembali</a>
                <button type="submit" name="update" class="btn btn-success btn-custom">💾 Simpan Perubahan</button>
              </div>
            </form>
          </div>
          <div class="card-footer text-center text-muted">
            Sistem Data Hewan | <?= date('Y') ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>