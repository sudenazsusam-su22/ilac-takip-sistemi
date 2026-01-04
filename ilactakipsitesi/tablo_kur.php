<?php
include 'includes/baglanti.php';

try {
    $sql = "CREATE TABLE IF NOT EXISTS hatirlaticilar (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        ilac_adi VARCHAR(100) NOT NULL,
        doz VARCHAR(50) NOT NULL,
        kullanim_zamani TIME NOT NULL,
        durum VARCHAR(20) DEFAULT 'Bekliyor'
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci";

    $baglanti->exec($sql);
    echo "<div style='text-align:center; margin-top:50px; font-family:sans-serif;'>";
    echo "<h1 style='color:#27ae60;'>✅ Tablo Başarıyla Kuruldu!</h1>";
    echo "<p>Artık phpMyAdmin'e girmene gerek kalmadı.</p>";
    echo "<a href='index.php' style='padding:10px 20px; background:#3498db; color:white; text-decoration:none; border-radius:5px;'>Sistemi Kullanmaya Başla</a>";
    echo "</div>";

} catch(PDOException $e) {
    echo "<h1 style='color:red;'>❌ Hata: " . $e->getMessage() . "</h1>";
}
?>