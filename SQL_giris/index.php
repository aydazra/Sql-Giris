<?php
session_start();
include 'veritabani.php';
// çıkış işlemi
if (isset($_GET['cikis'])) {
    session_destroy();
    header("Location: form.php");
    exit;
}

if (!isset($_SESSION['kullanici_id'])) {
    header("Location: form.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $uid = $_SESSION['kullanici_id'];

    //ekleme
    if (isset($_POST['ekle'])) {
        $baslik = $_POST['baslik'] ?? '';
        $icerik = $_POST['icerik'] ?? '';

        $stmt = $conn->prepare("INSERT INTO gonderiler (kullanici_id, baslik, icerik) VALUES (?, ?, ?)");
        $stmt->execute([$uid, $baslik, $icerik]);
        header("Location: index.php");
        exit;
    }

    //güncelleme
    if (isset($_POST['guncelle'])) {
        $id = intval($_POST['id']);
        $baslik = $_POST['baslik'] ?? '';
        $icerik = $_POST['icerik'] ?? '';

        $stmt = $conn->prepare("UPDATE gonderiler SET baslik=?, icerik=? WHERE id=? AND kullanici_id=?");
        $stmt->execute([$baslik, $icerik, $id, $uid]);
        header("Location: index.php");
        exit;
    }
}

//silme
if (isset($_GET['sil'])) {
    $id = intval($_GET['sil']);
    $uid = $_SESSION['kullanici_id'];

    $stmt = $conn->prepare("DELETE FROM gonderiler WHERE id=? AND kullanici_id=?");
    $stmt->execute([$id, $uid]);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Mini Blog</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #ece9e6, #ffffff);
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h1, h3 {
            text-align: center;
            color: #2c3e50;
        }
        a {
            color: #3498db;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #3498db;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
        }
        input[type="submit"]:hover {
            background-color: #2980b9;
        }
        .post {
            border-bottom: 1px solid #ddd;
            margin-top: 15px;
            padding-bottom: 10px;
        }
        .logout {
            text-align: right;
            margin-bottom: 20px;
        }
        .logout a {
            color: red;
        }
        .details, .edit {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container">

    <h1>Mini Blog</h1>

    <div class="logout">
        Hoş geldin, <strong><?= htmlspecialchars($_SESSION['kullanici_adi']) ?></strong> |
        <a href="?cikis=1">Çıkış Yap</a>
    </div>

    <!-- yeni gönderi-->
    <h3>Yeni Gönderi</h3>
    <form method="POST" action="">
        <input type="text" name="baslik" placeholder="Başlık" required>
        <textarea name="icerik" placeholder="İçerik" rows="5" required></textarea>
        <input type="submit" name="ekle" value="Ekle">
    </form>

    <!-- gönderiler -->
    <h3>Gönderilerim</h3>
    <?php
    $uid = $_SESSION['kullanici_id'];
    $stmt = $conn->prepare("SELECT * FROM gonderiler WHERE kullanici_id=? ORDER BY tarih DESC");
    $stmt->execute([$uid]);
    $gonderiler = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($gonderiler as $g):
    ?>
        <div class="post">
            <a href="?detay=<?= $g['id'] ?>">Detay</a> |
            <a href="?duzenle=<?= $g['id'] ?>">Düzenle</a> |
            <a href="?sil=<?= $g['id'] ?>" onclick="return confirm('Silmek istediğinize emin misiniz?')">Sil</a>
        </div>
    <?php endforeach; ?>

    <!-- detay -->
    <?php
    if (isset($_GET['detay'])) {
        $id = intval($_GET['detay']);
        $stmt = $conn->prepare("SELECT * FROM gonderiler WHERE id=?");
        $stmt->execute([$id]);
        $g = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($g) {
            echo "<div class='details'><h3>Detay</h3><b>" . htmlspecialchars($g['baslik']) . "</b><p>" . nl2br(htmlspecialchars($g['icerik'])) . "</p><p><i>Oluşturulma: {$g['tarih']}</i></p></div>";
        }
    }
    ?>

    <!-- düzenleme -->
    <?php
    if (isset($_GET['duzenle'])) {
        $id = intval($_GET['duzenle']);
        $stmt = $conn->prepare("SELECT * FROM gonderiler WHERE id=? AND kullanici_id=?");
        $stmt->execute([$id, $uid]);
        $g = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($g):
    ?>
        <div class="edit">
            <h3>Gönderi Düzenle</h3>
            <form method="POST" action="">
                <input type="hidden" name="id" value="<?= $g['id'] ?>">
                <input type="text" name="baslik" value="<?= htmlspecialchars($g['baslik']) ?>" required>
                <textarea name="icerik" rows="5" required><?= htmlspecialchars($g['icerik']) ?></textarea>
                <input type="submit" name="guncelle" value="Güncelle">
            </form>
        </div>
    <?php
        endif;
    }
    ?>

</div>
</body>
</html>
