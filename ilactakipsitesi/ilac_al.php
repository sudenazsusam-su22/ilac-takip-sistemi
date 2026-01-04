<?php
include 'includes/baglanti.php';
session_start();

if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];
    $bugun = date("Y-m-d");

    // İlacın tarihini bugüne güncelle
    $sorgu = $baglanti->prepare("UPDATE ilaclar SET son_alim_tarihi = ? WHERE id = ? AND user_id = ?");
    $sorgu->execute([$bugun, $id, $user_id]);
}

header("Location: dashboard.php");
exit();
?>