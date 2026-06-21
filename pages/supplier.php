<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "../library/database.php";
include "../library/header.php";

$data = mysqli_query(
    $conn,
    "SELECT * FROM supplier
     ORDER BY id_supplier DESC"
);

?>

<h1>Data Supplier</h1>

<br>

<a href="tambah_supplier.php" class="btn">
Tambah Supplier
</a>

<table>

<tr>
    <th>ID</th>
    <th>Nama Supplier</th>
    <th>Alamat</th>
    <th>Telepon</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?php echo $row['id_supplier']; ?></td>

<td><?php echo $row['nama_supplier']; ?></td>

<td><?php echo $row['alamat']; ?></td>

<td><?php echo $row['telepon']; ?></td>

<td>

<a href="edit_supplier.php?id=<?php echo $row['id_supplier']; ?>">
Edit
</a>

|

<a
href="hapus_supplier.php?id=<?php echo $row['id_supplier']; ?>"
onclick="return konfirmasiHapus()">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

<?php
include "../library/footer.php";
?>