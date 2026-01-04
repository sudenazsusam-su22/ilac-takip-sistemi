<?php 
include 'includes/baglanti.php'; 
include 'includes/header.php'; 
?>

<div class="main-wrapper" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); min-height: 100vh; padding: 60px 0; font-family: 'Inter', sans-serif;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        
        <div style="text-align: center; margin-bottom: 50px;">
            <span style="background: #e0e7ff; color: #4338ca; padding: 8px 20px; border-radius: 50px; font-size: 12px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase;">Bize Ulaşın</span>
            <h1 style="color: #1e3a8a; font-size: 36px; margin-top: 15px; font-weight: 900;">Size Nasıl Yardımcı Olabiliriz?</h1>
            <p style="color: #64748b; font-size: 16px; margin-top: 10px;">Sorularınız, önerileriniz veya teknik destek talepleriniz için formumuzu doldurabilirsiniz.</p>
        </div>

        <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 40px; align-items: start;">
            
            <div style="background: white; padding: 45px; border-radius: 35px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); border: 1px solid rgba(255,255,255,0.8);">
                <h3 style="color: #1e3a8a; font-size: 22px; margin-bottom: 30px; font-weight: 800; display: flex; align-items: center; gap: 12px;">
                    <div style="background: #3b82f6; width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white;">
                        <i class="fas fa-paper-plane"></i>
                    </div>
                    Mesaj Gönderin
                </h3>
                
                <form action="mesaj_kaydet.php" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div>
                            <label style="display: block; font-size: 12px; color: #64748b; font-weight: 700; margin-bottom: 8px; text-transform: uppercase;">Adınız Soyadınız</label>
                            <input type="text" name="ad_soyad" placeholder="Örn: Ahmet Yılmaz" required style="width: 100%; padding: 15px; border: 2px solid #f1f5f9; border-radius: 15px; outline: none; transition: 0.3s; background: #f8fafc;">
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; color: #64748b; font-weight: 700; margin-bottom: 8px; text-transform: uppercase;">E-Posta Adresiniz</label>
                            <input type="email" name="eposta" placeholder="ahmet@example.com" required style="width: 100%; padding: 15px; border: 2px solid #f1f5f9; border-radius: 15px; outline: none; transition: 0.3s; background: #f8fafc;">
                        </div>
                    </div>
                    
                    <div>
                        <label style="display: block; font-size: 12px; color: #64748b; font-weight: 700; margin-bottom: 8px; text-transform: uppercase;">Konu</label>
                        <input type="text" name="konu" placeholder="Mesajınızın konusu nedir?" required style="width: 100%; padding: 15px; border: 2px solid #f1f5f9; border-radius: 15px; outline: none; transition: 0.3s; background: #f8fafc;">
                    </div>

                    <div>
                        <label style="display: block; font-size: 12px; color: #64748b; font-weight: 700; margin-bottom: 8px; text-transform: uppercase;">Mesajınız</label>
                        <textarea name="mesaj" rows="5" placeholder="Lütfen mesajınızı buraya yazınız..." required style="width: 100%; padding: 15px; border: 2px solid #f1f5f9; border-radius: 15px; outline: none; transition: 0.3s; background: #f8fafc; resize: none;"></textarea>
                    </div>

                    <button type="submit" style="background: linear-gradient(to right, #3b82f6, #1d4ed8); color: white; border: none; padding: 18px; border-radius: 18px; font-weight: 800; cursor: pointer; transition: 0.3s; box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3); display: flex; align-items: center; justify-content: center; gap: 10px;">
                        GÖNDER <i class="fas fa-chevron-right"></i>
                    </button>
                </form>
            </div>

            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div style="background: white; padding: 30px; border-radius: 30px; box-shadow: 0 10px 25px rgba(0,0,0,0.03); border-left: 6px solid #3b82f6;">
                    <div style="display: flex; align-items: center; gap: 20px;">
                        <div style="background: #eff6ff; width: 50px; height: 50px; border-radius: 15px; display: flex; align-items: center; justify-content: center; color: #3b82f6; font-size: 20px;">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h4 style="margin: 0; color: #1e3a8a; font-size: 16px;">Merkez Ofis</h4>
                            <p style="margin: 5px 0 0; color: #64748b; font-size: 13px;">İstanbul, Türkiye</p>
                        </div>
                    </div>
                </div>

                <div style="background: white; padding: 30px; border-radius: 30px; box-shadow: 0 10px 25px rgba(0,0,0,0.03); border-left: 6px solid #10b981;">
                    <div style="display: flex; align-items: center; gap: 20px;">
                        <div style="background: #f0fdf4; width: 50px; height: 50px; border-radius: 15px; display: flex; align-items: center; justify-content: center; color: #10b981; font-size: 20px;">
                            <i class="fas fa-envelope-open-text"></i>
                        </div>
                        <div>
                            <h4 style="margin: 0; color: #1e3a8a; font-size: 16px;">E-Posta</h4>
                            <p style="margin: 5px 0 0; color: #64748b; font-size: 13px;">destek@ilactakip.com</p>
                        </div>
                    </div>
                </div>

                <div style="background: linear-gradient(135deg, #1e3a8a, #3b82f6); padding: 35px; border-radius: 35px; color: white; text-align: center; position: relative; overflow: hidden;">
                    <h4 style="margin: 0 0 20px 0; font-size: 18px; font-weight: 700;">Bizi Takip Edin</h4>
                    <div style="display: flex; justify-content: center; gap: 15px;">
                        <a href="#" style="width: 45px; height: 45px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; font-size: 20px; transition: 0.3s;"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="width: 45px; height: 45px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; font-size: 20px; transition: 0.3s;"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="width: 45px; height: 45px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; font-size: 20px; transition: 0.3s;"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    input:focus, textarea:focus { border-color: #3b82f6 !important; background: white !important; box-shadow: 0 0 0 5px rgba(59, 130, 246, 0.1); }
    button:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(59, 130, 246, 0.4); }
</style>

<?php include 'includes/footer.php'; ?>