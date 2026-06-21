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
    "SELECT * FROM pelanggan
     ORDER BY id_pelanggan DESC"
);

?>

<h1>Data Pelanggan</h1>

<a href="tambah_pelanggan.php" class="btn">
Tambah Pelanggan
</a>

<table>

<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Alamat</th>
    <th>Telepon</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $row['id_pelanggan']; ?></td>
<td><?= $row['nama_pelanggan']; ?></td>
<td><?= $row['alamat']; ?></td>
<td><?= $row['telepon']; ?></td>

<td>

<a href="edit_pelanggan.php?id=<?= $row['id_pelanggan']; ?>">
Edit
</a>

|

<a
href="hapus_pelanggan.php?id=<?= $row['id_pelanggan']; ?>"
onclick="return konfirmasiHapus()">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

<?php include "../library/footer.php"; ?>