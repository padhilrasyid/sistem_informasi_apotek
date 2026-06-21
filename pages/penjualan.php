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

    "SELECT *

    FROM penjualan p

    JOIN obat o

    ON p.id_obat = o.id_obat

    ORDER BY p.id_penjualan DESC"

);

?>

<h1>Data Penjualan</h1>

<br>

<a href="tambah_penjualan.php"
class="btn">

Tambah Penjualan

</a>

<table>

<tr>

<th>ID</th>
<th>Tanggal</th>
<th>Nama Obat</th>
<th>Jumlah</th>
<th>Harga</th>
<th>Total</th>

</tr>

<?php while($row = mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $row['id_penjualan']; ?></td>

<td><?= $row['tanggal']; ?></td>

<td><?= $row['nama_obat']; ?></td>

<td><?= $row['jumlah']; ?></td>

<td>Rp <?= number_format($row['harga']); ?></td>

<td>Rp <?= number_format($row['total']); ?></td>

</tr>

<?php } ?>

</table>

<?php include "../library/footer.php"; ?>