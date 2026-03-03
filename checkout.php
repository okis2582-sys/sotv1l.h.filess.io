<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['checkout'])){
    header("location:keranjang.php");
    exit;
}

$ids = $_SESSION['checkout'];
$qty_checkout = $_SESSION['qty_checkout'];

$items = [];
$total = 0;

foreach($ids as $id){
    $id = intval($id);
    $menu = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM menu WHERE id_menu='$id'"));
    if($menu){
        $qty = intval($qty_checkout[$id]);
        $subtotal = $menu['harga'] * $qty;
        $total += $subtotal;

        $items[] = [
            'id'=>$id,
            'nama'=>$menu['nama_menu'],
            'harga'=>$menu['harga'],
            'qty'=>$qty,
            'subtotal'=>$subtotal,
            'foto'=>$menu['foto']
        ];
    }
}

if(isset($_POST['bayar'])){
    $nama   = mysqli_real_escape_string($conn,$_POST['nama']);
    $telp   = mysqli_real_escape_string($conn,$_POST['telepon']);
    $alamat = mysqli_real_escape_string($conn,$_POST['alamat']);
    $metode = mysqli_real_escape_string($conn,$_POST['metode']);

    if($nama && $telp && $alamat && $metode){

        mysqli_query($conn,"INSERT INTO pesanan 
        (nama_pemesan,telepon,alamat,metode_pembayaran,total,status)
        VALUES 
        ('$nama','$telp','$alamat','$metode','$total','Belum Bayar')");

        $id_pesanan = mysqli_insert_id($conn);

        foreach($items as $item){
            mysqli_query($conn,"INSERT INTO detail_pesanan
            (id_pesanan,id_menu,jumlah,subtotal)
            VALUES 
            ('$id_pesanan','".$item['id']."','".$item['qty']."','".$item['subtotal']."')");
        }

        unset($_SESSION['cart']);
        unset($_SESSION['checkout']);
        unset($_SESSION['qty_checkout']);

        echo "<script>alert('Pesanan berhasil dibuat!');window.location='index.php';</script>";
        exit;

    } else {
        $error = "Semua data wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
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

/* CARD */
.box{
    background:white;
    border-radius:10px;
    padding:20px;
    box-shadow:0 3px 10px rgba(0,0,0,0.05);
    margin-bottom:20px;
}

.item-card{
    display:flex;
    align-items:center;
    gap:15px;
    padding:10px 0;
    border-bottom:1px solid #eee;
}

.item-card img{
    width:70px;
    height:70px;
    object-fit:cover;
    border-radius:10px;
}

.harga{
    color:#0d6efd;
    font-weight:600;
}

.total-box{
    font-size:20px;
    font-weight:700;
    color:#0d6efd;
}
</style>
</head>
<body>

<div class="container mt-4">

<!-- Tombol Kembali -->
<div class="mb-3">
    <a href="index.php" class="btn btn-primary btn-sm">
        ← Kembali ke Keranjang
    </a>
</div>

<div class="row">

<!-- SIDEBAR -->
<div class="col-md-3">
    <div class="sidebar">
        <h6>Checkout</h6>
        <p class="mt-3">Pastikan data Anda benar sebelum melakukan pembayaran.</p>

        <h6 class="mt-4">Total</h6>
        <p class="text-danger fw-bold">
            Rp <?=number_format($total)?>
        </p>
    </div>
</div>

<!-- KONTEN -->
<div class="col-md-9">

<?php if(isset($error)){ ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php } ?>

<div class="box">
<h5>Pesanan Anda</h5>

<?php foreach($items as $item): ?>
<div class="item-card">
    <img src="assets/<?=$item['foto']?>" onerror="this.src='https://via.placeholder.com/70'">

    <div class="flex-grow-1">
        <div><?=$item['nama']?></div>
        <small><?=$item['qty']?> x Rp <?=number_format($item['harga'])?></small>
    </div>

    <div class="harga">
        Rp <?=number_format($item['subtotal'])?>
    </div>
</div>
<?php endforeach; ?>

<div class="text-end mt-3 total-box">
Total: Rp <?=number_format($total)?>
</div>
</div>

<div class="box">
<h5>Data Pembeli</h5>

<form method="POST">

<div class="mb-3">
<label>Nama Lengkap</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
<label>No Telepon</label>
<input type="text" name="telepon" class="form-control" required>
</div>

<div class="mb-3">
<label>Alamat Lengkap</label>
<textarea name="alamat" class="form-control" required></textarea>
</div>

<div class="mb-3">
<label>Metode Pembayaran</label>
<select name="metode" class="form-control" required>
<option value="">-- Pilih Pembayaran --</option>
<option value="COD">Bayar di Tempat (COD)</option>
</select>
</div>

<button type="submit" name="bayar" class="btn btn-success w-100">
💳 Bayar Sekarang
</button>

</form>
</div>

</div>
</div>
</div>

</body>
</html>