<?php
include 'includes/baglanti.php';
session_start();

// Eğer URL'de bir ilaç ID'si varsa ve kullanıcı giriş yapmışsa
if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];
    
    // Güvenlik Önlemi: Sadece giriş yapan kullanıcı KENDİ ilacını silebilir.
    // Başkasının ilacını silmemesi için sorguya 'AND user_id = ?' ekliyoruz.
    $sorgu = $baglanti->prepare("DELETE FROM ilaclar WHERE id = ? AND user_id = ?");
    $sil = $sorgu->execute([$id, $user_id]);
}

// Silme işlemi bitince (başarılı olsun veya olmasın) Dashboard'a geri dön
header("Location: dashboard.php");
exit();
?>