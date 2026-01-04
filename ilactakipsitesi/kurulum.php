<?php
// Ayarlar
$servername = "localhost";
$username = "root";
$password = "";

// 1. MySQL Sunucusuna Bağlan
$conn = new mysqli($servername, $username, $password);

// Bağlantı kontrolü
if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}

// 2. Veritabanını Oluştur
$sql = "CREATE DATABASE IF NOT EXISTS ilactakip DEFAULT CHARACTER SET utf8 COLLATE utf8_turkish_ci";
if ($conn->query($sql) === TRUE) {
    echo "✅ Veritabanı 'ilactakip' başarıyla oluşturuldu (veya zaten vardı).<br>";
} else {
    echo "❌ Veritabanı oluşturulurken hata: " . $conn->error . "<br>";
}

// 3. Oluşturulan Veritabanını Seç
$conn->select_db("ilactakip");

// 4. 'kullanicilar' Tablosunu Oluştur
$sql_users = "CREATE TABLE IF NOT EXISTS kullanicilar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad_soyad VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    sifre VARCHAR(255) NOT NULL,
    kayit_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql_users) === TRUE) {
    echo "✅ Tablo 'kullanicilar' başarıyla oluşturuldu.<br>";
} else {
    echo "❌ Tablo 'kullanicilar' hatası: " . $conn->error . "<br>";
}

// 5. 'ilaclar' Tablosunu Oluştur
$sql_medicines = "CREATE TABLE IF NOT EXISTS ilaclar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ilac_adi VARCHAR(100) NOT NULL,
    barkod_no VARCHAR(50),
    kategori VARCHAR(50),
    son_kullanma_tarihi DATE NOT NULL,
    stok_adedi INT DEFAULT 0,
    aciklama TEXT,
    resim VARCHAR(255),
    eklenme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql_medicines) === TRUE) {
    echo "✅ Tablo 'ilaclar' başarıyla oluşturuldu.<br>";
} else {
    echo "❌ Tablo 'ilaclar' hatası: " . $conn->error . "<br>";
}
// 6. 'hatirlaticilar' Tablosunu Oluştur (Kişisel Doz ve Saat Takibi İçin)
$sql_reminders = "CREATE TABLE IF NOT EXISTS hatirlaticilar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    ilac_adi VARCHAR(100) NOT NULL,
    doz VARCHAR(50) NOT NULL,
    kullanim_zamani TIME NOT NULL,
    durum VARCHAR(20) DEFAULT 'Bekliyor',
    FOREIGN KEY (user_id) REFERENCES kullanicilar(id) ON DELETE CASCADE
)";

if ($conn->query($sql_reminders) === TRUE) {
    echo "✅ Tablo 'hatirlaticilar' başarıyla oluşturuldu.<br>";
} else {
    echo "❌ Tablo 'hatirlaticilar' hatası: " . $conn->error . "<br>";
}
$conn->close();
?>