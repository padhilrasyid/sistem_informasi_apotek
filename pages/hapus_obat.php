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
    "DELETE FROM obat
     WHERE id_obat='$id'"
);

header("Location: obat.php");
exit;

?>