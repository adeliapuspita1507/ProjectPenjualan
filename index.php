<?php
session_start();

// Proses Login
if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if ($user == "admin" && $pass == "1234") {
        $_SESSION['username'] = $user;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Sistem Penjualan</title>
</head>
<body>

<h1>Login Sistem Penjualan</h1>

<form action="" method="POST">

    <p>Username: 
        <input type="text" name="username">
    </p>

    <p>Password: 
        <input type="password" name="password">
    </p>

    <button type="submit" name="login">Login</button>
</form>

<?php
if (isset($error)) {
    echo "<p style='color:red;'>$error</p>";
}
?>

</body>
</html>
