<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "../library/database.php";

if(isset($_POST['simpan'])){

    $nama = $_POST['nama_supplier'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];

    mysqli_query(
        $conn,
        "INSERT INTO supplier
        (
        nama_supplier,
        alamat,
        telepon
        )
        VALUES
        (
        '$nama',
        '$alamat',
        '$telepon'
        )"
    );

    header("Location: supplier.php");
    exit;
}

include "../library/header.php";

?>

<h1>Tambah Supplier</h1>

<form method="POST">

<label>Nama Supplier</label>

<input
type="text"
name="nama_supplier"
required>

<label>Alamat</label>

<input
type="text"
name="alamat"
required>

<label>Telepon</label>

<input
type="text"
name="telepon"
required>

<button
type="submit"
name="simpan"
class="btn">

Simpan

</button>

</form>

<?php
include "../library/footer.php";
?>