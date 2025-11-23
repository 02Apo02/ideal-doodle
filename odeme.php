<?php
// Veritabanı bağlantısı
$db_host = 'localhost';
$db_name = 'avis_admin';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Aktif banka bilgilerini getir
    $stmt = $pdo->query("SELECT * FROM bank_info WHERE is_active = 1 LIMIT 1");
    $bankInfo = $stmt->fetch();
    
    // Aktif WhatsApp numarasını getir
    $stmt = $pdo->query("SELECT * FROM whatsapp_settings WHERE is_active = 1 LIMIT 1");
    $whatsappInfo = $stmt->fetch();
    
} catch(PDOException $e) {
    // Hata durumunda varsayılan değerler
    $bankInfo = [
        'bank_name' => 'Garanti BBVA',
        'account_holder' => 'AVIS Filo A.Ş.',
        'iban' => 'TR12 0006 2000 0000 0000 0000 00',
        'branch_code' => '0006',
        'account_number' => '000000000000'
    ];
    $whatsappInfo = ['phone_number' => '+905555555555'];
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AVIS Filo - Ödeme Sayfası</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* =================================================================
           Ana CSS Stilleri - index.php ile aynı
        ================================================================= */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { overflow-x: hidden; }
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; color: #333; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        
        /* Header Stilleri */
        .header { background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%); border-radius: 20px; padding: 30px; text-align: center; margin-bottom: 30px; box-shadow: 0 20px 40px rgba(220, 38, 38, 0.2); color: white; }
        .header-logo { max-width: 200px; max-height: 80px; width: auto; height: auto; object-fit: contain; filter: brightness(0) invert(1); margin-bottom: 15px; }
        .header p { color: rgba(255, 255, 255, 0.9); font-size: 18px; margin: 0; font-weight: 500; }
        
        /* Ana İçerik */
        .main-content { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); border-radius: 20px; padding: 40px; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1); min-height: 600px; }
        .step-title { font-size: 28px; font-weight: 800; color: #1e293b; margin-bottom: 10px; display: flex; align-items: center; gap: 15px; }
        .step-description { color: #64748b; font-size: 16px; margin-bottom: 30px; }
        
        /* Form Stilleri */
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #374151; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 15px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 16px; transition: border-color 0.3s ease; font-family: inherit; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #dc2626; box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1); }
        
        /* Buton Stilleri */
        .button-group { display: flex; gap: 15px; justify-content: space-between; margin-top: 40px; }
        .btn { padding: 15px 30px; border: none; border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 10px; font-family: inherit; }
        .btn-primary { background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%); color: white; }
        .btn-primary:hover { background: linear-gradient(135deg, #b91c1c 0%, #dc2626 100%); transform: translateY(-2px); }
        .btn-secondary { background: #6b7280; color: white; }
        .btn-secondary:hover { background: #4b5563; transform: translateY(-2px); }
        
        /* Ödeme Bilgileri Kartı */
        .payment-info-card { background: linear-gradient(145deg, #ffffff 0%, #fafafa 100%); border: 2px solid #e2e8f0; border-radius: 24px; padding: 30px; margin-bottom: 30px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08); }
        .payment-info-header { text-align: center; margin-bottom: 25px; }
        .payment-info-header .icon { font-size: 48px; color: #dc2626; margin-bottom: 15px; }
        .payment-info-header h3 { font-size: 24px; color: #1e293b; font-weight: 700; margin-bottom: 10px; }
        .payment-info-header p { color: #64748b; font-size: 16px; }
        
        /* Havale Bilgileri */
        .bank-info { background: #f8fafc; border: 2px solid #e2e8f0; border-radius: 20px; padding: 25px; margin-bottom: 25px; }
        .bank-info h4 { color: #1e293b; margin-bottom: 20px; font-size: 18px; font-weight: 700; display: flex; align-items: center; gap: 10px; }
        .bank-details { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .bank-detail-item { background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; }
        .bank-detail-label { font-size: 12px; color: #64748b; font-weight: 600; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        .bank-detail-value { font-size: 16px; font-weight: 700; color: #1e293b; word-break: break-all; }
        .copy-btn { background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 12px; font-size: 12px; color: #64748b; cursor: pointer; transition: all 0.3s ease; margin-left: 10px; }
        .copy-btn:hover { background: #e2e8f0; color: #475569; }
        
        /* Rezervasyon Özeti */
        .reservation-summary { background: #fef2f2; border: 2px solid #fecaca; border-radius: 20px; padding: 25px; margin-bottom: 30px; }
        .reservation-summary h4 { color: #991b1b; margin-bottom: 20px; font-size: 18px; font-weight: 700; display: flex; align-items: center; gap: 10px; }
        .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        .summary-item { background: white; border: 1px solid #fecaca; border-radius: 12px; padding: 15px; }
        .summary-label { font-size: 12px; color: #991b1b; font-weight: 600; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.5px; }
        .summary-value { font-size: 14px; font-weight: 600; color: #1e293b; }
        
        /* Bildirim Stilleri */
        .notification { position: fixed; top: 20px; right: 20px; padding: 15px 20px; border-radius: 12px; color: white; font-weight: 600; z-index: 1000; transform: translateX(400px); transition: transform 0.3s ease; }
        .notification.show { transform: translateX(0); }
        .notification.success { background: #16a34a; }
        .notification.error { background: #dc2626; }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container { padding: 15px; }
            .main-content { padding: 25px; }
            .bank-details { grid-template-columns: 1fr; }
            .summary-grid { grid-template-columns: 1fr; }
            .button-group { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="container">
         <!-- Header -->
         <div class="header">
             <h1 style="color: white; font-size: 32px; font-weight: 800; margin-bottom: 15px;">AVIS Filo</h1>
             <p>Güvenli Ödeme Sistemi</p>
         </div>
         
        <!-- Ana İçerik -->
        <div class="main-content">
            <div class="step-title">
                <i class="fas fa-credit-card"></i>
                Havale ile Ödeme
            </div>
            <div class="step-description">
                Rezervasyonunuzu tamamlamak için aşağıdaki banka hesap bilgilerine havale yapabilirsiniz.
            </div>
            
            <!-- Rezervasyon Özeti -->
            <div class="reservation-summary">
                <h4><i class="fas fa-info-circle"></i> Rezervasyon Özeti</h4>
                <div class="summary-grid" id="reservationSummary">
                    <!-- JavaScript ile doldurulacak -->
                </div>
            </div>
            
            <!-- Ödeme Bilgileri -->
            <div class="payment-info-card">
                <div class="payment-info-header">
                    <div class="icon">
                        <i class="fas fa-university"></i>
                    </div>
                    <h3>Banka Hesap Bilgileri</h3>
                    <p>Aşağıdaki hesap bilgilerine havale yaparak ödemenizi tamamlayabilirsiniz</p>
                </div>
                
                <div class="bank-info">
                    <h4><i class="fas fa-bank"></i> <?php echo htmlspecialchars($bankInfo['bank_name']); ?></h4>
                    <div class="bank-details">
                        <div class="bank-detail-item">
                            <div class="bank-detail-label">Banka Adı</div>
                            <div class="bank-detail-value"><?php echo htmlspecialchars($bankInfo['bank_name']); ?></div>
                        </div>
                        <div class="bank-detail-item">
                            <div class="bank-detail-label">Hesap Sahibi</div>
                            <div class="bank-detail-value"><?php echo htmlspecialchars($bankInfo['account_holder']); ?></div>
                        </div>
                        <div class="bank-detail-item">
                            <div class="bank-detail-label">IBAN</div>
                            <div class="bank-detail-value">
                                <?php echo htmlspecialchars($bankInfo['iban']); ?>
                                <button class="copy-btn" onclick="copyToClipboard('<?php echo htmlspecialchars($bankInfo['iban']); ?>')">
                                    <i class="fas fa-copy"></i> Kopyala
                                </button>
                            </div>
                        </div>
                        <div class="bank-detail-item">
                            <div class="bank-detail-label">Şube Kodu</div>
                            <div class="bank-detail-value"><?php echo htmlspecialchars($bankInfo['branch_code']); ?></div>
                        </div>
                        <div class="bank-detail-item">
                            <div class="bank-detail-label">Hesap No</div>
                            <div class="bank-detail-value"><?php echo htmlspecialchars($bankInfo['account_number']); ?></div>
                        </div>
                    </div>
                </div>
                
                
                
                <!-- Ödeme Formu -->
                <div class="form-group">
                    <label for="paymentProof">Ödeme Makbuzu / Dekont</label>
                    <input type="file" id="paymentProof" accept="image/*,.pdf" required>
                    <small style="color: #64748b; font-size: 14px;">Havale yaptıktan sonra makbuz veya dekontunuzu yükleyin</small>
                </div>
                
                <div class="form-group">
                    <label for="paymentNote">Ödeme Notu (Opsiyonel)</label>
                    <textarea id="paymentNote" rows="3" placeholder="Havale yaparken kullandığınız açıklama veya not varsa yazabilirsiniz..."></textarea>
                </div>
                
                <div class="form-group">
                    <label for="paymentDate">Ödeme Tarihi</label>
                    <input type="date" id="paymentDate" required>
                </div>
            </div>
            
            <!-- Butonlar -->
            <div class="button-group">
                <button class="btn btn-secondary" onclick="goBack()">
                    <i class="fas fa-arrow-left"></i>
                    Geri Dön
                </button>
                <button class="btn btn-primary" onclick="submitPayment()">
                    <i class="fas fa-check"></i>
                    Ödemeyi Tamamla
                </button>
            </div>
        </div>
    </div>
    
    <!-- Bildirim -->
    <div id="notification" class="notification"></div>
    
    <script>
        // WhatsApp numarasını JavaScript'e aktar
        const whatsappNumber = '<?php echo htmlspecialchars($whatsappInfo['phone_number']); ?>';
        
        // Sayfa yüklendiğinde çalışacak kodlar
        document.addEventListener('DOMContentLoaded', function() {
            // URL'den rezervasyon verilerini al
            const urlParams = new URLSearchParams(window.location.search);
            const reservationData = JSON.parse(decodeURIComponent(urlParams.get('data') || '{}'));
            
            console.log('URL\'den gelen veri:', urlParams.get('data'));
            console.log('Parse edilen veri:', reservationData);
            
            // Rezervasyon özetini göster
            displayReservationSummary(reservationData);
            
            // Bugünün tarihini varsayılan olarak ayarla
            document.getElementById('paymentDate').value = new Date().toISOString().split('T')[0];
        });
        
        // Rezervasyon özetini göster
        function displayReservationSummary(data) {
            const summaryContainer = document.getElementById('reservationSummary');
            
            console.log('displayReservationSummary çağrıldı, gelen veri:', data);
            console.log('summaryContainer bulundu:', summaryContainer);
            
            if (!data || Object.keys(data).length === 0) {
                console.log('Veri boş veya tanımsız');
                summaryContainer.innerHTML = '<div class="summary-item"><div class="summary-label">Bilgi</div><div class="summary-value">Rezervasyon bilgisi bulunamadı</div></div>';
                return;
            }
            
            // Toplam fiyat hesaplama
            let totalPrice = 0;
            if (data.vehicle) {
                const startDate = new Date(data.pickupDate);
                const endDate = new Date(data.returnDate);
                const days = Math.max(1, Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24)));
                
                let basePrice = data.vehicle.daily_price * days;
                
                // İndirim hesaplama
                let discountRate = 0;
                if (days >= 30) {
                    discountRate = 0.30;
                } else if (days >= 7) {
                    discountRate = 0.10;
                }
                
                const discountAmount = basePrice * discountRate;
                const discountedPrice = basePrice - discountAmount;
                
                // Farklı adreste bırakma ücreti
                const dropoffFee = data.isDifferentDropoffActive ? 1500 : 0;
                
                totalPrice = discountedPrice + dropoffFee;
            }
            
            // Adres bilgilerini hazırla
            let pickupAddress = 'Belirtilmemiş';
            let dropoffAddress = 'Belirtilmemiş';
            
            if (data.address && data.address.type === 'valet') {
                pickupAddress = `${data.address.street || ''}, ${data.address.district || ''}, ${data.address.city || ''}`.replace(/^,\s*/, '').replace(/,\s*$/, '');
            } else if (data.address && data.address.airportCity && data.address.airport) {
                // Havalimanı bilgileri için airportCities objesini kullan
                const airportCities = {
                    'İstanbul': {'IST': 'İstanbul Havalimanı (IST)', 'SAW': 'Sabiha Gökçen Havalimanı (SAW)'},
                    'Ankara': {'ESB': 'Esenboğa Havalimanı (ESB)'},
                    'İzmir': {'ADB': 'Adnan Menderes Havalimanı (ADB)'},
                    'Antalya': {'AYT': 'Antalya Havalimanı (AYT)'},
                    'Adana': {'ADA': 'Şakirpaşa Havalimanı (ADA)'},
                    'Bursa': {'YEI': 'Yenişehir Havalimanı (YEI)'},
                    'Trabzon': {'TZX': 'Trabzon Havalimanı (TZX)'},
                    'Konya': {'KYA': 'Konya Havalimanı (KYA)'},
                    'Samsun': {'SZF': 'Samsun Çarşamba Havalimanı (SZF)'},
                    'Diyarbakır': {'DIY': 'Diyarbakır Havalimanı (DIY)'},
                    'Erzurum': {'ERZ': 'Erzurum Havalimanı (ERZ)'},
                    'Van': {'VAN': 'Van Ferit Melen Havalimanı (VAN)'},
                    'Gaziantep': {'GZT': 'Gaziantep Havalimanı (GZT)'},
                    'Kayseri': {'ASR': 'Kayseri Havalimanı (ASR)'},
                    'Malatya': {'MLX': 'Malatya Havalimanı (MLX)'},
                    'Sivas': {'VAS': 'Sivas Nuri Demirağ Havalimanı (VAS)'},
                    'Elazığ': {'EZS': 'Elazığ Havalimanı (EZS)'},
                    'Kars': {'KSY': 'Kars Harakani Havalimanı (KSY)'},
                    'Ağrı': {'AJI': 'Ağrı Ahmed-i Hani Havalimanı (AJI)'},
                    'Iğdır': {'IGD': 'Iğdır Şehit Bülent Aydın Havalimanı (IGD)'},
                    'Bingöl': {'BGG': 'Bingöl Havalimanı (BGG)'},
                    'Muş': {'MSR': 'Muş Havalimanı (MSR)'},
                    'Batman': {'BAL': 'Batman Havalimanı (BAL)'},
                    'Siirt': {'SXZ': 'Siirt Havalimanı (SXZ)'},
                    'Şırnak': {'NKT': 'Şırnak Şerafettin Elçi Havalimanı (NKT)'},
                    'Hakkari': {'YKO': 'Hakkari Yüksekova Havalimanı (YKO)'},
                    'Zonguldak': {'ONQ': 'Zonguldak Çaycuma Havalimanı (ONQ)'}
                };
                
                const airportName = airportCities[data.address.airportCity]?.[data.address.airport];
                pickupAddress = airportName || `${data.address.airportCity} - ${data.address.airport}`;
            }
            
            if (data.dropoffAddress && data.isDifferentDropoffActive) {
                dropoffAddress = `${data.dropoffAddress.street || ''}, ${data.dropoffAddress.district || ''}, ${data.dropoffAddress.city || ''}`.replace(/^,\s*/, '').replace(/,\s*$/, '');
            } else {
                dropoffAddress = pickupAddress;
            }
            
            const summaryHTML = `
                <div class="summary-item">
                    <div class="summary-label">Araç</div>
                    <div class="summary-value">${data.vehicle ? data.vehicle.name : 'Belirtilmemiş'}</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Vites</div>
                    <div class="summary-value">${data.vehicle ? (data.vehicle.selected_transmission || data.vehicle.transmission) : 'Belirtilmemiş'}</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Teslim Alma</div>
                    <div class="summary-value">${data.pickupDate || 'Belirtilmemiş'} ${data.pickupTime || ''}</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Teslim Etme</div>
                    <div class="summary-value">${data.returnDate || 'Belirtilmemiş'} ${data.returnTime || ''}</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Teslim Alma Adresi</div>
                    <div class="summary-value">${pickupAddress}</div>
                </div>
                ${data.isDifferentDropoffActive ? `
                <div class="summary-item">
                    <div class="summary-label">Teslim Etme Adresi</div>
                    <div class="summary-value" style="color: #b91c1c;">${dropoffAddress}</div>
                </div>
                ` : ''}
                ${data.personalInfo && data.personalInfo.firstName ? `
                <div class="summary-item">
                    <div class="summary-label">Müşteri</div>
                    <div class="summary-value">${data.personalInfo.firstName} ${data.personalInfo.lastName || ''}</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">E-posta</div>
                    <div class="summary-value">${data.personalInfo.email || 'Belirtilmemiş'}</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Telefon</div>
                    <div class="summary-value">${data.personalInfo.phone || 'Belirtilmemiş'}</div>
                </div>
                ` : ''}
                <div class="summary-item">
                    <div class="summary-label">Toplam Tutar (Depozito Dahil)</div>
                    <div class="summary-value" style="font-weight: 700; color: #dc2626; font-size: 16px;">${(totalPrice + (data.vehicle ? data.vehicle.deposit : 0)).toLocaleString('tr-TR')} ₺</div>
                </div>
            `;
            
            // Fiyat dökümü için ayrı bir bölüm ekle
            if (data.vehicle) {
                const startDate = new Date(data.pickupDate);
                const endDate = new Date(data.returnDate);
                const days = Math.max(1, Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24)));
                
                let basePrice = data.vehicle.daily_price * days;
                let discountRate = 0;
                let discountAmount = 0;
                
                if (days >= 30) {
                    discountRate = 0.30;
                } else if (days >= 7) {
                    discountRate = 0.10;
                }
                
                discountAmount = basePrice * discountRate;
                const discountedPrice = basePrice - discountAmount;
                const dropoffFee = data.isDifferentDropoffActive ? 1500 : 0;
                
                const priceBreakdownHTML = `
                    <div class="summary-item">
                        <div class="summary-label">Günlük Ücret</div>
                        <div class="summary-value">${data.vehicle.daily_price.toLocaleString('tr-TR')} ₺</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Kiralama Süresi</div>
                        <div class="summary-value">${days} gün</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Temel Kiralama Bedeli</div>
                        <div class="summary-value">${basePrice.toLocaleString('tr-TR')} ₺</div>
                    </div>
                    ${discountAmount > 0 ? `
                    <div class="summary-item">
                        <div class="summary-label">İndirim (${(discountRate * 100).toFixed(0)}%)</div>
                        <div class="summary-value" style="color: #16a34a;">-${discountAmount.toLocaleString('tr-TR')} ₺</div>
                    </div>
                    ` : ''}
                    ${dropoffFee > 0 ? `
                    <div class="summary-item">
                        <div class="summary-label">Farklı Adreste Bırakma</div>
                        <div class="summary-value" style="color: #b91c1c;">+${dropoffFee.toLocaleString('tr-TR')} ₺</div>
                    </div>
                    ` : ''}
                    <div class="summary-item">
                        <div class="summary-label">Depozito</div>
                        <div class="summary-value">${data.vehicle.deposit.toLocaleString('tr-TR')} ₺</div>
                    </div>
                    <div class="summary-item" style="border-top: 2px solid #dc2626; padding-top: 15px; margin-top: 10px;">
                        <div class="summary-label" style="font-weight: 700;">Ödenecek Tutar</div>
                        <div class="summary-value" style="font-weight: 700; color: #dc2626; font-size: 16px;">${totalPrice.toLocaleString('tr-TR')} ₺</div>
                    </div>
                    <div class="summary-item" style="border-top: 2px solid #dc2626; padding-top: 15px; margin-top: 10px;">
                        <div class="summary-label" style="font-weight: 700;">Toplam (Depozito Dahil)</div>
                        <div class="summary-value" style="font-weight: 700; color: #dc2626; font-size: 18px;">${(totalPrice + data.vehicle.deposit).toLocaleString('tr-TR')} ₺</div>
                    </div>
                `;
                
                summaryContainer.innerHTML += `
                    <div style="grid-column: 1 / -1; margin-top: 20px;">
                        <h5 style="color: #991b1b; margin-bottom: 15px; font-size: 16px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-lira-sign"></i> Fiyat Dökümü
                        </h5>
                        <div class="summary-grid">
                            ${priceBreakdownHTML}
                        </div>
                    </div>
                `;
            }
            
            summaryContainer.innerHTML = summaryHTML;
        }
        
        // Panoya kopyala
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                showNotification('✅ IBAN kopyalandı!', 'success');
            }).catch(function() {
                // Fallback için eski yöntem
                const textArea = document.createElement('textarea');
                textArea.value = text;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                showNotification('✅ IBAN kopyalandı!', 'success');
            });
        }
        
        // Bildirim göster
        function showNotification(message, type) {
            const notification = document.getElementById('notification');
            notification.textContent = message;
            notification.className = `notification ${type}`;
            notification.classList.add('show');
            
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }
        
        // Geri dön
        function goBack() {
            window.history.back();
        }
        
        // Ödeme gönder
        function submitPayment() {
            const paymentProof = document.getElementById('paymentProof').files[0];
            const paymentNote = document.getElementById('paymentNote').value;
            const paymentDate = document.getElementById('paymentDate').value;
            
            if (!paymentProof) {
                showNotification('❌ Lütfen ödeme makbuzu/dekont yükleyin', 'error');
                return;
            }
            
            if (!paymentDate) {
                showNotification('❌ Lütfen ödeme tarihini seçin', 'error');
                return;
            }
            
            // WhatsApp'a yönlendir
            const message = `Merhaba! Ödeme yapmak istiyorum. Lütfen yardımcı olur musunuz?`;
            const whatsappUrl = `https://wa.me/${whatsappNumber.replace('+', '')}?text=${encodeURIComponent(message)}`;
            
            // Form verilerini hazırla ve sunucuya gönder
            const formData = new FormData();
            formData.append('paymentProof', paymentProof);
            formData.append('paymentNote', paymentNote);
            formData.append('paymentDate', paymentDate);
            formData.append('reservationData', JSON.stringify(window.location.search));
            
            // Ödeme bilgilerini sunucuya gönder
            fetch('process_payment.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('✅ Ödeme bilgileri alındı! WhatsApp\'a yönlendiriliyorsunuz...', 'success');
                    
                    // 2 saniye sonra WhatsApp'a yönlendir
                    setTimeout(() => {
                        window.open(whatsappUrl, '_blank');
                        // Ana sayfaya da yönlendir
                        setTimeout(() => {
                            window.location.href = 'index.php';
                        }, 1000);
                    }, 2000);
                } else {
                    showNotification('❌ Hata: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('❌ Bir hata oluştu', 'error');
            });
        }
    </script>
</body>
</html>

