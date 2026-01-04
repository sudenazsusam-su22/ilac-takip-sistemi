<?php 
include 'includes/baglanti.php'; 
include 'includes/header.php'; 

// Giriş yapmayan kullanıcıyı korumaya alalım
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $ilac = $_POST['ilac_adi'];
    $doz = $_POST['doz'];
    $saat = $_POST['saat'];

    $sorgu = $baglanti->prepare("INSERT INTO hatirlaticilar (user_id, ilac_adi, doz, kullanim_zamani) VALUES (?, ?, ?, ?)");
    if ($sorgu->execute([$user_id, $ilac, $doz, $saat])) {
        header("Location: index.php");
        exit();
    }
}
?>

<div class="main-wrapper" style="display: flex; justify-content: center; align-items: center; min-height: 80vh;">
    <div class="panel-card" style="width: 100%; max-width: 500px; border-top: 5px solid var(--primary);">
        <h2 style="margin-bottom: 25px; text-align: center;"><i class="fas fa-plus-circle"></i> Yeni Program Ekle</h2>
        <form method="POST" style="display: flex; flex-direction: column; gap: 20px;">
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">İlaç Adı</label>
                <input type="text" name="ilac_adi" placeholder="Örn: Parol" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Doz (Miktar)</label>
                <input type="text" name="doz" placeholder="Örn: 1 Tablet / 2 Ölçek" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Kullanım Saati</label>
                <input type="time" name="saat" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
            <button type="submit" class="btn btn-primary" style="padding: 15px; border: none; cursor: pointer; font-weight: bold;">PROGRAMA EKLE</button>
            <a href="index.php" style="text-align: center; color: #666; text-decoration: none; font-size: 0.9rem;">Vazgeç ve Dön</a>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>