<?php
include("baglanti.php");
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST["username"]);
    $pass = trim($_POST["password"]);

    // Kullanıcı adı kontrolü
    $check = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $check->bind_param("s", $user);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $message = "Bu kullanıcı adı zaten alınmış!";
    } else {
        // Yeni kullanıcı ekle
        $insert = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
        $insert->bind_param("ss", $user, $pass);
        if ($insert->execute()) {
            header("Location: login.php");
            exit();
        } else {
            $message = "Kayıt işlemi sırasında hata oluştu!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Kayıt</title>
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #e6f2e6, #f3e6f3);
    margin: 0;
    padding: 0;
  }

  form {
    max-width: 350px;
    margin: 60px auto;
    padding: 30px 25px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  form:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
  }

  form h2 {
    margin-bottom: 25px;
    color: #215a19;
    font-size: 24px;
    font-weight: bold;
  }

  form input {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 16px;
    transition: border 0.3s ease, box-shadow 0.3s ease;
  }

  form input:focus {
    border-color: #6a1b9a;
    box-shadow: 0 0 5px rgba(106,27,154,0.5);
    outline: none;
  }

  form button {
    padding: 12px 25px;
    background: linear-gradient(135deg, #215a19, #6a1b9a);
    color: #fff;
    border: none;
    border-radius: 50px;
    cursor: pointer;
    font-weight: bold;
    font-size: 16px;
    transition: all 0.3s ease;
  }

  form button:hover {
    background: linear-gradient(135deg, #1a4414, #4a0d7a);
    transform: scale(1.05);
  }

  form p {
    margin-top: 20px;
    font-size: 14px;
    color: #333;
  }

  form p a {
    color: #6a1b9a;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
  }

  form p a:hover {
    color: #215a19;
  }

  .error-msg {
    background: #ffe6e6;
    color: #d00;
    padding: 10px 15px;
    max-width: 350px;
    margin: 20px auto;
    border: 1px solid #d00;
    border-radius: 8px;
    font-weight: bold;
    text-align: center;
  }
</style>
</head>
<body>

<form method="post">
    <h2>Kayıt Ol</h2>
    <?php if($message) echo "<div class='error-msg'>$message</div>"; ?>
    <input type="text" name="username" placeholder="Kullanıcı Adı" required><br>
    <input type="password" name="password" placeholder="Şifre" required><br>
    <button type="submit">Kayıt Ol</button>
    <p>Zaten hesabınız var mı? <a href="login.php">Giriş Yap</a></p>
</form>

</body>
</html>