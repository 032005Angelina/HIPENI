<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HIPENI Research Portal</title>

<link rel="stylesheet" href="css/style.css">

<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>

<?php include 'layouts/header.php'; ?>

<main class="main-content">

<?php

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

switch($page){

case 'survey':
include 'pages/survey_list.php';
break;

case 'survey_form':
include 'pages/survey_form.php';
break;

case 'artikel':
include 'pages/artikel.php';
break;

case 'chatbot':
include 'pages/chatbot.php';
break;

case 'login':
include 'pages/login.php';
break;

case 'register':
include 'pages/Register.php';
break;

case 'faq':
include 'pages/faq.php';
break;

default:
include 'pages/home.php';

}

?>

</main>

<?php include "layouts/footer.php"; ?>

</body>
</html>