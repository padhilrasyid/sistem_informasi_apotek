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
    "SELECT * FROM pelanggan
    WHERE id_pelanggan='$id'"
);

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];

    mysqli_query(
        $conn,
        "UPDATE pelanggan SET

        nama_pelanggan='$nama',
        alamat='$alamat',
        telepon='$telepon'

        WHERE id_pelanggan='$id'"
    );

    header("Location: pelanggan.php");
    exit;
}

include "../library/header.php";

?>

<h1>Edit Pelanggan</h1>

<form method="POST">

<input
type="text"
name="nama"
value="<?= $row['nama_pelanggan']; ?>"
required>

<input
type="text"
name="alamat"
value="<?= $row['alamat']; ?>"
required>

<input
type="text"
name="telepon"
value="<?= $row['telepon']; ?>"
required>

<button
type="submit"
name="update"
class="btn">

Update

</button>

</form>

<?php include "../library/footer.php"; ?>