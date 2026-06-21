<?php

include "../library/database.php";

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    mysqli_query(
        $conn,
        "INSERT INTO users
        (nama,username,password)
        VALUES
        (
        '$nama',
        '$username',
        '$password'
        )"
    );

    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Register</title>

<link rel="stylesheet"
href="../assets/style.css">

</head>

<body>

<div class="login-box">

<h2>Register User</h2>

<form method="POST">

<input
type="text"
name="nama"
placeholder="Nama"
required>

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
name="simpan"
class="btn">

Register

</button>

</form>

</div>

</body>
</html>