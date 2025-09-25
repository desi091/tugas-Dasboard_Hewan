<?php
session_start();
require 'config.php';

// Cek session login
if (!isset($_SESSION['level'])) {
    header("Location: index.php");
    exit;
}
$level = $_SESSION['level'];
?>

<?php include "page/header.php"; ?>
<?php include "page/navbar.php"; ?>
<?php include "page/sidebar.php"; ?>

<!-- Content Wrapper -->
<div class="content-wrapper">
  <!-- Header Halaman -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>INI ADALAH HALAMAN HEWAN</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">HALAMAN HEWAN</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- Konten Utama -->
  <section class="content">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Hewan</h3>
      </div>
      <div class="card-body">

        <!-- Tombol Tambah (hanya admin) -->
        <?php if ($level == 'admin') { ?>
          <a href="tambah.php" class="btn tambah">+ Tambahkan Data</a>
        <?php } ?>

        <style>
          table {
            margin: 20px auto;
            border-collapse: collapse;
            width: 100%;
            background: white;
          }
          th, td {
            border: 2px solid #000;
            padding: 10px;
            text-align: center;
          }
          th {
            background-color: #111827;
            color: white;
          }
          tr:hover td {
            background-color: #e5e7eb;
          }
          a.btn {
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            margin: 2px;
          }
          .edit { background: #facc15; }
          .hapus { background: #ef4444; }
          .tambah {
            background: black;
            padding: 8px 15px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 15px;
          }
        </style>

        <!-- Tabel Data -->
        <table id="example2" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nama Hewan</th>
              <th>Jenis</th>
              <th>Asal Hewan</th>
              <th>Jumlah Hewan</th>
              <?php if ($level == 'admin' || $level == 'operator') { ?>
                <th>Aksi</th>
              <?php } ?>
            </tr>
          </thead>
          <tbody>
            <?php
            $query = mysqli_query($conn, "SELECT * FROM db_hewan");
            while ($row = mysqli_fetch_assoc($query)) {
              echo "<tr>
                      <td>".$row['Id']."</td>
                      <td>".$row['Nama_hewan']."</td>
                      <td>".$row['Jenis_hewan']."</td>
                      <td>".$row['Asal']."</td>
                      <td>".$row['Jumlah']."</td>";
              
              // Aksi sesuai level
              if ($level == 'admin') {
                echo "<td>
                        <a href='edit.php?id=".$row['Id']."' class='btn edit'>Edit</a>
                        <a href='hapus.php?id=".$row['Id']."' class='btn hapus' onclick='return confirm(\"Yakin hapus data?\")'>Hapus</a>
                      </td>";
              } elseif ($level == 'operator') {
                echo "<td>
                        <a href='edit.php?id=".$row['Id']."' class='btn edit'>Edit</a>
                      </td>";
              }

              echo "</tr>";
            }
            ?>
          </tbody>
        </table>

      </div>
      <div class="card-footer">Footer</div>
    </div>
  </section>
</div>

<?php include "page/footer.php"; ?>

<!-- Script -->
<script src="assets/plugins/jquery/jquery.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/dist/js/adminlte.min.js"></script>
</body>
</html>