<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$giris_yapildi = isset($_SESSION['user_id']);
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<nav style="background: linear-gradient(to right, #1e3a8a, #3b82f6); padding: 15px 0; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
    <div style="max-width: 1550px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center;">
        
        <a href="index.php" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
            <i class="fas fa-hand-holding-medical" style="color: white; font-size: 28px;"></i>
            <span style="color: white; font-size: 24px; font-weight: 800; letter-spacing: 1px;">İLAÇ TAKİP</span>
        </a>

        <div style="display: flex; align-items: center; gap: 30px;">
            <a href="index.php" style="color: white; text-decoration: none; font-weight: 500; font-size: 15px; transition: 0.3s;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">Ana Sayfa</a>
            <a href="hakkimizda.php" style="color: white; text-decoration: none; font-weight: 500; font-size: 15px;">Hakkımızda</a>
            <a href="iletisim.php" style="color: white; text-decoration: none; font-weight: 500; font-size: 15px;">İletişim</a>
            
            <?php if (!$giris_yapildi): ?>
                <a href="login.php" style="background: white; color: #1e3a8a; padding: 10px 25px; border-radius: 50px; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); transition: 0.3s;">
                    <i class="fas fa-user-circle"></i> Giriş Yap
                </a>
                <a href="kayit.php" style="color: white; border: 2px solid rgba(255,255,255,0.5); padding: 8px 20px; border-radius: 50px; text-decoration: none; font-weight: 600; font-size: 14px;">Kayıt Ol</a>
            <?php else: ?>
                <a href="dashboard.php" style="background: rgba(255,255,255,0.2); color: white; padding: 8px 20px; border-radius: 12px; text-decoration: none; font-weight: 600; font-size: 15px; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-columns"></i> Panelim
                </a>
                <a href="cikis.php" style="color: #ff9999; text-decoration: none; font-weight: 600; font-size: 15px; display: flex; align-items: center; gap: 5px;">
                    <i class="fas fa-sign-out-alt"></i> Çıkış
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>