<?php
include("baglanti.php");

$id = $_GET["id"];

$sql = "SELECT * FROM kitaplar WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title><?php echo $row["kitap_adi"]; ?></title>

<style>
body {
  font-family: Arial;
  background: #f4f4f4;
  margin: 0;
}

.container {
  max-width: 800px;
  margin: 40px auto;
  background: white;
  padding: 20px;
  border-radius: 10px;
}

img {
  width: 100%;
  height: 400px;
  object-fit: cover;
}

h1 {
  color: #215a19;
}

p {
  line-height: 1.6;
}

a {
  display: inline-block;
  margin-top: 20px;
  color: white;
  background: #215a19;
  padding: 10px;
  text-decoration: none;
  border-radius: 5px;
}
</style>

</head>
<body>

<div class="container">
  <img src="img/<?php echo $row["resim"]; ?>">
  <h1><?php echo $row["kitap_adi"]; ?></h1>
  <h3><?php echo $row["yazar"]; ?></h3>

  <p><?php echo $row["metin"]; ?></p>

  <a href="index.php">← Geri Dön</a>
</div>

</body>
</html>