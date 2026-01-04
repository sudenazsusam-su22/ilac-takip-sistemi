<?php 
include 'includes/baglanti.php'; 
include 'includes/header.php'; 

// Veritabanından ilaçları çekiyoruz
$sorgu = $baglanti->prepare("SELECT * FROM ilaclar ORDER BY id DESC");
$sorgu->execute();
$ilaclar = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="main-wrapper">
    
    <aside class="left-panel">
        <div class="panel-card">
            <h3 class="panel-title"><i class="fas fa-plus-circle"></i> Stok İşlemleri</h3>
            <a href="ilac-ekle.php" class="quick-btn"><i class="fas fa-pills"></i> Yeni İlaç Ekle</a>
            <a href="index.php" class="quick-btn"><i class="fas fa-home"></i> Panele Dön</a>
        </div>
    </aside>

    <main class="center-content">
        <div class="panel-card">
            <h2 style="margin-bottom: 20px; color: var(--dark);"><i class="fas fa-clipboard-list" style="color: var(--primary);"></i> Mevcut İlaç Stokları</h2>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>İlaç Adı</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>S.K.T</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($ilaclar) > 0): ?>
                            <?php foreach ($ilaclar as $ilac): ?>
                                <tr>
                                    <td><b><?php echo htmlspecialchars($ilac['ilac_adi']); ?></b></td>
                                    <td><span style="background: #e3f2fd; padding: 4px 10px; border-radius: 15px; font-size: 0.8rem;"><?php echo htmlspecialchars($ilac['kategori']); ?></span></td>
                                    <td><?php echo $ilac['stok_adedi']; ?> Adet</td>
                                    <td><?php echo $ilac['son_kullanma_tarihi']; ?></td>
                                    <td>
                                        <a href="#" style="color: var(--secondary); margin-right: 10px;"><i class="fas fa-edit"></i></a>
                                        <a href="#" style="color: var(--danger);"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 40px; color: #999;">
                                    <i class="fas fa-box-open" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                                    Henüz kayıtlı ilaç bulunamadı.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <aside class="right-panel">
        <div class="panel-card" style="background: #fffbe6; border: 1px solid #ffe58f;">
            <h3 class="panel-title" style="color: #856404;"><i class="fas fa-exclamation-circle"></i> Kritik Uyarı</h3>
            <p style="font-size: 0.85rem; color: #856404;">Son kullanma tarihi yaklaşan <b>5 ürün</b> bulunmaktadır. Lütfen kontrolleri sağlayın.</p>
        </div>
    </aside>

</div>

<?php include 'includes/footer.php'; ?>