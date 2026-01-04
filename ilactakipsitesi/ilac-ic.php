<?php
// 1. Veritabanı bağlantısını ve oturumu dahil et
include 'includes/baglanti.php';
session_start();

// 2. Güvenlik Kontrolü: Giriş yapmayan kullanıcıyı engelle
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 3. Veri Kontrolü: URL'den gelen bir ID var mı?
if (isset($_GET['id']) && !empty($_GET['id'])) {
    
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    try {
        // 4. Güncelleme İşlemi: Durumu 'icildi' olarak işaretle
        // Türkçe karakter hatasını önlemek için 'icildi' (küçük harf) kullanıyoruz.
        $sorgu = $baglanti->prepare("UPDATE hatirlaticilar SET durum = 'icildi' WHERE id = ? AND user_id = ?");
        $sonuc = $sorgu->execute([$id, $user_id]);

        header("Location: index.php?durum=basarili");
        exit();

    } catch (PDOException $e) {
        header("Location: index.php?durum=db_hatasi");
        exit();
    }

} else {
    header("Location: index.php");
    exit();
}
?>