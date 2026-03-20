<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CUSB Official Website</title>

    <!-- MAIN CSS -->
    <link rel="stylesheet" href="/cusb_website/style.css">

    <!-- LOAD ADMIN CSS ONLY FOR ADMIN PAGES -->
    <?php
    $currentPage = $_SERVER['PHP_SELF'];
    if(strpos($currentPage, 'admin') !== false){
        echo '<link rel="stylesheet" href="/cusb_website/admin/admin.css">';
    }
    ?>
</head>
<body>

<!-- =========================
TOP BAR
========================= -->
<div class="top-bar">
    <div class="container top-bar-flex">
        <div class="top-left">
            <span>📞 +91-623-222XXXX</span>
            <span>📧 info@cusb.ac.in</span>
        </div>
    </div>
</div>

<!-- =========================
NAVBAR
========================= -->
<nav class="navbar">
    <div class="container nav-flex">

        <!-- LOGO -->
        <div class="logo">
            <h3>Central University of South Bihar</h3>
            <small>Gaya, Bihar</small>
        </div>

        <!-- MENU -->
        <ul class="nav-links">
            <li><a href="/cusb_website/index.php">Home</a></li>
            <li><a href="/cusb_website/about.php">About</a></li>
            <li><a href="/cusb_website/departments.php">Departments</a></li>
            <li><a href="/cusb_website/contact.php">Contact</a></li>
            <li><a href="/cusb_website/admin/dashboard.php">Admin</a></li>
        </ul>

    </div>
</nav>