<?php
session_start();
require 'config.php';

// Cek session login
if (!isset($_SESSION['level'])) {
    header("Location: index.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $query = "DELETE FROM db_hewan WHERE Id = $id";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>
                alert('Data berhasil dihapus!');
                window.location.href='hewan.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data!');
                window.location.href='hewan.php';
              </script>";
    }
} else {
    header("Location: hewan.php");
    exit;
}
?>