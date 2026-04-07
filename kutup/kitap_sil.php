<?php
session_start();
include("baglanti.php");

$id = $_GET["id"];
$conn->query("DELETE FROM kitaplar WHERE id=$id");

header("Location: admin.php");
?>