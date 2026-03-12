<?php
session_start();

if(isset($_SESSION['user'])){
header("Location: index.php?page=home");
exit;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login - HIPENI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body>


<div class="container d-flex justify-content-center align-items-center vh-100">

<div class="card register-card shadow">

<div class="card-body p-4">

<h3 class="text-center mb-3">Login</h3>
<p class="text-center text-muted">Masuk ke akun HIPENI Anda</p>

<form action="proses_login.php" method="POST">

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button class="btn btn-primary w-100">Login</button>

<p class="text-center mt-3">
Belum punya akun?
<a href="index.php?page=register">Daftar disini</a>
</p>

</form>

</div>
</div>

</div>

</body>
</html>