<?php
session_start();
include "../koneksi.php";

// Cek login admin
if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

// Statistik
$total_menu = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM menu"));
$total_pesanan = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pesanan"));
$total_pendapatan = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT SUM(total) as total FROM pesanan")
)['total'] ?? 0;

// Ambil semua menu
$menus = mysqli_query($conn,"SELECT * FROM menu ORDER BY id_menu DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
}

.navbar{
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.card-dashboard{
    border:none;
    border-radius:15px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

.table img{
    width:80px;
    height:60px;
    object-fit:cover;
    border-radius:8px;
}

.btn-action{
    border-radius:10px;
    font-weight:600;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
<div class="container-fluid">
    <span class="navbar-brand">📊 Dashboard Admin</span>
    <div class="ms-auto d-flex align-items-center">
        <span class="text-white me-3">
            Halo, <?= $_SESSION['admin']; ?>
        </span>
        <a href="logout.php" class="btn btn-light btn-sm">
            Logout
        </a>
    </div>
</div>
</nav>

<div class="container mt-4">

<!-- ================= STATISTIK ================= -->
<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card card-dashboard p-4 text-center">
            <h5>Total Menu</h5>
            <h2 class="text-success"><?= $total_menu ?></h2>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card card-dashboard p-4 text-center">
            <h5>Total Pesanan</h5>
            <h2 class="text-primary"><?= $total_pesanan ?></h2>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card card-dashboard p-4 text-center">
            <h5>Total Pendapatan</h5>
            <h2 class="text-danger">
                Rp <?= number_format($total_pendapatan,0,",",".") ?>
            </h2>
        </div>
    </div>
</div>

<!-- ================= TOMBOL AKSI ================= -->
<div class="row mt-4">
    <div class="col-md-3">
        <a href="tambah_menu.php" 
        class="btn btn-success btn-action w-100 mb-3">
        ➕ Tambah Menu
        </a>
    </div>

    <div class="col-md-3">
        <a href="pesanan.php" 
        class="btn btn-primary btn-action w-100 mb-3">
        📦 Lihat Pesanan
        </a>
    </div>

    <div class="col-md-3">
        <a href="foto_promosi.php" 
        class="btn btn-warning btn-action w-100 mb-3">
        🎯 Kelola Promosi
        </a>
    </div>

    <div class="col-md-3">
        <a href="../index.php" 
        class="btn btn-secondary btn-action w-100 mb-3">
        🌐 Lihat Website
        </a>
    </div>
</div>

<!-- ================= DAFTAR MENU ================= -->
<h4 class="mt-4 mb-3">Daftar Menu</h4>

<div class="table-responsive">
<table class="table table-bordered bg-white">
<thead class="table-success">
<tr>
<th>#</th>
<th>Foto</th>
<th>Nama Menu</th>
<th>Deskripsi</th>
<th>Harga</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
<?php
$no=1;
while($m = mysqli_fetch_assoc($menus)){
?>
<tr>
<td><?= $no++; ?></td>

<td>
<img src="<?= 
!empty($m['foto']) && file_exists("../assets/".$m['foto']) 
? "../assets/".$m['foto'] 
: "https://via.placeholder.com/80x60?text=No+Image" 
?>">
</td>

<td><?= $m['nama_menu'] ?></td>
<td><?= $m['deskripsi'] ?></td>
<td>Rp <?= number_format($m['harga'],0,",",".") ?></td>

<td>
<a href="edit_menu.php?id=<?= $m['id_menu'] ?>" 
class="btn btn-sm btn-warning mb-1 w-100">
✏️ Edit
</a>

<a href="hapus_menu.php?id=<?= $m['id_menu'] ?>" 
class="btn btn-sm btn-danger w-100"
onclick="return confirm('Yakin ingin menghapus menu ini?')">
🗑️ Hapus
</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

</div>
</body>
</html>