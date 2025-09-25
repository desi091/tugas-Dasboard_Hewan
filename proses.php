<?php
session_start();
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level    = $_POST['level'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password' AND level='$level'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['username'] = $row['username'];
        $_SESSION['level']    = $row['level'];

        // redirect sesuai level
        if ($row['level'] == "admin") {
            header("Location: admin/index.php");
        } elseif ($row['level'] == "operator") {
            header("Location: operator/index.php");
        } else {
            header("Location: user/index.php");
        }
        exit;
    } else {
        echo "<script>alert('Login gagal! Coba lagi');window.location='login.php';</script>";
    }
}
?>