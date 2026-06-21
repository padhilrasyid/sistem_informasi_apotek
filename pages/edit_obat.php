<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "../library/database.php";

$id = $_GET['id'];

$data = mysqli_query(
    $conn,
    "SELECT * FROM obat
     WHERE id_obat='$id'"
);

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama = $_POST['nama_obat'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query(
        $conn,
        "UPDATE obat SET

        nama_obat='$nama',
        kategori='$kategori',
        harga='$harga',
        stok='$stok'

        WHERE id_obat='$id'"
    );

    header("Location: obat.php");
    exit;
}

include "../library/header.php";

?>

<h1>Edit Obat</h1>

<form method="POST">

<input
type="text"
name="nama_obat"
value="<?php echo $row['nama_obat']; ?>"
required>

<input
type="text"
name="kategori"
value="<?php echo $row['kategori']; ?>"
required>

<input
type="number"
name="harga"
value="<?php echo $row['harga']; ?>"
required>

<input
type="number"
name="stok"
value="<?php echo $row['stok']; ?>"
required>

<button
type="submit"
name="update"
class="btn">

Update

</button>

</form>

<?php
include "../library/footer.php";
?>