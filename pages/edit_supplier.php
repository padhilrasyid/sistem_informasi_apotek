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
    "SELECT * FROM supplier
    WHERE id_supplier='$id'"
);

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama = $_POST['nama_supplier'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];

    mysqli_query(
        $conn,
        "UPDATE supplier SET

        nama_supplier='$nama',
        alamat='$alamat',
        telepon='$telepon'

        WHERE id_supplier='$id'"
    );

    header("Location: supplier.php");
    exit;
}

include "../library/header.php";

?>

<h1>Edit Supplier</h1>

<form method="POST">

<input
type="text"
name="nama_supplier"
value="<?php echo $row['nama_supplier']; ?>"
required>

<input
type="text"
name="alamat"
value="<?php echo $row['alamat']; ?>"
required>

<input
type="text"
name="telepon"
value="<?php echo $row['telepon']; ?>"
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