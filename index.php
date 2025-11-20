<!-- Commit 2: Mendesain form login -->
<!-- index.php -->
<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>

<h2>Login Sistem Penjualan</h2>

<form action="" method="POST">
    Username: <input type="text" name="username"><br><br>
    Password: <input type="password" name="password"><br><br>
    <button type="submit" name="login">Login</button>
</form>

<?php
if (isset($_GET['error'])) {
    echo "<p style='color:red;'>Username atau Password salah!</p>";
}
?>

</body>
</html>