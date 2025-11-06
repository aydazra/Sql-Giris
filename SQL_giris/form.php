<?php
session_start();
include 'veritabani.php';
$mesaj = "";

if (isset($_POST['kayit'])) {
    $kadi = $_POST['kullanici_adi'];
    $email = $_POST['email'];
    $sifre = md5($_POST['sifre']);

    $stmt = $conn->prepare("INSERT INTO kullanicilar (kullanici_adi, email, sifre) VALUES (?, ?, ?)");
    try {
        $stmt->execute([$kadi, $email, $sifre]);
        $mesaj = "Kayıt başarılı.";
    } catch (PDOException $e) {
        $mesaj = "Kayıt başarısız: " . $e->getMessage();
    }
}

if (isset($_POST['giris'])) {
    $kadi = $_POST['kullanici_adi'];
    $sifre = md5($_POST['sifre']);

    $stmt = $conn->prepare("SELECT * FROM kullanicilar WHERE (kullanici_adi=? OR email=?) AND sifre=?");
    $stmt->execute([$kadi, $kadi, $sifre]);
    $kullanici = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($kullanici) {
        $_SESSION['kullanici_id'] = $kullanici['id'];
        $_SESSION['kullanici_adi'] = $kullanici['kullanici_adi'];
        header("Location: index.php");
        exit;
    } else {
        $mesaj = "Giriş başarısız.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Hoş Geldiniz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f6f8fa;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 60px;
        }

        h1 {
            color: #333;
        }

        .menu-buttons {
            margin-top: 20px;
        }

        .menu-buttons button {
            padding: 12px 24px;
            margin: 0 10px;
            font-size: 16px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .form-container {
            display: none;
            margin-top: 30px;
            background-color: white;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            width: 300px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }

        .mesaj {
            margin-top: 20px;
            font-weight: bold;
            color: red;
        }
    </style>
    <script>
        function showForm(formId) {
            document.getElementById("girisForm").style.display = "none";
            document.getElementById("kayitForm").style.display = "none";
            document.getElementById(formId).style.display = "block";
        }
    </script>
</head>
<body>

    <h1>Hoş Geldiniz</h1>

    <div class="menu-buttons">
        <button onclick="showForm('girisForm')">Giriş Yap</button>
        <button onclick="showForm('kayitForm')">Kayıt Ol</button>
    </div>

    <?php if (!empty($mesaj)): ?>
        <div class="mesaj"><?= htmlspecialchars($mesaj) ?></div>
    <?php endif; ?>

    <div id="girisForm" class="form-container">
        <h2>Giriş Yap</h2>
        <form method="POST" action="">
            <input type="text" name="kullanici_adi" placeholder="Kullanıcı Adı veya E-posta" required>
            <input type="password" name="sifre" placeholder="Şifre" required>
            <input type="submit" name="giris" value="Giriş Yap">
        </form>
    </div>

    <div id="kayitForm" class="form-container">
        <h2>Kayıt Ol</h2>
        <form method="POST" action="">
            <input type="text" name="kullanici_adi" placeholder="Kullanıcı Adı" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="sifre" placeholder="Şifre" required>
            <input type="submit" name="kayit" value="Kayıt Ol">
        </form>
    </div>

</body>
</html>
