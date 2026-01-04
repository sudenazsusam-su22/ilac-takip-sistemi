<?php
include 'includes/baglanti.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Formdaki 'name' etiketlerinden verileri çekiyoruz
    $ad_soyad = $_POST['ad_soyad'];
    $eposta = $_POST['eposta'];
    $konu = $_POST['konu'];
    $mesaj = $_POST['mesaj'];

    // Veritabanına kaydet
    $sorgu = $baglanti->prepare("INSERT INTO mesajlar (ad_soyad, eposta, konu, mesaj) VALUES (?, ?, ?, ?)");
    $ekle = $sorgu->execute([$ad_soyad, $eposta, $konu, $mesaj]);

    if ($ekle) {
        echo "<script>alert('Mesajınız başarıyla iletildi!'); window.location.href='iletisim.php';</script>";
    } else {
        echo "<script>alert('Hata oluştu!'); window.location.href='iletisim.php';</script>";
    }
}
?>