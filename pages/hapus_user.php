<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "../library/database.php";

$id = $_GET['id'];

if($id == 1){

    echo "
    <script>

    alert('Admin utama tidak boleh dihapus');

    window.location='user.php';

    </script>
    ";

    exit;
}

mysqli_query(
    $conn,
    "DELETE FROM users
    WHERE id='$id'"
);

header("Location: user.php");
exit;