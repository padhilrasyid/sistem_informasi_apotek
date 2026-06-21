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
    "SELECT * FROM users
    ORDER BY id DESC"
);

?>

<h1>Manajemen User</h1>

<table>

<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Username</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $row['id']; ?></td>
<td><?= $row['nama']; ?></td>
<td><?= $row['username']; ?></td>

<td>

<a
href="hapus_user.php?id=<?= $row['id']; ?>"
onclick="return konfirmasiHapus()">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

<?php include "../library/footer.php"; ?>