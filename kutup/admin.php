<?php
session_start();
include("baglanti.php");

if(!isset($_SESSION["admin"])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel</title>
<style>
  body {
    font-family: Arial, Helvetica, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
  }

  header {
    background-color: #215a19;
    color: #fff;
    padding: 20px;
    text-align: center;
    font-size: 24px;
    box-shadow: 0 2px 5px #00000055;
  }

  .top-bar {
    padding: 15px;
    text-align: center;
    margin-bottom: 20px;
  }

  .top-bar a {
    text-decoration: none;
    color: #fff;
    background-color: #215a19;
    padding: 8px 15px;
    border-radius: 5px;
    margin: 0 5px;
    transition: 0.3s;
  }

  .top-bar a:hover {
    background-color: #1a4414;
  }

  .book-list {
    max-width: 600px;
    margin: 0 auto;
    background: #fff;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
  }

  .book-item {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid #ddd;
  }

  .book-item:last-child {
    border-bottom: none;
  }

  .book-item a {
    text-decoration: none;
    color: #d00;
    font-weight: bold;
    margin-left: 10px;
  }

  .book-item a:hover {
    color: #a00;
  }
</style>
</head>
<body>

<header>Admin Panel</header>

<div class="top-bar">
  <a href="index.php">Ana Sayfa</a>
  <a href="logout.php">Çıkış Yap</a>
  <a href="kitap_ekle.php">Kitap Ekle</a>
</div>

<div class="book-list">
<?php
$sql = "SELECT * FROM kitaplar";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    echo '<div class="book-item">';
    echo '<span>'.$row["kitap_adi"].' - '.$row["yazar"].'</span>';
    echo '<a href="kitap_sil.php?id='.$row["id"].'">Sil</a>';
    echo '</div>';
}
?>
</div>

</body>
</html>