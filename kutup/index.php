<?php include("baglanti.php"); ?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Konya Kütüphane</title>

<style>
body {
  font-family: Arial, Helvetica, sans-serif;
  background: linear-gradient(135deg, #eef2f3, #dfe9f3);
  margin: 0;
}

/* HEADER */
header {
  background: linear-gradient(90deg, #215a19, #2f7d26);
  color: #fff;
  text-align: center;
  padding: 25px;
  font-size: 26px;
  font-weight: bold;
  box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

/* CONTAINER */
.container {
  max-width: 1200px;
  margin: 30px auto;
  padding: 0 20px;
}

/* TOP BAR */
.top-bar {
  text-align: right;
  margin-bottom: 20px;
}

.top-bar a {
  text-decoration: none;
  color: #fff;
  background: linear-gradient(90deg, #215a19, #2f7d26);
  padding: 10px 18px;
  border-radius: 25px;
  font-size: 14px;
  transition: 0.3s;
}

.top-bar a:hover {
  transform: scale(1.05);
  background: linear-gradient(90deg, #1a4414, #276d20);
}

/* GRID */
.grid {
  display: grid;
  grid-template-columns: repeat(auto-fill,minmax(180px,1fr));
  gap: 25px;
}

/* CARD */
.book-card {
  background: #fff;
  border-radius: 15px;
  overflow: hidden;
  text-align: center;
  text-decoration: none;
  color: black;
  box-shadow: 0 5px 15px rgba(0,0,0,0.15);
  transition: all 0.3s ease;
}

/* HOVER */
.book-card:hover {
  transform: translateY(-8px) scale(1.02);
  box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}

/* RESİM */
.book-card img {
  width: 100%;
  height: 250px;
  object-fit: cover;
  transition: 0.3s;
}

.book-card:hover img {
  transform: scale(1.05);
}

/* BAŞLIK */
.book-card h3 {
  margin: 10px 0 5px;
  font-size: 18px;
  color: #215a19;
}

/* YAZAR */
.book-card p {
  margin-bottom: 12px;
  color: #666;
  font-size: 14px;
}

/* TÜR BAŞLIK */
.tur {
  font-size: 22px;
  color: #215a19;
  margin: 40px 0 15px;
  padding-left: 10px;
  border-left: 6px solid #215a19;
  font-weight: bold;
}
</style>

</head>
<body>

<header>📚 Konya Kütüphane</header>

<div class="container">

  <div class="top-bar">
    <a href="login.php">Admin Giriş</a>
  </div>

  <?php
  $turler = ["Hikaye", "Masal", "Roman"];

  foreach($turler as $tur){

    echo '<div class="tur">📚 '.$tur.'</div>';
    echo '<div class="grid">';

    $sql = "SELECT * FROM kitaplar WHERE tur='$tur'";
    $result = $conn->query($sql);

    while($row = $result->fetch_assoc()){
      echo '<a href="detay.php?id='.$row["id"].'" class="book-card">';
      echo '<img src="img/'.$row["resim"].'" alt="'.$row["kitap_adi"].'">';
      echo '<h3>'.$row["kitap_adi"].'</h3>';
      echo '<p>'.$row["yazar"].'</p>';
      echo '</a>';
    }

    echo '</div>';
  }
  ?>

</div>

</body>
</html>