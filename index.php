<?php 
session_start();
include "koneksi.php"; 
?>

<!DOCTYPE html>
<html>
<head>
<title>KOPCIN CAFFE</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
}

/* NAVBAR */
.navbar{
    background:#343a40;
}

/* SIDEBAR */
.sidebar{
    background:white;
    border-radius:10px;
    padding:15px;
    box-shadow:0 2px 8px rgba(0,0,0,0.05);
}

/* SLIDER */
.carousel img{
    height:250px;
    object-fit:cover;
    border-radius:10px;
}

/* CARD MENU */
.card-menu{
    border:none;
    border-radius:10px;
    overflow:hidden;
    background:white;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
    transition:0.3s;
}
.card-menu:hover{
    transform:translateY(-5px);
}
.card-menu img{
    height:180px;
    object-fit:cover;
}
.harga{
    color:#28a745;
    font-weight:600;
}
.section-title{
    font-weight:600;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark">
<div class="container-fluid">
<span class="navbar-brand">☕ KOPCIN CAFFE</span>

<a href="keranjang.php" class="btn btn-light btn-sm">
🛒 Keranjang 
(<?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>)
</a>
</div>
</nav>

<div class="container-fluid mt-4">
<div class="row">

<!-- ================= SIDEBAR ================= -->
<div class="col-md-3 mb-4">
<div class="sidebar">

<h5>Kategori Menu</h5>
<a href="index.php">🍽 Semua Menu</a>

<?php
$kategori = mysqli_query($conn,"SELECT * FROM kategori");
while($k = mysqli_fetch_array($kategori)){
?>
<a href="?kategori=<?=$k['id_kategori']?>">
☕ <?=$k['nama_kategori']?>
</a>
<?php } ?>

<hr>

<h6 class="mt-3">Admin Area</h6>
<a href="admin/login.php" class="btn btn-outline-dark btn-sm w-100 mt-2">
Login Admin
</a>

</div>
</div>

<!-- ================= KONTEN KANAN ================= -->
<div class="col-md-9">

<!-- ====== SLIDER PROMOSI ====== -->
<?php
$promo = mysqli_query($conn,"SELECT * FROM foto_promosi WHERE status='Aktif' ORDER BY id_promosi DESC");

if(mysqli_num_rows($promo) > 0){
?>
<div id="carouselPromo" class="carousel slide mb-4" data-bs-ride="carousel">
<div class="carousel-inner">

<?php 
$active = true;
while($p = mysqli_fetch_assoc($promo)){
?>
<div class="carousel-item <?= $active ? 'active' : '' ?>">
<img src="assets/promosi/<?= $p['foto'] ?>" class="d-block w-100">
<div class="carousel-caption bg-dark bg-opacity-50 rounded">
<h5><?= $p['judul'] ?></h5>
</div>
</div>
<?php 
$active = false;
} 
?>

</div>

<button class="carousel-control-prev" type="button" data-bs-target="#carouselPromo" data-bs-slide="prev">
<span class="carousel-control-prev-icon"></span>
</button>

<button class="carousel-control-next" type="button" data-bs-target="#carouselPromo" data-bs-slide="next">
<span class="carousel-control-next-icon"></span>
</button>

</div>
<?php } ?>
<!-- ====== END SLIDER ====== -->

<h5 class="section-title mb-4">Favorite Menu</h5>

<div class="row">

<?php
$where = [];
$query = "SELECT * FROM menu";

if(isset($_GET['kategori']) && $_GET['kategori'] != ""){
    $id = intval($_GET['kategori']);
    $where[] = "id_kategori='$id'";
}

if(count($where) > 0){
    $query .= " WHERE " . implode(" AND ", $where);
}

$data = mysqli_query($conn,$query);

if(mysqli_num_rows($data) > 0){
    while($d=mysqli_fetch_array($data)){
?>

<div class="col-md-4 mb-4">
<div class="card card-menu">

<?php 
if(!empty($d['foto']) && file_exists("assets/".$d['foto'])){
?>
<img src="assets/<?=$d['foto']?>" class="card-img-top">
<?php } else { ?>
<img src="https://via.placeholder.com/400x250?text=No+Image" class="card-img-top">
<?php } ?>

<div class="card-body">

<h5><?=$d['nama_menu']?></h5>
<p class="small text-muted"><?=$d['deskripsi']?></p>

<div class="harga mb-2">
Rp <?=number_format($d['harga'])?>
</div>

<div class="d-flex justify-content-between">
<a href="detail_menu.php?id=<?=$d['id_menu']?>" 
class="btn btn-success btn-sm">
Lihat Detail
</a>

<a href="keranjang.php?add=<?=$d['id_menu']?>" 
class="btn btn-info btn-sm text-white">
Pesan
</a>
</div>

</div>
</div>
</div>

<?php 
    } 
}else{
    echo "<div class='alert alert-warning text-center'>Menu tidak ditemukan</div>";
}
?>

</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>