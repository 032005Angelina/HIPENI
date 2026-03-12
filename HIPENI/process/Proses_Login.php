<?php

session_start();
include "config/koneksi.php";

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

$data = mysqli_fetch_assoc($query);

if($data){

if(password_verify($password,$data['password'])){

$_SESSION['user'] = $data['name'];
$_SESSION['email'] = $data['email'];

header("Location: index.php?page=home");

}else{

echo "<script>
alert('Password salah');
window.location='index.php?page=login';
</script>";

}

}else{

echo "<script>
alert('Email tidak ditemukan');
window.location='index.php?page=login';
</script>";

}

?>