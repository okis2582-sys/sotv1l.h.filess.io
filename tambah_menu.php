<?php
session_start();
include "../koneksi.php";

// cek login admin
if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

$pesan = "";
$error = "";

if(isset($_POST['simpan'])){

    $nama   = mysqli_real_escape_string($conn,$_POST['nama']);
    $desk   = mysqli_real_escape_string($conn,$_POST['deskripsi']);
    $harga  = $_POST['harga'];
    $kat    = $_POST['kategori'];

    // CEK FILE
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){

        $folder = "../assets/";

        // Buat folder jika belum ada
        if(!is_dir($folder)){
            mkdir($folder,0777,true);
        }

        $nama_file  = $_FILES['foto']['name'];
        $tmp        = $_FILES['foto']['tmp_name'];
        $ukuran     = $_FILES['foto']['size'];
        $ext        = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

        // Format yang diizinkan
        $allowed = ['jpg','jpeg','png','webp'];

        if(!in_array($ext,$allowed)){
            $error = "Format gambar harus JPG, JPEG, PNG, atau WEBP!";
        }
        elseif($ukuran > 2000000){
            $error = "Ukuran gambar maksimal 2MB!";
        }
        else{

            // Rename biar tidak bentrok
            $nama_baru = time()."-".rand(100,999).".".$ext;

            if(move_uploaded_file($tmp,$folder.$nama_baru)){

                mysqli_query($conn,"INSERT INTO menu 
                (id_menu,id_kategori,nama_menu,deskripsi,harga,foto)
                VALUES(NULL,'$kat','$nama','$desk','$harga','$nama_baru')");

                $pesan = "Menu berhasil ditambahkan!";
            } else {
                $error = "Upload gambar gagal!";
            }
        }

    } else {
        $error = "Foto wajib diupload!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Menu</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
}
.card-form{
    border:none;
    border-radius:15px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}
</style>
</head>
<body>

<nav class="navbar navbar-dark bg-success">
<div class="container-fluid">
    <span class="navbar-brand">➕ Tambah Menu</span>
    <a href="dashboard.php" class="btn btn-light btn-sm">Kembali</a>
</div>
</nav>

<div class="container mt-4">
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card card-form p-4">

<?php if($pesan!=""){ ?>
<div class="alert alert-success"><?= $pesan ?></div>
<?php } ?>

<?php if($error!=""){ ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label class="form-label">Nama Menu</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Deskripsi</label>
<textarea name="deskripsi" class="form-control" rows="3" required></textarea>
</div>

<div class="mb-3">
<label class="form-label">Harga</label>
<input type="number" name="harga" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Kategori</label>
<select name="kategori" class="form-select" required>
<option value="">-- Pilih Kategori --</option>
<?php
$k=mysqli_query($conn,"SELECT * FROM kategori");
while($d=mysqli_fetch_array($k)){
?>
<option value="<?= $d['id_kategori'] ?>">
<?= $d['nama_kategori'] ?>
</option>
<?php } ?>
</select>
</div>

<div class="mb-3">
<label class="form-label">Upload Foto</label>
<input type="file" name="foto" class="form-control" accept="image/*" required onchange="previewFoto(event)">
</div>

<div class="mb-3 text-center">
<img id="preview" width="200" style="display:none; border-radius:10px;">
</div>

<button type="submit" name="simpan" class="btn btn-success w-100">
💾 Simpan Menu
</button>

</form>

</div>
</div>
</div>
</div>

<script>
function previewFoto(event){
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('preview');
        output.src = reader.result;
        output.style.display = "block";
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>

</body>
</html>