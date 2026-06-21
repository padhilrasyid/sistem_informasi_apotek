<?php

session_start();

if(!isset($_SESSION['login'])){

    header("Location: login.php");
    exit;
}

include "../library/database.php";

$total_obat = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM obat"
    )
);

$total_supplier = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM supplier"
    )
);

$total_penjualan = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM penjualan"
    )
);

$pendapatan = mysqli_fetch_assoc(

    mysqli_query(
        $conn,
        "SELECT SUM(total) as total
        FROM penjualan"
    )

);

include "../library/header.php";

?>

<h1>Dashboard</h1>

<div class="cards">

    <div class="card">
        <h4>Total Obat</h4>
        <h2><?php echo $total_obat; ?></h2>
    </div>

    <div class="card">
        <h4>Total Supplier</h4>
        <h2><?php echo $total_supplier; ?></h2>
    </div>

    <div class="card">
        <h4>Total Penjualan</h4>
        <h2><?php echo $total_penjualan; ?></h2>
    </div>

    <div class="card">
        <h4>Total Pendapatan</h4>
        <h2>
            Rp <?php echo number_format($pendapatan['total']); ?>
        </h2>
    </div>

</div>

<?php
include "../library/footer.php";
?>