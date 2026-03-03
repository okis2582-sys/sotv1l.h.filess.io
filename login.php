<?php
session_start();
include "../koneksi.php";

$error = "";

if(isset($_POST['login'])){
    $u = mysqli_real_escape_string($conn,$_POST['username']);
    $p = mysqli_real_escape_string($conn,$_POST['password']);

    $cek = mysqli_query($conn,"SELECT * FROM admin WHERE username='$u' AND password='$p'");
    
    if(mysqli_num_rows($cek) > 0){
        $_SESSION['admin'] = $u; // penting, simpan session
        header("location:dashboard.php");
        exit;
    }else{
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:linear-gradient(135deg,#28a745,#218838);height:100vh;display:flex;justify-content:center;align-items:center;}
.login-card{background:white;padding:40px;border-radius:15px;width:350px;box-shadow:0 10px 25px rgba(0,0,0,0.2);}
.btn-login{background:#28a745;color:white;}
.btn-login:hover{background:#218838;}
</style>
</head>
<body>
<div class="login-card">
<h3 class="text-center">🔐 Login Admin</h3>
<?php if($error!=""){?><div class="alert alert-danger"><?=$error?></div><?php } ?>
<form method="POST">
<div class="mb-3"><label>Username</label><input type="text" name="username" class="form-control" required></div>
<div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
<button type="submit" name="login" class="btn btn-login w-100">Login</button>
</form>
<div class="text-center mt-3"><a href="../index.php">⬅ Kembali ke Website</a></div>
</div>
</body>
</html>