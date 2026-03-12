<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register - HIPENI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>
<body>


<div class="container d-flex justify-content-center align-items-center vh-100">

<div class="card register-card shadow">

<div class="card-body p-4">

<h3 class="text-center mb-3">Registrasi</h3>
<p class="text-center text-muted">Daftarkan diri anda untuk mengetahui website lebih lengkap</p>

<form action="proses_register.php" method="POST" id="formRegister">

<div class="mb-3">
<label>Nama</label>

<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="mb-3">
<label>Konfirmasi Password</label>
<input type="password" name="confirm_password" class="form-control" required>
</div>

<button class="btn btn-primary w-100">Daftar</button>

<p class="text-center mt-3">
Sudah punya akun?
<a href="index.php?page=login">Login disini</a>
</p>

</form>

</div>
</div>
</div>

<script src="assets/js/script.js"></script>

</body>
</html>