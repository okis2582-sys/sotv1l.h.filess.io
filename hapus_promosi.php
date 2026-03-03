<?php
include "../koneksi.php";

$id = intval($_GET['id']);

$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM foto_promosi WHERE id_promosi='$id'"));

if($data){
    unlink("../assets/promosi/".$data['foto']);
    mysqli_query($conn,"DELETE FROM foto_promosi WHERE id_promosi='$id'");
}

header("Location: foto_promosi.php");
?>