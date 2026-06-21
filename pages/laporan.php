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

    ON p.id_obat=o.id_obat"

);

$total_semua = 0;

?>

<h1>Laporan Penjualan</h1>

<table>

<tr>

<th>Tanggal</th>
<th>Obat</th>
<th>Jumlah</th>
<th>Total</th>

</tr>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $row['tanggal']; ?></td>

<td><?= $row['nama_obat']; ?></td>

<td><?= $row['jumlah']; ?></td>

<td>Rp <?= number_format($row['total']); ?></td>

</tr>

<?php

$total_semua += $row['total'];

?>

<?php } ?>

</table>

<br>

<h3>

Total Pendapatan :

Rp <?= number_format($total_semua); ?>

</h3>

<?php include "../library/footer.php"; ?>