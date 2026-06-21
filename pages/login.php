<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include "../library/database.php";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users
        WHERE username='$username'
        AND password='$password'"
    );

    if(mysqli_num_rows($query) > 0){

        $_SESSION['login'] = true;

        header("Location: dashboard.php");
        exit;
    }

    $error = "Username atau Password salah!";
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link rel="stylesheet"
href="../assets/style.css">

</head>

<body>

<div class="login-box">

<h2>Login Apotek</h2>

<?php
if(isset($error)){
    echo "<p>$error</p>";
}
?>

<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button
type="submit"
name="login"
class="btn">

Login

</button>

</form>

<br>

<a href="register.php">
Belum punya akun?
</a>

</div>

</body>
</html>