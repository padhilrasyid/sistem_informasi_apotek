<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "../library/database.php";
include "../classes/model.php";
include "../library/header.php";

$objObat = new obat($conn);

$data = $objObat->tampil();

?>

<h1>Data Obat</h1>

<br>

<a href="tambah_obat.php" class="btn">
Tambah Obat
</a>

<input
type="text"
id="cariObat"
placeholder="Cari Obat...">

<table>

<tr>
    <th>ID</th>
    <th>Nama Obat</th>
    <th>Kategori</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?php echo $row['id_obat']; ?></td>

<td><?php echo $row['nama_obat']; ?></td>

<td><?php echo $row['kategori']; ?></td>

<td>Rp <?php echo number_format($row['harga']); ?></td>

<td><?php echo $row['stok']; ?></td>

<td>

<a href="edit_obat.php?id=<?php echo $row['id_obat']; ?>">
Edit
</a>

|

<a
href="hapus_obat.php?id=<?php echo $row['id_obat']; ?>"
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