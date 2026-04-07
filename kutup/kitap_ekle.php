<?php
session_start();
include("baglanti.php");

if(isset($_POST["ekle"])){

    $kitap_adi = $_POST["kitap_adi"];
    $yazar     = $_POST["yazar"];
    $tur       = $_POST["tur"];
    $metin     = $_POST["metin"]; // EKLENDİ

   
    $resimAdi  = $_FILES["resim"]["name"];
    $geciciYol = $_FILES["resim"]["tmp_name"];

   
    $yeniAd = time() . "_" . $resimAdi;

  
    move_uploaded_file($geciciYol, "img/" . $yeniAd);

    
    $sql = "INSERT INTO kitaplar (kitap_adi,yazar,tur,metin,resim)
            VALUES ('$kitap_adi','$yazar','$tur','$metin','$yeniAd')";
    $conn->query($sql);

    
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kitap Ekle</title>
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

  .form-container {
    max-width: 400px;
    margin: 40px auto;
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
  }

  .form-container h2 {
    text-align: center;
    color: #215a19;
    margin-bottom: 20px;
  }

  .form-container input[type="text"],
  .form-container input[type="file"],
  .form-container select,
  .form-container textarea { /* EKLENDİ */
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
  }

  .form-container textarea {
    height: 100px;
    resize: none;
  }

  .form-container button {
    width: 100%;
    padding: 12px;
    background-color: #215a19;
    color: #fff;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
    margin-bottom: 10px;
  }

  .form-container button:hover {
    background-color: #1a4414;
  }

  .geri-btn {
    background-color: #888;
  }

  .geri-btn:hover {
    background-color: #555;
  }
</style>
</head>
<body>

<header>Kitap Ekle</header>

<div class="form-container">
<form method="post" enctype="multipart/form-data">
    <h2>Yeni Kitap</h2>
    <input type="text" name="kitap_adi" placeholder="Kitap Adı" required>
    <input type="text" name="yazar" placeholder="Yazar" required>

    <select name="tur" required>
        <option value="">Tür Seçiniz</option>
        <option value="Hikaye">Hikaye</option>
        <option value="Masal">Masal</option>
        <option value="Roman">Roman</option>
    </select>

    <!-- METİN EKLENDİ -->
    <textarea name="metin" placeholder="Kitap açıklaması..." required></textarea>

    <label>📂 Resim Seç:</label>
    <input type="file" name="resim" required>
    <button type="submit" name="ekle">Ekle</button>
</form>

<form action="index.php" method="get">
    <button type="submit" class="geri-btn">Geri</button>
</form>
</div>

</body>
</html>