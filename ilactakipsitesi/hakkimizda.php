<?php 
include 'includes/baglanti.php'; 
include 'includes/header.php'; 
?>

<div class="main-wrapper" style="background-color: #f4f7fa; min-height: 100vh; padding: 40px 0; font-family: 'Inter', sans-serif;">
    <div class="container" style="max-width: 1100px; margin: 0 auto; padding: 0 20px;">
        
        <div style="background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white; padding: 50px; border-radius: 30px; text-align: center; box-shadow: 0 10px 30px rgba(30, 58, 138, 0.2); margin-bottom: 40px; position: relative; overflow: hidden;">
            <i class="fas fa-hospital-user" style="position: absolute; right: -20px; bottom: -20px; font-size: 150px; opacity: 0.1; transform: rotate(-10deg);"></i>
            
            <h1 style="margin: 0; font-size: 36px; font-weight: 800;">Biz Kimiz? 🏥</h1>
            <p style="margin: 15px 0 0; font-size: 16px; opacity: 0.9; max-width: 600px; margin-left: auto; margin-right: auto;">
                Sağlığınızı teknolojinin gücüyle takip ediyor, tedavi süreçlerinizi dijitalleştirerek hayatınızı kolaylaştırıyoruz.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 40px;">
            <div style="background: white; padding: 35px; border-radius: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 5px solid #10b981;">
                <h3 style="color: #10b981; margin-top: 0; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-eye"></i> Vizyonumuz
                </h3>
                <p style="color: #64748b; line-height: 1.7; font-size: 14px;">
                    Herkesin ilaçlarını güvenle ve vaktinde alabileceği, karmaşadan uzak, erişilebilir ve sürdürülebilir bir dijital sağlık asistanı sunmaktır. Teknolojiyi sağlıkla birleştirerek yaşam kalitesini artırmayı hedefliyoruz.
                </p>
            </div>

            <div style="background: white; padding: 35px; border-radius: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 5px solid #3b82f6;">
                <h3 style="color: #3b82f6; margin-top: 0; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-bullseye"></i> Misyonumuz
                </h3>
                <p style="color: #64748b; line-height: 1.7; font-size: 14px;">
                    Kullanıcılarımızın tedavi süreçlerini kolaylaştırarak, unutkanlığın önüne geçmek ve yanlış ilaç kullanımından kaynaklanan riskleri sıfıra indirmek için buradayız. Güvenli ve kullanıcı dostu bir altyapı ile sağlığınızın takipçisiyiz.
                </p>
            </div>
        </div>

        <div style="background: white; padding: 50px; border-radius: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); text-align: center; position: relative; overflow: hidden;">
            <div style="position: absolute; top: -50px; left: -50px; width: 150px; height: 150px; background: rgba(59, 130, 246, 0.05); border-radius: 50%;"></div>
            <div style="position: absolute; bottom: -50px; right: -50px; width: 150px; height: 150px; background: rgba(16, 185, 129, 0.05); border-radius: 50%;"></div>

            <h2 style="color: #1e3a8a; font-size: 28px; margin-bottom: 20px; font-weight: 800;">Neden Bizi Seçmelisiniz?</h2>
            
            <p style="font-size: 15px; color: #475569; line-height: 1.8; max-width: 800px; margin: 0 auto 40px;">
                Karmaşık reçeteler ve yoğun hayat temposu arasında sağlığınızı ihmal etmeyin. Biz, <strong style="color: #3b82f6;">modern yazılım mimarisi</strong> ve <strong style="color: #3b82f6;">kullanıcı odaklı tasarım</strong> prensipleriyle geliştirdiğimiz platformumuz sayesinde, tedavi sürecinizi <strong>güvenli, hatasız ve disiplinli</strong> bir şekilde yönetmenizi sağlıyoruz. Verileriniz bizimle güvende, sağlığınız ise kontrol altında.
            </p>

            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; text-align: left;">
                <div style="background: #f8fafc; padding: 20px; border-radius: 15px; border: 1px solid #e2e8f0;">
                    <div style="color: #2563eb; font-size: 24px; margin-bottom: 10px;"><i class="fas fa-shield-alt"></i></div>
                    <h4 style="margin: 0 0 5px; color: #1e3a8a;">%100 Güvenli</h4>
                    <p style="font-size: 12px; color: #64748b; margin: 0;">Kişisel sağlık verileriniz uçtan uca korunur.</p>
                </div>
                <div style="background: #f8fafc; padding: 20px; border-radius: 15px; border: 1px solid #e2e8f0;">
                    <div style="color: #16a34a; font-size: 24px; margin-bottom: 10px;"><i class="fas fa-clock"></i></div>
                    <h4 style="margin: 0 0 5px; color: #1e3a8a;">Zamanında Takip</h4>
                    <p style="font-size: 12px; color: #64748b; margin: 0;">Akıllı hatırlatıcılar ile doz atlamaya son.</p>
                </div>
                <div style="background: #f8fafc; padding: 20px; border-radius: 15px; border: 1px solid #e2e8f0;">
                    <div style="color: #d97706; font-size: 24px; margin-bottom: 10px;"><i class="fas fa-mobile-alt"></i></div>
                    <h4 style="margin: 0 0 5px; color: #1e3a8a;">Her Yerden Erişim</h4>
                    <p style="font-size: 12px; color: #64748b; margin: 0;">Bilgisayar, tablet veya telefondan kolay erişim.</p>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    @media (max-width: 900px) {
        .container > div:nth-child(2), .container > div:nth-child(3) > div {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<?php include 'includes/footer.php'; ?>