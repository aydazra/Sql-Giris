<?php
$host = "localhost";
$kullanici = "root";
$sifre = "";
$veritabani = "webveritabani";

try {
    $conn = new PDO("mysql:host=$host;dbname=$veritabani", $kullanici, $sifre);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->exec("SET NAMES 'utf8'");
} catch (PDOException $e) {
    echo "Bağlantı Hatası: " . $e->getMessage();
    exit();
}
?>
