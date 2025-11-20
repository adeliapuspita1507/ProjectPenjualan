<?php
session_start();

// Jika belum login → kembalikan ke index
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Penjualan</title>
</head>
<body>

<h2>-- POLGAN MART --</h2>

<p>Selamat datang, <b><?php echo $_SESSION['username']; ?></b></p>

<a href="logout.php">Logout</a>


<hr>

</html>
