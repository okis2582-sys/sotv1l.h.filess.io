<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

/* ================== SIMPAN ================== */
if(isset($_POST['simpan'])){

    $judul  = mysqli_real_escape_string($conn,$_POST['judul']);
    $status = $_POST['status'];

    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){

        $namaFile = $_FILES['foto']['name'];
        $tmp      = $_FILES['foto']['tmp_name'];

        $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if(in_array($ext,$allowed)){

            if(!is_dir("../assets/promosi/")){
                mkdir("../assets/promosi/",0777,true);
            }

            $newName = "promo_".time().".".$ext;

            move_uploaded_file($tmp,"../assets/promosi/".$newName);

            mysqli_query($conn,"INSERT INTO foto_promosi
            (judul,foto,status)
            VALUES
            ('$judul','$newName','$status')");
        }
    }

    header("Location: foto_promosi.php");
    exit;
}

/* ================== HAPUS ================== */
if(isset($_GET['hapus'])){
    $id = intval($_GET['hapus']);

    $data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM foto_promosi WHERE id_promosi='$id'"));

    if($data){
        if(file_exists("../assets/promosi/".$data['foto'])){
            unlink("../assets/promosi/".$data['foto']);
        }

        mysqli_query($conn,"DELETE FROM foto_promosi WHERE id_promosi='$id'");
    }

    header("Location: foto_promosi.php");
    exit;
}

$data = mysqli_query($conn,"SELECT * FROM foto_promosi ORDER BY id_promosi DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Kelola Foto Promosi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

<h3 class="mb-4">Kelola Foto Promosi</h3>

<a href="dashboard.php" class="btn btn-secondary mb-3">← Kembali</a>

<div class="card p-4 mb-4">
<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Judul Promo</label>
<input type="text" name="judul" class="form-control" required>
</div>

<div class="mb-3">
<label>Upload Foto</label>
<input type="file" name="foto" class="form-control" required>
</div>

<div class="mb-3">
<label>Status</label>
<select name="status" class="form-control">
<option value="Aktif">Aktif</option>
<option value="Nonaktif">Nonaktif</option>
</select>
</div>

<button type="submit" name="simpan" class="btn btn-success">
Simpan
</button>

</form>
</div>

<table class="table table-bordered bg-white">
<tr>
<th>No</th>
<th>Foto</th>
<th>Judul</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php $no=1; while($d=mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $no++; ?></td>
<td>
<img src="../assets/promosi/<?= $d['foto']; ?>" width="150">
</td>
<td><?= $d['judul']; ?></td>
<td><?= $d['status']; ?></td>
<td>
<a href="?hapus=<?= $d['id_promosi']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus?')">
Hapus
</a>
</td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>