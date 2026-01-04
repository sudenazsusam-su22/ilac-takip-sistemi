<?php 
include 'includes/baglanti.php'; 
include 'includes/header.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ad_soyad = $_POST['ad_soyad'];
    $sifre = password_hash($_POST['sifre'], PASSWORD_DEFAULT);

    if(!empty($ad_soyad) && !empty($sifre)) {
        // E-postayı boş göndererek sadece isim ve şifreyi kaydediyoruz
        $ekle = $baglanti->prepare("INSERT INTO users (ad_soyad, sifre) VALUES (?, ?)");
        if ($ekle->execute([$ad_soyad, $sifre])) {
            echo "<script>alert('✅ Kayıt başarılı!'); window.location='login.php';</script>";
        }
    }
}
?>

<div style="display: flex; justify-content: center; align-items: center; min-height: 80vh; background: #f4f7fa;">
    <div style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 100%; max-width: 380px; text-align: center;">
        <h2 style="color: #1e3a8a; margin-bottom: 10px;">Yeni Kayıt</h2>
        <p style="color: #666; margin-bottom: 30px;">Bir kullanıcı adı belirleyerek başlayın.</p>
        <form method="POST" style="display: flex; flex-direction: column; gap: 15px;">
            <input type="text" name="ad_soyad" placeholder="Kullanıcı Adınız" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px;">
            <input type="password" name="sifre" placeholder="Şifreniz" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px;">
            <button type="submit" style="background: #2ecc71; color: white; border: none; padding: 14px; border-radius: 10px; font-weight: bold; cursor: pointer;">Kaydol</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>