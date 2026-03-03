<?php
session_start();
include "koneksi.php";

if(!isset($_GET['id'])){
    header("location:index.php");
    exit;
}

$id = intval($_GET['id']);
$data = mysqli_query($conn,"SELECT * FROM menu WHERE id_menu='$id'");
$menu = mysqli_fetch_assoc($data);

if(!$menu){
    echo "Menu tidak ditemukan";
    exit;
}

/* MASUKKAN KE KERANJANG */
if(isset($_POST['keranjang'])){
    $jumlah = max(1, intval($_POST['jumlah']));
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $jumlah;
    header("location:keranjang.php");
    exit;
}

/* BELI SEKARANG */
if(isset($_POST['beli'])){
    $jumlah = max(1, intval($_POST['jumlah']));
    $_SESSION['cart'][$id] = $jumlah;
    $_SESSION['checkout'] = [$id];
    $_SESSION['qty_checkout'] = [$id => $jumlah];
    header("location:checkout.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?=$menu['nama_menu']?> | Detail Menu</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f4f4;
}

/* SIDEBAR */
.sidebar{
    background:#e9f4f6;
    padding:20px;
    border-radius:10px;
}
.sidebar h6{
    background:#5ca6b1;
    color:white;
    padding:8px;
    border-radius:5px;
    font-size:14px;
}

/* DETAIL CARD */
.detail-card{
    background:white;
    border-radius:12px;
    padding:25px;
    box-shadow:0 3px 10px rgba(0,0,0,0.08);
}

.detail-card img{
    width:100%;
    height:350px;
    object-fit:cover;
    border-radius:10px;
}

.nama-menu{
    font-size:24px;
    font-weight:700;
}

.harga{
    font-size:22px;
    color:#0d6efd;
    font-weight:700;
}

.btn-cart{
    background:#0d6efd;
    color:white;
}

.btn-buy{
    background:#198754;
    color:white;
}
</style>
</head>
<body>

<div class="container mt-4">

<!-- Tombol Kembali -->
<div class="mb-3">
    <a href="index.php" class="btn btn-primary btn-sm">
        ← Kembali ke Menu
    </a>

    <a href="keranjang.php" class="btn btn-warning btn-sm float-end">
        🛒 Keranjang (<?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>)
    </a>
</div>

<div class="row">

<!-- SIDEBAR -->
<div class="col-md-3">
    <div class="sidebar">
        <h6>Kategori Menu</h6>
        <ul class="list-unstyled mt-3">
            <li>Beverages</li>
            <li>Steak</li>
            <li>Drinks</li>
        </ul>

        <h6 class="mt-4">Info</h6>
        <p>Pesan menu favorit Anda sekarang juga!</p>
    </div>
</div>

<!-- DETAIL -->
<div class="col-md-9">

<div class="detail-card">
<div class="row">

<div class="col-md-6">
<?php if(!empty($menu['foto']) && file_exists("assets/".$menu['foto'])){ ?>
<img src="assets/<?=$menu['foto']?>">
<?php } else { ?>
<img src="https://via.placeholder.com/500x350?text=No+Image">
<?php } ?>
</div>

<div class="col-md-6">

<div class="nama-menu"><?=$menu['nama_menu']?></div>

<p class="mt-3">
<?=$menu['deskripsi']?>
</p>

<div class="harga mt-3 mb-4">
Rp <?=number_format($menu['harga'])?>
</div>

<form method="POST">

<div class="mb-3">
<label class="fw-bold">Jumlah</label>
<input type="number"
       name="jumlah"
       value="1"
       min="1"
       class="form-control w-50"
       required>
</div>

<div class="d-grid gap-2">
<button type="submit"
        name="keranjang"
        class="btn btn-cart">
🛒 Masukkan ke Keranjang
</button>

<button type="submit"
        name="beli"
        class="btn btn-buy">
⚡ Beli Sekarang
</button>
</div>

</form>

</div>
</div>
</div>

</div>
</div>
</div>

</body>
</html>