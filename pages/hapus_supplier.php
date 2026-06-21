<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "../library/database.php";

$id = $_GET['id'];

mysqli_query(
    $conn,
    "DELETE FROM supplier
    WHERE id_supplier='$id'"
);

header("Location: supplier.php");
exit;

?>