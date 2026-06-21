<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "../library/database.php";

if(isset($_POST['simpan'])){

    $tanggal = $_POST['tanggal'];
    $id_obat = $_POST['id_obat'];
    $jumlah = $_POST['jumlah'];

    $obat = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT * FROM obat
            WHERE id_obat='$id_obat'"
        )
    );

    $harga = $obat['harga'];

    if($jumlah > $obat['stok']){

        echo "<script>
        alert('Stok obat tidak mencukupi');
        window.location='tambah_penjualan.php';
        </script>";

        exit;
    }

    $total = $harga * $jumlah;

    mysqli_query(
        $conn,
        "INSERT INTO penjualan
        (
        tanggal,
        id_obat,
        jumlah,
        harga,
        total
        )
        VALUES
        (
        '$tanggal',
        '$id_obat',
        '$jumlah',
        '$harga',
        '$total'
        )"
    );

    mysqli_query(
        $conn,
        "UPDATE obat
        SET stok = stok - $jumlah
        WHERE id_obat='$id_obat'"
    );

    header("Location: penjualan.php");
    exit;
}

include "../library/header.php";

$data_obat = mysqli_query(
    $conn,
    "SELECT * FROM obat"
);

?>

<h1>Tambah Penjualan</h1>

<form method="POST">

<label>Tanggal</label>
<input type="date" name="tanggal" required>

<label>Obat</label>

<select name="id_obat" id="obat" required>

    <option value="">
        Pilih Obat
    </option>

    <?php while($obat=mysqli_fetch_assoc($data_obat)){ ?>

    <option
    value="<?= $obat['id_obat']; ?>"
    data-harga="<?= $obat['harga']; ?>"
    data-stok="<?= $obat['stok']; ?>">

        <?= $obat['nama_obat']; ?>

    </option>

    <?php } ?>

</select>

<label>Harga</label>
<input type="number" id="harga" readonly>

<label>Stok Tersedia</label>
<input type="number" id="stok" readonly>

<label>Jumlah</label>
<input type="number" id="jumlah" name="jumlah" required>

<label>Total</label>
<input type="number" id="total" readonly>

<button
type="submit"
name="simpan"
class="btn">

Simpan

</button>

</form>

<?php include "../library/footer.php"; ?>