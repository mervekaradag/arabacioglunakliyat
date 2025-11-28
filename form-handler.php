<?php
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Form verilerini al
    $isim = isset($_POST['isim']) ? trim($_POST['isim']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $telefon = isset($_POST['telefon']) ? trim($_POST['telefon']) : '';
    $nereden = isset($_POST['nereden']) ? trim($_POST['nereden']) : '';
    $nereye = isset($_POST['nereye']) ? trim($_POST['nereye']) : '';
    $hizmet = isset($_POST['hizmet']) ? trim($_POST['hizmet']) : '';
    $mesaj = isset($_POST['mesaj']) ? trim($_POST['mesaj']) : '';
    
    // Email validasyonu
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Geçersiz email adresi!");
    }
    
    // Zorunlu alanlar kontrolü
    if (empty($isim) || empty($email) || empty($telefon) || empty($nereden) || empty($nereye) || empty($hizmet)) {
        die("Lütfen tüm alanları doldurun!");
    }
    
    // Email gönderilecek adres (PUNYCODE formatında)
    $to = "info@xn--arabacolunakliyat-8lc45a.com, arabacioglunakliyat@gmail.com";
    
    // Email konusu
    $subject = "Yeni Teklif Talebi - Arabacioglu Nakliyat";
    
    // Email içeriği (HTML formatında)
    $message = '
    <!DOCTYPE html>
    <html lang="tr">
    <head>
        <meta charset="UTF-8">
        <style>
            body {
                font-family: Arial, sans-serif;
                line-height: 1.6;
                color: #333;
            }
            .container {
                max-width: 600px;
                margin: 0 auto;
                padding: 20px;
                background-color: #f9f9f9;
            }
            .header {
                background-color: #FF6B35;
                color: white;
                padding: 20px;
                text-align: center;
                border-radius: 5px 5px 0 0;
            }
            .content {
                background-color: white;
                padding: 20px;
                border-radius: 0 0 5px 5px;
            }
            .field {
                margin-bottom: 15px;
                padding: 10px;
                background-color: #f5f5f5;
                border-left: 3px solid #FF6B35;
            }
            .label {
                font-weight: bold;
                color: #FF6B35;
            }
            .value {
                margin-top: 5px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h2>Yeni Teklif Talebi</h2>
            </div>
            <div class="content">
                <div class="field">
                    <div class="label">Ad Soyad:</div>
                    <div class="value">' . htmlspecialchars($isim) . '</div>
                </div>
                
                <div class="field">
                    <div class="label">Email:</div>
                    <div class="value">' . htmlspecialchars($email) . '</div>
                </div>
                
                <div class="field">
                    <div class="label">Telefon:</div>
                    <div class="value">' . htmlspecialchars($telefon) . '</div>
                </div>
                
                <div class="field">
                    <div class="label">Nereden:</div>
                    <div class="value">' . htmlspecialchars($nereden) . '</div>
                </div>
                
                <div class="field">
                    <div class="label">Nereye:</div>
                    <div class="value">' . htmlspecialchars($nereye) . '</div>
                </div>
                
                <div class="field">
                    <div class="label">Hizmet Turu:</div>
                    <div class="value">' . htmlspecialchars($hizmet) . '</div>
                </div>
                
                <div class="field">
                    <div class="label">Mesaj:</div>
                    <div class="value">' . nl2br(htmlspecialchars($mesaj)) . '</div>
                </div>
            </div>
        </div>
    </body>
    </html>
    ';
    
    // Email başlıkları (PUNYCODE formatında)
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
    // $headers .= "From: Arabacioglu Nakliyat <noreply@xn--arabacolunakliyat-8lc45a.com>" . "\r\n";
    $headers .= "From: info@xn--arabacolunakliyat-8lc45a.com" . "\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $headers .= "X-Priority: 1" . "\r\n";
    
    // Email gönder
    if (mail($to, $subject, $message, $headers)) {
        header("Location: tesekkurler.html");
        exit();
    } else {
        echo '
        <!DOCTYPE html>
        <html lang="tr">
        <head>
            <meta charset="UTF-8">
            <title>Hata</title>
            <style>
                body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
                .error { color: #d9534f; font-size: 20px; margin-bottom: 20px; }
                .info { color: #666; margin-bottom: 30px; }
                a { color: #FF6B35; text-decoration: none; font-weight: bold; }
            </style>
        </head>
        <body>
            <h2 class="error">Email gönderilemedi!</h2>
            <p class="info">Lütfen doğrudan telefon ile iletişime geçin:</p>
            <p><a href="tel:+905357631536">+90 (535) 763 15 36</a></p>
            <p><a href="iletisim.html">Geri Dön</a></p>
        </body>
        </html>
        ';
    }
    
} else {
    header("Location: iletisim.html");
    exit();
}
?>