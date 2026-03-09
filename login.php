<?php
include 'db.php';
$password = password_hash('admin123', PASSWORD_BCRYPT); 
$query = "INSERT INTO users (username, password, email) VALUES ('dyah', '$112150', 'sitihalimatussadiah19@gmail.com')";
$conn->query($query);
?>
