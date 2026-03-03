<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

// Konfirmasi pembayaran
if(isset($_GET['bayar'])){
    $id = intval($_GET['bayar']);
    mysqli_query($conn,"UPDATE pesanan 
                        SET status='Sudah Bayar' 
                        WHERE id_pesanan='$id'");
    header("location:pesanan.php");
    exit;
}

$data = mysqli_query($conn,"SELECT * FROM pesanan ORDER BY id_pesanan DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Pesanan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-success">
<div class="container-fluid">
<span class="navbar-brand">📦 Data Pesanan</span>
<a href="dashboard.php" class="btn btn-light btn-sm">Kembali</a>
</div>
</nav>

<div class="container mt-4">
<div class="card shadow">
<div class="card-body">

<table class="table table-bordered">
<thead class="table-success text-center">
<tr>
<th>No</th>
<th>Nama Pemesan</th>
<th>Menu Dipesan</th>
<th>Total</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no=1;
while($p=mysqli_fetch_assoc($data)){
$id_pesanan = $p['id_pesanan'];
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $p['nama_pemesan'] ?></td>

<td>
<?php
$detail = mysqli_query($conn,"
SELECT m.nama_menu, d.jumlah 
FROM detail_pesanan d
JOIN menu m ON d.id_menu = m.id_menu
WHERE d.id_pesanan='$id_pesanan'
");

while($d=mysqli_fetch_assoc($detail)){
    echo "- ".$d['nama_menu']." (".$d['jumlah']."x)<br>";
}
?>
</td>

<td>Rp <?= number_format($p['total']) ?></td>

<td>
<?php if($p['status']=="Belum Bayar"){ ?>
<span class="badge bg-warning text-dark">Belum Bayar</span>
<?php } else { ?>
<span class="badge bg-success">Sudah Bayar</span>
<?php } ?>
</td>

<td>
<?php if($p['status']=="Belum Bayar"){ ?>
<a href="?bayar=<?= $p['id_pesanan'] ?>" 
class="btn btn-success btn-sm">
Konfirmasi
</a>
<?php } else { ?>
<button class="btn btn-secondary btn-sm" disabled>Lunas</button>
<?php } ?>
</td>

</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>
</div>

</body>
</html>