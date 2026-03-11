<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HIPENI Research Portal</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

<nav class="navbar">
    <div class="nav-container">
        <div class="logo">HIPENI</div>
        
        <div class="menu-toggle" id="mobile-menu">
            <i class="ri-menu-line"></i>
        </div>
    </div>

    <ul class="menu">
        <li><a href="index.php?page=home">Home</a></li>
        <li><a href="index.php?page=survey">Survey</a></li>
        <li><a href="index.php?page=artikel">Artikel</a></li>
        <li><a href="index.php?page=faq">FAQ</a></li>
        <li><a href="#">Chatbot</a></li>
        <li class="nav-btns">
            <a href="#" class="btn-outline">Anggota</a>
            <a href="#" class="btn-primary">Login</a>
        </li>
    </ul>
</nav>

<main>
<?php
    // Routing Sederhana
    $page = isset($_GET['page']) ? $_GET['page'] : 'home';
    $file = "pages/" . $page . ".php";
    
    if(file_exists($file)){
        include $file;
    } else {
        include "pages/home.php";
    }
?>
</main>

<?php include "pages/footer.php"; ?>

<script>
    // Logic Navbar Mobile
    const menuToggle = document.getElementById('mobile-menu');
    const menu = document.querySelector('.menu');
    const icon = menuToggle.querySelector('i');

    menuToggle.addEventListener('click', () => {
        menu.classList.toggle('active');
        
        if(menu.classList.contains('active')){
            icon.classList.replace('ri-menu-line', 'ri-close-line');
        } else {
            icon.classList.replace('ri-close-line', 'ri-menu-line');
        }
    });

    // Menutup menu otomatis jika link diklik
    document.querySelectorAll('.menu a').forEach(link => {
        link.addEventListener('click', () => {
            menu.classList.remove('active');
            icon.classList.replace('ri-close-line', 'ri-menu-line');
        });
    });
</script>

<script src="js/slider.js"></script>
<script src="js/stats.js"></script>

</body>
</html>