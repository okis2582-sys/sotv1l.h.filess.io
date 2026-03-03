<?php
$conn = mysqli_connect("kopcin_bearseason","kopcin_bearseason","","sotv1l.h.filess.io");
if(!$conn){
    die("Koneksi gagal: ".mysqli_connect_error());
}