<?php

include "config/koneksi.php";

$name  = $_POST['name'];
$email = $_POST['email'];
$pass  = $_POST['password'];
$confirm = $_POST['confirm_password'];

if($pass != $confirm){
    echo "<script>
    alert('Password tidak sama');
    window.location='register.php';
    </script>";
    exit;
}

$password_hash = password_hash($pass, PASSWORD_DEFAULT);

$cek = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($cek) > 0){

    echo "<script>
    alert('Email sudah digunakan');
    window.location='register.php';
    </script>";

}else{

mysqli_query($conn,"INSERT INTO users(name,email,password)
VALUES('$name','$email','$password_hash')");

echo "<script>
alert('Registrasi berhasil');
window.location='login.php';
</script>";

}

?>