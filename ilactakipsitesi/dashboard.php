<?php 
include 'includes/baglanti.php'; 
include 'includes/header.php'; 

// 1. Saat Dilimi Ayarı
date_default_timezone_set('Europe/Istanbul');

// Oturum kontrolü
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$ad_soyad = $_SESSION['ad_soyad'];
$bugun = date("Y-m-d");
$su_an_saat = date("H:i");
$saat_dilimi = date("H");

// --- Akıllı Selamlama ---
if ($saat_dilimi >= 5 && $saat_dilimi < 12) { $selamlama = "Günaydın"; $ikon = "☀️"; } 
elseif ($saat_dilimi >= 12 && $saat_dilimi < 18) { $selamlama = "Tünaydın"; $ikon = "🌤️"; } 
elseif ($saat_dilimi >= 18 && $saat_dilimi < 22) { $selamlama = "İyi Akşamlar"; $ikon = "🌆"; } 
else { $selamlama = "İyi Geceler"; $ikon = "🌙"; }

// İlaçları çek
$sorgu = $baglanti->prepare("SELECT * FROM ilaclar WHERE user_id = ? ORDER BY kullanim_saati ASC");
$sorgu->execute([$user_id]);
$ilaclar = $sorgu->fetchAll(PDO::FETCH_ASSOC);

// --- İSTATİSTİK VE ANALİZ HESAPLAMALARI ---
$toplam_ilac = count($ilaclar);
$icilen_ilac = 0;
$hap_sayisi = 0;
$igne_sayisi = 0;
$siradaki_ilac = null; 

foreach($ilaclar as $ilac) {
    // İçilenleri Say
    if($ilac['son_alim_tarihi'] == $bugun) { $icilen_ilac++; }
    
    // Türleri Say (Grafik İçin)
    $tur = isset($ilac['tur']) ? $ilac['tur'] : 'hap';
    if($tur == 'igne') {
        $igne_sayisi++;
    } else {
        $hap_sayisi++;
    }

    // Sıradaki ilacı bul
    if($ilac['son_alim_tarihi'] != $bugun && $ilac['kullanim_saati'] > $su_an_saat && $siradaki_ilac == null) {
        $siradaki_ilac = $ilac;
    }
}
$kalan_ilac = $toplam_ilac - $icilen_ilac;

// ALARM VE JS İÇİN VERİ HAZIRLIĞI
$json_ilaclar = json_encode($ilaclar);
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="main-wrapper" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); min-height: 100vh; padding: 40px 0; font-family: 'Inter', sans-serif;">
    <main class="dashboard-container" style="display: grid; grid-template-columns: 320px 1fr 340px; gap: 30px; width: 95%; max-width: 1450px; margin: 0 auto; align-items: start;">
        
        <aside style="display: flex; flex-direction: column; gap: 25px;">
            <div class="panel-card text-center" style="background: white; padding: 40px 30px; border-radius: 30px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); position: relative; overflow: hidden; border: 1px solid white;">
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 80px; background: linear-gradient(to right, #3b82f6, #1d4ed8);"></div>
                <div style="position: relative; z-index: 1;">
                    <div style="width: 100px; height: 100px; background: white; border-radius: 50%; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1); border: 4px solid white;">
                        <i class="fas fa-user-circle" style="font-size: 60px; color: #3b82f6;"></i>
                    </div>
                    <h3 style="margin: 0; color: #1e3a8a; font-size: 20px; font-weight: 800;"><?php echo $selamlama . ", <br>" . htmlspecialchars($ad_soyad); ?> <?php echo $ikon; ?></h3>
                    <div style="margin-top: 10px;">
                        <span style="background: #dcfce7; color: #166534; padding: 5px 15px; border-radius: 50px; font-size: 11px; font-weight: 700;">AKTİF KULLANICI</span>
                    </div>
                </div>
            </div>

            <div class="panel-card" style="background: white; padding: 25px; border-radius: 30px; box-shadow: 0 15px 30px rgba(0,0,0,0.05);">
                <h4 style="margin: 0 0 15px; color: #64748b; font-size: 14px; text-transform: uppercase; text-align: center; font-weight: 800;">💊 Tedavi Analizi</h4>
                
                <div style="position: relative; height: 200px; width: 100%;">
                    <canvas id="tedaviGrafigi"></canvas>
                </div>

                <div style="margin-top: 20px; display: flex; justify-content: space-between; text-align: center;">
                    <div>
                        <span style="display: block; font-size: 18px; font-weight: bold; color: #3b82f6;"><?php echo $hap_sayisi; ?></span>
                        <span style="font-size: 11px; color: #64748b;">Hap</span>
                    </div>
                    <div>
                         <span style="display: block; font-size: 18px; font-weight: bold; color: #ef4444;"><?php echo $igne_sayisi; ?></span>
                        <span style="font-size: 11px; color: #64748b;">İğne</span>
                    </div>
                    <div>
                        <span style="display: block; font-size: 18px; font-weight: bold; color: #10b981;"><?php echo $toplam_ilac; ?></span>
                        <span style="font-size: 11px; color: #64748b;">Toplam</span>
                    </div>
                </div>
            </div>
        </aside>

        <section style="display: flex; flex-direction: column; gap: 25px;">
            
            <div style="background: white; padding: 25px 30px; border-radius: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); display: flex; justify-content: space-between; align-items: center; border-left: 8px solid #3b82f6;">
                <div>
                    <h2 style="margin: 0; font-size: 22px; color: #1e3a8a; font-weight: 800;">İlaç Takip Listesi</h2>
                    <p style="margin: 3px 0 0; color: #64748b; font-size: 13px;">Bugün almanız gereken ilaçlar ve durumları.</p>
                </div>
                <div style="background: #eff6ff; color: #3b82f6; padding: 8px 15px; border-radius: 12px; font-size: 12px; font-weight: 700;">
                    <?php echo date("d F Y"); ?>
                </div>
            </div>

            <?php if ($siradaki_ilac): 
                $s_tur = isset($siradaki_ilac['tur']) ? $siradaki_ilac['tur'] : 'hap';
                $s_ikon = ($s_tur == 'igne') ? 'fa-syringe' : 'fa-capsules';
                $s_islem = ($s_tur == 'igne') ? 'Uygula' : 'Şimdi İç';
            ?>
            <div style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: white; padding: 35px; border-radius: 30px; box-shadow: 0 15px 35px rgba(79, 70, 229, 0.25); display: flex; align-items: center; justify-content: space-between; position: relative; overflow: hidden;">
                <div style="position: absolute; right: -20px; bottom: -20px; font-size: 120px; opacity: 0.1;"><i class="fas fa-clock"></i></div>
                
                <div style="position: relative; z-index: 1;">
                    <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.2); padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; margin-bottom: 10px;">
                        <span style="width: 8px; height: 8px; background: #a5b4fc; border-radius: 50%;"></span> SIRADAKİ DOZ
                    </div>
                    <h3 style="margin: 0; font-size: 32px; font-weight: 800; letter-spacing: -0.5px;">
                        <?php echo htmlspecialchars($siradaki_ilac['ilac_adi']); ?> 
                        <?php if($s_tur == 'igne') echo '<i class="fas fa-syringe" style="font-size:20px; opacity:0.7; margin-left:10px;"></i>'; ?>
                    </h3>
                    <p style="margin: 8px 0 0; font-size: 15px; opacity: 0.9; display: flex; align-items: center; gap: 10px;">
                        <span><i class="far fa-clock"></i> <?php echo substr($siradaki_ilac['kullanim_saati'], 0, 5); ?></span>
                        <span style="width: 4px; height: 4px; background: white; border-radius: 50%;"></span>
                        <span><?php echo htmlspecialchars($siradaki_ilac['ac_tok']); ?></span>
                         <?php if(!empty($siradaki_ilac['dozaj'])): ?>
                            <span style="width: 4px; height: 4px; background: white; border-radius: 50%;"></span>
                            <span><?php echo htmlspecialchars($siradaki_ilac['dozaj']); ?></span>
                        <?php endif; ?>
                    </p>
                </div>

                <div style="position: relative; z-index: 1;">
                    <a href="ilac_al.php?id=<?php echo $siradaki_ilac['id']; ?>" style="background: white; color: #4f46e5; padding: 15px 30px; border-radius: 15px; text-decoration: none; font-weight: 800; font-size: 14px; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 5px 20px rgba(0,0,0,0.15); transition: 0.3s;">
                        <?php echo $s_islem; ?> <i class="fas fa-check-circle"></i>
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <div style="display: flex; flex-direction: column; gap: 20px;">
                <?php if (empty($ilaclar)): ?>
                    <div style="background: white; border-radius: 30px; padding: 60px 20px; text-align: center; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
                        <i class="fas fa-box-open" style="font-size: 40px; color: #cbd5e1; margin-bottom: 15px;"></i>
                        <h4 style="color: #64748b; margin: 0;">Listeniz Boş</h4>
                    </div>
                <?php else: ?>
                    <?php foreach ($ilaclar as $ilac): ?>
                        <?php 
                            $alindi_mi = ($ilac['son_alim_tarihi'] == $bugun);
                            $ilac_saati = substr($ilac['kullanim_saati'], 0, 5);
                            $gecikti_mi = (!$alindi_mi && $su_an_saat > $ilac_saati);
                            
                            $tur = isset($ilac['tur']) ? $ilac['tur'] : 'hap';
                            $ikon = ($tur == 'igne') ? 'fas fa-syringe' : 'fas fa-capsules'; 
                            $ikon_bg = ($tur == 'igne') ? '#fee2e2' : (($alindi_mi) ? '#e2e8f0' : '#eff6ff'); 
                            $ikon_renk = ($tur == 'igne') ? '#ef4444' : (($alindi_mi) ? '#64748b' : '#3b82f6'); 
                            $buton_yazi = ($tur == 'igne') ? 'UYGULA' : 'İÇTİM';
                        ?>
                        <div class="ilac-card" style="background: white; padding: 25px; border-radius: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.02); display: flex; align-items: center; justify-content: space-between; border: 1px solid #f1f5f9; transition: 0.3s; <?php echo $alindi_mi ? 'opacity: 0.6; background: #f8fafc;' : ($gecikti_mi ? 'border-color: #fecaca; background: #fff1f2;' : ''); ?>">
                            
                            <div style="display: flex; align-items: center; gap: 20px;">
                                <div style="background: <?php echo $ikon_bg; ?>; width: 60px; height: 60px; border-radius: 18px; display: flex; align-items: center; justify-content: center; color: <?php echo $ikon_renk; ?>; font-size: 24px;">
                                    <i class="<?php echo $ikon; ?>"></i>
                                </div>
                                <div>
                                    <h4 style="margin: 0; font-size: 18px; color: #1e293b; <?php echo $alindi_mi ? 'text-decoration: line-through;' : ''; ?>">
                                        <?php echo htmlspecialchars($ilac['ilac_adi']); ?>
                                        <?php if($tur == 'igne'): ?>
                                            <span style="font-size:10px; background:#ef4444; color:white; padding:2px 6px; border-radius:4px; vertical-align:middle; margin-left:5px;">ENJEKSİYON</span>
                                        <?php endif; ?>
                                    </h4>
                                    <div style="display: flex; gap: 15px; margin-top: 6px; font-size: 13px; color: #64748b; font-weight: 500;">
                                        <span style="color: <?php echo $gecikti_mi ? '#ef4444' : 'inherit'; ?>"><i class="far fa-clock"></i> <?php echo $ilac_saati; ?></span>
                                        <span><i class="fas fa-utensils"></i> <?php echo htmlspecialchars($ilac['ac_tok']); ?></span>
                                        <?php if(!empty($ilac['dozaj'])): ?>
                                            <span><i class="fas fa-prescription-bottle-alt"></i> <?php echo htmlspecialchars($ilac['dozaj']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div style="display: flex; align-items: center; gap: 10px;">
                                <?php if($gecikti_mi): ?>
                                    <span style="color: #ef4444; font-size: 11px; font-weight: 800; background: #fee2e2; padding: 5px 10px; border-radius: 8px;">GECİKTİ</span>
                                <?php elseif(!$alindi_mi): ?>
                                    <span style="color: #f59e0b; font-size: 11px; font-weight: 800; background: #fffbeb; padding: 5px 10px; border-radius: 8px;">BEKLİYOR</span>
                                <?php endif; ?>

                                <?php if(!$alindi_mi): ?>
                                    <a href="ilac_al.php?id=<?php echo $ilac['id']; ?>" class="action-btn check-btn" title="<?php echo $buton_yazi; ?>">
                                        <?php if($tur == 'igne'): ?><i class="fas fa-syringe"></i><?php else: ?><i class="fas fa-check"></i><?php endif; ?>
                                    </a>
                                <?php else: ?>
                                    <span style="color: #10b981; font-weight: bold; font-size: 14px; margin-right: 10px;">
                                        <?php echo ($tur=='igne') ? 'YAPILDI' : 'ALINDI'; ?> <i class="fas fa-check"></i>
                                    </span>
                                <?php endif; ?>

                                <a href="ilac_sil.php?id=<?php echo $ilac['id']; ?>" onclick="return confirm('Silmek istiyor musunuz?')" class="action-btn delete-btn" title="Sil"><i class="fas fa-trash"></i></a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

        <aside style="display: flex; flex-direction: column; gap: 25px;">
            <div style="background: white; padding: 35px; border-radius: 35px; box-shadow: 0 15px 40px rgba(0,0,0,0.07); border: 1px solid rgba(255,255,255,0.8);">
                <h3 style="margin: 0 0 25px 0; color: #1e3a8a; font-size: 20px; font-weight: 800; display: flex; align-items: center; gap: 12px;">
                    <div style="background: #3b82f6; width: 35px; height: 35px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 14px;"><i class="fas fa-plus"></i></div>
                    Yeni İlaç Kaydı
                </h3>
                
                <form action="ilac_ekle.php" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
                    <div>
                        <label style="display: block; font-size: 12px; color: #64748b; margin-bottom: 8px; font-weight: 700; text-transform: uppercase;">İlaç İsmi</label>
                        <input type="text" name="ilac_adi" placeholder="Örn: Aspirin" required style="width: 100%; padding: 14px; border: 2px solid #f1f5f9; border-radius: 15px; font-size: 14px; outline: none; transition: 0.3s; background: #f8fafc;">
                    </div>
                    
                    <div>
                        <label style="display: block; font-size: 12px; color: #64748b; margin-bottom: 8px; font-weight: 700; text-transform: uppercase;">Dozaj / Miktar</label>
                        <input type="text" name="dozaj" placeholder="Örn: 1 Tablet, 500mg" style="width: 100%; padding: 14px; border: 2px solid #f1f5f9; border-radius: 15px; font-size: 14px; outline: none; transition: 0.3s; background: #f8fafc;">
                    </div>
                    <div style="display: flex; gap: 15px;">
                        <label style="flex: 1; cursor: pointer; background: #f8fafc; border: 2px solid #f1f5f9; padding: 10px; border-radius: 12px; text-align: center; font-size: 13px; font-weight: 600; color: #3b82f6;">
                            <input type="radio" name="tur" value="hap" checked style="accent-color: #3b82f6;"> 💊 Hap
                        </label>
                        <label style="flex: 1; cursor: pointer; background: #fff1f2; border: 2px solid #fecaca; padding: 10px; border-radius: 12px; text-align: center; font-size: 13px; font-weight: 600; color: #ef4444;">
                            <input type="radio" name="tur" value="igne" style="accent-color: #ef4444;"> 💉 İğne
                        </label>
                    </div>

                    <div>
                        <label style="display: block; font-size: 12px; color: #64748b; margin-bottom: 8px; font-weight: 700;">Kullanım Saati</label>
                        <input type="time" name="kullanim_saati" required style="width: 100%; padding: 14px; border: 2px solid #f1f5f9; border-radius: 15px; font-size: 14px; outline: none; background: #f8fafc;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 12px; color: #64748b; margin-bottom: 8px; font-weight: 700;">Beslenme Durumu</label>
                        <select name="ac_tok" style="width: 100%; padding: 14px; border: 2px solid #f1f5f9; border-radius: 15px; font-size: 14px; outline: none; background: #f8fafc; cursor: pointer;">
                            <option value="Aç Karnına">Aç Karnına</option>
                            <option value="Tok Karnına">Tok Karnına</option>
                        </select>
                    </div>
                    <button type="submit" name="kaydet" style="background: linear-gradient(to right, #3b82f6, #2563eb); color: white; border: none; padding: 18px; border-radius: 18px; font-weight: 800; cursor: pointer; margin-top: 10px; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 10px; box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);">
                        <i class="fas fa-save"></i> LİSTEYE KAYDET
                    </button>
                </form>
            </div>

            <div style="background: #fff7ed; padding: 25px; border-radius: 25px; border: 1px solid #ffedd5; position: relative;">
                <div style="position: absolute; right: 20px; top: 20px; font-size: 30px; color: #fdba74; opacity: 0.4;"><i class="fas fa-lightbulb"></i></div>
                <h4 style="margin: 0 0 10px 0; color: #9a3412; font-size: 15px; font-weight: 800;">Akıllı Not</h4>
                <p style="font-size: 12px; color: #7c2d12; margin: 0; line-height: 1.6; font-weight: 500;">İlaçlarınızı ekledikten sonra saatleri doğruluğundan emin olun. Düzenli kullanım sağlığınız için çok önemlidir.</p>
            </div>
        </aside>

    </main>

    <div style="width: 95%; max-width: 1450px; margin: 30px auto 0; display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        
        <?php
        $ipuclari = [
            "Günde en az 2 litre su içmek böbrek sağlığınızı korur ve cildinizi güzelleştirir.",
            "Düzenli yürüyüş yapmak kalp krizi riskini %50 oranında azaltabilir.",
            "Uyumadan 1 saat önce mavi ekranlardan (telefon/tablet) uzak durmak uyku kalitenizi artırır.",
            "Şeker tüketimini azaltmak, bağışıklık sisteminizin daha güçlü kalmasını sağlar.",
            "Sabahları aç karnına bir bardak ılık su içmek metabolizmanızı hızlandırır.",
            "Stres anında derin nefes egzersizleri yapmak kortizol seviyenizi düşürür."
        ];
        $rastgele_ipucu = $ipuclari[array_rand($ipuclari)];
        ?>
        <div class="panel-card" style="background: white; padding: 30px; border-radius: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-left: 10px solid #10b981; display: flex; align-items: center; gap: 20px;">
            <div style="background: #ecfdf5; min-width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #10b981; font-size: 35px;">
                <i class="fas fa-apple-alt"></i>
            </div>
            <div>
                <h4 style="margin: 0 0 5px; color: #065f46; font-size: 18px; font-weight: 800;">Günün Sağlık Önerisi</h4>
                <p style="margin: 0; color: #4b5563; font-size: 14px; line-height: 1.5;">
                    "<?php echo $rastgele_ipucu; ?>"
                </p>
            </div>
        </div>

        <div class="panel-card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); padding: 30px; border-radius: 25px; box-shadow: 0 10px 30px rgba(37, 99, 235, 0.3); color: white; display: flex; align-items: center; justify-content: space-between;">
            <div>
                <h4 style="margin: 0 0 5px; font-size: 20px; font-weight: 800;">Bizimle Olduğunuz İçin Teşekkürler! 🌟</h4>
                <p style="margin: 0; opacity: 0.9; font-size: 13px;">Sağlığınızı takip etmenize yardımcı olmak bizim için mutluluk.</p>
                <div style="margin-top: 15px; display: flex; gap: 5px; color: #fbbf24; font-size: 18px;">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
            </div>
            <div style="font-size: 50px; opacity: 0.2;">
                <i class="fas fa-heart"></i>
            </div>
        </div>

    </div>
</div>

<audio id="alarmSesi" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" preload="auto"></audio>

<script>
    // 1. PHP'den Gelen İlaçlar
    var ilaclar = <?php echo $json_ilaclar; ?>;
    var calinanAlarmlar = [];

    // --- ALARM SİSTEMİ ---
    setInterval(function() {
        var simdi = new Date();
        var saat = simdi.getHours().toString().padStart(2, '0');
        var dakika = simdi.getMinutes().toString().padStart(2, '0');
        var suAnkiSaat = saat + ":" + dakika;

        ilaclar.forEach(function(ilac) {
            var ilacSaati = ilac.kullanim_saati.substring(0, 5);
            if (ilacSaati === suAnkiSaat && !calinanAlarmlar.includes(ilac.ilac_adi + ilacSaati)) {
                var ses = document.getElementById("alarmSesi");
                ses.play().catch(function(error) { console.log("Otomatik oynatma engellendi."); });
                
                var eylem = (ilac.tur === 'igne') ? "UYGULAMA" : "ALMA";
                alert("⏰ VAKİT GELDİ!\n\n" + ilac.ilac_adi + " ilacını " + eylem + " zamanı.");
                
                calinanAlarmlar.push(ilac.ilac_adi + ilacSaati);
            }
        });
    }, 1000);

    // --- GRAFİK (CHART.JS) SİSTEMİ ---
    var ctx = document.getElementById('tedaviGrafigi').getContext('2d');
    var hapSayisi = <?php echo $hap_sayisi; ?>;
    var igneSayisi = <?php echo $igne_sayisi; ?>;

    // Eğer hiç ilaç yoksa grafiği boş gösterme
    if(hapSayisi == 0 && igneSayisi == 0) {
        hapSayisi = 1; 
    }

    var myChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Haplar', 'İğneler'],
            datasets: [{
                data: [hapSayisi, igneSayisi],
                backgroundColor: ['#3b82f6', '#ef4444'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            cutout: '70%',
        }
    });
</script>

<style>
    .ilac-card:hover { transform: translateY(-3px); box-shadow: 0 15px 35px rgba(0,0,0,0.06) !important; }
    input:focus, select:focus { border-color: #3b82f6 !important; background: white !important; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); }
    button:hover { transform: translateY(-2px); box-shadow: 0 12px 25px rgba(59, 130, 246, 0.4); }
    
    .action-btn { width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.2s; font-size: 14px; }
    .check-btn { background: #2ecc71; color: white; box-shadow: 0 4px 10px rgba(46, 204, 113, 0.3); }
    .check-btn:hover { background: #27ae60; transform: scale(1.1); }
    .delete-btn { background: #fee2e2; color: #ef4444; }
    .delete-btn:hover { background: #fecaca; transform: scale(1.1); }

    /* Mobil Uyumlu Footer */
    @media (max-width: 1200px) { 
        .dashboard-container { grid-template-columns: 1fr !important; } 
        .footer-panel { grid-template-columns: 1fr !important; }
    }
</style>

<?php include 'includes/footer.php'; ?>