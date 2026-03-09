<?php
// config.php - Konfigurasi Koneksi Database
$host = "localhost";
$user = "root";
$pass = "";
$db = "company_db";
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>

<!-- index.php - Halaman Beranda -->
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Profil Perusahaan</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <header>
        <h1>Selamat Datang di Perusahaan Kami</h1>
    </header>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="about.php">Tentang</a>
        <a href="services.php">Layanan</a>
        <a href="contact.php">Kontak</a>
    </nav>
    <section>
        <h2>Profil Perusahaan</h2>
        <p>Perusahaan kami bergerak di bidang teknologi dan inovasi.</p>
    </section>
</body>
</html>

<!-- about.php - Halaman Tentang Perusahaan -->
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tentang Kami</title>
</head>
<body>
    <h2>Tentang Perusahaan</h2>
    <p>Kami adalah perusahaan yang menyediakan layanan berkualitas tinggi.</p>
</body>
</html>

<!-- services.php - Halaman Layanan -->
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Layanan Kami</title>
</head>
<body>
    <h2>Daftar Layanan</h2>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM services");
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<p>" . $row['name'] . " - Rp" . $row['price'] . "</p>";
    }
    ?>
</body>
</html>

<!-- contact.php - Form Kontak -->
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Kontak Kami</title>
</head>
<body>
    <h2>Hubungi Kami</h2>
    <form method="POST" action="contact.php">
        Nama: <input type="text" name="name" required><br>
        Email: <input type="email" name="email" required><br>
        Pesan: <textarea name="message" required></textarea><br>
        <input type="submit" name="submit" value="Kirim">
    </form>
    <?php
    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $message = $_POST['message'];
        $query = "INSERT INTO contacts (name, email, message) VALUES ('$name', '$email', '$message')";
        mysqli_query($conn, $query);
        echo "Pesan berhasil dikirim!";
    }
    ?>
</body>
</html>

<!-- style.css - CSS untuk Tampilan -->
<style>
    body { font-family: Arial, sans-serif; }
    header { background: #007BFF; color: white; padding: 10px; text-align: center; }
    nav { text-align: center; padding: 10px; }
    nav a { margin: 10px; text-decoration: none; color: #007BFF; }
</style>
