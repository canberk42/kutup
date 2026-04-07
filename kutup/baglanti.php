<?php
$servername = "localhost";
$username   = "root"; // XAMPP için genelde root
$password   = "";     // XAMPP default boş
$dbname     = "kutuphane";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}
?>