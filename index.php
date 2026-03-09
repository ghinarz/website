<?php
// Mulai sesi
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Koneksi ke database
include 'db.php';
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>DESIGN FASHION</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="banner">
            <video autoplay loop muted plays-inline>
                <source src="wardah_video_ads.mp4" type="video/mp4">
            </video>
            <div class="navbar">
                <img class="logo" src="WARDAH-removebg-preview.png">
                <ul>
                    <li><a href="index.php"><u>Home</u></a></li>
                    <li><a href="profile.php"><u>Profile</u></a></li>
                    <li><a href="gallery.php"><u>Gallery</u></a></li>
                    <li><a href="kontak.php"><u>Kontak</u></a></li>
                    <li><a href="logout.php"><u>Logout</u></a></li>
                </ul>
            </div>
            <div class="content">
                <h1>WARDAH</h1>
                <div>
                    <button type="button">Eksplore</button>
                </div>
            </div>
        </div>
    </body>
</html>
