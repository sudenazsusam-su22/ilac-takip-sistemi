<?php 
include 'includes/baglanti.php'; 
include 'includes/header.php'; 

date_default_timezone_set('Europe/Istanbul');
$giris_yapildi = isset($_SESSION['user_id']); 
?>

<div style="background: #1e3a8a; color: white; padding: 12px 0; overflow: hidden; white-space: nowrap; border-top: 1px solid rgba(255,255,255,0.1); box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
    <div class="marquee-content" style="display: inline-block; animation: marquee 30s linear infinite;">
        <span style="margin-right: 50px; font-weight: 500;"><i class="fas fa-exclamation-circle"></i> Hatırlatma: İlaçlarınızı her gün aynı saatte almayı unutmayın!</span>
        <span style="margin-right: 50px; font-weight: 500;"><i class="fas fa-apple-alt"></i> Öneri: Bağışıklığınızı güçlü tutmak için taze meyve tüketin.</span>
        <span style="margin-right: 50px; font-weight: 500;"><i class="fas fa-tint"></i> İpucu: İlaçlarınızı bol su ile içmek etkinliğini artırır.</span>
        <span style="margin-right: 50px; font-weight: 500;"><i class="fas fa-user-md"></i> Uyarı: Doktorunuza danışmadan ilaç kullanımını bırakmayın.</span>
        <span style="margin-right: 50px; font-weight: 500;"><i class="fas fa-check-circle"></i> Sağlık: Düzenli uyku vücut direncinizi artırır.</span>
    </div>
</div>

<div class="main-wrapper" style="background-color: #f4f7fa; min-height: 100vh; padding: 30px 0;">
    
    <main class="visitor-container" style="display: grid; grid-template-columns: 320px 1fr 320px; gap: 25px; width: 95%; max-width: 1400px; margin: 0 auto; align-items: stretch;">
        
        <aside class="left-sidebar" style="display: flex; flex-direction: column; gap: 25px; height: 100%;">
            <div class="panel-card" style="padding: 25px; background: white; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 5px solid #2ecc71;">
                <h3 style="font-size: 18px; color: #2c3e50; margin: 0 0 15px 0;"><i class="fas fa-bullhorn" style="color: #2ecc71;"></i> Duyuru Paneli</h3>
                <div style="background: #f9f9f9; padding: 15px; border-radius: 12px;">
                    <h4 style="margin: 0; font-size: 14px; color: #27ae60;">📰 Sağlık Haberleri</h4>
                    <a href="https://news.google.com/search?q=sağlık" target="_blank" style="text-decoration: none; color: #333; display: block; font-size: 13px; margin-top: 5px; font-weight: 600;">Dünya Sağlık Gündemi için tıkla.</a>
                </div>
            </div>

            <div class="panel-card" style="padding: 25px; background: #fffdf0; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 6px solid #f1c40f;">
                <h3 style="font-size: 18px; color: #d35400; margin: 0 0 15px 0;"><i class="fas fa-lightbulb"></i> Sağlık Tavsiyeleri</h3>
                <div style="display: flex; flex-direction: column; gap: 10px; font-size: 13px; color: #5d4037;">
                    <div style="background: rgba(255,255,255,0.7); padding: 10px; border-radius: 8px;">💧 <strong>Su:</strong> Günde 2L su, ilaç emilimini artırır.</div>
                    <div style="background: rgba(255,255,255,0.7); padding: 10px; border-radius: 8px;">🛌 <strong>Uyku:</strong> Düzenli uyku vücut direncini artırır.</div>
                </div>
            </div>

            <div class="panel-card" style="padding: 30px; background: linear-gradient(135deg, #2c3e50, #4b6cb7); border-radius: 20px; box-shadow: 0 10px 25px rgba(44, 62, 80, 0.3); color: white; text-align: center; position: relative; overflow: hidden; flex-grow: 1; display: flex; flex-direction: column; justify-content: center;">
                <div style="position: absolute; top: -30px; left: -30px; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                <div style="position: absolute; bottom: -30px; right: -30px; width: 120px; height: 120px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                <div style="margin-bottom: 20px;"><i class="fas fa-mobile-alt" style="font-size: 50px; color: white;"></i></div>
                <h3 style="margin: 0 0 10px; font-size: 20px; font-weight: 800;">Her An Yanınızdayız!</h3>
                <p style="font-size: 12px; margin: 0 0 25px; color: rgba(255,255,255,0.8);">İlaç takibini cebinizden yönetin.</p>
                <div style="display: flex; flex-direction: column; gap: 15px;">
                    <a href="https://www.apple.com/tr/app-store/" target="_blank" style="background: white; color: #2c3e50; padding: 12px; border-radius: 12px; text-decoration: none; font-weight: bold; font-size: 12px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                        <i class="fab fa-apple" style="font-size: 16px;"></i> App Store
                    </a>
                    <a href="https://play.google.com/store" target="_blank" style="border: 1px solid rgba(255,255,255,0.5); color: white; padding: 12px; border-radius: 12px; text-decoration: none; font-weight: bold; font-size: 12px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                        <i class="fab fa-google-play" style="font-size: 16px;"></i> Google Play
                    </a>
                </div>
            </div>
        </aside>

        <section class="main-content" style="display: flex; flex-direction: column; gap: 25px; height: 100%;">
            <div style="background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white; padding: 45px; border-radius: 25px; position: relative; overflow: hidden; box-shadow: 0 10px 30px rgba(30, 58, 138, 0.2);">
                <h2 style="font-size: 30px; margin: 0 0 10px 0; font-weight: 800;">Sağlığınız Kontrol Altında 💊</h2>
                <p style="font-size: 16px; opacity: 0.9;">İlaçlarınızı vaktinde alın, sağlığınızı güvende tutun.</p>
                <i class="fas fa-hand-holding-medical" style="position: absolute; right: -20px; bottom: -20px; font-size: 180px; opacity: 0.1; transform: rotate(-10deg);"></i>
            </div>

            <div style="background: white; padding: 35px; border-radius: 25px; box-shadow: 0 4px 25px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 30px;">
                <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=400&q=80" style="width: 200px; border-radius: 20px;">
                <div>
                    <h3 style="color: #1e3a8a; font-size: 24px; margin: 0 0 10px 0;">İlaçlarınızı Asla Unutmayın!</h3>
                    <p style="font-size: 14px; color: #4b5563; margin-bottom: 15px;">Reçetelerinizi kaydedin, bildirimlerinizi alın.</p>
                    <a href="kayit.php" style="display: inline-block; background: #3b82f6; color: white; padding: 12px 30px; text-decoration: none; border-radius: 12px; font-weight: bold;">Hemen Başlayın</a>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                <div class="stat-card" style="background: white; padding: 25px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center; border-bottom: 5px solid #3498db;">
                    <i class="fas fa-users" style="font-size: 24px; color: #3498db; margin-bottom: 10px;"></i>
                    <h4 style="margin: 0; font-size: 20px;">1.250+</h4>
                    <p style="font-size: 12px; color: #64748b;">Aktif Üye</p>
                </div>
                <div class="stat-card" style="background: white; padding: 25px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center; border-bottom: 5px solid #2ecc71;">
                    <i class="fas fa-capsules" style="font-size: 24px; color: #2ecc71; margin-bottom: 10px;"></i>
                    <h4 style="margin: 0; font-size: 20px;">5.000+</h4>
                    <p style="font-size: 12px; color: #64748b;">Takipte İlaç</p>
                </div>
                <div class="stat-card" style="background: white; padding: 25px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center; border-bottom: 5px solid #e74c3c;">
                    <i class="fas fa-history" style="font-size: 24px; color: #e74c3c; margin-bottom: 10px;"></i>
                    <h4 style="margin: 0; font-size: 20px;">%99</h4>
                    <p style="font-size: 12px; color: #64748b;">Doğruluk</p>
                </div>
            </div>

            <div style="background: white; padding: 40px; border-radius: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 8px solid #8b5cf6; display: flex; align-items: center; gap: 30px; flex-grow: 1;">
                <div style="min-width: 90px; height: 90px; background: #f5f3ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #7c3aed; font-size: 40px;">
                    <i class="fas fa-brain"></i>
                </div>
                <div>
                    <h4 style="margin: 0 0 15px; color: #4c1d95; font-size: 20px; font-weight: 800;">Günün Sağlık Bilgisi</h4>
                    <p style="margin: 0; font-size: 15px; color: #5b21b6; line-height: 1.6; font-style: italic;">
                        "Antibiyotikler sadece bakteriyel enfeksiyonlarda etkilidir. Grip veya nezle gibi virüs kaynaklı hastalıklarda antibiyotik kullanmak iyileşmeyi hızlandırmaz."
                    </p>
                    <div style="margin-top: 15px; font-size: 12px; color: #8b5cf6; font-weight: bold; text-align: right;">
                        #BilinçliİlaçKullanımı
                    </div>
                </div>
            </div>
        </section>

        <aside class="right-sidebar" style="display: flex; flex-direction: column; gap: 25px; height: 100%;">
            <div class="panel-card" style="padding: 25px; background: #fff; border-radius: 20px; box-shadow: 0 10px 25px rgba(220, 38, 38, 0.05); border: 1px solid #fee2e2;">
                <h3 style="font-size: 18px; color: #dc2626; margin: 0 0 15px 0;"><i class="fas fa-calendar-check"></i> Randevu Al</h3>
                <a href="https://mhrs.gov.tr/" target="_blank" style="display: block; text-align: center; background: #dc2626; color: white; padding: 14px; border-radius: 12px; text-decoration: none; font-weight: bold; font-size: 14px;">MHRS Giriş →</a>
            </div>

            <div class="panel-card" style="padding: 20px; background: white; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 6px solid #10b981;">
                <h4 style="margin: 0 0 15px 0; font-size: 16px; color: #065f46;"><i class="fas fa-map-marker-alt"></i> Yakındaki Eczaneler</h4>
                <div style="border-radius: 15px; overflow: hidden; height: 180px; margin-bottom: 12px; border: 1px solid #e2e8f0;">
                    <iframe width="100%" height="100%" frameborder="0" style="border:0" src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d12037.962537248102!2d28.83515867055005!3d41.02544607758784!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1seczane!5e0!3m2!1str!2str!4v1716383636417!5m2!1str!2str" allowfullscreen></iframe>
                </div>
                <div style="background: #ecfdf5; padding: 10px; border-radius: 10px; text-align: center;">
                    <a href="https://www.google.com/maps/search/eczane" target="_blank" style="font-size: 12px; color: #10b981; font-weight: 700; text-decoration: none;">Büyük Haritada Bak →</a>
                </div>
            </div>

            <div class="panel-card" style="padding: 25px; background: #fff5f5; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #feb2b2; display: flex; flex-direction: column; gap: 15px; flex-grow: 1;">
                <h3 style="font-size: 17px; color: #c53030; margin: 0; display: flex; align-items: center; gap: 8px;"><i class="fas fa-phone-alt"></i> Acil Yardım</h3>
                <div style="display: flex; flex-direction: column; gap: 10px; flex-grow: 1; justify-content: center;">
                    <div style="display: flex; justify-content: space-between; background: white; padding: 12px; border-radius: 10px; border: 1px solid #fed7d7;"><span style="font-size: 13px; font-weight: 600;">🚑 Ambulans</span><a href="tel:112" style="color: #c53030; font-weight: 800; text-decoration: none;">112</a></div>
                    <div style="display: flex; justify-content: space-between; background: white; padding: 12px; border-radius: 10px; border: 1px solid #fed7d7;"><span style="font-size: 13px; font-weight: 600;">👨‍⚕️ MHRS</span><a href="tel:182" style="color: #2b6cb0; font-weight: 800; text-decoration: none;">182</a></div>
                    <div style="display: flex; justify-content: space-between; background: white; padding: 12px; border-radius: 10px; border: 1px solid #fed7d7;"><span style="font-size: 13px; font-weight: 600;">🧪 Zehir Hattı</span><a href="tel:114" style="color: #2f855a; font-weight: 800; text-decoration: none;">114</a></div>
                </div>
                <div style="margin-top: 5px; background: #fffafa; border: 1px dashed #feb2b2; padding: 12px; border-radius: 10px;">
                    <p style="font-size: 11px; color: #742a2a; margin: 0; line-height: 1.4;">⚠ Acil durumlarda sakin kalınız.</p>
                </div>
            </div>
        </aside>
    </main>

    <div class="bottom-grid" style="display: grid; grid-template-columns: 320px 1fr 320px; gap: 25px; width: 95%; max-width: 1400px; margin: 25px auto 0; align-items: stretch;">
        <a href="https://www.medicalpark.com.tr/" target="_blank" class="panel-card vertical-ad-left" style="display: block; text-decoration: none; border-radius: 20px; overflow: hidden; position: relative; box-shadow: 0 4px 15px rgba(0,0,0,0.05); height: 100%;">
            <span style="position: absolute; top: 10px; left: 10px; background: rgba(0,0,0,0.6); color: white; padding: 2px 8px; border-radius: 4px; font-size: 9px; font-weight: bold; z-index: 2; letter-spacing: 1px;">REKLAM</span>
            <img src="https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=400&q=80" style="width: 100%; height: 100%; object-fit: cover; transition: 0.3s;">
            <div style="position: absolute; bottom: 0; left: 0; width: 100%; background: linear-gradient(to top, rgba(0,0,0,0.9), transparent); padding: 20px; color: white;">
                <h4 style="margin: 0 0 5px; font-size: 16px; font-weight: 800;">Online Doktor Görüşmesi</h4>
                <p style="font-size: 11px; margin: 0; opacity: 0.9;">Evinizden çıkmadan uzman doktorlarla görüntülü görüşün. 7/24 Sağlık.</p>
            </div>
        </a>

        <section style="background: white; padding: 35px; border-radius: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); border: 1px solid #f1f5f9; position: relative; overflow: hidden; height: 100%; display: flex; flex-direction: column;">
            <div style="text-align: center; margin-bottom: 25px;">
                <span style="background: #e0e7ff; color: #4338ca; padding: 6px 15px; border-radius: 50px; font-size: 11px; font-weight: 700;">KURUMSAL</span>
                <h2 style="color: #1e3a8a; font-size: 24px; margin-top: 10px; font-weight: 800;">Sağlığınız İçin Dijital Çözüm Ortağınız</h2>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; align-items: center;">
                <div style="background: #f8fafc; padding: 25px; border-radius: 20px; border-left: 5px solid #3b82f6;">
                    <p style="font-size: 14px; color: #475569; line-height: 1.8; margin: 0;">Sağlık yönetiminde dijital bir devrim sunuyoruz. Karmaşık ilaç takvimlerini sadeleştiren akıllı algoritmamız ve kişisel verilerinizi koruyan güvenli altyapımızla, tedavi sürecinizi profesyonel bir disiplinle yönetmenizi sağlıyoruz.</p>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div style="background: #f0fdf4; padding: 15px; border-radius: 15px; text-align: center; font-size: 11px; font-weight: 600; color: #166534;"><i class="fas fa-shield-alt" style="font-size: 18px; margin-bottom: 5px;"></i><br>%100 Güvenli</div>
                    <div style="background: #eff6ff; padding: 15px; border-radius: 15px; text-align: center; font-size: 11px; font-weight: 600; color: #1e40af;"><i class="fas fa-bolt" style="font-size: 18px; margin-bottom: 5px;"></i><br>Hızlı Erişim</div>
                    <div style="background: #fff7ed; padding: 15px; border-radius: 15px; text-align: center; font-size: 11px; font-weight: 600; color: #9a3412;"><i class="fas fa-check-circle" style="font-size: 18px; margin-bottom: 5px;"></i><br>Kolay Takip</div>
                    <div style="background: #f5f3ff; padding: 15px; border-radius: 15px; text-align: center; font-size: 11px; font-weight: 600; color: #5b21b6;"><i class="fas fa-mobile-alt" style="font-size: 18px; margin-bottom: 5px;"></i><br>Mobil Uyumlu</div>
                </div>
            </div>
        </section>

        <a href="https://www.acibadem.com.tr/" target="_blank" class="panel-card vertical-ad-right" style="display: block; text-decoration: none; border-radius: 20px; overflow: hidden; position: relative; box-shadow: 0 4px 15px rgba(0,0,0,0.05); height: 100%;">
            <span style="position: absolute; top: 10px; right: 10px; background: rgba(0,0,0,0.6); color: white; padding: 2px 8px; border-radius: 4px; font-size: 9px; font-weight: bold; z-index: 2; letter-spacing: 1px;">REKLAM</span>
            <img src="https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?auto=format&fit=crop&w=400&q=80" style="width: 100%; height: 100%; object-fit: cover; transition: 0.3s;">
            <div style="position: absolute; bottom: 0; left: 0; width: 100%; background: linear-gradient(to top, rgba(0,0,0,0.9), transparent); padding: 20px; color: white; text-align: right;">
                <h4 style="margin: 0 0 5px; font-size: 16px; font-weight: 800;">Evde Sağlık Hizmetleri</h4>
                <p style="font-size: 11px; margin: 0; opacity: 0.9;">Konforunuzdan ödün vermeden, profesyonel sağlık hizmeti kapınıza gelsin.</p>
            </div>
        </a>
    </div>
</div>

<style>
body, html { margin: 0; padding: 0; font-family: 'Inter', sans-serif; overflow-x: hidden; }
* { box-sizing: border-box; }
@keyframes marquee { 0% { transform: translateX(100%); } 100% { transform: translateX(-100%); } }
.marquee-content:hover { animation-play-state: paused; }
.panel-card, .stat-card, .vertical-ad-left, .vertical-ad-right { transition: all 0.3s ease; }
.panel-card:hover, .stat-card:hover, .vertical-ad-left:hover, .vertical-ad-right:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
.vertical-ad-left:hover img, .vertical-ad-right:hover img { transform: scale(1.05); }
@media (max-width: 1200px) { 
    .visitor-container, .bottom-grid { grid-template-columns: 1fr !important; } 
    .bottom-grid > a { height: 250px !important; }
}
</style>

<?php include 'includes/footer.php'; ?>