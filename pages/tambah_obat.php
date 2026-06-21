<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "../library/database.php";

if(isset($_POST['simpan'])){

    $nama = $_POST['nama_obat'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query(
        $conn,
        "INSERT INTO obat
        (
        nama_obat,
        kategori,
        harga,
        stok
        )
        VALUES
        (
        '$nama',
        '$kategori',
        '$harga',
        '$stok'
        )"
    );

    header("Location: obat.php");
    exit;
}

include "../library/header.php";
?>

<h1>Tambah Obat</h1>

<form method="POST">

<label>Nama Obat</label>

<input
type="text"
name="nama_obat"
required>

<label>Kategori</label>

<input
type="text"
name="kategori"
required>

<label>Harga</label>

<input
type="number"
name="harga"
required>

<label>Stok</label>

<input
type="number"
name="stok"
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