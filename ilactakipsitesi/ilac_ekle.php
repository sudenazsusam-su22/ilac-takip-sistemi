<?php
// Oturumu başlat
session_start();

// Veritabanı bağlantısını çağır
include 'includes/baglanti.php';

// Eğer kullanıcı giriş yapmamışsa giriş sayfasına at
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Formdan verileri alalım
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Gelen verileri değişkenlere ata
    $user_id = $_SESSION['user_id'];
    $ilac_adi = $_POST['ilac_adi'];
    
    // YENİ: Dozaj verisini alıyoruz
    // Eğer boş gelirse veritabanına boş kaydedelim
    $dozaj = isset($_POST['dozaj']) ? $_POST['dozaj'] : ''; 

    $kullanim_saati = $_POST['kullanim_saati'];
    $ac_tok = $_POST['ac_tok'];
    
    // Formdan gelen tür bilgisini al (hap mı iğne mi?)
    $tur = isset($_POST['tur']) ? $_POST['tur'] : 'hap';

    // 2. Veritabanına kaydet
    // (SQL sorgusuna 'dozaj' alanını da ekledik)
    $kaydet = $baglanti->prepare("INSERT INTO ilaclar (user_id, ilac_adi, dozaj, kullanim_saati, ac_tok, tur, son_alim_tarihi) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    // Bugünün tarihini 'son_alim_tarihi'ne boş olarak (dün gibi) kaydedelim ki ekranda 'BEKLİYOR' çıksın
    $dun = date("Y-m-d", strtotime("-1 day"));

    // 3. Sorguyu çalıştır (Sıralama Önemli: user_id, ilac_adi, dozaj, saat, ac_tok, tur, tarih)
    $islem = $kaydet->execute([$user_id, $ilac_adi, $dozaj, $kullanim_saati, $ac_tok, $tur, $dun]);

    if ($islem) {
        // Başarılıysa panele geri dön
        header("Location: dashboard.php?durum=basarili");
        exit();
    } else {
        // Hata varsa ekrana yaz
        echo "Bir hata oluştu. Lütfen tekrar deneyin.";
    }

} else {
    // Eğer sayfaya direkt girmeye çalışırsa panele at
    header("Location: dashboard.php");
    exit();
}
?>