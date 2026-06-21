<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "../library/database.php";
if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];

    mysqli_query(
        $conn,
        "INSERT INTO pelanggan
        (
        nama_pelanggan,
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

    header("Location: pelanggan.php");
    exit;
}

include "../library/header.php";

?>

<h1>Tambah Pelanggan</h1>

<form method="POST">

<label>Nama</label>
<input type="text" name="nama" required>

<label>Alamat</label>
<input type="text" name="alamat" required>

<label>Telepon</label>
<input type="text" name="telepon" required>

<button
type="submit"
name="simpan"
class="btn">

Simpan

</button>

</form>

<?php include "../library/footer.php"; ?>