<?php
session_start();
include "koneksi.php";

/* ==========================
   HAPUS ITEM
========================== */
if(isset($_GET['hapus'])){
    $id = intval($_GET['hapus']);
    unset($_SESSION['cart'][$id]);
    header("location:keranjang.php");
    exit;
}

/* ==========================
   UPDATE QTY
========================== */
if(isset($_POST['update'])){
    foreach($_POST['qty'] as $id=>$qty){
        $_SESSION['cart'][$id] = max(1,intval($qty));
    }
    header("location:keranjang.php");
    exit;
}

/* ==========================
   CHECKOUT PILIHAN
========================== */
if(isset($_POST['checkout'])){
    if(isset($_POST['pilih'])){
        $_SESSION['checkout'] = $_POST['pilih'];
        $_SESSION['qty_checkout'] = $_POST['qty'];
        header("location:checkout.php");
        exit;
    } else {
        $error = "Pilih menu yang ingin dibeli!";
    }
}

/* ==========================
   AMBIL DATA CART
========================== */
$cart_items = [];

if(isset($_SESSION['cart']) && count($_SESSION['cart'])>0){
    foreach($_SESSION['cart'] as $id=>$qty){
        $menu = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM menu WHERE id_menu='$id'"));
        if($menu){
            $menu['qty'] = $qty;
            $menu['subtotal'] = $menu['harga'] * $qty;
            $cart_items[$id] = $menu;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Keranjang Belanja</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f4f4;
}

/* Tombol kembali */
.btn-kembali{
    background:#0d6efd;
    color:white;
    border-radius:8px;
    padding:6px 15px;
    text-decoration:none;
}
.btn-kembali:hover{
    background:#0b5ed7;
    color:white;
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

/* CARD MENU */
.menu-card{
    background:white;
    border-radius:10px;
    padding:15px;
    margin-bottom:15px;
    box-shadow:0 3px 8px rgba(0,0,0,0.05);
}

.menu-card img{
    width:90px;
    height:90px;
    object-fit:cover;
    border-radius:10px;
}

.nama-menu{
    font-weight:600;
}

.harga{
    color:#0d6efd;
    font-weight:600;
}

.qty-input{
    width:70px;
}

.total-box{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 3px 8px rgba(0,0,0,0.05);
}
</style>
</head>
<body>

<div class="container mt-4">

<!-- 🔵 TOMBOL KEMBALI -->
<div class="mb-3">
    <a href="index.php" class="btn-kembali">
        ← Kembali ke Menu
    </a>
</div>

<div class="row">

<!-- SIDEBAR KIRI -->
<div class="col-md-3">
    <div class="sidebar">
        <h6>Kategori Menu</h6>
        <ul class="list-unstyled mt-3">
            <li>Beverages</li>
            <li>Steak</li>
            <li>Drinks</li>
        </ul>

        <h6 class="mt-4">Keranjang Belanja</h6>
        <p class="text-danger fw-bold">Rp 0,00</p>
        <a href="#" class="text-decoration-none">Lihat Detail</a>
    </div>
</div>

<!-- KONTEN KANAN -->
<div class="col-md-9">

<h5 class="mb-3">Keranjang Anda</h5>

<?php if(isset($error)){ ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php } ?>

<?php if(count($cart_items)>0): ?>
<form method="POST">

<?php foreach($cart_items as $id=>$menu): ?>
<div class="menu-card">
<div class="row align-items-center">

<div class="col-md-1">
<input type="checkbox" name="pilih[]" value="<?=$id?>" onchange="hitungTotal()">
</div>

<div class="col-md-2">
<img src="assets/<?=$menu['foto']?>" onerror="this.src='https://via.placeholder.com/90'">
</div>

<div class="col-md-3">
<div class="nama-menu"><?=$menu['nama_menu']?></div>
<div class="harga">Rp <?=number_format($menu['harga'])?></div>
</div>

<div class="col-md-2">
<input type="number"
       name="qty[<?=$id?>]"
       value="<?=$menu['qty']?>"
       min="1"
       class="form-control qty-input"
       data-harga="<?=$menu['harga']?>"
       onchange="updateSubtotal(this)">
</div>

<div class="col-md-2 subtotal fw-bold">
Rp <?=number_format($menu['subtotal'])?>
</div>

<div class="col-md-2 text-end">
<a href="keranjang.php?hapus=<?=$id?>" class="btn btn-sm btn-danger">
Hapus
</a>
</div>

</div>
</div>
<?php endforeach; ?>

<div class="total-box mt-4">
<div class="row align-items-center">
<div class="col-md-6">
<h5>Total: <span id="totalHarga">Rp 0</span></h5>
</div>
<div class="col-md-6 text-end">
<button type="submit" name="checkout" class="btn btn-primary">
Checkout
</button>
</div>
</div>
</div>

</form>

<?php else: ?>
<div class="alert alert-warning">Keranjang kosong</div>
<?php endif; ?>

</div>
</div>
</div>

<script>
function updateSubtotal(input){
    const harga = parseInt(input.dataset.harga);
    const qty = parseInt(input.value);
    const row = input.closest('.row');
    const subtotalEl = row.querySelector('.subtotal');

    const subtotal = harga * qty;
    subtotalEl.textContent = "Rp " + subtotal.toLocaleString();

    hitungTotal();
}

function hitungTotal(){
    let total = 0;

    document.querySelectorAll('.menu-card').forEach(card=>{
        const checkbox = card.querySelector('input[type="checkbox"]');
        if(checkbox.checked){
            const qtyInput = card.querySelector('.qty-input');
            const harga = parseInt(qtyInput.dataset.harga);
            const qty = parseInt(qtyInput.value);
            total += harga * qty;
        }
    });

    document.getElementById('totalHarga').textContent =
        "Rp " + total.toLocaleString();
}
</script>

</body>
</html>