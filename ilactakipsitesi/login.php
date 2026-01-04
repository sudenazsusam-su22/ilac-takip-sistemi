<?php 
include 'includes/baglanti.php'; 
include 'includes/header.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ad_soyad = $_POST['ad_soyad'];
    $sifre = $_POST['sifre'];

    // E-posta yerine kullanıcı adına (ad_soyad) göre arama yapıyoruz
    $sorgu = $baglanti->prepare("SELECT * FROM users WHERE ad_soyad = ?");
    $sorgu->execute([$ad_soyad]);
    $kullanici = $sorgu->fetch();

    if ($kullanici && password_verify($sifre, $kullanici['sifre'])) {
        $_SESSION['user_id'] = $kullanici['id'];
        $_SESSION['ad_soyad'] = $kullanici['ad_soyad'];
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<script>alert('❌ Kullanıcı adı veya şifre hatalı!');</script>";
    }
}
?>

<div style="display: flex; justify-content: center; align-items: center; min-height: 80vh; background: #f4f7fa;">
    <div style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 100%; max-width: 380px; text-align: center;">
        <h2 style="color: #1e3a8a; margin-bottom: 10px;">Giriş Yap</h2>
        <p style="color: #666; margin-bottom: 30px;">Kullanıcı adınız ve şifrenizle giriş yapın.</p>
        
        <form method="POST" style="display: flex; flex-direction: column; gap: 15px;">
            <input type="text" name="ad_soyad" placeholder="Kullanıcı Adınız" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px; outline: none;">
            <input type="password" name="sifre" placeholder="Şifreniz" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px; outline: none;">
            <button type="submit" style="background: #3b82f6; color: white; border: none; padding: 14px; border-radius: 10px; font-weight: bold; cursor: pointer; margin-top: 10px;">Giriş Yap 🚀</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>