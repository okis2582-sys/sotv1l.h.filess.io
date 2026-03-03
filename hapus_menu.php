<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("location:dashboard.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data menu untuk hapus foto
$data = mysqli_query($conn,"SELECT * FROM menu WHERE id_menu='$id'");
$menu = mysqli_fetch_assoc($data);

if($menu){
    // Hapus file foto jika ada
    $file = "../assets/".$menu['foto'];
    if(file_exists($file) && $menu['foto']!=""){
        unlink($file);
    }

    // Hapus dari database
    mysqli_query($conn,"DELETE FROM menu WHERE id_menu='$id'");
}

header("location:dashboard.php");
exit;
?>