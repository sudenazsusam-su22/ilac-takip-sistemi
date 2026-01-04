<?php
$host = 'localhost';
$dbname = 'ilac_takip_sistemi'; // Hata buradaydı, veritabanı adını tam olarak bu yapmalısın
$username = 'root';
$password = ''; // Parolayı boş bıraktığımız için burası boş kalsın

try {
    $baglanti = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $baglanti->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // session_start() burada kalsın ki her sayfada tekrar yazmayalım
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}
?>