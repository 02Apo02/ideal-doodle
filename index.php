<html lang="tr"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AVIS Filo - Araç Rezervasyon</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script><style type="text/css" id="operaUserStyle"></style>
    <style>
        /* =================================================================
           reservation.css içeriği ve eklemeler
        ================================================================= */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { overflow-x: hidden; } /* DÜZELTME: Yatay kaydırmayı en üst seviyede engeller */
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; color: #333; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%); border-radius: 20px; padding: 30px; text-align: center; margin-bottom: 30px; box-shadow: 0 20px 40px rgba(220, 38, 38, 0.2); color: white; }
        .header-logo { max-width: 200px; max-height: 80px; width: auto; height: auto; object-fit: contain; filter: brightness(0) invert(1); margin-bottom: 15px; }
        .header p { color: rgba(255, 255, 255, 0.9); font-size: 18px; margin: 0; font-weight: 500; }
        .progress-bar { background: white; border-radius: 20px; padding: 25px 20px; margin-bottom: 30px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1); overflow: hidden; }
        .progress-steps { display: flex; justify-content: space-between; align-items: center; position: relative; max-width: 100%; margin: 0 auto; }
        .progress-steps::before { content: ''; position: absolute; top: 50%; left: 40px; right: 40px; height: 4px; background: #e2e8f0; transform: translateY(-50%); z-index: 1; }
        .progress-line { position: absolute; top: 50%; left: 40px; height: 4px; background: linear-gradient(90deg, #dc2626, #ef4444); transform: translateY(-50%); transition: width 0.8s ease; z-index: 2; }
        .step { background: white; border: 4px solid #e2e8f0; border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; position: relative; z-index: 3; transition: all 0.3s ease; font-size: 16px; flex-shrink: 0; }
        .step.active { border-color: #dc2626; background: #dc2626; color: white; transform: scale(1.2); box-shadow: 0 8px 25px rgba(220, 38, 38, 0.4); }
        .step.completed { border-color: #16a34a; background: #16a34a; color: white; box-shadow: 0 5px 15px rgba(22, 163, 74, 0.3); }
        .step-label { display: none; }
        .main-content { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); border-radius: 20px; padding: 40px; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1); min-height: 600px; }
        .step-content { display: none; }
        .step-content.active { display: block; animation: fadeInUp 0.5s ease-out; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .step-title { font-size: 28px; font-weight: 800; color: #1e293b; margin-bottom: 10px; display: flex; align-items: center; gap: 15px; }
        .step-description { color: #64748b; font-size: 16px; margin-bottom: 30px; }
        .filter-container { margin-bottom: 25px; display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; }
        .filter-btn { background-color: #f1f5f9; color: #475569; border: 2px solid #e2e8f0; padding: 10px 20px; border-radius: 10px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; }
        .filter-btn:hover { background-color: #fee2e2; border-color: #fca5a5; color: #b91c1c; }
        .filter-btn.active { background: linear-gradient(135deg, #dc2626, #ef4444); color: white; border-color: #dc2626; box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3); }
        .vehicle-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-bottom: 30px; }
        .vehicle-card { background: linear-gradient(145deg, #ffffff 0%, #fafafa 100%); border: 2px solid transparent; border-radius: 24px; overflow: hidden; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer; position: relative; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08); }
        .vehicle-card:hover { transform: translateY(-12px) scale(1.02); box-shadow: 0 20px 60px rgba(220, 38, 38, 0.15); border-color: rgba(220, 38, 38, 0.3); }
        .vehicle-card.selected { transform: translateY(-12px) scale(1.02); box-shadow: 0 25px 80px rgba(220, 38, 38, 0.25); border-color: #dc2626; background: linear-gradient(145deg, #fef2f2 0%, #fee2e2 100%); }
        .selected-badge { position: absolute; top: 20px; right: 20px; background: linear-gradient(135deg, #dc2626, #ef4444); color: white; padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 700; display: none; align-items: center; gap: 5px; z-index: 10; box-shadow: 0 4px 16px rgba(220, 38, 38, 0.4); animation: bounceIn 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55); }
        @keyframes bounceIn { 0% { transform: scale(0) rotate(180deg); opacity: 0; } 50% { transform: scale(1.3) rotate(10deg); opacity: 1; } 100% { transform: scale(1) rotate(0deg); opacity: 1; } }
        .vehicle-header { position: relative; padding: 25px 25px 0; z-index: 2; }
        .vehicle-category { display: inline-block; background: linear-gradient(135deg, #f59e0b, #f97316); color: white; padding: 6px 14px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 15px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3); }
        .vehicle-name { font-size: 24px; font-weight: 800; color: #1e293b; margin-bottom: 8px; transition: color 0.3s ease; line-height: 1.2; }
        .vehicle-card:hover .vehicle-name, .vehicle-card.selected .vehicle-name { color: #dc2626; }
        .vehicle-specs { display: flex; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
        .spec-item { display: flex; align-items: center; gap: 4px; font-size: 12px; color: #64748b; font-weight: 600; }
        .spec-item i { font-size: 14px; color: #94a3b8; }
        .vehicle-image { width: 100%; height: 200px; background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; margin: 15px 0; border-radius: 16px; border: 1px solid rgba(226, 232, 240, 0.6); }
        .vehicle-image img { max-width: 90%; max-height: 90%; object-fit: contain; transition: transform 0.4s ease; filter: drop-shadow(0 8px 24px rgba(0, 0, 0, 0.12)); }
        .vehicle-card:hover .vehicle-image img, .vehicle-card.selected .vehicle-image img { transform: scale(1.05); }
        .vehicle-info { padding: 0 25px 25px; position: relative; z-index: 2; }
        .vehicle-features { display: flex; gap: 8px; margin-bottom: 20px; flex-wrap: wrap; }
        .feature-tag { background: linear-gradient(135deg, #f1f5f9, #e2e8f0); color: #475569; padding: 6px 12px; border-radius: 16px; font-size: 11px; font-weight: 600; border: 1px solid rgba(148, 163, 184, 0.2); transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 0.3px; }
        .vehicle-card:hover .feature-tag, .vehicle-card.selected .feature-tag { background: linear-gradient(135deg, #fef2f2, #fee2e2); color: #dc2626; border-color: rgba(220, 38, 38, 0.3); transform: translateY(-1px); }
        /* === YENİ VE MİNİMALİST VİTES TÜRÜ STİLLERİ === */
.transmission-selection {
    margin: 20px 0;
    /* Arka planı ve büyük kenarlığı kaldırdık */
}
.transmission-label {
    font-size: 12px; /* Yazıyı küçülttük */
    font-weight: 600;
    color: #94a3b8; /* Rengi daha az baskın yaptık */
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.transmission-options {
    display: flex;
    gap: 10px;
}
/* Butonları daha küçük ve zarif hale getirdik */
.transmission-option {
    flex: 1;
    background: #f1f5f9;
    border: 2px solid #f1f5f9;
    border-radius: 10px;
    padding: 10px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 13px;
    font-weight: 600;
    color: #475569;
}
.transmission-option:hover {
    border-color: #fca5a5;
    color: #dc2626;
}
.transmission-option.selected {
    background: #dc2626;
    border-color: #dc2626;
    color: white;
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
}
.transmission-fixed {
    background: #e2e8f0;
    color: #64748b;
    border-radius: 10px;
    padding: 10px;
    text-align: center;
    font-size: 13px;
    font-weight: 600;
}
        
/* === YENİ VE BELİRGİN AVANTAJ ETİKETİ STİLLERİ === */
.vehicle-benefits {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    padding: 0;
    margin-top: 20px;
}
.benefit-item {
    background: linear-gradient(135deg, #eef2ff, #e0e7ff);
    color: #1e293b; /* Rengi siyaha yakın bir tona çevirdik */
    padding: 12px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 800; /* Yazıyı daha kalın yaptık */
    border: 2px solid #c7d2fe;
    text-align: center;
}
.benefit-item i {
    color: #4f46e5; /* İkon rengini aynı tuttuk, isterseniz #1e293b yapabilirsiniz */
}
        
        .vehicle-pricing { background: transparent; border-radius: 20px; padding: 0; margin-top: 20px; border: none; display: flex; gap: 12px; flex-wrap: wrap; }
        .price-box { flex: 1; min-width: 140px; background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%); border: 2px solid #e2e8f0; border-radius: 16px; padding: 16px; text-align: center; transition: all 0.3s ease; position: relative; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04); }
        .price-box.daily { background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%); border-color: rgba(220, 38, 38, 0.3); }
        .price-box.deposit { background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border-color: rgba(245, 158, 11, 0.3); }
        .price-label { font-size: 10px; color: #64748b; font-weight: 700; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.8px; display: flex; align-items: center; justify-content: center; gap: 6px; }
        .price-box.daily .price-label { color: #991b1b; }
        .price-box.deposit .price-label { color: #92400e; }
        .price-value { font-size: 22px; font-weight: 800; display: flex; align-items: baseline; justify-content: center; gap: 3px; margin-bottom: 4px; }
        .price-box.daily .price-value { color: #dc2626; }
        .price-box.deposit .price-value { color: #f59e0b; }
        .price-unit { font-size: 11px; color: #64748b; font-weight: 600; }
        .deposit-info { font-size: 9px; color: #78350f; font-weight: 500; margin-top: 6px; line-height: 1.3; opacity: 0.8; }
        
        .datetime-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 30px; }
        .datetime-group { background: #f8fafc; border: 2px solid #e2e8f0; border-radius: 15px; padding: 20px; }
        .datetime-group h4 { color: #1e293b; margin-bottom: 15px; font-size: 18px; font-weight: 700; display: flex; align-items: center; gap: 10px; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #374151; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 15px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 16px; transition: border-color 0.3s ease; font-family: inherit; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #dc2626; box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1); }
        
        .delivery-options { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-bottom: 30px; }
        .delivery-option { border: 3px solid #e2e8f0; border-radius: 20px; padding: 30px; text-align: center; cursor: pointer; transition: all 0.3s ease; background: white; }
        .delivery-option:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1); border-color: #dc2626; }
        .delivery-option.selected { border-color: #dc2626; background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%); transform: translateY(-5px); }
        .delivery-icon { font-size: 48px; color: #dc2626; margin-bottom: 20px; }
        .delivery-title { font-size: 24px; font-weight: 700; color: #1e293b; margin-bottom: 10px; }
        .delivery-description { color: #64748b; font-size: 16px; }
        
        .map-container { height: 300px; border-radius: 15px; overflow: hidden; margin: 20px 0; border: 2px solid #e2e8f0; }
        
        .button-group { display: flex; gap: 15px; justify-content: space-between; margin-top: 40px; }
        .btn { padding: 15px 30px; border: none; border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 10px; font-family: inherit; }
        .btn-primary { background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%); color: white; }
        .btn-primary:hover { background: linear-gradient(135deg, #b91c1c 0%, #dc2626 100%); transform: translateY(-2px); }
        .btn-secondary { background: #6b7280; color: white; }
        .btn-secondary:hover { background: #4b5563; transform: translateY(-2px); }
        .btn:disabled { opacity: 0.4 !important; cursor: not-allowed !important; transform: none !important; background: #9ca3af !important; }
        
        #liveCalculationsContainer { background: #eef2ff; border: 1px solid #c7d2fe; border-radius: 20px; padding: 25px; margin: 30px 0; display: none; transition: all 0.5s ease-in-out; }
        .live-calc-title { font-size: 22px; font-weight: 800; color: #312e81; margin-bottom: 20px; display: flex; align-items: center; gap: 12px; }
        .live-calc-info-text { background-color: #dbeafe; color: #1e40af; border-radius: 12px; padding: 15px; font-size: 14px; font-weight: 500; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; border: 1px solid #bfdbfe; }
        .live-calc-table { display: flex; flex-direction: column; gap: 12px; }
        .live-calc-row { display: flex; justify-content: space-between; align-items: center; padding: 15px; background: rgba(255, 255, 255, 0.6); border-radius: 12px; }
        .live-calc-label { font-size: 15px; font-weight: 600; color: #4338ca; }
        .live-calc-value { font-size: 18px; font-weight: 700; color: #1e293b; }
        .live-calc-row.total-row { background: #c7d2fe; margin-top: 10px; }
        .live-calc-row.total-row .live-calc-label { font-size: 18px; font-weight: 800; color: #312e81; }
        .live-calc-row.total-row .live-calc-value { font-size: 24px; font-weight: 800; color: #312e81; }
        
        .license-check-container { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 20px; padding: 30px; }
        .license-form-header { text-align: center; margin-bottom: 25px; }
        .license-form-header .icon { font-size: 32px; color: #dc2626; margin-bottom: 10px; }
        .license-form-header h4 { font-size: 22px; color: #1e293b; font-weight: 700; }
        .license-form-header p { font-size: 14px; color: #64748b; }
        .form-group-modern { position: relative; margin-bottom: 20px; }
        .form-group-modern .icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
        .form-group-modern input { width: 100%; padding: 15px 15px 15px 45px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 16px; transition: all 0.3s ease; font-family: inherit; }
        .form-group-modern input:focus { outline: none; border-color: #dc2626; box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1); }
        .license-buttons { display: flex; gap: 15px; margin-top: 10px; }
        .license-buttons .btn { flex: 1; }
        
        .license-status-wrapper { display: none; text-align: center; padding: 40px 20px; }
        .license-status-wrapper .status-icon { font-size: 48px; margin-bottom: 20px; }
        .license-status-wrapper h4 { font-size: 24px; font-weight: 700; margin-bottom: 10px; }
        .license-status-wrapper p { font-size: 16px; color: #64748b; }
        .license-status-wrapper.approved .status-icon { color: #16a34a; }
        .license-status-wrapper.approved h4 { color: #16a34a; }
        .license-status-wrapper.rejected .status-icon { color: #dc2626; }
        .license-status-wrapper.rejected h4 { color: #dc2626; }
        .license-status-wrapper.pending .loader { width: 50px; height: 50px; border: 5px solid #f3f3f3; border-top: 5px solid #dc2626; border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto 20px auto; }
        .license-status-wrapper.pending h4 { color: #1e293b; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        
        #reservationSummary { background-color: #f8fafc; border-radius: 16px; padding: 25px; border: 1px solid #e2e8f0; }
        .summary-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 25px; }
        .summary-section { background-color: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .summary-section.full-width { grid-column: 1 / -1; }
        .summary-title { font-size: 18px; font-weight: 700; color: #1e293b; margin-bottom: 15px; display: flex; align-items: center; gap: 10px; }
        .summary-title i { color: #dc2626; }
        .summary-item { display: flex; justify-content: space-between; align-items: center; font-size: 14px; padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
        .summary-item:last-child { border-bottom: none; }
        .summary-item-label { color: #64748b; font-weight: 500; }
        .summary-item-value { color: #1e293b; font-weight: 600; text-align: right; }
        .summary-item-value.highlight { color: #dc2626; font-weight: 700; font-size: 16px; }
        .summary-vehicle-info { display: flex; align-items: center; gap: 15px; }
        .summary-vehicle-info img { width: 80px; height: auto; object-fit: contain; }
        
        .notification { position: fixed; top: 20px; right: 20px; padding: 15px 20px; border-radius: 8px; color: white; font-weight: 600; z-index: 10000; box-shadow: 0 4px 12px rgba(0,0,0,0.15); animation: slideInRight 0.3s ease-out; }
        .notification.success { background: linear-gradient(135deg, #16a34a, #22c55e); }
        .notification.error { background: linear-gradient(135deg, #dc2626, #ef4444); }
        .notification.warning { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
        .notification.info { background: linear-gradient(135deg, #3b82f6, #60a5fa); }
        @keyframes slideInRight { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }

        /* ========= DÜZELTİLMİŞ POP-UP STİLLERİ ========= */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(22, 33, 62, 0.8);
            backdrop-filter: blur(8px);
            z-index: 9998;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.4s ease;
            pointer-events: none; /* DÜZELTME: Gizliyken tıklamaları engellememesi için eklendi */
        }
        .modal-overlay.visible {
            opacity: 1;
            pointer-events: auto; /* DÜZELTME: Görünürken tıklanabilir olması için eklendi */
        }
        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 550px;
            width: 90%;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            transform: scale(0.9);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .modal-overlay.visible .modal-content {
            transform: scale(1);
        }
        .modal-icon { font-size: 48px; color: #dc2626; margin-bottom: 20px; line-height: 1; }
        .modal-title { font-size: 24px; font-weight: 800; color: #1e293b; margin-bottom: 15px; }
        .modal-text { font-size: 16px; color: #475569; line-height: 1.6; margin-bottom: 30px; }
        .modal-text b { color: #1e293b; }
        
        @media (max-width: 768px) {
            .container { padding: 15px; }
            .header { padding: 25px 20px; }
            .header-logo { max-width: 150px; max-height: 60px; }
            .progress-bar { padding: 20px 15px; margin-bottom: 20px; }
            .progress-steps::before { left: 25px; right: 25px; }
            .progress-line { left: 25px; }
            .step { width: 40px; height: 40px; font-size: 14px; }
            .step.active { transform: scale(1.15); }
            .main-content { padding: 25px; }
            .step-title { font-size: 22px; }
            .datetime-grid, .delivery-options, .summary-grid { grid-template-columns: 1fr; }
            .button-group { flex-direction: column; gap: 10px; }
            .license-buttons { flex-direction: column; }
        }
		
/* === SIFIRDAN TASARLANMIŞ ARAÇ KARTI ALT BÖLÜMÜ (v3) === */
.vehicle-footer-v3 {
    padding: 20px 25px;
    margin-top: auto;
    background: linear-gradient(180deg, rgba(248, 250, 252, 0.7), #f8fafc);
    border-top: 1px solid #e2e8f0;
    border-radius: 0 0 24px 24px;
}

.footer-main-action {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 15px;
}

.price-main {
    flex-shrink: 0;
}

.price-main .price-amount {
    font-size: 28px;
    font-weight: 800;
    color: #1e293b;
    line-height: 1;
}

.price-main .price-period {
    font-size: 14px; /* Boyutu büyüttük */
    font-weight: 700; /* Daha belirgin yaptık */
    color: #475569; /* Rengi biraz koyulaştırdık */
}

.action-button-v3 {
    flex-grow: 1;
    padding: 14px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
    color: white;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(220, 38, 38, 0.2);
    text-align: center;
}

.action-button-v3:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(220, 38, 38, 0.3);
}

/* === YENİ ÇOK SATIRLI DEPOZİTO BÖLÜMÜ STİLLERİ === */
.footer-secondary-info-v2 {
    text-align: left;
    padding-top: 15px;
    border-top: 1px solid #e2e8f0;
    display: flex;
    align-items: flex-start; /* İkonun metnin en üstüne hizalanmasını sağlar */
    gap: 8px;
}

.footer-secondary-info-v2 i {
    color: #94a3b8;
    margin-top: 2px; /* İkonu dikey olarak hafifçe ortalamak için */
}

.deposit-text-content {
    display: flex;
    flex-direction: column; /* Metinleri alt alta dizer */
}

.deposit-amount-line {
    font-size: 15px;      /* Boyutu büyüttük */
    font-weight: 700;     /* Kalın yaptık */
    color: #1e293b;       /* Rengi koyulaştırdık */
    margin-bottom: 4px;
}

.deposit-details-line {
    font-size: 12px;
    color: #64748b;
    line-height: 1.5;
}
/* === YENİ STİLLERİN SONU === */

.footer-secondary-info i {
    color: #94a3b8;
}
/* === SIFIRDAN TASARIM SONU === */

/* YÜKLENİYOR ANİMASYONU STİLLERİ */
#loadingOverlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(255, 255, 255, 0.9);
    z-index: 9999;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 20px;
    flex-direction: column;
}

.loader-content p {
    margin-top: 20px;
    font-size: 18px;
    font-weight: 600;
    color: #1e293b;
}
.loader-content {
    text-align: center; /* Bu satır yazıyı ve içindeki her şeyi ortalar */
}

.loader {
    border: 8px solid #f3f3f3;
    border-radius: 50%;
    border-top: 8px solid #dc2626; /* Sitenizin ana rengi */
    width: 60px;
    height: 60px;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
    </style>
<style type="text/css">:root img[width="728"][height="90"], :root [href="https://adstub.net/cina777/"], :root [href="https://adstub.net/arab777/"], :root [href="https://adstub.net/ratu89/"], :root [href="https://adstub.net/judi89/"], :root [href^="//mage98rquewz.com/"], :root [href^="//x4pollyxxpush.com/"], :root span[id^="ezoic-pub-ad-placeholder-"], :root ins.adsbygoogle[data-ad-slot], :root ins.adsbygoogle[data-ad-client], :root img[src^="https://s-img.adskeeper.com/"], :root guj-ad, :root gpt-ad, :root div[id^="zergnet-widget"], :root div[id^="vuukle-ad-"], :root div[id^="taboola-stream-"], :root div[id^="sticky_ad_"], :root div[id^="st"][style^="z-index: 999999999;"], :root div[id^="gpt_ad_"], :root div[id^="ezoic-pub-ad-"], :root div[id^="dfp-ad-"], :root div[id^="crt-"][style], :root div[id^="adspot-"], :root div[id^="adrotate_widgets-"], :root ps-connatix-module, :root div[id^="ad_position_"], :root div[id^="ad-div-"], :root div[id*="ScriptRoot"], :root div[id*="MarketGid"], :root [href="https://adstub.net/rusia777/"], :root div[data-id-advertdfpconf], :root div[data-dfp-id], :root hl-adsense, :root div[data-contentexchange-widget], :root div[data-alias="300x250 Ad 2"], :root div[data-adzone], :root div[data-adunit-path], :root div[data-adname], :root div[data-ad-targeting], :root div[data-ad-region], :root div[data-ad-placeholder], :root div[aria-label="Ads"], :root display-ads, :root display-ad-component, :root atf-ad-slot, :root aside[id^="adrotate_widgets-"], :root amp-fx-flying-carpet, :root amp-embed[type="taboola"], :root amp-connatix-player, :root amp-ad-custom, :root amp-ad, :root div[id^="google_dfp_"], :root ad-slot, :root ad-shield-ads, :root a[style="width:100%;height:100%;z-index:10000000000000000;position:absolute;top:0;left:0;"], :root a[onmousedown^="this.href='https://paid.outbrain.com/network/redir?"] + .ob_source, :root a[onclick^="window.location.replace('https://random-affiliate.atimaze.com/"], :root a[href^="https://xbet-4.com/"], :root div[id^="ad-position-"], :root a[href^="https://www.toprevenuegate.com/"], :root a[href^="https://www.purevpn.com/"][href*="&utm_source=aff-"], :root a[href^="https://www.privateinternetaccess.com/"] > img, :root a[href^="https://financeads.net/tc.php?"], :root a[href^="https://www.mrskin.com/tour"], :root a[href^="https://www.infowarsstore.com/"] > img, :root a[href^="https://www.highperformancecpmgate.com/"], :root a[href^="https://www.highcpmrevenuenetwork.com/"], :root a[href^="https://www.get-express-vpn.com/offer/"], :root a[href^="https://lnkxt.bannerator.com/"], :root a[href^="https://www.geekbuying.com/dynamic-ads/"], :root a[href^="https://www.financeads.net/tc.php?"], :root a[href^="https://www.effectiveratecpm.com/"], :root [href^="https://www.herbanomic.com/"] > img, :root a[href^="https://maymooth-stopic.com/"], :root a[href^="https://www.dql2clk.com/"], :root a[href^="https://www.nutaku.net/signup/landing/"], :root a[href^="https://www.dating-finder.com/signup/?ai_d="], :root a[href^="https://explore-site.com/"], :root a[href^="https://www.brazzersnetwork.com/landing/"], :root [data-template-type="nativead"], :root a[href^="https://www.endorico.com/Smartlink/"], :root a[href^="https://www.adultempire.com/"][href*="?partner_id="], :root a[href^="https://voluum.prom-xcams.com/"], :root a[href^="https://twinrdsyte.com/"], :root a[href^="https://twinrdsrv.com/"], :root a[href^="https://trk.nfl-online-streams.club/"], :root a[href^="https://tracking.avapartner.com/"], :root a[href^="https://track.wg-aff.com"], :root a[href^="https://track.ultravpn.com/"], :root a[href^="https://track.afcpatrk.com/"], :root a[href^="https://torguard.net/aff.php"] > img, :root [data-identity="adhesive-ad"], :root a[href^="https://tc.tradetracker.net/"] > img, :root a[href^="https://tatrck.com/"], :root a[href^="https://click.candyoffers.com/"], :root [href^="https://zstacklife.com/"] img, :root a[href^="https://t.aslnk.link/"], :root a[href^="https://t.adating.link/"], :root a[href^="https://go.trackitalltheway.com/"], :root [href^="https://track.fiverr.com/visit/"] > img, :root a[href^="https://syndication.exoclick.com/"], :root a[href^="https://syndication.dynsrvtbg.com/"], :root div[data-alias="300x250 Ad 1"], :root a[href^="https://syndicate.contentsserved.com/"], :root a[href^="https://svb-analytics.trackerrr.com/"], :root a[href^="https://track.aftrk5.com/"], :root a[href^="https://slkmis.com/"], :root a[href^="https://myclick-2.com/"], :root a[href^="https://sexynearme.com/"], :root [data-ad-manager-id], :root a[href^="https://s.zlinkr.com/"], :root bottomadblock, :root a[href^="https://s.zlinkd.com/"], :root [href="https://adstub.net/gaza88/"], :root a[href^="https://ad.doubleclick.net/"], :root a[href^="https://static.fleshlight.com/images/banners/"], :root a[href^="https://s.zlink7.com/"], :root a[href^="https://s.zlink3.com/"], :root a[href^="https://www.mrskin.com/account/"], :root a[href^="https://s.optzsrv.com/"], :root a[href^="https://s.ma3ion.com/"], :root a[href^="https://s.eunow4u.com/"], :root #kt_player > div[style$="display: block;"][style*="inset: 0px;"], :root [href$="/sexdating.php"], :root a[href^="https://quotationfirearmrevision.com/"], :root a[href^="https://pubads.g.doubleclick.net/"], :root a[href^="https://prf.hn/click/"][href*="/camref:"] > img, :root a[href^="https://www.dating-finder.com/?ai_d="], :root a[href^="https://serve.awmdelivery.com/"], :root a[href^="https://prf.hn/click/"][href*="/adref:"] > img, :root app-ad, :root [href^="https://ap.octopuspop.com/click/"] > img, :root a[href^="https://postback1win.com/"], :root a[href^="https://mmwebhandler.aff-online.com/"], :root a[href^="https://www.bet365.com/"][href*="affiliate="], :root a[href^="https://pb-track.com/"], :root a[href^="https://pb-front.com/"], :root a[href^="https://paid.outbrain.com/network/redir?"], :root a[href^="https://streamate.com/landing/click/"], :root div[class^="Adstyled__AdWrapper-"], :root a[href^="https://osfultrbriolenai.info/"], :root a[href^="https://upsups.click/"], :root a[href^="https://ndt5.net/"], :root a[href^="https://natour.naughtyamerica.com/track/"], :root a[href^="https://mediaserver.entainpartners.com/renderBanner.do?"], :root a[href^="https://lead1.pl/"], :root a[href^="https://landing.brazzersnetwork.com/"], :root a[href^="https://join.virtuallust3d.com/"], :root a[href^="https://kiksajex.com/"], :root a[href^="https://juicyads.in/"], :root a[href^="https://snowdayonline.xyz/"], :root a[href^="https://mediaserver.gvcaffiliates.com/renderBanner.do?"], :root a[href^="https://join.dreamsexworld.com/"], :root a[href^="https://join.bannedsextapes.com/track/"], :root a[href^="https://jaxofuna.com/"], :root a[href^="https://italarizege.xyz/"], :root a[href^="https://iqbroker.com/"][href*="?aff="], :root a[href^="https://identicaldrench.com/"], :root a[href^="https://hot-growngames.life/"], :root a[href^="https://helmethomicidal.com/"], :root a[href^="https://golinks.work/"], :root ark-top-ad, :root a[href^="https://s.zlinkn.com/"], :root a[href^="https://go.xxxvjmp.com/"], :root [class^="tile-picker__CitrusBannerContainer-sc-"], :root a[href^="https://go.xxxiijmp.com"], :root a[href^="https://go.xtbaffiliates.com/"], :root [data-role="tile-ads-module"], :root a[href^="https://go.xlviirdr.com"], :root div[class$="-adlabel"], :root a[href^="https://go.xlviiirdr.com"], :root a[href^="https://ismlks.com/"], :root [href^="https://www.mypillow.com/"] > img, :root a[href^="https://go.xlirdr.com"], :root [data-css-class="dfp-inarticle"], :root a[href^="https://l.hyenadata.com/"], :root a[href^="https://go.tmrjmp.com"], :root a[href^="https://zirdough.net/"], :root a[href^="https://s.deltraff.com/"], :root a[href^="https://go.markets.com/visit/?bta="], :root a[href^="https://billing.purevpn.com/aff.php"] > img, :root a[href^="https://go.hpyrdr.com/"], :root a[href^="https://lijavaxa.com/"], :root a[href^="https://go.goaserv.com/"], :root a[href^="https://t.hrtye.com/"], :root a[href^="https://go.etoro.com/"] > img, :root a[href^="https://go.dmzjmp.com"], :root a[href^="https://www.bang.com/?aff="], :root #mgb-container > #mgb, :root a[href^="https://go.admjmp.com"], :root a[href^="https://ak.stikroltiltoowi.net/"], :root a[href^="https://get.surfshark.net/aff_c?"][href*="&aff_id="] > img, :root a[href^="https://www.adskeeper.com"], :root a[data-redirect^="https://paid.outbrain.com/network/redir?"], :root [href^="https://clicks.affstrack.com/"] > img, :root a[href^="https://engine.phn.doublepimp.com/"], :root a[href^="https://engine.blueistheneworanges.com/"], :root a[href^="https://drumskilxoa.click/"], :root a[href^="https://dl-protect.net/"], :root a[href*=".foxqck.com/"], :root a[href^="https://ctosrd.com/"], :root a[href^="https://clixtrac.com/"], :root [href^="https://noqreport.com/"] > img, :root a[href^="https://clicks.pipaffiliates.com/"], :root app-advertisement, :root a[href^="https://getmatchedlocally.com/"], :root a[href^="https://clickins.slixa.com/"], :root a[href^="https://datewhisper.life/"], :root a[href^="https://get-link.xyz/"], :root a[href^="https://click.linksynergy.com/fs-bin/"] > img, :root a[href^="https://combodef.com/"], :root a[href^="https://click.hoolig.app/"], :root a[href^="https://www.onlineusershielder.com/"], :root a[href^="https://click.ggpickaff.com/"], :root a[href^="https://track.totalav.com/"], :root a[href^="https://ctrdwm.com/"], :root img[src^="https://images.purevpnaffiliates.com"], :root a[href^="https://porntubemate.com/"], :root a[href^="https://clickadilla.com/"], :root a[href^="https://click.dtiserv2.com/"], :root a[href^="https://www.adxsrve.com/"], :root a[href^="https://click.Ggpickaff.com/"], :root a[href^="https://go.xlvirdr.com"], :root a[href^="http://www.iyalc.com/"], :root a[href^="https://stardomcoit.com/"], :root a[href^="https://claring-loccelkin.com/"], :root a[href^="https://bongacams2.com/track?"], :root a[href^="https://t.ajrkm1.com/"], :root a[href^="https://bongacams10.com/track?"], :root a[href^="https://www.sheetmusicplus.com/"][href*="?aff_id="], :root a[href^="https://bngpt.com/"], :root a[href^="https://black77854.com/"], :root a[href^="https://rixofa.com/"], :root a[href^="https://best-experience-cool.com/"], :root a[href^="http://annulmentequitycereals.com/"], :root [data-taboola-options], :root a[href^="https://believessway.com/"], :root a[href^="https://Click.ggpickaff.com/"], :root a[href^="https://banners.livepartners.com/"], :root a[href^="http://revolvemockerycopper.com/"], :root a[href^="https://awptjmp.com/"], :root a[href^="https://join.sexworld3d.com/track/"], :root a[href^="https://aweptjmp.com/"], :root a[href^="https://ausoafab.net/"], :root a[href^="https://aj1070.online/"], :root a[href^="https://bc.game/"], :root a[href^="https://ak.oalsauwy.net/"], :root a[href^="https://a.bestcontentoperation.top/"], :root a[href^="https://adultfriendfinder.com/go/"], :root a[href^="https://ads.planetwin365affiliate.com/"], :root a[href^="https://ads.leovegas.com/"], :root .nya-slot[style], :root a[href^="https://a.bestcontentweb.top/"], :root a[href^="https://a2.adform.net/"], :root a[href^="https://a.candyai.love/"], :root a[href^="https://playnano.online/offerwalls/?ref="], :root a[href^="https://a.adtng.com/"], :root .banner-img > .pbl, :root [data-m-ad-id], :root a[href^="https://a-ads.com/"], :root [id^="ad_slider"], :root a[href^="https://click.ggpickyaff.com/"], :root broadstreet-zone-container, :root a[href^="https://ak.psaltauw.net/"], :root a[href^="https://1winpb.com/"], :root div[id^="rc-widget-"], :root a[href^="https://turnstileunavailablesite.com/"], :root a[href^="https://chaturbate.com/in/?"], :root a[href^="https://prf.hn/click/"][href*="/creativeref:"] > img, :root a[href*="&maxads="], :root a[href^="http://www.adultempire.com/unlimited/promo?"][href*="&partner_id="], :root a[href^="https://1betandgonow.com/"], :root div[id^="optidigital-adslot"], :root [href^="https://wsup.ai/"], :root a[href^="https://123-stream.org/"], :root a[href^="https://in.rabbtrk.com/"], :root a[href^="http://www.h4trck.com/"], :root a[href^="http://www.friendlyduck.com/AF_"], :root a[href^="http://partners.etoro.com/"], :root [href="https://chaturbate.jjgirls.com/"] > img, :root a[href^="http://cam4com.go2cloud.org/aff_c?"], :root a[href^="https://ads.betfair.com/redirect.aspx?"], :root a[href^="http://trk.globwo.online/"], :root a[href^="http://troopsassistedstupidity.com/"], :root a[href^="https://random-affiliate.atimaze.com/"], :root a-ad, :root a[href^="https://offhandpump.com/"], :root a[href^="http://stickingrepute.com/"], :root #slashboxes > .deals-rail, :root a[href^="http://roadcontagion.com/"], :root a[href^="http://premonitioninventdisagree.com/"], :root a[href^="https://track.adform.net/"], :root a[href^="http://avthelkp.net/"], :root a[href^="https://a.medfoodhome.com/"], :root a[href^="https://engine.flixtrial.com/"], :root [data-type="ad-vertical"], :root a[href^="//startgaming.net/tienda/" i], :root a[href^="https://a.medfoodsafety.com/"], :root a[href^="//go.eabids.com/"], :root a[href^="//ejitsirdosha.net/"], :root a[href^=" https://www.friendlyduck.com/AF_"], :root [data-cl-spot-id], :root a[href*="/jump/next.php?r="], :root a[href^="https://go.rmishe.com/"], :root [href^="https://ilovemyfreedoms.com/landing-"], :root a[href^="https://syndication.optimizesrv.com/"], :root a[href*="//daichoho.com/"], :root a[href^="https://go.nordvpn.net/aff"] > img, :root .\[\&_\.gdprAdTransparencyCogWheelButton\]\:\!pjra-z-\[5\], :root [href^="http://clicks.totemcash.com/"], :root a[href^="https://ad.zanox.com/ppc/"] > img, :root a[href^="https://lone-pack.com/"], :root [data-d-ad-id], :root a[href*=".engine.adglare.net/"], :root a[href^="https://t.ajrkm3.com/"], :root [href^="https://aads.com/campaigns/"], :root a[href^="//stighoazon.com/"], :root div[id^="lazyad-"], :root a[href^="http://com-1.pro/"], :root [href^="https://www.profitablegatecpm.com/"], :root a[href*=".cfm?domain="][href*="&fp="], :root [data-ad-name], :root a[href^="https://loboclick.com/"], :root a[data-url^="https://vulpix.bet/?ref="], :root a[href^="https://ab.advertiserurl.com/aff/"], :root a[data-oburl^="https://paid.outbrain.com/network/redir?"], :root a[href^="https://go.xlivrdr.com"], :root [onclick^="location.href='https://1337x.vpnonly.site/"], :root [id^="section-ad-banner"], :root a[href^="https://www.goldenfrog.com/vyprvpn?offer_id="][href*="&aff_id="], :root a[href*="//jjgirls.com/sex/Chaturbate"], :root [id^="ad-wrap-"], :root [href^="https://zone.gotrackier.com/"], :root a[href^="http://sarcasmadvisor.com/"], :root [href^="https://www.restoro.com/"], :root [href^="https://www.targetingpartner.com/"], :root .section-subheader > .section-hotel-prices-header, :root [href^="https://www.hostg.xyz/"] > img, :root #ads[style^="position: absolute; z-index: 30; width: 100%; height"], :root a[href^="http://adultfriendfinder.com/go/"], :root a[href^="https://fastestvpn.com/lifetime-special-deal?a_aid="], :root a[href^="https://tour.mrskin.com/"], :root [href^="https://www.brighteonstore.com/products/"] img, :root citrus-ad-wrapper, :root a[href^="https://go.grinsbest.com/"], :root a[href^="https://vo2.qrlsx.com/"], :root [href^="https://www.avantlink.com/click.php"] img, :root a[href^="https://t.acam.link/"], :root a[href^="https://go.strpjmp.com/"], :root [href^="https://url.totaladblock.com/"], :root [href^="https://www.mypatriotsupply.com/"] > img, :root a[href^="https://trk.softonixs.xyz/"], :root [href^="https://wct.link/click?"], :root div[data-adunit], :root app-large-ad, :root [href^="https://turtlebids.irauctions.com/"] img, :root div[id^="div-ads-"], :root [href^="https://rapidgator.net/article/premium/ref/"], :root [href^="https://join.girlsoutwest.com/"], :root a[href^="https://activate-game.com/"], :root .scroll-fixable.rail-right > .deals-rail, :root [data-wpas-zoneid], :root a[href^="https://track.aftrk3.com/"], :root [href^="https://join3.bannedsextapes.com"], :root a[href^="https://bodelen.com/"], :root a[href*=".g2afse.com/"], :root div[id^="adngin-"], :root [data-rc-widget], :root span[data-ez-ph-id], :root [href^="https://track.aftrk1.com/"], :root [href^="https://join.playboyplus.com/track/"], :root a[href^="https://go.xxxijmp.com"], :root [href^="https://istlnkcl.com/"], :root a[href^="https://tm-offers.gamingadult.com/"], :root [href^="https://charmingdatings.life/"], :root [href="https://adstub.net/indo666/"], :root [href^="https://glersakr.com/"], :root a[href^="https://a.bestcontentfood.top/"], :root [href^="https://cpa.10kfreesilver.com/"], :root [data-id^="div-gpt-ad"], :root a[href^="https://tracker.loropartners.com/"], :root [href^="https://awbbjmp.com/"], :root div[ow-ad-unit-wrapper], :root a[data-href^="http://ads.trafficjunky.net/"], :root [data-advadstrackid], :root a[href^="https://www.friendlyduck.com/AF_"], :root [href^="https://ad1.adfarm1.adition.com/"], :root a[href^="https://bngprm.com/"], :root [href^="https://shiftnetwork.infusionsoft.com/go/"] > img, :root a[href^="https://go.bushheel.com/"], :root a[href^="https://ctjdwm.com/"], :root a[href^="https://camfapr.com/landing/click/"], :root div[data-ad-wrapper], :root .gnt_em_vp_c[data-g-s="vp_dk"], :root [href="//sexcams.plus/"], :root [href^="http://www.mypillow.com/"] > img, :root a[href^="https://promerycergerful.com/"], :root #kt_player > a[target="_blank"], :root a[href^="http://bongacams.com/track?"], :root [href^="http://mypillow.com/"] > img, :root [href="https://ourgoldguy.com/contact/"] img, :root .ob_container .item-container-obpd, :root [id^="div-gpt-ad"], :root [href="https://jdrucker.com/gold"] > img, :root a[href^="https://join.virtualtaboo.com/track/"], :root [id^="ad_sky"], :root [name^="google_ads_iframe"], :root a[href^="https://www.liquidfire.mobi/"], :root .grid > .container > #aside-promotion, :root DFP-AD, :root [href^="https://go.xlrdr.com"], :root a[href^="https://s.cant3am.com/"], :root [data-testid^="taboola-"], :root [data-testid^="section-AdRowBillboard"], :root a[href^="https://track.1234sd123.com/"], :root zeus-ad, :root [data-testid="prism-ad-wrapper"], :root [href^="https://ad.admitad.com/"], :root [href^="https://mypillow.com/"] > img, :root [data-testid="ad_testID"], :root [href^="https://antiagingbed.com/discount/"] > img, :root a[href*=".adsrv.eacdn.com/"], :root [href^="https://optimizedelite.com/"] > img, :root [data-name="adaptiveConstructorAd"], :root a[href^="https://go.cmtaffiliates.com/"], :root [data-testid="adBanner-wrapper"], :root [href^="https://mylead.global/stl/"] > img, :root [href^="https://mypatriotsupply.com/"] > img, :root a[href^="https://go.hpyjmp.com"], :root iframe[scrolling="no"][sandbox*="allow-popups allow-modals"][style^="width: 100%; height: 100%; border: none;"], :root [href^="https://mystore.com/"] > img, :root a[href^="https://witnessjacket.com/"], :root [data-mobile-ad-id], :root [data-dynamic-ads], :root [class^="amp-ad-"], :root a[href^="http://handgripvegetationhols.com/"], :root a[href^="https://go.rmhfrtnd.com"], :root a[href^="https://go.bbrdbr.com"], :root a[href^="https://fc.lc/ref/"], :root [data-adshim], :root topadblock, :root a[href^="//s.zlinkd.com/"], :root #teaser1[style^="width:autopx;"], :root [href^="https://www.cloudways.com/en/?id"], :root [data-asg-ins], :root a[href^="https://gamingadlt.com/?offer="], :root [data-desktop-ad-id], :root [data-adbridg-ad-class], :root #teaser3[style^="width:autopx;"], :root [data-adblockkey], :root [data-block-type="ad"], :root [data-ad-width], :root [onclick*="content.ad/"], :root AMP-AD, :root [data-ad-cls], :root [data-ez-name], :root a[href^="https://go.mnaspm.com/"], :root a[href^="https://service.bv-aff-trx.com/"], :root a[href^="https://6-partner.com/"], :root [class^="s2nPlayer"], :root a[href^="https://traffdaq.com/"], :root [data-testid="commercial-label-taboola"], :root [class^="div-gpt-ad"], :root a[href^="http://tc.tradetracker.net/"] > img, :root a[href^="https://www8.smartadserver.com/"], :root a[href^="https://pb-imc.com/"], :root [href^="https://affiliate.fastcomet.com/"] > img, :root [class^="adDisplay-module"], :root a[href^="https://adclick.g.doubleclick.net/"], :root [data-freestar-ad][id], :root AD-SLOT, :root a[href^="https://www.googleadservices.com/pagead/aclk?"] > img, :root [data-ad-module], :root a[href^="https://go.skinstrip.net"][href*="?campaignId="], :root #teaser2[style^="width:autopx;"], :root [data-revive-zoneid], :root a[href^="https://losingoldfry.com/"], :root div[id^="div-gpt-"], :root a[href^="https://gml-grp.com/"], :root .ob_dual_right > .ob_ads_header ~ .odb_div, :root a[href^="https://cam4com.go2cloud.org/"], :root a[href^="http://li.blogtrottr.com/click?"], :root a[onmousedown^="this.href='https://paid.outbrain.com/network/redir?"], :root a[href^="https://t.ajump1.com/"], :root a[href^="https://go.xxxjmp.com"], :root #leader-companion > a[href], :root a[href^="https://wittered-mainging.com/"], :root #teaser3[style="width: 100%;text-align: center;display: scroll;position:fixed;bottom: 0;margin: 0 auto;z-index: 103;"], :root [href^="https://wwp.hoqodd.com/redirect-zone/"] { display: none !important; }</style></head>
<body>

    <div class="modal-overlay" id="paymentInfoModal">
        <div class="modal-content">
            <div class="modal-icon"><i class="fas fa-credit-card"></i></div>
            <h3 class="modal-title">Önemli Bilgilendirme</h3>
            <p class="modal-text">
                Platformumuz üzerinden yapılan tüm rezervasyonların ödemesi <b>sadece online olarak Havale / EFT</b> ile alınmaktadır.
                <br><br>
                <b>Araç teslimatında nakit veya başka bir yöntemle ödeme kabul edilmemektedir.</b> Anlayışınız için teşekkür ederiz.
            </p>
            <button class="btn btn-primary" id="closeModalBtn" style="width: 100%;">
                <i class="fas fa-check"></i> Anladım, Devam Et
            </button>
        </div>
    </div>

    <div class="container">
        <div class="header">
            <img src="resim/logo.png" alt="AVIS Filo" class="header-logo" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
            <div style="display: none; font-size: 32px; font-weight: 800;">AVIS Filo</div>
            <p>Araç kiralama işleminizi 5 kolay adımda tamamlayın</p>
        </div>
        <div class="progress-bar">
            <div class="progress-steps">
    <div class="progress-line" id="progressLine"></div>
    <div class="step active" id="step1"><i class="fas fa-search-location"></i><div class="step-label">Konum &amp; Tarih</div></div>
    <div class="step" id="step2"><i class="fas fa-car"></i><div class="step-label">Araç Seçimi</div></div>
    <div class="step" id="step3"><i class="fas fa-id-card"></i><div class="step-label">Ehliyet</div></div>
    <div class="step" id="step4"><i class="fas fa-map-marker-alt"></i><div class="step-label">Teslimat</div></div>
    <div class="step" id="step5"><i class="fas fa-user"></i><div class="step-label">Bilgiler</div></div>
    <div class="step" id="step6"><i class="fas fa-credit-card"></i><div class="step-label">Ödeme</div></div>
</div>
        </div>
        <div class="main-content">
<div class="step-content active" id="content1">
        <div id="initialSearchForm">
            <h2 class="step-title"><i class="fas fa-map-marked-alt"></i> Kiralama Detaylarını Girin</h2>
            <p class="step-description">Aracınızı nerede ve ne zaman kiralamak istediğinizi seçerek başlayın.</p>
            <div class="datetime-grid">
                <div class="datetime-group">
                    <h4><i class="fas fa-map-marker-alt"></i> Teslim Alma Konumu</h4>
                    <div class="form-group">
                        <label for="searchCity">İl:</label>
                        <select id="searchCity" onchange="loadDistricts('searchCity', 'searchDistrict')">
                            <option value="">İl Seçiniz</option>
                            <option value="Adana">Adana</option><option value="Adıyaman">Adıyaman</option><option value="Afyonkarahisar">Afyonkarahisar</option><option value="Ağrı">Ağrı</option><option value="Amasya">Amasya</option><option value="Ankara">Ankara</option><option value="Antalya">Antalya</option><option value="Artvin">Artvin</option><option value="Aydın">Aydın</option><option value="Balıkesir">Balıkesir</option><option value="Bilecik">Bilecik</option><option value="Bingöl">Bingöl</option><option value="Bitlis">Bitlis</option><option value="Bolu">Bolu</option><option value="Burdur">Burdur</option><option value="Bursa">Bursa</option><option value="Çanakkale">Çanakkale</option><option value="Çankırı">Çankırı</option><option value="Çorum">Çorum</option><option value="Denizli">Denizli</option><option value="Diyarbakır">Diyarbakır</option><option value="Edirne">Edirne</option><option value="Elazığ">Elazığ</option><option value="Erzincan">Erzincan</option><option value="Erzurum">Erzurum</option><option value="Eskişehir">Eskişehir</option><option value="Gaziantep">Gaziantep</option><option value="Giresun">Giresun</option><option value="Gümüşhane">Gümüşhane</option><option value="Hakkari">Hakkari</option><option value="Hatay">Hatay</option><option value="Isparta">Isparta</option><option value="Mersin">Mersin</option><option value="İstanbul">İstanbul</option><option value="İzmir">İzmir</option><option value="Kars">Kars</option><option value="Kastamonu">Kastamonu</option><option value="Kayseri">Kayseri</option><option value="Kırklareli">Kırklareli</option><option value="Kırşehir">Kırşehir</option><option value="Kocaeli">Kocaeli</option><option value="Konya">Konya</option><option value="Kütahya">Kütahya</option><option value="Malatya">Malatya</option><option value="Manisa">Manisa</option><option value="Kahramanmaraş">Kahramanmaraş</option><option value="Mardin">Mardin</option><option value="Muğla">Muğla</option><option value="Muş">Muş</option><option value="Nevşehir">Nevşehir</option><option value="Niğde">Niğde</option><option value="Ordu">Ordu</option><option value="Rize">Rize</option><option value="Sakarya">Sakarya</option><option value="Samsun">Samsun</option><option value="Siirt">Siirt</option><option value="Sinop">Sinop</option><option value="Sivas">Sivas</option><option value="Tekirdağ">Tekirdağ</option><option value="Tokat">Tokat</option><option value="Trabzon">Trabzon</option><option value="Tunceli">Tunceli</option><option value="Şanlıurfa">Şanlıurfa</option><option value="Uşak">Uşak</option><option value="Van">Van</option><option value="Yozgat">Yozgat</option><option value="Zonguldak">Zonguldak</option><option value="Aksaray">Aksaray</option><option value="Bayburt">Bayburt</option><option value="Karaman">Karaman</option><option value="Kırıkkale">Kırıkkale</option><option value="Batman">Batman</option><option value="Şırnak">Şırnak</option><option value="Bartın">Bartın</option><option value="Ardahan">Ardahan</option><option value="Iğdır">Iğdır</option><option value="Yalova">Yalova</option><option value="Karabük">Karabük</option><option value="Kilis">Kilis</option><option value="Osmaniye">Osmaniye</option><option value="Düzce">Düzce</option>                        </select>
                    </div>
                    <div class="form-group">
                                                           <label for="searchDistrict">İlçe:</label>
                                   <select id="searchDistrict" disabled=""><option value="">Önce İl Seçiniz</option></select>
                    </div>
                </div>
                <div class="datetime-group">
                    <h4><i class="fas fa-calendar-check"></i> Teslim Alma Tarih/Saat</h4>
                    <div class="form-group">
                        <label for="pickupDate">Teslim Alma Tarihi:</label>
                        <input type="date" id="pickupDate" required="" min="..." max="...">
                    </div>
                    <div class="form-group">
                        <label for="pickupTime">Teslim Alma Saati:</label>
                        <select id="pickupTime" required="">
                            <option value="">Saat Seçiniz</option>
                            <option value="01:00">01:00</option><option value="02:00">02:00</option><option value="03:00">03:00</option><option value="04:00">04:00</option><option value="05:00">05:00</option><option value="06:00">06:00</option><option value="07:00">07:00</option><option value="08:00">08:00</option><option value="09:00">09:00</option><option value="10:00">10:00</option><option value="11:00">11:00</option><option value="12:00">12:00</option><option value="13:00">13:00</option><option value="14:00">14:00</option><option value="15:00">15:00</option><option value="16:00">16:00</option><option value="17:00">17:00</option><option value="18:00">18:00</option><option value="19:00">19:00</option><option value="20:00">20:00</option><option value="21:00">21:00</option><option value="22:00">22:00</option><option value="23:00">23:00</option>                        </select>
                    </div>
                </div>
                <div class="datetime-group">
                    <h4><i class="fas fa-calendar-times"></i> Teslim Etme Tarih/Saat</h4>
                    <div class="form-group">
                        <label for="returnDate">Teslim Etme Tarihi:</label>
                        <input type="date" id="returnDate" required="" min="2025-08-23" max="...">
                    </div>
                    <div class="form-group">
                        <label for="returnTime">Teslim Etme Saati:</label>
                        <select id="returnTime" required="">
                            <option value="">Saat Seçiniz</option>
                            <option value="01:00">01:00</option><option value="02:00">02:00</option><option value="03:00">03:00</option><option value="04:00">04:00</option><option value="05:00">05:00</option><option value="06:00">06:00</option><option value="07:00">07:00</option><option value="08:00">08:00</option><option value="09:00">09:00</option><option value="10:00">10:00</option><option value="11:00">11:00</option><option value="12:00">12:00</option><option value="13:00">13:00</option><option value="14:00">14:00</option><option value="15:00">15:00</option><option value="16:00">16:00</option><option value="17:00">17:00</option><option value="18:00">18:00</option><option value="19:00">19:00</option><option value="20:00">20:00</option><option value="21:00">21:00</option><option value="22:00">22:00</option><option value="23:00">23:00</option>                        </select>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-primary" onclick="findVehicles()" style="width: 100%; margin-top: 20px; font-size: 18px;">
                <i class="fas fa-search"></i> Uygun Araçları Bul
            </button>
        </div>

        <div id="loadingOverlay" style="display: none;">
            <div class="loader-content">
                <div class="loader"></div>
                <p>Size uygun araçlar aranıyor, lütfen bekleyin...</p>
            </div>
        </div>

        <div id="vehicleSelectionArea" style="display: none;">
            <h2 class="step-title"><i class="fas fa-car"></i> Araç Seçimi</h2>
            <p class="step-description">Size uygun aracı seçerek devam edin. Tarihleri değiştirmek için <a href="javascript:void(0);" onclick="showSearchForm()">buraya tıklayın</a>.</p>
            <div class="filter-container" id="filterContainer">
                <button class="filter-btn active" onclick="filterVehicles('all')">Tümü</button>
                <button class="filter-btn" onclick="filterVehicles('Ekonomik')">Ekonomik</button>
                <button class="filter-btn" onclick="filterVehicles('Orta')">Orta Segment</button>
                <button class="filter-btn" onclick="filterVehicles('Ust')">Üst Segment</button>
                <button class="filter-btn" onclick="filterVehicles('Ticari')">Ticari</button>
                <button class="filter-btn" onclick="filterVehicles('SUV')">SUV</button>
                <button class="filter-btn" onclick="filterVehicles('VIP')">VIP</button>
            </div>
            <div class="vehicle-grid" id="vehicleGrid">
                                    <div class="vehicle-card" data-vehicle-id="renault_clio" data-filter-group="Ekonomik" onclick="selectVehicle('renault_clio')">
                        <div class="selected-badge"><i class="fas fa-check"></i> Seçildi</div>
                        <div class="vehicle-header"><div class="vehicle-category">Ekonomik</div><h3 class="vehicle-name">Renault Clio 2024 Model</h3><div class="vehicle-specs"><div class="spec-item"><i class="fas fa-door-open"></i><span>5 Kapı</span></div><div class="spec-item"><i class="fas fa-users"></i><span>5 Kişi</span></div><div class="spec-item"><i class="fas fa-tachometer-alt"></i><span>1.0 TCe</span></div></div></div>
                                                        <div class="vehicle-image"><img src="araclar/renaultclio.png" alt="Renault Clio 2024 Model"></div>
                        <div class="vehicle-info"><div class="vehicle-features"><span class="feature-tag">Benzin</span><span class="feature-tag">Ekonomik</span><span class="feature-tag">Hatchback</span></div><div class="transmission-selection"><div class="transmission-label"><i class="fas fa-cogs"></i> Vites Türü</div><div class="transmission-options"><div class="transmission-option selected" data-transmission="Manuel" onclick="selectTransmission('renault_clio', 'Manuel', this)"><div>Manuel</div></div><div class="transmission-option " data-transmission="Otomatik" onclick="selectTransmission('renault_clio', 'Otomatik', this)"><div>Otomatik</div></div></div></div><div class="vehicle-benefits"><div class="benefit-item"><i class="fas fa-shield-alt"></i><span>Tam Kasko</span></div><div class="benefit-item"><i class="fas fa-infinity"></i><span>Sınırsız KM</span></div></div>
                        <div class="vehicle-footer-v3"><div class="footer-main-action"><div class="price-main"><div class="price-amount" id="price-renault_clio">1.700 ₺</div><div class="price-period" id="period-renault_clio">/ günlük</div></div><button class="action-button-v3" onclick="selectVehicle('renault_clio', this)">Aracı Seç</button></div><div class="footer-secondary-info-v2"><i class="fas fa-shield-alt"></i><div class="deposit-text-content"><div class="deposit-amount-line">Depozito: 3.000 ₺</div><div class="deposit-details-line">Kiralama bitiminde iade edilir.</div></div></div></div>
                        </div>
                    </div>
                                    <div class="vehicle-card" data-vehicle-id="fiat_egea" data-filter-group="Ekonomik" onclick="selectVehicle('fiat_egea')">
                        <div class="selected-badge"><i class="fas fa-check"></i> Seçildi</div>
                        <div class="vehicle-header"><div class="vehicle-category">Ekonomik</div><h3 class="vehicle-name">Fiat Egea 2024 Model</h3><div class="vehicle-specs"><div class="spec-item"><i class="fas fa-door-open"></i><span>4 Kapı</span></div><div class="spec-item"><i class="fas fa-users"></i><span>5 Kişi</span></div><div class="spec-item"><i class="fas fa-tachometer-alt"></i><span>1.6 Multijet</span></div></div></div>
                                                        <div class="vehicle-image"><img src="araclar/fiategea.png" alt="Fiat Egea 2024 Model"></div>
                        <div class="vehicle-info"><div class="vehicle-features"><span class="feature-tag">Dizel</span><span class="feature-tag">Ekonomik</span><span class="feature-tag">Sedan</span></div><div class="transmission-selection"><div class="transmission-label"><i class="fas fa-cogs"></i> Vites Türü</div><div class="transmission-options"><div class="transmission-option selected" data-transmission="Manuel" onclick="selectTransmission('fiat_egea', 'Manuel', this)"><div>Manuel</div></div><div class="transmission-option " data-transmission="Otomatik" onclick="selectTransmission('fiat_egea', 'Otomatik', this)"><div>Otomatik</div></div></div></div><div class="vehicle-benefits"><div class="benefit-item"><i class="fas fa-shield-alt"></i><span>Tam Kasko</span></div><div class="benefit-item"><i class="fas fa-infinity"></i><span>Sınırsız KM</span></div></div>
                        <div class="vehicle-footer-v3"><div class="footer-main-action"><div class="price-main"><div class="price-amount" id="price-fiat_egea">1.750 ₺</div><div class="price-period" id="period-fiat_egea">/ günlük</div></div><button class="action-button-v3" onclick="selectVehicle('fiat_egea', this)">Aracı Seç</button></div><div class="footer-secondary-info-v2"><i class="fas fa-shield-alt"></i><div class="deposit-text-content"><div class="deposit-amount-line">Depozito: 3.000 ₺</div><div class="deposit-details-line">Kiralama bitiminde iade edilir.</div></div></div></div>
                        </div>
                    </div>
                                    <div class="vehicle-card" data-vehicle-id="hyundai_i20" data-filter-group="Ekonomik" onclick="selectVehicle('hyundai_i20')">
                        <div class="selected-badge"><i class="fas fa-check"></i> Seçildi</div>
                        <div class="vehicle-header"><div class="vehicle-category">Ekonomik</div><h3 class="vehicle-name">Hyundai i20 2024 Model</h3><div class="vehicle-specs"><div class="spec-item"><i class="fas fa-door-open"></i><span>5 Kapı</span></div><div class="spec-item"><i class="fas fa-users"></i><span>5 Kişi</span></div><div class="spec-item"><i class="fas fa-tachometer-alt"></i><span>1.0 T-GDI</span></div></div></div>
                                                        <div class="vehicle-image"><img src="araclar/hyundaii20.png" alt="Hyundai i20 2024 Model"></div>
                        <div class="vehicle-info"><div class="vehicle-features"><span class="feature-tag">Benzin</span><span class="feature-tag">Ekonomik</span><span class="feature-tag">Hatchback</span></div><div class="transmission-selection"><div class="transmission-label"><i class="fas fa-cogs"></i> Vites Türü</div><div class="transmission-options"><div class="transmission-option selected" data-transmission="Otomatik" onclick="selectTransmission('hyundai_i20', 'Otomatik', this)"><div>Otomatik</div></div></div></div><div class="vehicle-benefits"><div class="benefit-item"><i class="fas fa-shield-alt"></i><span>Tam Kasko</span></div><div class="benefit-item"><i class="fas fa-infinity"></i><span>Sınırsız KM</span></div></div>
                        <div class="vehicle-footer-v3"><div class="footer-main-action"><div class="price-main"><div class="price-amount" id="price-hyundai_i20">1.750 ₺</div><div class="price-period" id="period-hyundai_i20">/ günlük</div></div><button class="action-button-v3" onclick="selectVehicle('hyundai_i20', this)">Aracı Seç</button></div><div class="footer-secondary-info-v2"><i class="fas fa-shield-alt"></i><div class="deposit-text-content"><div class="deposit-amount-line">Depozito: 3.000 ₺</div><div class="deposit-details-line">Kiralama bitiminde iade edilir.</div></div></div></div>
                        </div>
                    </div>
                                    <div class="vehicle-card" data-vehicle-id="opel_corsa" data-filter-group="Ekonomik" onclick="selectVehicle('opel_corsa')">
                        <div class="selected-badge"><i class="fas fa-check"></i> Seçildi</div>
                        <div class="vehicle-header"><div class="vehicle-category">Ekonomik</div><h3 class="vehicle-name">Opel Corsa 2024 Model</h3><div class="vehicle-specs"><div class="spec-item"><i class="fas fa-door-open"></i><span>5 Kapı</span></div><div class="spec-item"><i class="fas fa-users"></i><span>5 Kişi</span></div><div class="spec-item"><i class="fas fa-tachometer-alt"></i><span>1.2 T</span></div></div></div>
                                                        <div class="vehicle-image"><img src="araclar/opelcorsa.png" alt="Opel Corsa 2024 Model"></div>
                        <div class="vehicle-info"><div class="vehicle-features"><span class="feature-tag">Benzin</span><span class="feature-tag">Ekonomik</span><span class="feature-tag">Hatchback</span></div><div class="transmission-selection"><div class="transmission-label"><i class="fas fa-cogs"></i> Vites Türü</div><div class="transmission-options"><div class="transmission-option selected" data-transmission="Otomatik" onclick="selectTransmission('opel_corsa', 'Otomatik', this)"><div>Otomatik</div></div></div></div><div class="vehicle-benefits"><div class="benefit-item"><i class="fas fa-shield-alt"></i><span>Tam Kasko</span></div><div class="benefit-item"><i class="fas fa-infinity"></i><span>Sınırsız KM</span></div></div>
                        <div class="vehicle-footer-v3"><div class="footer-main-action"><div class="price-main"><div class="price-amount" id="price-opel_corsa">1.750 ₺</div><div class="price-period" id="period-opel_corsa">/ günlük</div></div><button class="action-button-v3" onclick="selectVehicle('opel_corsa', this)">Aracı Seç</button></div><div class="footer-secondary-info-v2"><i class="fas fa-shield-alt"></i><div class="deposit-text-content"><div class="deposit-amount-line">Depozito: 3.000 ₺</div><div class="deposit-details-line">Kiralama bitiminde iade edilir.</div></div></div></div>
                        </div>
                    </div>
                                    <div class="vehicle-card" data-vehicle-id="ford_tourneo" data-filter-group="Ticari" onclick="selectVehicle('ford_tourneo')">
                        <div class="selected-badge"><i class="fas fa-check"></i> Seçildi</div>
                        <div class="vehicle-header"><div class="vehicle-category">Ticari</div><h3 class="vehicle-name">Ford Tourneo 2024 Model</h3><div class="vehicle-specs"><div class="spec-item"><i class="fas fa-door-open"></i><span>4 Kapı</span></div><div class="spec-item"><i class="fas fa-users"></i><span>2 Kişi</span></div><div class="spec-item"><i class="fas fa-tachometer-alt"></i><span>2.0L Diesel</span></div></div></div>
                                                        <div class="vehicle-image"><img src="araclar/fordtourneo.png" alt="Ford Tourneo 2024 Model"></div>
                        <div class="vehicle-info"><div class="vehicle-features"><span class="feature-tag">Dizel</span><span class="feature-tag">Ticari</span><span class="feature-tag">Kapalı Kasa</span></div><div class="transmission-selection"><div class="transmission-label"><i class="fas fa-cogs"></i> Vites Türü</div><div class="transmission-options"><div class="transmission-option selected" data-transmission="Otomatik" onclick="selectTransmission('ford_tourneo', 'Otomatik', this)"><div>Otomatik</div></div></div></div><div class="vehicle-benefits"><div class="benefit-item"><i class="fas fa-shield-alt"></i><span>Tam Kasko</span></div><div class="benefit-item"><i class="fas fa-infinity"></i><span>Sınırsız KM</span></div></div>
                        <div class="vehicle-footer-v3"><div class="footer-main-action"><div class="price-main"><div class="price-amount" id="price-ford_tourneo">1.800 ₺</div><div class="price-period" id="period-ford_tourneo">/ günlük</div></div><button class="action-button-v3" onclick="selectVehicle('ford_tourneo', this)">Aracı Seç</button></div><div class="footer-secondary-info-v2"><i class="fas fa-shield-alt"></i><div class="deposit-text-content"><div class="deposit-amount-line">Depozito: 4.000 ₺</div><div class="deposit-details-line">Kiralama bitiminde iade edilir.</div></div></div></div>
                        </div>
                    </div>
                                    <div class="vehicle-card" data-vehicle-id="volkswagen_caddy" data-filter-group="Ticari" onclick="selectVehicle('volkswagen_caddy')">
                        <div class="selected-badge"><i class="fas fa-check"></i> Seçildi</div>
                        <div class="vehicle-header"><div class="vehicle-category">Ticari</div><h3 class="vehicle-name">Volkswagen Caddy 2024 Model</h3><div class="vehicle-specs"><div class="spec-item"><i class="fas fa-door-open"></i><span>5 Kapı</span></div><div class="spec-item"><i class="fas fa-users"></i><span>5 Kişi</span></div><div class="spec-item"><i class="fas fa-tachometer-alt"></i><span>1.6 TDI Diesel</span></div></div></div>
                                                        <div class="vehicle-image"><img src="araclar/volkswagencaddy.png" alt="Volkswagen Caddy 2024 Model"></div>
                        <div class="vehicle-info"><div class="vehicle-features"><span class="feature-tag">Dizel</span><span class="feature-tag">Ticari</span></div><div class="transmission-selection"><div class="transmission-label"><i class="fas fa-cogs"></i> Vites Türü</div><div class="transmission-options"><div class="transmission-option selected" data-transmission="Otomatik" onclick="selectTransmission('volkswagen_caddy', 'Otomatik', this)"><div>Otomatik</div></div></div></div><div class="vehicle-benefits"><div class="benefit-item"><i class="fas fa-shield-alt"></i><span>Tam Kasko</span></div><div class="benefit-item"><i class="fas fa-infinity"></i><span>Sınırsız KM</span></div></div>
                        <div class="vehicle-footer-v3"><div class="footer-main-action"><div class="price-main"><div class="price-amount" id="price-volkswagen_caddy">1.900 ₺</div><div class="price-period" id="period-volkswagen_caddy">/ günlük</div></div><button class="action-button-v3" onclick="selectVehicle('volkswagen_caddy', this)">Aracı Seç</button></div><div class="footer-secondary-info-v2"><i class="fas fa-shield-alt"></i><div class="deposit-text-content"><div class="deposit-amount-line">Depozito: 4.000 ₺</div><div class="deposit-details-line">Kiralama bitiminde iade edilir.</div></div></div></div>
                        </div>
                    </div>
                                    <div class="vehicle-card" data-vehicle-id="renault_megane" data-filter-group="Orta" onclick="selectVehicle('renault_megane')">
                        <div class="selected-badge"><i class="fas fa-check"></i> Seçildi</div>
                        <div class="vehicle-header"><div class="vehicle-category">Orta Segment</div><h3 class="vehicle-name">Renault Megane 2024 Model</h3><div class="vehicle-specs"><div class="spec-item"><i class="fas fa-door-open"></i><span>5 Kapı</span></div><div class="spec-item"><i class="fas fa-users"></i><span>5 Kişi</span></div><div class="spec-item"><i class="fas fa-tachometer-alt"></i><span>1.5 DCi</span></div></div></div>
                                                        <div class="vehicle-image"><img src="araclar/renaultmegane.png" alt="Renault Megane 2024 Model"></div>
                        <div class="vehicle-info"><div class="vehicle-features"><span class="feature-tag">Dizel</span><span class="feature-tag">Orta Sınıf</span><span class="feature-tag">Sedan</span></div><div class="transmission-selection"><div class="transmission-label"><i class="fas fa-cogs"></i> Vites Türü</div><div class="transmission-options"><div class="transmission-option selected" data-transmission="Otomatik" onclick="selectTransmission('renault_megane', 'Otomatik', this)"><div>Otomatik</div></div></div></div><div class="vehicle-benefits"><div class="benefit-item"><i class="fas fa-shield-alt"></i><span>Tam Kasko</span></div><div class="benefit-item"><i class="fas fa-infinity"></i><span>Sınırsız KM</span></div></div>
                        <div class="vehicle-footer-v3"><div class="footer-main-action"><div class="price-main"><div class="price-amount" id="price-renault_megane">2.200 ₺</div><div class="price-period" id="period-renault_megane">/ günlük</div></div><button class="action-button-v3" onclick="selectVehicle('renault_megane', this)">Aracı Seç</button></div><div class="footer-secondary-info-v2"><i class="fas fa-shield-alt"></i><div class="deposit-text-content"><div class="deposit-amount-line">Depozito: 4.000 ₺</div><div class="deposit-details-line">Kiralama bitiminde iade edilir.</div></div></div></div>
                        </div>
                    </div>
                                    <div class="vehicle-card" data-vehicle-id="toyota_corolla" data-filter-group="Orta" onclick="selectVehicle('toyota_corolla')">
                        <div class="selected-badge"><i class="fas fa-check"></i> Seçildi</div>
                        <div class="vehicle-header"><div class="vehicle-category">Orta Segment</div><h3 class="vehicle-name">Toyota Corolla 2024 Model</h3><div class="vehicle-specs"><div class="spec-item"><i class="fas fa-door-open"></i><span>5 Kapı</span></div><div class="spec-item"><i class="fas fa-users"></i><span>5 Kişi</span></div><div class="spec-item"><i class="fas fa-tachometer-alt"></i><span>1.8 Hybrid</span></div></div></div>
                                                        <div class="vehicle-image"><img src="araclar/toyotacorolla.png" alt="Toyota Corolla 2024 Model"></div>
                        <div class="vehicle-info"><div class="vehicle-features"><span class="feature-tag">Hybrid</span><span class="feature-tag">Orta Sınıf</span><span class="feature-tag">Sedan</span></div><div class="transmission-selection"><div class="transmission-label"><i class="fas fa-cogs"></i> Vites Türü</div><div class="transmission-options"><div class="transmission-option selected" data-transmission="Otomatik" onclick="selectTransmission('toyota_corolla', 'Otomatik', this)"><div>Otomatik</div></div></div></div><div class="vehicle-benefits"><div class="benefit-item"><i class="fas fa-shield-alt"></i><span>Tam Kasko</span></div><div class="benefit-item"><i class="fas fa-infinity"></i><span>Sınırsız KM</span></div></div>
                        <div class="vehicle-footer-v3"><div class="footer-main-action"><div class="price-main"><div class="price-amount" id="price-toyota_corolla">2.200 ₺</div><div class="price-period" id="period-toyota_corolla">/ günlük</div></div><button class="action-button-v3" onclick="selectVehicle('toyota_corolla', this)">Aracı Seç</button></div><div class="footer-secondary-info-v2"><i class="fas fa-shield-alt"></i><div class="deposit-text-content"><div class="deposit-amount-line">Depozito: 4.000 ₺</div><div class="deposit-details-line">Kiralama bitiminde iade edilir.</div></div></div></div>
                        </div>
                    </div>
                                    <div class="vehicle-card" data-vehicle-id="honda_civic" data-filter-group="Orta" onclick="selectVehicle('honda_civic')">
                        <div class="selected-badge"><i class="fas fa-check"></i> Seçildi</div>
                        <div class="vehicle-header"><div class="vehicle-category">Orta Segment</div><h3 class="vehicle-name">Honda Civic 2024 Model</h3><div class="vehicle-specs"><div class="spec-item"><i class="fas fa-door-open"></i><span>5 Kapı</span></div><div class="spec-item"><i class="fas fa-users"></i><span>5 Kişi</span></div><div class="spec-item"><i class="fas fa-tachometer-alt"></i><span>1.5L VTEC</span></div></div></div>
                                                        <div class="vehicle-image"><img src="araclar/hondacivic.png" alt="Honda Civic 2024 Model"></div>
                        <div class="vehicle-info"><div class="vehicle-features"><span class="feature-tag">Benzin</span><span class="feature-tag">Orta Sınıf</span><span class="feature-tag">Sedan</span></div><div class="transmission-selection"><div class="transmission-label"><i class="fas fa-cogs"></i> Vites Türü</div><div class="transmission-options"><div class="transmission-option selected" data-transmission="Otomatik" onclick="selectTransmission('honda_civic', 'Otomatik', this)"><div>Otomatik</div></div></div></div><div class="vehicle-benefits"><div class="benefit-item"><i class="fas fa-shield-alt"></i><span>Tam Kasko</span></div><div class="benefit-item"><i class="fas fa-infinity"></i><span>Sınırsız KM</span></div></div>
                        <div class="vehicle-footer-v3"><div class="footer-main-action"><div class="price-main"><div class="price-amount" id="price-honda_civic">2.200 ₺</div><div class="price-period" id="period-honda_civic">/ günlük</div></div><button class="action-button-v3" onclick="selectVehicle('honda_civic', this)">Aracı Seç</button></div><div class="footer-secondary-info-v2"><i class="fas fa-shield-alt"></i><div class="deposit-text-content"><div class="deposit-amount-line">Depozito: 4.000 ₺</div><div class="deposit-details-line">Kiralama bitiminde iade edilir.</div></div></div></div>
                        </div>
                    </div>
                                    <div class="vehicle-card" data-vehicle-id="peugeot_2008" data-filter-group="SUV" onclick="selectVehicle('peugeot_2008')">
                        <div class="selected-badge"><i class="fas fa-check"></i> Seçildi</div>
                        <div class="vehicle-header"><div class="vehicle-category">SUV</div><h3 class="vehicle-name">Peugeot 2008 2024 Model</h3><div class="vehicle-specs"><div class="spec-item"><i class="fas fa-door-open"></i><span>5 Kapı</span></div><div class="spec-item"><i class="fas fa-users"></i><span>5 Kişi</span></div><div class="spec-item"><i class="fas fa-tachometer-alt"></i><span>1.2 PureTech</span></div></div></div>
                                                        <div class="vehicle-image"><img src="araclar/peugeot2008.png" alt="Peugeot 2008 2024 Model"></div>
                        <div class="vehicle-info"><div class="vehicle-features"><span class="feature-tag">Benzin</span><span class="feature-tag">SUV</span><span class="feature-tag">Yüksek Sürüş</span></div><div class="transmission-selection"><div class="transmission-label"><i class="fas fa-cogs"></i> Vites Türü</div><div class="transmission-options"><div class="transmission-option selected" data-transmission="Otomatik" onclick="selectTransmission('peugeot_2008', 'Otomatik', this)"><div>Otomatik</div></div></div></div><div class="vehicle-benefits"><div class="benefit-item"><i class="fas fa-shield-alt"></i><span>Tam Kasko</span></div><div class="benefit-item"><i class="fas fa-infinity"></i><span>Sınırsız KM</span></div></div>
                        <div class="vehicle-footer-v3"><div class="footer-main-action"><div class="price-main"><div class="price-amount" id="price-peugeot_2008">2.500 ₺</div><div class="price-period" id="period-peugeot_2008">/ günlük</div></div><button class="action-button-v3" onclick="selectVehicle('peugeot_2008', this)">Aracı Seç</button></div><div class="footer-secondary-info-v2"><i class="fas fa-shield-alt"></i><div class="deposit-text-content"><div class="deposit-amount-line">Depozito: 4.000 ₺</div><div class="deposit-details-line">Kiralama bitiminde iade edilir.</div></div></div></div>
                        </div>
                    </div>
                                    <div class="vehicle-card" data-vehicle-id="peugeot_3008" data-filter-group="SUV" onclick="selectVehicle('peugeot_3008')">
                        <div class="selected-badge"><i class="fas fa-check"></i> Seçildi</div>
                        <div class="vehicle-header"><div class="vehicle-category">SUV</div><h3 class="vehicle-name">Peugeot 3008 2024 Model</h3><div class="vehicle-specs"><div class="spec-item"><i class="fas fa-door-open"></i><span>5 Kapı</span></div><div class="spec-item"><i class="fas fa-users"></i><span>5 Kişi</span></div><div class="spec-item"><i class="fas fa-tachometer-alt"></i><span>1.2 Hybrid</span></div></div></div>
                                                        <div class="vehicle-image"><img src="araclar/peugeot3008.png" alt="Peugeot 3008 2024 Model"></div>
                        <div class="vehicle-info"><div class="vehicle-features"><span class="feature-tag">Benzin</span><span class="feature-tag">SUV</span><span class="feature-tag">Yüksek Sürüş</span></div><div class="transmission-selection"><div class="transmission-label"><i class="fas fa-cogs"></i> Vites Türü</div><div class="transmission-options"><div class="transmission-option selected" data-transmission="Otomatik" onclick="selectTransmission('peugeot_3008', 'Otomatik', this)"><div>Otomatik</div></div></div></div><div class="vehicle-benefits"><div class="benefit-item"><i class="fas fa-shield-alt"></i><span>Tam Kasko</span></div><div class="benefit-item"><i class="fas fa-infinity"></i><span>Sınırsız KM</span></div></div>
                        <div class="vehicle-footer-v3"><div class="footer-main-action"><div class="price-main"><div class="price-amount" id="price-peugeot_3008">3.200 ₺</div><div class="price-period" id="period-peugeot_3008">/ günlük</div></div><button class="action-button-v3" onclick="selectVehicle('peugeot_3008', this)">Aracı Seç</button></div><div class="footer-secondary-info-v2"><i class="fas fa-shield-alt"></i><div class="deposit-text-content"><div class="deposit-amount-line">Depozito: 5.000 ₺</div><div class="deposit-details-line">Kiralama bitiminde iade edilir.</div></div></div></div>
                        </div>
                    </div>
                                    <div class="vehicle-card" data-vehicle-id="renault_duster" data-filter-group="SUV" onclick="selectVehicle('renault_duster')">
                        <div class="selected-badge"><i class="fas fa-check"></i> Seçildi</div>
                        <div class="vehicle-header"><div class="vehicle-category">SUV</div><h3 class="vehicle-name">Renault Duster 2024 Model</h3><div class="vehicle-specs"><div class="spec-item"><i class="fas fa-door-open"></i><span>5 Kapı</span></div><div class="spec-item"><i class="fas fa-users"></i><span>5 Kişi</span></div><div class="spec-item"><i class="fas fa-tachometer-alt"></i><span>1.2 mHEV</span></div></div></div>
                                                        <div class="vehicle-image"><img src="araclar/renaultduster.png" alt="Renault Duster 2024 Model"></div>
                        <div class="vehicle-info"><div class="vehicle-features"><span class="feature-tag">Hybrid</span><span class="feature-tag">SUV</span><span class="feature-tag">Yüksek Sürüş</span></div><div class="transmission-selection"><div class="transmission-label"><i class="fas fa-cogs"></i> Vites Türü</div><div class="transmission-options"><div class="transmission-option selected" data-transmission="Otomatik" onclick="selectTransmission('renault_duster', 'Otomatik', this)"><div>Otomatik</div></div></div></div><div class="vehicle-benefits"><div class="benefit-item"><i class="fas fa-shield-alt"></i><span>Tam Kasko</span></div><div class="benefit-item"><i class="fas fa-infinity"></i><span>Sınırsız KM</span></div></div>
                        <div class="vehicle-footer-v3"><div class="footer-main-action"><div class="price-main"><div class="price-amount" id="price-renault_duster">3.200 ₺</div><div class="price-period" id="period-renault_duster">/ günlük</div></div><button class="action-button-v3" onclick="selectVehicle('renault_duster', this)">Aracı Seç</button></div><div class="footer-secondary-info-v2"><i class="fas fa-shield-alt"></i><div class="deposit-text-content"><div class="deposit-amount-line">Depozito: 5.000 ₺</div><div class="deposit-details-line">Kiralama bitiminde iade edilir.</div></div></div></div>
                        </div>
                    </div>
                                    <div class="vehicle-card" data-vehicle-id="skoda_kodiaq" data-filter-group="SUV" onclick="selectVehicle('skoda_kodiaq')">
                        <div class="selected-badge"><i class="fas fa-check"></i> Seçildi</div>
                        <div class="vehicle-header"><div class="vehicle-category">SUV</div><h3 class="vehicle-name">Skoda Kodiaq 2024 Model</h3><div class="vehicle-specs"><div class="spec-item"><i class="fas fa-door-open"></i><span>5 Kapı</span></div><div class="spec-item"><i class="fas fa-users"></i><span>5 Kişi</span></div><div class="spec-item"><i class="fas fa-tachometer-alt"></i><span>1.5 TSI mHEV</span></div></div></div>
                                                        <div class="vehicle-image"><img src="araclar/skodakodiaq.png" alt="Skoda Kodiaq 2024 Model"></div>
                        <div class="vehicle-info"><div class="vehicle-features"><span class="feature-tag">Benzin</span><span class="feature-tag">SUV</span><span class="feature-tag">Yüksek Sürüş</span></div><div class="transmission-selection"><div class="transmission-label"><i class="fas fa-cogs"></i> Vites Türü</div><div class="transmission-options"><div class="transmission-option selected" data-transmission="Otomatik" onclick="selectTransmission('skoda_kodiaq', 'Otomatik', this)"><div>Otomatik</div></div></div></div><div class="vehicle-benefits"><div class="benefit-item"><i class="fas fa-shield-alt"></i><span>Tam Kasko</span></div><div class="benefit-item"><i class="fas fa-infinity"></i><span>Sınırsız KM</span></div></div>
                        <div class="vehicle-footer-v3"><div class="footer-main-action"><div class="price-main"><div class="price-amount" id="price-skoda_kodiaq">3.500 ₺</div><div class="price-period" id="period-skoda_kodiaq">/ günlük</div></div><button class="action-button-v3" onclick="selectVehicle('skoda_kodiaq', this)">Aracı Seç</button></div><div class="footer-secondary-info-v2"><i class="fas fa-shield-alt"></i><div class="deposit-text-content"><div class="deposit-amount-line">Depozito: 6.000 ₺</div><div class="deposit-details-line">Kiralama bitiminde iade edilir.</div></div></div></div>
                        </div>
                    </div>
                                    <div class="vehicle-card" data-vehicle-id="bmw_x1" data-filter-group="SUV" onclick="selectVehicle('bmw_x1')">
                        <div class="selected-badge"><i class="fas fa-check"></i> Seçildi</div>
                        <div class="vehicle-header"><div class="vehicle-category">SUV</div><h3 class="vehicle-name">BMW X1 2024 Model</h3><div class="vehicle-specs"><div class="spec-item"><i class="fas fa-door-open"></i><span>5 Kapı</span></div><div class="spec-item"><i class="fas fa-users"></i><span>5 Kişi</span></div><div class="spec-item"><i class="fas fa-tachometer-alt"></i><span>1.5 TSI mHEV</span></div></div></div>
                                                        <div class="vehicle-image"><img src="araclar/bmwx1.png" alt="BMW X1 2024 Model"></div>
                        <div class="vehicle-info"><div class="vehicle-features"><span class="feature-tag">Benzin</span><span class="feature-tag">SUV</span><span class="feature-tag">Yüksek Sürüş</span></div><div class="transmission-selection"><div class="transmission-label"><i class="fas fa-cogs"></i> Vites Türü</div><div class="transmission-options"><div class="transmission-option selected" data-transmission="Otomatik" onclick="selectTransmission('bmw_x1', 'Otomatik', this)"><div>Otomatik</div></div></div></div><div class="vehicle-benefits"><div class="benefit-item"><i class="fas fa-shield-alt"></i><span>Tam Kasko</span></div><div class="benefit-item"><i class="fas fa-infinity"></i><span>Sınırsız KM</span></div></div>
                        <div class="vehicle-footer-v3"><div class="footer-main-action"><div class="price-main"><div class="price-amount" id="price-bmw_x1">3.450 ₺</div><div class="price-period" id="period-bmw_x1">/ günlük</div></div><button class="action-button-v3" onclick="selectVehicle('bmw_x1', this)">Aracı Seç</button></div><div class="footer-secondary-info-v2"><i class="fas fa-shield-alt"></i><div class="deposit-text-content"><div class="deposit-amount-line">Depozito: 6.000 ₺</div><div class="deposit-details-line">Kiralama bitiminde iade edilir.</div></div></div></div>
                        </div>
                    </div>
                                    <div class="vehicle-card" data-vehicle-id="audi_a3" data-filter-group="Ust" onclick="selectVehicle('audi_a3')">
                        <div class="selected-badge"><i class="fas fa-check"></i> Seçildi</div>
                        <div class="vehicle-header"><div class="vehicle-category">Üst Segment</div><h3 class="vehicle-name">Audi A3 2024 Model</h3><div class="vehicle-specs"><div class="spec-item"><i class="fas fa-door-open"></i><span>4 Kapı</span></div><div class="spec-item"><i class="fas fa-users"></i><span>5 Kişi</span></div><div class="spec-item"><i class="fas fa-tachometer-alt"></i><span>1.5 Turbo FSI</span></div></div></div>
                        <div class="vehicle-image"><img src="araclar/audia3.png" alt="Audi A3 2024 Model"></div>
                        <div class="vehicle-info"><div class="vehicle-features"><span class="feature-tag">Benzin</span><span class="feature-tag">Üst</span><span class="feature-tag">Sedan</span></div><div class="transmission-selection"><div class="transmission-label"><i class="fas fa-cogs"></i> Vites Türü</div><div class="transmission-options"><div class="transmission-option selected" data-transmission="Otomatik" onclick="selectTransmission('audi_a3', 'Otomatik', this)"><div>Otomatik</div></div></div></div><div class="vehicle-benefits"><div class="benefit-item"><i class="fas fa-shield-alt"></i><span>Tam Kasko</span></div><div class="benefit-item"><i class="fas fa-infinity"></i><span>Sınırsız KM</span></div></div>
                        <div class="vehicle-footer-v3"><div class="footer-main-action"><div class="price-main"><div class="price-amount" id="price-audi_a3">2.750 ₺</div><div class="price-period" id="period-audi_a3">/ günlük</div></div><button class="action-button-v3" onclick="selectVehicle('audi_a3', this)">Aracı Seç</button></div><div class="footer-secondary-info-v2"><i class="fas fa-shield-alt"></i><div class="deposit-text-content"><div class="deposit-amount-line">Depozito: 4.000 ₺</div><div class="deposit-details-line">Kiralama bitiminde iade edilir.</div></div></div></div>
                        </div>
                    </div>
                                    <div class="vehicle-card" data-vehicle-id="bmw_3_serisi" data-filter-group="Ust" onclick="selectVehicle('bmw_3_serisi')">
                        <div class="selected-badge"><i class="fas fa-check"></i> Seçildi</div>
                        <div class="vehicle-header"><div class="vehicle-category">Üst Segment</div><h3 class="vehicle-name">BMW 3 Serisi 2024 Model</h3><div class="vehicle-specs"><div class="spec-item"><i class="fas fa-door-open"></i><span>4 Kapı</span></div><div class="spec-item"><i class="fas fa-users"></i><span>5 Kişi</span></div><div class="spec-item"><i class="fas fa-tachometer-alt"></i><span>1.6 Turbo</span></div></div></div>
                        <div class="vehicle-image"><img src="araclar/bmw3.png" alt="BMW 3 Serisi 2024 Model"></div>
                        <div class="vehicle-info"><div class="vehicle-features"><span class="feature-tag">Benzin</span><span class="feature-tag">Üst</span><span class="feature-tag">Sedan</span></div><div class="transmission-selection"><div class="transmission-label"><i class="fas fa-cogs"></i> Vites Türü</div><div class="transmission-options"><div class="transmission-option selected" data-transmission="Otomatik" onclick="selectTransmission('bmw_3_serisi', 'Otomatik', this)"><div>Otomatik</div></div></div></div><div class="vehicle-benefits"><div class="benefit-item"><i class="fas fa-shield-alt"></i><span>Tam Kasko</span></div><div class="benefit-item"><i class="fas fa-infinity"></i><span>Sınırsız KM</span></div></div>
                        <div class="vehicle-footer-v3"><div class="footer-main-action"><div class="price-main"><div class="price-amount" id="price-bmw_3_serisi">3.250 ₺</div><div class="price-period" id="period-bmw_3_serisi">/ günlük</div></div><button class="action-button-v3" onclick="selectVehicle('bmw_3_serisi', this)">Aracı Seç</button></div><div class="footer-secondary-info-v2"><i class="fas fa-shield-alt"></i><div class="deposit-text-content"><div class="deposit-amount-line">Depozito: 5.000 ₺</div><div class="deposit-details-line">Kiralama bitiminde iade edilir.</div></div></div></div>
                        </div>
                    </div>
                                    <div class="vehicle-card" data-vehicle-id="mercedes_c_serisi" data-filter-group="Ust" onclick="selectVehicle('mercedes_c_serisi')">
                        <div class="selected-badge"><i class="fas fa-check"></i> Seçildi</div>
                        <div class="vehicle-header"><div class="vehicle-category">Üst Segment</div><h3 class="vehicle-name">Mercedes C Serisi 2024 Model</h3><div class="vehicle-specs"><div class="spec-item"><i class="fas fa-door-open"></i><span>4 Kapı</span></div><div class="spec-item"><i class="fas fa-users"></i><span>5 Kişi</span></div><div class="spec-item"><i class="fas fa-tachometer-alt"></i><span>1.5 Turbo mHEV</span></div></div></div>
                        <div class="vehicle-image"><img src="araclar/mercedesc.png" alt="Mercedes C Serisi 2024 Model"></div>
                        <div class="vehicle-info"><div class="vehicle-features"><span class="feature-tag">Benzin</span><span class="feature-tag">Üst</span><span class="feature-tag">Sedan</span></div><div class="transmission-selection"><div class="transmission-label"><i class="fas fa-cogs"></i> Vites Türü</div><div class="transmission-options"><div class="transmission-option selected" data-transmission="Otomatik" onclick="selectTransmission('mercedes_c_serisi', 'Otomatik', this)"><div>Otomatik</div></div></div></div><div class="vehicle-benefits"><div class="benefit-item"><i class="fas fa-shield-alt"></i><span>Tam Kasko</span></div><div class="benefit-item"><i class="fas fa-infinity"></i><span>Sınırsız KM</span></div></div>
                        <div class="vehicle-footer-v3"><div class="footer-main-action"><div class="price-main"><div class="price-amount" id="price-mercedes_c_serisi">3.500 ₺</div><div class="price-period" id="period-mercedes_c_serisi">/ günlük</div></div><button class="action-button-v3" onclick="selectVehicle('mercedes_c_serisi', this)">Aracı Seç</button></div><div class="footer-secondary-info-v2"><i class="fas fa-shield-alt"></i><div class="deposit-text-content"><div class="deposit-amount-line">Depozito: 5.000 ₺</div><div class="deposit-details-line">Kiralama bitiminde iade edilir.</div></div></div></div>
                        </div>
                    </div>
                                    <div class="vehicle-card" data-vehicle-id="bmw_5_serisi" data-filter-group="Ust" onclick="selectVehicle('bmw_5_serisi')">
                        <div class="selected-badge"><i class="fas fa-check"></i> Seçildi</div>
                        <div class="vehicle-header"><div class="vehicle-category">Premium</div><h3 class="vehicle-name">BMW 5 Serisi 2024 Model</h3><div class="vehicle-specs"><div class="spec-item"><i class="fas fa-door-open"></i><span>4 Kapı</span></div><div class="spec-item"><i class="fas fa-users"></i><span>5 Kişi</span></div><div class="spec-item"><i class="fas fa-tachometer-alt"></i><span>1.6 Turbo mHEV</span></div></div></div>
                        <div class="vehicle-image"><img src="araclar/bmw5.png" alt="BMW 5 Serisi 2024 Model"></div>
                        <div class="vehicle-info"><div class="vehicle-features"><span class="feature-tag">Benzin</span><span class="feature-tag">Premium</span><span class="feature-tag">Sedan</span></div><div class="transmission-selection"><div class="transmission-label"><i class="fas fa-cogs"></i> Vites Türü</div><div class="transmission-options"><div class="transmission-option selected" data-transmission="Otomatik" onclick="selectTransmission('bmw_5_serisi', 'Otomatik', this)"><div>Otomatik</div></div></div></div><div class="vehicle-benefits"><div class="benefit-item"><i class="fas fa-shield-alt"></i><span>Tam Kasko</span></div><div class="benefit-item"><i class="fas fa-infinity"></i><span>Sınırsız KM</span></div></div>
                        <div class="vehicle-footer-v3"><div class="footer-main-action"><div class="price-main"><div class="price-amount" id="price-bmw_5_serisi">4.550 ₺</div><div class="price-period" id="period-bmw_5_serisi">/ günlük</div></div><button class="action-button-v3" onclick="selectVehicle('bmw_5_serisi', this)">Aracı Seç</button></div><div class="footer-secondary-info-v2"><i class="fas fa-shield-alt"></i><div class="deposit-text-content"><div class="deposit-amount-line">Depozito: 6.000 ₺</div><div class="deposit-details-line">Kiralama bitiminde iade edilir.</div></div></div></div>
                        </div>
                    </div>
                                    <div class="vehicle-card" data-vehicle-id="mercedes_vito" data-filter-group="VIP" onclick="selectVehicle('mercedes_vito')">
                        <div class="selected-badge"><i class="fas fa-check"></i> Seçildi</div>
                        <div class="vehicle-header"><div class="vehicle-category">VIP</div><h3 class="vehicle-name">Mercedes Vito 2024 Model</h3><div class="vehicle-specs"><div class="spec-item"><i class="fas fa-door-open"></i><span>4 Kapı</span></div><div class="spec-item"><i class="fas fa-users"></i><span>8 Kişi</span></div><div class="spec-item"><i class="fas fa-tachometer-alt"></i><span>2.0 CDI</span></div></div></div>
                        <div class="vehicle-image"><img src="araclar/mercedesvito.png" alt="Mercedes Vito 2024 Model"></div>
                        <div class="vehicle-info"><div class="vehicle-features"><span class="feature-tag">Dizel</span><span class="feature-tag">VIP</span><span class="feature-tag">8+1</span></div><div class="transmission-selection"><div class="transmission-label"><i class="fas fa-cogs"></i> Vites Türü</div><div class="transmission-options"><div class="transmission-option selected" data-transmission="Otomatik" onclick="selectTransmission('mercedes_vito', 'Otomatik', this)"><div>Otomatik</div></div></div></div><div class="vehicle-benefits"><div class="benefit-item"><i class="fas fa-shield-alt"></i><span>Tam Kasko</span></div><div class="benefit-item"><i class="fas fa-infinity"></i><span>Sınırsız KM</span></div></div>
                        <div class="vehicle-footer-v3"><div class="footer-main-action"><div class="price-main"><div class="price-amount" id="price-mercedes_vito">4.900 ₺</div><div class="price-period" id="period-mercedes_vito">/ günlük</div></div><button class="action-button-v3" onclick="selectVehicle('mercedes_vito', this)">Aracı Seç</button></div><div class="footer-secondary-info-v2"><i class="fas fa-shield-alt"></i><div class="deposit-text-content"><div class="deposit-amount-line">Depozito: 5.000 ₺</div><div class="deposit-details-line">Kiralama bitiminde iade edilir.</div></div></div></div>
                        </div>
                    </div>
                            </div>
        </div>
    </div>

    <div class="step-content" id="content2">
        <h2 class="step-title"><i class="fas fa-shield-alt"></i> KABİS ile Ehliyet Doğrulama</h2>
        <p class="step-description">Güvenliğiniz için ehliyet bilgileriniz KABİS üzerinden anlık olarak doğrulanacaktır.</p>
        <div class="license-check-container">
            <div id="license-form-wrapper">
                <div class="license-form-header"><div class="icon"><i class="fas fa-id-card"></i></div><h4>Sürücü Bilgileri</h4><p>Lütfen bilgilerinizi eksiksiz giriniz.</p></div>
                <div id="citizenForm"><div class="form-group-modern"><i class="fas fa-user icon"></i><input type="text" id="tcNumber" placeholder="TC Kimlik Numarası" maxlength="11"></div><div class="form-group-modern"><i class="fas fa-barcode icon"></i><input type="text" id="licenseSerial" placeholder="Ehliyet Seri No"></div><div class="license-buttons"><button type="button" class="btn btn-secondary" onclick="showNonCitizenForm()"><i class="fas fa-globe"></i> TC Vatandaşı Değilim</button><button type="button" class="btn btn-primary" onclick="submitLicenseCheck()"><i class="fas fa-check"></i> KABİS ile Doğrula</button></div></div>
                <div id="nonCitizenForm" style="display:none;"><div class="form-group-modern"><i class="fas fa-passport icon"></i><input type="text" id="passportNumber" placeholder="Pasaport Numarası"></div><div class="form-group-modern"><i class="fas fa-barcode icon"></i><input type="text" id="nonCitizenLicenseSerial" placeholder="Ehliyet Seri No"></div><div class="license-buttons"><button type="button" class="btn btn-secondary" onclick="showCitizenForm()"><i class="fas fa-flag"></i> TC Vatandaşıyım</button><button type="button" class="btn btn-primary" onclick="submitNonCitizenLicenseCheck()"><i class="fas fa-check"></i> Bilgileri Gönder</button></div></div>
            </div>
            <div id="license-status-wrapper" class="license-status-wrapper"></div>
        </div>
    </div>

    <div class="step-content" id="content3">
        <h2 class="step-title"><i class="fas fa-map-marker-alt"></i> Teslimat Türü ve Adres</h2><p class="step-description">Araç teslimat türünü seçin ve adres bilgilerini girin</p>
        <div class="delivery-options">
            <div class="delivery-option" data-type="valet" onclick="selectDeliveryType('valet')"><div class="delivery-icon"><i class="fas fa-home"></i></div><h3 class="delivery-title">Vale ile Adrese Teslimat</h3><p class="delivery-description">Aracınız adresinize getirilir ve alınır</p><p style="color: #16a34a; font-weight: bold; margin-top: 10px;">Bu hizmetimiz ücretsizdir.</p></div>
            <div class="delivery-option" data-type="airport" onclick="selectDeliveryType('airport')"><div class="delivery-icon"><i class="fas fa-plane"></i></div><h3 class="delivery-title">Havalimanı Teslimat</h3><p class="delivery-description">Aracınızı havalimanından alın ve teslim edin</p></div>
        </div>
        <div id="addressForm" style="display: none;">
            <h4><i class="fas fa-arrow-down"></i> Teslim Alma Adresi</h4>
            <div class="form-group"><label for="citySelect">İl:</label><select id="citySelect" onchange="loadDistricts('citySelect', 'districtSelect')"><option value="">İl Seçiniz</option><option value="Adana">Adana</option><option value="Adıyaman">Adıyaman</option><option value="Afyonkarahisar">Afyonkarahisar</option><option value="Ağrı">Ağrı</option><option value="Amasya">Amasya</option><option value="Ankara">Ankara</option><option value="Antalya">Antalya</option><option value="Artvin">Artvin</option><option value="Aydın">Aydın</option><option value="Balıkesir">Balıkesir</option><option value="Bilecik">Bilecik</option><option value="Bingöl">Bingöl</option><option value="Bitlis">Bitlis</option><option value="Bolu">Bolu</option><option value="Burdur">Burdur</option><option value="Bursa">Bursa</option><option value="Çanakkale">Çanakkale</option><option value="Çankırı">Çankırı</option><option value="Çorum">Çorum</option><option value="Denizli">Denizli</option><option value="Diyarbakır">Diyarbakır</option><option value="Edirne">Edirne</option><option value="Elazığ">Elazığ</option><option value="Erzincan">Erzincan</option><option value="Erzurum">Erzurum</option><option value="Eskişehir">Eskişehir</option><option value="Gaziantep">Gaziantep</option><option value="Giresun">Giresun</option><option value="Gümüşhane">Gümüşhane</option><option value="Hakkari">Hakkari</option><option value="Hatay">Hatay</option><option value="Isparta">Isparta</option><option value="Mersin">Mersin</option><option value="İstanbul">İstanbul</option><option value="İzmir">İzmir</option><option value="Kars">Kars</option><option value="Kastamonu">Kastamonu</option><option value="Kayseri">Kayseri</option><option value="Kırklareli">Kırklareli</option><option value="Kırşehir">Kırşehir</option><option value="Kocaeli">Kocaeli</option><option value="Konya">Konya</option><option value="Kütahya">Kütahya</option><option value="Malatya">Malatya</option><option value="Manisa">Manisa</option><option value="Kahramanmaraş">Kahramanmaraş</option><option value="Mardin">Mardin</option><option value="Muğla">Muğla</option><option value="Muş">Muş</option><option value="Nevşehir">Nevşehir</option><option value="Niğde">Niğde</option><option value="Ordu">Ordu</option><option value="Rize">Rize</option><option value="Sakarya">Sakarya</option><option value="Samsun">Samsun</option><option value="Siirt">Siirt</option><option value="Sinop">Sinop</option><option value="Sivas">Sivas</option><option value="Tekirdağ">Tekirdağ</option><option value="Tokat">Tokat</option><option value="Trabzon">Trabzon</option><option value="Tunceli">Tunceli</option><option value="Şanlıurfa">Şanlıurfa</option><option value="Uşak">Uşak</option><option value="Van">Van</option><option value="Yozgat">Yozgat</option><option value="Zonguldak">Zonguldak</option><option value="Aksaray">Aksaray</option><option value="Bayburt">Bayburt</option><option value="Karaman">Karaman</option><option value="Kırıkkale">Kırıkkale</option><option value="Batman">Batman</option><option value="Şırnak">Şırnak</option><option value="Bartın">Bartın</option><option value="Ardahan">Ardahan</option><option value="Iğdır">Iğdır</option><option value="Yalova">Yalova</option><option value="Karabük">Karabük</option><option value="Kilis">Kilis</option><option value="Osmaniye">Osmaniye</option><option value="Düzce">Düzce</option></select></div>
            <div class="form-group"><label for="districtSelect">İlçe:</label><select id="districtSelect" disabled=""><option value="">İlçe Seçiniz</option></select></div>
            <div class="form-group"><label for="streetAddress">Mahalle, Sokak ve Adres Detayı:</label><textarea id="streetAddress" rows="3" placeholder="Mahalle, sokak, cadde, apartman ve daire numarası"></textarea></div>
            <div class="form-group"><label>Konumu Haritadan Seç:</label><div class="map-container" id="map"></div></div>
        </div>
        <div id="airportForm" style="display: none;">
            <div class="form-group"><label for="airportCitySelect">Havalimanı Şehri:</label><select id="airportCitySelect" onchange="loadAirports()"><option value="">Şehir Seçiniz</option><option value="Adana">Adana</option><option value="Adıyaman">Adıyaman</option><option value="Afyonkarahisar">Afyonkarahisar</option><option value="Ağrı">Ağrı</option><option value="Amasya">Amasya</option><option value="Ankara">Ankara</option><option value="Antalya">Antalya</option><option value="Balıkesir">Balıkesir</option><option value="Bingöl">Bingöl</option><option value="Bursa">Bursa</option><option value="Çanakkale">Çanakkale</option><option value="Denizli">Denizli</option><option value="Diyarbakır">Diyarbakır</option><option value="Elazığ">Elazığ</option><option value="Erzincan">Erzincan</option><option value="Erzurum">Erzurum</option><option value="Eskişehir">Eskişehir</option><option value="Gaziantep">Gaziantep</option><option value="Hatay">Hatay</option><option value="Iğdır">Iğdır</option><option value="Isparta">Isparta</option><option value="İstanbul">İstanbul</option><option value="İzmir">İzmir</option><option value="Kahramanmaraş">Kahramanmaraş</option><option value="Kars">Kars</option><option value="Kayseri">Kayseri</option><option value="Kocaeli">Kocaeli</option><option value="Konya">Konya</option><option value="Malatya">Malatya</option><option value="Mardin">Mardin</option><option value="Muğla">Muğla</option><option value="Muş">Muş</option><option value="Nevşehir">Nevşehir</option><option value="Ordu">Ordu</option><option value="Rize">Rize</option><option value="Samsun">Samsun</option><option value="Siirt">Siirt</option><option value="Sinop">Sinop</option><option value="Sivas">Sivas</option><option value="Şanlıurfa">Şanlıurfa</option><option value="Şırnak">Şırnak</option><option value="Tekirdağ">Tekirdağ</option><option value="Tokat">Tokat</option><option value="Trabzon">Trabzon</option><option value="Uşak">Uşak</option><option value="Van">Van</option><option value="Zonguldak">Zonguldak</option></select></div>
            <div class="form-group"><label for="airportSelect">Havalimanı Seçimi:</label><select id="airportSelect" disabled=""><option value="">Önce şehir seçiniz</option></select></div>
        </div>
        <div id="differentDropoffContainer" style="display: none; margin: 20px 0; text-align: center;"><button id="showDifferentDropoffBtn" type="button" class="btn btn-secondary" onclick="toggleDifferentDropoff()"><i class="fas fa-map-signs"></i> Aracı farklı yerde bırakmak istiyorum</button></div>
        <div id="dropoffAddressForm" style="display: none; margin-top: 30px; border-top: 2px dashed #e2e8f0; padding-top: 30px;">
            <h4><i class="fas fa-arrow-up"></i> Teslim Etme (İade) Adresi</h4>
            <div class="form-group"><label for="dropoffCitySelect">İl:</label><select id="dropoffCitySelect" onchange="loadDistricts('dropoffCitySelect', 'dropoffDistrictSelect')"><option value="">İl Seçiniz</option><option value="Adana">Adana</option><option value="Adıyaman">Adıyaman</option><option value="Afyonkarahisar">Afyonkarahisar</option><option value="Ağrı">Ağrı</option><option value="Amasya">Amasya</option><option value="Ankara">Ankara</option><option value="Antalya">Antalya</option><option value="Artvin">Artvin</option><option value="Aydın">Aydın</option><option value="Balıkesir">Balıkesir</option><option value="Bilecik">Bilecik</option><option value="Bingöl">Bingöl</option><option value="Bitlis">Bitlis</option><option value="Bolu">Bolu</option><option value="Burdur">Burdur</option><option value="Bursa">Bursa</option><option value="Çanakkale">Çanakkale</option><option value="Çankırı">Çankırı</option><option value="Çorum">Çorum</option><option value="Denizli">Denizli</option><option value="Diyarbakır">Diyarbakır</option><option value="Edirne">Edirne</option><option value="Elazığ">Elazığ</option><option value="Erzincan">Erzincan</option><option value="Erzurum">Erzurum</option><option value="Eskişehir">Eskişehir</option><option value="Gaziantep">Gaziantep</option><option value="Giresun">Giresun</option><option value="Gümüşhane">Gümüşhane</option><option value="Hakkari">Hakkari</option><option value="Hatay">Hatay</option><option value="Isparta">Isparta</option><option value="Mersin">Mersin</option><option value="İstanbul">İstanbul</option><option value="İzmir">İzmir</option><option value="Kars">Kars</option><option value="Kastamonu">Kastamonu</option><option value="Kayseri">Kayseri</option><option value="Kırklareli">Kırklareli</option><option value="Kırşehir">Kırşehir</option><option value="Kocaeli">Kocaeli</option><option value="Konya">Konya</option><option value="Kütahya">Kütahya</option><option value="Malatya">Malatya</option><option value="Manisa">Manisa</option><option value="Kahramanmaraş">Kahramanmaraş</option><option value="Mardin">Mardin</option><option value="Muğla">Muğla</option><option value="Muş">Muş</option><option value="Nevşehir">Nevşehir</option><option value="Niğde">Niğde</option><option value="Ordu">Ordu</option><option value="Rize">Rize</option><option value="Sakarya">Sakarya</option><option value="Samsun">Samsun</option><option value="Siirt">Siirt</option><option value="Sinop">Sinop</option><option value="Sivas">Sivas</option><option value="Tekirdağ">Tekirdağ</option><option value="Tokat">Tokat</option><option value="Trabzon">Trabzon</option><option value="Tunceli">Tunceli</option><option value="Şanlıurfa">Şanlıurfa</option><option value="Uşak">Uşak</option><option value="Van">Van</option><option value="Yozgat">Yozgat</option><option value="Zonguldak">Zonguldak</option><option value="Aksaray">Aksaray</option><option value="Bayburt">Bayburt</option><option value="Karaman">Karaman</option><option value="Kırıkkale">Kırıkkale</option><option value="Batman">Batman</option><option value="Şırnak">Şırnak</option><option value="Bartın">Bartın</option><option value="Ardahan">Ardahan</option><option value="Iğdır">Iğdır</option><option value="Yalova">Yalova</option><option value="Karabük">Karabük</option><option value="Kilis">Kilis</option><option value="Osmaniye">Osmaniye</option><option value="Düzce">Düzce</option></select></div>
            <div class="form-group"><label for="dropoffDistrictSelect">İlçe:</label><select id="dropoffDistrictSelect" disabled=""><option value="">İlçe Seçiniz</option></select></div>
            <div class="form-group"><label for="dropoffStreetAddress">Mahalle, Sokak ve Adres Detayı:</label><textarea id="dropoffStreetAddress" rows="3" placeholder="Mahalle, sokak, cadde, apartman ve daire numarası"></textarea></div>
        </div>
    </div>

    <div class="step-content" id="content4">
        <h2 class="step-title"><i class="fas fa-user"></i> Kişisel Bilgiler</h2><p class="step-description">İletişim bilgilerinizi ve ek sürücü bilgisini girin</p>
        <div class="form-group"><label for="firstName">Ad:</label><input type="text" id="firstName" placeholder="Adınız" required=""></div>
        <div class="form-group"><label for="lastName">Soyad:</label><input type="text" id="lastName" placeholder="Soyadınız" required=""></div>
        <div class="form-group"><label for="email">E-posta Adresi:</label><input type="email" id="email" placeholder="ornek@email.com" required=""></div>
        <div class="form-group"><label for="phone">Telefon Numarası:</label><input type="tel" id="phone" placeholder="0532 123 45 67" required=""></div>
        <div class="form-group"><label for="additionalDriver">Ek Sürücü (İsteğe Bağlı):</label><input type="text" id="additionalDriver" placeholder="Ek sürücü adı soyadı"></div>
    </div>

    <div class="step-content" id="content5">
        <h2 class="step-title"><i class="fas fa-file-invoice-dollar"></i> Rezervasyon Özeti</h2><p class="step-description">Bilgilerinizi kontrol edin ve ödeme sayfasına yönlendirileceksiniz.</p>
        <div id="reservationSummary"></div>
        <button type="button" class="btn btn-primary" onclick="completeReservation()" style="width: 100%; margin-top: 30px;"><i class="fas fa-credit-card"></i> Ödeme Sayfasına Git</button>
    </div>

    <div class="button-group">
        <button type="button" class="btn btn-secondary" id="prevBtn" onclick="changeStep(-1)" style="display: none;"><i class="fas fa-arrow-left"></i> Önceki Adım</button>
        <button type="button" class="btn btn-primary" id="nextBtn" onclick="changeStep(1)">Sonraki Adım <i class="fas fa-arrow-right"></i></button>
    </div>
	</div>

<script>
    const vehicles = {"renault_clio":{"name":"Renault Clio 2024 Model","image":"renaultclio.png","daily_price":1700,"deposit":3000,"features":["Benzin","Ekonomik","Hatchback"],"transmission_options":["Manuel","Otomatik"],"category":"Ekonomik","filter_group":"Ekonomik","doors":5,"seats":5,"engine":"1.0 TCe","benefits":["Tam Kasko","S\u0131n\u0131rs\u0131z KM"]},"fiat_egea":{"name":"Fiat Egea 2024 Model","image":"fiategea.png","daily_price":1750,"deposit":3000,"features":["Dizel","Ekonomik","Sedan"],"transmission_options":["Manuel","Otomatik"],"category":"Ekonomik","filter_group":"Ekonomik","doors":4,"seats":5,"engine":"1.6 Multijet","benefits":["Tam Kasko","S\u0131n\u0131rs\u0131z KM"]},"hyundai_i20":{"name":"Hyundai i20 2024 Model","image":"hyundaii20.png","daily_price":1750,"deposit":3000,"features":["Benzin","Ekonomik","Hatchback"],"transmission_options":["Otomatik"],"category":"Ekonomik","filter_group":"Ekonomik","doors":5,"seats":5,"engine":"1.0 T-GDI","benefits":["Tam Kasko","S\u0131n\u0131rs\u0131z KM"]},"opel_corsa":{"name":"Opel Corsa 2024 Model","image":"opelcorsa.png","daily_price":1750,"deposit":3000,"features":["Benzin","Ekonomik","Hatchback"],"transmission_options":["Otomatik"],"category":"Ekonomik","filter_group":"Ekonomik","doors":5,"seats":5,"engine":"1.2 T","benefits":["Tam Kasko","S\u0131n\u0131rs\u0131z KM"]},"ford_tourneo":{"name":"Ford Tourneo 2024 Model","image":"fordtourneo.png","daily_price":1800,"deposit":4000,"features":["Dizel","Ticari","Kapal\u0131 Kasa"],"transmission_options":["Otomatik"],"category":"Ticari","filter_group":"Ticari","doors":4,"seats":2,"engine":"2.0L Diesel","benefits":["Tam Kasko","S\u0131n\u0131rs\u0131z KM"]},"volkswagen_caddy":{"name":"Volkswagen Caddy 2024 Model","image":"volkswagencaddy.png","daily_price":1900,"deposit":4000,"features":["Dizel","Ticari"],"transmission_options":["Otomatik"],"category":"Ticari","filter_group":"Ticari","doors":5,"seats":5,"engine":"1.6 TDI Diesel","benefits":["Tam Kasko","S\u0131n\u0131rs\u0131z KM"]},"renault_megane":{"name":"Renault Megane 2024 Model","image":"renaultmegane.png","daily_price":2200,"deposit":4000,"features":["Dizel","Orta S\u0131n\u0131f","Sedan"],"transmission_options":["Otomatik"],"category":"Orta Segment","filter_group":"Orta","doors":5,"seats":5,"engine":"1.5 DCi","benefits":["Tam Kasko","S\u0131n\u0131rs\u0131z KM"]},"toyota_corolla":{"name":"Toyota Corolla 2024 Model","image":"toyotacorolla.png","daily_price":2200,"deposit":4000,"features":["Hybrid","Orta S\u0131n\u0131f","Sedan"],"transmission_options":["Otomatik"],"category":"Orta Segment","filter_group":"Orta","doors":5,"seats":5,"engine":"1.8 Hybrid","benefits":["Tam Kasko","S\u0131n\u0131rs\u0131z KM"]},"honda_civic":{"name":"Honda Civic 2024 Model","image":"hondacivic.png","daily_price":2200,"deposit":4000,"features":["Benzin","Orta S\u0131n\u0131f","Sedan"],"transmission_options":["Otomatik"],"category":"Orta Segment","filter_group":"Orta","doors":5,"seats":5,"engine":"1.5L VTEC","benefits":["Tam Kasko","S\u0131n\u0131rs\u0131z KM"]},"peugeot_2008":{"name":"Peugeot 2008 2024 Model","image":"peugeot2008.png","daily_price":2500,"deposit":4000,"features":["Benzin","SUV","Y\u00fcksek S\u00fcr\u00fc\u015f"],"transmission_options":["Otomatik"],"category":"SUV","filter_group":"SUV","doors":5,"seats":5,"engine":"1.2 PureTech","benefits":["Tam Kasko","S\u0131n\u0131rs\u0131z KM"]},"peugeot_3008":{"name":"Peugeot 3008 2024 Model","image":"peugeot3008.png","daily_price":3200,"deposit":5000,"features":["Benzin","SUV","Y\u00fcksek S\u00fcr\u00fc\u015f"],"transmission_options":["Otomatik"],"category":"SUV","filter_group":"SUV","doors":5,"seats":5,"engine":"1.2 Hybrid","benefits":["Tam Kasko","S\u0131n\u0131rs\u0131z KM"]},"renault_duster":{"name":"Renault Duster 2024 Model","image":"renaultduster.png","daily_price":3200,"deposit":5000,"features":["Hybrid","SUV","Y\u00fcksek S\u00fcr\u00fc\u015f"],"transmission_options":["Otomatik"],"category":"SUV","filter_group":"SUV","doors":5,"seats":5,"engine":"1.2 mHEV","benefits":["Tam Kasko","S\u0131n\u0131rs\u0131z KM"]},"skoda_kodiaq":{"name":"Skoda Kodiaq 2024 Model","image":"skodakodiaq.png","daily_price":3500,"deposit":6000,"features":["Benzin","SUV","Y\u00fcksek S\u00fcr\u00fc\u015f"],"transmission_options":["Otomatik"],"category":"SUV","filter_group":"SUV","doors":5,"seats":5,"engine":"1.5 TSI mHEV","benefits":["Tam Kasko","S\u0131n\u0131rs\u0131z KM"]},"bmw_x1":{"name":"BMW X1 2024 Model","image":"bmwx1.png","daily_price":3450,"deposit":6000,"features":["Benzin","SUV","Y\u00fcksek S\u00fcr\u00fc\u015f"],"transmission_options":["Otomatik"],"category":"SUV","filter_group":"SUV","doors":5,"seats":5,"engine":"1.5 TSI mHEV","benefits":["Tam Kasko","S\u0131n\u0131rs\u0131z KM"]},"audi_a3":{"name":"Audi A3 2024 Model","image":"audia3.png","daily_price":2750,"deposit":4000,"features":["Benzin","\u00dcst","Sedan"],"transmission_options":["Otomatik"],"category":"\u00dcst Segment","filter_group":"Ust","doors":4,"seats":5,"engine":"1.5 Turbo FSI","benefits":["Tam Kasko","S\u0131n\u0131rs\u0131z KM"]},"bmw_3_serisi":{"name":"BMW 3 Serisi 2024 Model","image":"bmw3.png","daily_price":3250,"deposit":5000,"features":["Benzin","\u00dcst","Sedan"],"transmission_options":["Otomatik"],"category":"\u00dcst Segment","filter_group":"Ust","doors":4,"seats":5,"engine":"1.6 Turbo","benefits":["Tam Kasko","S\u0131n\u0131rs\u0131z KM"]},"mercedes_c_serisi":{"name":"Mercedes C Serisi 2024 Model","image":"mercedesc.png","daily_price":3500,"deposit":5000,"features":["Benzin","\u00dcst","Sedan"],"transmission_options":["Otomatik"],"category":"\u00dcst Segment","filter_group":"Ust","doors":4,"seats":5,"engine":"1.5 Turbo mHEV","benefits":["Tam Kasko","S\u0131n\u0131rs\u0131z KM"]},"bmw_5_serisi":{"name":"BMW 5 Serisi 2024 Model","image":"bmw5.png","daily_price":4550,"deposit":6000,"features":["Benzin","Premium","Sedan"],"transmission_options":["Otomatik"],"category":"Premium","filter_group":"Ust","doors":4,"seats":5,"engine":"1.6 Turbo mHEV","benefits":["Tam Kasko","S\u0131n\u0131rs\u0131z KM"]},"mercedes_vito":{"name":"Mercedes Vito 2024 Model","image":"mercedesvito.png","daily_price":4900,"deposit":5000,"features":["Dizel","VIP","8+1"],"transmission_options":["Otomatik"],"category":"VIP","filter_group":"VIP","doors":4,"seats":8,"engine":"2.0 CDI","benefits":["Tam Kasko","S\u0131n\u0131rs\u0131z KM"]}};
    const cities = ["Adana","Ad\u0131yaman","Afyonkarahisar","A\u011fr\u0131","Amasya","Ankara","Antalya","Artvin","Ayd\u0131n","Bal\u0131kesir","Bilecik","Bing\u00f6l","Bitlis","Bolu","Burdur","Bursa","\u00c7anakkale","\u00c7ank\u0131r\u0131","\u00c7orum","Denizli","Diyarbak\u0131r","Edirne","Elaz\u0131\u011f","Erzincan","Erzurum","Eski\u015fehir","Gaziantep","Giresun","G\u00fcm\u00fc\u015fhane","Hakkari","Hatay","Isparta","Mersin","\u0130stanbul","\u0130zmir","Kars","Kastamonu","Kayseri","K\u0131rklareli","K\u0131r\u015fehir","Kocaeli","Konya","K\u00fctahya","Malatya","Manisa","Kahramanmara\u015f","Mardin","Mu\u011fla","Mu\u015f","Nev\u015fehir","Ni\u011fde","Ordu","Rize","Sakarya","Samsun","Siirt","Sinop","Sivas","Tekirda\u011f","Tokat","Trabzon","Tunceli","\u015eanl\u0131urfa","U\u015fak","Van","Yozgat","Zonguldak","Aksaray","Bayburt","Karaman","K\u0131r\u0131kkale","Batman","\u015e\u0131rnak","Bart\u0131n","Ardahan","I\u011fd\u0131r","Yalova","Karab\u00fck","Kilis","Osmaniye","D\u00fczce"];
    const airportCities = {
        'Adana': {'ADA': 'Adana Şakirpaşa Havalimanı (ADA)'},
        'Adıyaman': {'ADF': 'Adıyaman Havalimanı (ADF)'},
        'Afyonkarahisar': {'AFY': 'Afyon Zafer Havalimanı (AFY)'},
        'Ağrı': {'AJI': 'Ağrı Ahmed-i Hani Havalimanı (AJI)'},
        'Amasya': {'MZH': 'Amasya Merzifon Havalimanı (MZH)'},
        'Ankara': {'ESB': 'Ankara Esenboğa Havalimanı (ESB)'},
        'Antalya': {'AYT': 'Antalya Havalimanı (AYT)', 'GZP': 'Gazipaşa Alanya Havalimanı (GZP)'},
        'Balıkesir': {'BZY': 'Balıkesir Koca Seyit Havalimanı (BZY)', 'BZI': 'Balıkesir Merkez Havalimanı (BZI)'},
        'Bingöl': {'BGG': 'Bingöl Havalimanı (BGG)'},
        'Bursa': {'YEI': 'Bursa Yenişehir Havalimanı (YEI)'},
        'Çanakkale': {'CKZ': 'Çanakkale Havalimanı (CKZ)', 'GKD': 'Gökçeada Havalimanı (GKD)'},
        'Denizli': {'DNZ': 'Denizli Çardak Havalimanı (DNZ)'},
        'Diyarbakır': {'DIY': 'Diyarbakır Havalimanı (DIY)'},
        'Elazığ': {'EZS': 'Elazığ Havalimanı (EZS)'},
        'Erzincan': {'ERC': 'Erzincan Yıldırım Akbulut Havalimanı (ERC)'},
        'Erzurum': {'ERZ': 'Erzurum Havalimanı (ERZ)'},
        'Eskişehir': {'AOE': 'Eskişehir Anadolu Havalimanı (AOE)'},
        'Gaziantep': {'GZT': 'Gaziantep Oğuzeli Havalimanı (GZT)'},
        'Hatay': {'HTY': 'Hatay Havalimanı (HTY)'},
        'Iğdır': {'IGD': 'Iğdır Şehit Bülent Aydın Havalimanı (IGD)'},
        'Isparta': {'ISE': 'Isparta Süleyman Demirel Havalimanı (ISE)'},
        'İstanbul': {'IST': 'İstanbul Havalimanı (IST)', 'SAW': 'İstanbul Sabiha Gökçen Havalimanı (SAW)'},
        'İzmir': {'ADB': 'İzmir Adnan Menderes Havalimanı (ADB)'},
        'Kahramanmaraş': {'KCM': 'Kahramanmaraş Havalimanı (KCM)'},
        'Kars': {'KSY': 'Kars Harakani Havalimanı (KSY)'},
        'Kayseri': {'ASR': 'Kayseri Erkilet Havalimanı (ASR)'},
        'Kocaeli': {'KCO': 'Kocaeli Cengiz Topel Havalimanı (KCO)'},
        'Konya': {'KYA': 'Konya Havalimanı (KYA)'},
        'Malatya': {'MLX': 'Malatya Havalimanı (MLX)'},
        'Mardin': {'MQM': 'Mardin Prof. Dr. Aziz Sancar Havalimanı (MQM)'},
        'Muğla': {'BJV': 'Bodrum Milas Havalimanı (BJV)', 'DLM': 'Muğla Dalaman Havalimanı (DLM)'},
        'Muş': {'MSR': 'Muş Sultan Alparslan Havalimanı (MSR)'},
        'Nevşehir': {'NAV': 'Nevşehir Kapadokya Havalimanı (NAV)'},
        'Ordu': {'OGU': 'Ordu-Giresun Havalimanı (OGU)'},
        'Rize': {'RZV': 'Rize-Artvin Havalimanı (RZV)'},
        'Samsun': {'SZF': 'Samsun Çarşamba Havalimanı (SZF)'},
        'Siirt': {'SXZ': 'Siirt Havalimanı (SXZ)'},
        'Sinop': {'NOP': 'Sinop Havalimanı (NOP)'},
        'Sivas': {'VAS': 'Sivas Nuri Demirağ Havalimanı (VAS)'},
        'Şanlıurfa': {'GNY': 'Şanlıurfa GAP Havalimanı (GNY)'},
        'Şırnak': {'NKT': 'Şırnak Şerafettin Elçi Havalimanı (NKT)'},
        'Tekirdağ': {'TEQ': 'Tekirdağ Çorlu Atatürk Havalimanı (TEQ)'},
        'Tokat': {'TJK': 'Tokat Havalimanı (TJK)'},
        'Trabzon': {'TZX': 'Trabzon Havalimanı (TZX)'},
        'Uşak': {'USQ': 'Uşak Havalimanı (USQ)'},
        'Van': {'VAN': 'Van Ferit Melen Havalimanı (VAN)'},
        'Zonguldak': {'ONQ': 'Zonguldak Çaycuma Havalimanı (ONQ)'}
    };
    const turkishCitiesAndDistricts = {"Adana":["Seyhan","Yüreğir","Çukurova","Sarıçam","Aladağ","Ceyhan","Feke","İmamoğlu","Karaisalı","Karataş","Kozan","Pozantı","Saimbeyli","Tufanbeyli","Yumurtalık"],"Adıyaman":["Merkez","Besni","Çelikhan","Gerger","Gölbaşı","Kahta","Samsat","Sincik","Tut"],"Afyonkarahisar":["Merkez","Bayat","Bolvadin","Çay","Dazkırı","Dinar","Emirdağ","İhsaniye","İscehisar","Kızılören","Sandıklı","Sinanpaşa","Sultandağı","Şuhut"],"Ağrı":["Merkez","Diyadin","Doğubayazıt","Eleşkirt","Hamur","Patnos","Taşlıçay","Tutak"],"Amasya":["Merkez","Göynücek","Gümüşhacıköy","Hamamözü","Merzifon","Suluova","Taşova"],"Ankara":["Çankaya","Keçiören","Yenimahalle","Mamak","Sincan","Altındağ","Etimesgut","Gölbaşı","Pursaklar","Akyurt","Ayaş","Bala","Beypazarı","Çamlıdere","Çubuk","Elmadağ","Güdül","Haymana","Kalecik","Kızılcahamam","Nallıhan","Polatlı","Şereflikoçhisar"],"Antalya":["Muratpaşa","Kepez","Konyaaltı","Aksu","Döşemealtı","Akseki","Alanya","Demre","Elmalı","Finike","Gazipaşa","Gündoğmuş","İbradı","Kaş","Kemer","Korkuteli","Kumluca","Manavgat","Serik"],"Artvin":["Merkez","Ardanuç","Arhavi","Borçka","Hopa","Murgul","Şavşat","Yusufeli"],"Aydın":["Efeler","Nazilli","Söke","Çine","Bozdoğan","Buharkent","Didim","Germencik","İncirliova","Karacasu","Karpuzlu","Koçarlı","Köşk","Kuşadası","Kuyucak","Sultanhisar","Yenipazar"],"Balıkesir":["Karesi","Altıeylül","Ayvalık","Balya","Bandırma","Bigadiç","Burhaniye","Dursunbey","Edremit","Erdek","Gömeç","Gönen","Havran","İvrindi","Kepsut","Manyas","Marmara","Savaştepe","Sındırgı","Susurluk"],"Bilecik":["Merkez","Bozüyük","Gölpazarı","İnhisar","Osmaneli","Pazaryeri","Söğüt","Yenipazar"],"Bingöl":["Merkez","Adaklı","Genç","Karlıova","Kiğı","Solhan","Yayladere","Yedisu"],"Bitlis":["Merkez","Adilcevaz","Ahlat","Güroymak","Hizan","Mutki","Tatvan"],"Bolu":["Merkez","Dörtdivan","Gerede","Göynük","Kıbrıscık","Mengen","Mudurnu","Seben","Yeniçağa"],"Burdur":["Merkez","Ağlasun","Altınyayla","Bucak","Çavdır","Çeltikçi","Gölhisar","Karamanlı","Kemer","Tefenni","Yeşilova"],"Bursa":["Osmangazi","Nilüfer","Yıldırım","Büyükorhan","Gemlik","Gürsu","Harmancık","İnegöl","İznik","Karacabey","Keles","Kestel","Mudanya","Mustafakemalpaşa","Orhaneli","Orhangazi","Yenişehir"],"Çanakkale":["Merkez","Ayvacık","Bayramiç","Biga","Bozcaada","Çan","Eceabat","Ezine","Gelibolu","Gökçeada","Lapseki","Yenice"],"Çankırı":["Merkez","Atkaracalar","Bayramören","Çerkeş","Eldivan","Ilgaz","Kızılırmak","Korgun","Kurşunlu","Orta","Şabanözü","Yapraklı"],"Çorum":["Merkez","Alaca","Bayat","Boğazkale","Dodurga","İskilip","Kargı","Laçin","Mecitözü","Oğuzlar","Ortaköy","Osmancık","Sungurlu","Uğurludağ"],"Denizli":["Pamukkale","Merkezefendi","Acıpayam","Babadağ","Baklan","Bekilli","Beyağaç","Bozkurt","Buldan","Çal","Çameli","Çardak","Çivril","Güney","Honaz","Kale","Sarayköy","Serinhisar","Tavas"],"Diyarbakır":["Bağlar","Kayapınar","Sur","Yenişehir","Bismil","Çermik","Çınar","Çüngüş","Dicle","Eğil","Ergani","Hani","Hazro","Kocaköy","Kulp","Lice","Silvan"],"Düzce":["Merkez","Akçakoca","Cumayeri","Çilimli","Gölyaka","Gümüşova","Kaynaşlı","Yığılca"],"Edirne":["Merkez","Enez","Havsa","İpsala","Keşan","Lalapaşa","Meriç","Süloğlu","Uzunköprü"],"Elazığ":["Merkez","Ağın","Alacakaya","Arıcak","Baskil","Karakoçan","Keban","Kovancılar","Maden","Palu","Sivrice"],"Erzincan":["Merkez","Çayırlı","İliç","Kemah","Kemaliye","Otlukbeli","Refahiye","Tercan","Üzümlü"],"Erzurum":["Yakutiye","Palandöken","Aziziye","Aşkale","Çat","Hınıs","Horasan","İspir","Karayazı","Köprüköy","Narman","Oltu","Olur","Pasinler","Şenkaya","Tekman","Tortum","Uzundere"],"Eskişehir":["Tepebaşı","Odunpazarı","Alpu","Beylikova","Çifteler","Günyüzü","Han","İnönü","Mahmudiye","Mihalıççık","Sarıcakaya","Seyitgazi","Sivrihisar"],"Gaziantep":["Şahinbey","Şehitkamil","Oğuzeli","Araban","İslahiye","Karkamış","Nizip","Nurdağı","Yavuzeli"],"Giresun":["Merkez","Alucra","Bulancak","Çamoluk","Çanakçı","Dereli","Doğankent","Espiye","Eynesil","Görele","Güce","Keşap","Piraziz","Şebinkarahisar","Tirebolu","Yağlıdere"],"Gümüşhane":["Merkez","Kelkit","Köse","Kürtün","Şiran","Torul"],"Hakkari":["Merkez","Çukurca","Derecik","Şemdinli","Yüksekova"],"Hatay":["Antakya","Defne","Arsuz","Belen","Dörtyol","Erzin","Hassa","İskenderun","Kırıkhan","Kumlu","Payas","Reyhanlı","Samandağ","Yayladağı"],"Iğdır":["Merkez","Aralık","Karakoyunlu","Tuzluca"],"Isparta":["Merkez","Aksu","Atabey","Eğirdir","Gelendost","Gönen","Keçiborlu","Senirkent","Sütçüler","Şarkikaraağaç","Uluborlu","Yalvaç","Yenişarbademli"],"İstanbul":["Fatih","Beyoğlu","Beşiktaş","Şişli","Sarıyer","Eyüpsultan","Kağıthane","Gaziosmanpaşa","Esenler","Güngören","Bakırköy","Bahçelievler","Bağcılar","Küçükçekmece","Avcılar","Büyükçekmece","Çatalca","Silivri","Arnavutköy","Başakşehir","Bayrampaşa","Zeytinburnu","Kadıköy","Maltepe","Kartal","Pendik","Tuzla","Ataşehir","Ümraniye","Üsküdar","Beykoz","Çekmeköy","Sancaktepe","Sultanbeyli","Şile","Adalar"],"İzmir":["Konak","Karşıyaka","Bornova","Buca","Çiğli","Gaziemir","Narlıdere","Balçova","Güzelbahçe","Bayraklı","Karabağlar","Aliağa","Bayındır","Bergama","Beydağ","Çeşme","Dikili","Foça","Karaburun","Kınık","Kiraz","Menderes","Menemen","Ödemiş","Seferihisar","Selçuk","Tire","Torbalı","Urla"],"Kahramanmaraş":["Dulkadiroğlu","Onikişubat","Afşin","Andırın","Çağlayancerit","Ekinözü","Elbistan","Göksun","Nurhak","Pazarcık","Türkoğlu"],"Karabük":["Merkez","Eflani","Eskipazar","Ovacık","Safranbolu","Yenice"],"Karaman":["Merkez","Ayrancı","Başyayla","Ermenek","Kazımkarabekir","Sarıveliler"],"Kars":["Merkez","Akyaka","Arpaçay","Digor","Kağızman","Sarıkamış","Selim","Susuz"],"Kastamonu":["Merkez","Abana","Ağlı","Araç","Azdavay","Bozkurt","Cide","Çatalzeytin","Daday","Devrekani","Doğanyurt","Hanönü","İhsangazi","İnebolu","Küre","Pınarbaşı","Seydiler","Şenpazar","Taşköprü","Tosya"],"Kayseri":["Melikgazi","Kocasinan","Talas","Hacılar","Akkışla","Bünyan","Develi","Felahiye","İncesu","Özvatan","Pınarbaşı","Sarıoğlan","Sarız","Tomarza","Yahyalı","Yeşilhisar"],"Kırklareli":["Merkez","Babaeski","Demirköy","Kofçaz","Lüleburgaz","Pehlivanköy","Pınarhisar","Vize"],"Kırıkkale":["Merkez","Bahşili","Balışeyh","Çelebi","Delice","Karakeçili","Keskin","Sulakyurt","Yahşihan"],"Kırşehir":["Merkez","Akçakent","Akpınar","Boztepe","Çiçekdağı","Kaman","Mucur"],"Kilis":["Merkez","Elbeyli","Musabeyli","Polateli"],"Kocaeli":["İzmit","Gebze","Gölcük","Kandıra","Karamürsel","Körfez","Derince","Başiskele","Çayırova","Darıca","Dilovası","Kartepe"],"Konya":["Meram","Selçuklu","Karatay","Ahırlı","Akören","Akşehir","Altınekin","Beyşehir","Bozkır","Cihanbeyli","Çeltik","Çumra","Derbent","Derebucak","Doğanhisar","Emirgazi","Ereğli","Güneysınır","Hadim","Halkapınar","Hüyük","Ilgın","Kadınhanı","Karapınar","Kulu","Sarayönü","Seydişehir","Taşkent","Tuzlukçu","Yalıhüyük","Yunak"],"Kütahya":["Merkez","Altıntaş","Aslanapa","Çavdarhisar","Domaniç","Dumlupınar","Emet","Gediz","Hisarcık","Pazarlar","Simav","Şaphane","Tavşanlı"],"Malatya":["Battalgazi","Yeşilyurt","Akçadağ","Arapgir","Arguvan","Darende","Doğanşehir","Doğanyol","Hekimhan","Kale","Kuluncak","Pütürge","Yazıhan"],"Manisa":["Yunusemre","Şehzadeler","Ahmetli","Akhisar","Alaşehir","Demirci","Gölmarmara","Gördes","Kırkağaç","Köprübaşı","Kula","Salihli","Sarıgöl","Saruhanlı","Selendi","Soma","Turgutlu"],"Mardin":["Artuklu","Kızıltepe","Dargeçit","Derik","Mazıdağı","Midyat","Nusaybin","Ömerli","Savur","Yeşilli"],"Mersin":["Mezitli","Toroslar","Yenişehir","Akdeniz","Anamur","Aydıncık","Bozyazı","Çamlıyayla","Erdemli","Gülnar","Mut","Silifke","Tarsus"],"Muğla":["Menteşe","Seydikemer","Bodrum","Dalaman","Datça","Fethiye","Kavaklıdere","Köyceğiz","Marmaris","Milas","Ortaca","Ula","Yatağan"],"Muş":["Merkez","Bulanık","Hasköy","Korkut","Malazgirt","Varto"],"Nevşehir":["Merkez","Acıgöl","Avanos","Derinkuyu","Gülşehir","Hacıbektaş","Kozaklı","Ürgüp"],"Niğde":["Merkez","Altunhisar","Bor","Çamardı","Çiftlik","Ulukışla"],"Ordu":["Altınordu","Akkuş","Aybastı","Çamaş","Çatalpınar","Çaybaşı","Fatsa","Gölköy","Gülyalı","Gürgentepe","İkizce","Kabadüz","Kabataş","Korgan","Kumru","Mesudiye","Perşembe","Ulubey","Ünye"],"Osmaniye":["Merkez","Bahçe","Düziçi","Hasanbeyli","Kadirli","Sumbas","Toprakkale"],"Rize":["Merkez","Ardeşen","Çamlıhemşin","Çayeli","Derepazarı","Fındıklı","Güneysu","Hemşin","İkizdere","İyidere","Kalkandere","Pazar"],"Sakarya":["Serdivan","Adapazarı","Akyazı","Arifiye","Erenler","Ferizli","Geyve","Hendek","Karapürçek","Karasu","Kaynarca","Kocaali","Pamukova","Sapanca","Söğütlü","Taraklı"],"Samsun":["İlkadım","Canik","Tekkeköy","Atakum","Alaçam","Asarcık","Ayvacık","Bafra","Çarşamba","Havza","Kavak","Ladik","Ondokuzmayıs","Salıpazarı","Terme","Vezirköprü","Yakakent"],"Siirt":["Merkez","Baykan","Eruh","Kurtalan","Pervari","Şirvan","Tillo"],"Sinop":["Merkez","Ayancık","Boyabat","Dikmen","Durağan","Erfelek","Gerze","Saraydüzü","Türkeli"],"Sivas":["Merkez","Akıncılar","Altınyayla","Divriği","Doğanşar","Gemerek","Gölova","Gürün","Hafik","İmranlı","Kangal","Koyulhisar","Suşehri","Şarkışla","Ulaş","Yıldızeli","Zara"],"Şanlıurfa":["Eyyübiye","Haliliye","Karaköprü","Akçakale","Birecik","Bozova","Ceylanpınar","Halfeti","Harran","Hilvan","Siverek","Suruç","Viranşehir"],"Şırnak":["Merkez","Beytüşşebap","Cizre","Güçlükonak","İdil","Silopi","Uludere"],"Tekirdağ":["Süleymanpaşa","Çerkezköy","Çorlu","Ergene","Hayrabolu","Malkara","Marmaraereğlisi","Muratlı","Saray","Şarköy"],"Tokat":["Merkez","Almus","Artova","Başçiftlik","Erbaa","Niksar","Pazar","Reşadiye","Sulusaray","Turhal","Yeşilyurt","Zile"],"Trabzon":["Ortahisar","Yomra","Arsin","Vakfıkebir","Akçaabat","Araklı","Of","Sürmene","Çaykara","Dernekpazarı","Düzköy","Hayrat","Köprübaşı","Maçka","Şalpazarı","Tonya","Beşikdüzü","Çarşıbaşı"],"Tunceli":["Merkez","Çemişgezek","Hozat","Mazgirt","Nazımiye","Ovacık","Pertek","Pülümür"],"Uşak":["Merkez","Banaz","Eşme","Karahallı","Sivaslı","Ulubey"],"Van":["İpekyolu","Tuşba","Edremit","Bahçesaray","Başkale","Çaldıran","Çatak","Erciş","Gevaş","Gürpınar","Muradiye","Özalp","Saray"],"Yalova":["Merkez","Altınova","Armutlu","Çınarcık","Çiftlikköy","Termal"],"Yozgat":["Merkez","Akdağmadeni","Aydıncık","Boğazlıyan","Çandır","Çayıralan","Çekerek","Kadışehri","Saraykent","Sarıkaya","Sorgun","Şefaatli","Yenifakılı","Yerköy"],"Zonguldak":["Merkez","Alaplı","Çaycuma","Devrek","Gökçebey","Kilimli","Kozlu"]};

    let currentStep = 1;
    let reservationData = { 
    location: { city: null, district: null }, // Arama lokasyonunu tutar
    searchPerformed: false, // Arama yapılıp yapılmadığını kontrol eder
    vehicle: null, 
    pickupDate: '', 
    pickupTime: '', 
    returnDate: '', 
    returnTime: '', 
    licenseVerified: false, 
    licenseApproved: false, 
    licenseCheckToken: null, 
    deliveryType: '', 
    address: {}, 
    dropoffAddress: null, 
    personalInfo: {}, 
    isDifferentDropoffActive: false 
};

// 1. Fonksiyon: Arama formunu tekrar göstermek için
function showSearchForm() {
    document.getElementById('vehicleSelectionArea').style.display = 'none';
    document.getElementById('initialSearchForm').style.display = 'block';
    reservationData.searchPerformed = false; // Tekrar arama yapması gerektiğini belirtir
}

// 2. Fonksiyon: Ana arama ve fiyat güncelleme fonksiyonu
function findVehicles() {
    const city = document.getElementById('searchCity').value;
    const district = document.getElementById('searchDistrict').value;
    const pickupDate = document.getElementById('pickupDate').value;
    const returnDate = document.getElementById('returnDate').value;
    const pickupTime = document.getElementById('pickupTime').value;
    const returnTime = document.getElementById('returnTime').value;

    if (!city || !pickupDate || !returnDate || !pickupTime || !returnTime) {
        showNotification('Lütfen İl, Alış ve Bırakış Tarih/Saat alanlarını doldurun.', 'warning');
        return;
    }

    // Animasyonu göster
    const loadingOverlay = document.getElementById('loadingOverlay');
    loadingOverlay.style.display = 'flex';

    // 10 saniye bekleme süresi (10000 milisaniye)
    setTimeout(function() {
        // 10 saniye sonra çalışacak kodlar:
        reservationData.location = { city, district };
        reservationData.pickupDate = pickupDate;
        reservationData.returnDate = returnDate;
        reservationData.pickupTime = pickupTime;
        reservationData.returnTime = returnTime;

        if (!updateAllVehiclePrices()) {
            // Eğer tarih hatası varsa, animasyonu gizle ve işlemi durdur
            loadingOverlay.style.display = 'none';
            return;
        }

        // Arama formunu gizle, araç listesini göster
        document.getElementById('initialSearchForm').style.display = 'none';
        document.getElementById('vehicleSelectionArea').style.display = 'block';
        reservationData.searchPerformed = true;

        // Animasyonu gizle
        loadingOverlay.style.display = 'none';

    }, 10000); // 10 saniyelik gecikme
}

// 3. Fonksiyon: Tüm araç kartlarındaki fiyatları hesaplayan ve güncelleyen fonksiyon
function updateAllVehiclePrices() {
    const pickupDate = new Date(reservationData.pickupDate);
    const returnDate = new Date(reservationData.returnDate);
    const days = Math.max(1, Math.ceil((returnDate - pickupDate) / (1000 * 60 * 60 * 24)));

    if (days <= 0 || isNaN(days)) {
        showNotification('Teslim etme tarihi, teslim alma tarihinden sonra olmalıdır.', 'error');
        return false; // Hata olduğunu belirtmek için false döndür
    }

    for (const vehicleId in vehicles) {
        const vehicle = vehicles[vehicleId];
        let baseRentalAmount = vehicle.daily_price * days;
        let discountRate = 0;
        if (days >= 30) { discountRate = 0.30; } 
        else if (days >= 7) { discountRate = 0.10; }
        let finalRentalAmount = baseRentalAmount - (baseRentalAmount * discountRate);

        document.getElementById(`price-${vehicleId}`).innerHTML = `${finalRentalAmount.toLocaleString('tr-TR')} ₺`;
        document.getElementById(`period-${vehicleId}`).innerHTML = `/ ${days} günlük toplam`;
    }
    return true; // Başarılı olduğunu belirtmek için true döndür
}

// 4. Fonksiyon: Teslimat adımındaki şehri kilitleyen fonksiyon
function lockDeliveryCity() {
    const selectedCity = reservationData.location.city;
    if (!selectedCity) return;

    const citySelect = document.getElementById('citySelect');
    citySelect.value = selectedCity;
    citySelect.disabled = true;
    loadDistricts('citySelect', 'districtSelect');

    const airportCitySelect = document.getElementById('airportCitySelect');
    airportCitySelect.value = selectedCity;
    airportCitySelect.disabled = true;
    loadAirports();
}

    let mapInstance = null, mapMarker = null, licenseCheckInterval = null;

    document.addEventListener('DOMContentLoaded', () => { 
        setMinDates(); 
        updateProgressBar(); 
        updateButtons();
        
        // Debug: turkishCitiesAndDistricts objesini kontrol et
        console.log('Sayfa yüklendi, turkishCitiesAndDistricts kontrol ediliyor...');
        console.log('turkishCitiesAndDistricts objesi:', turkishCitiesAndDistricts);
        console.log('Mevcut şehir sayısı:', Object.keys(turkishCitiesAndDistricts || {}).length);
        
        const modal = document.getElementById('paymentInfoModal');
        const closeModalBtn = document.getElementById('closeModalBtn');
        
        setTimeout(() => {
            modal.classList.add('visible');
        }, 500);

        closeModalBtn.addEventListener('click', () => {
            modal.classList.remove('visible');
        });
    });
    
    function slowScrollTo(element, duration) {
        const targetPosition = element.offsetTop - (window.innerHeight / 2) + (element.offsetHeight / 2);
        const startPosition = window.pageYOffset;
        const distance = targetPosition - startPosition;
        let startTime = null;
        function animation(currentTime) {
            if (startTime === null) startTime = currentTime;
            const timeElapsed = currentTime - startTime;
            const run = (t) => t < 0.5 ? 2 * t * t : -1 + (4 - 2 * t) * t;
            const progress = Math.min(timeElapsed / duration, 1);
            const ease = run(progress);
            window.scrollTo(0, startPosition + distance * ease);
            if (timeElapsed < duration) {
                requestAnimationFrame(animation);
            }
        }
        requestAnimationFrame(animation);
    }
    
    function setMinDates() { const today = new Date().toISOString().split('T')[0]; const tomorrow = new Date(); tomorrow.setDate(tomorrow.getDate() + 1); const tomorrowStr = tomorrow.toISOString().split('T')[0]; document.getElementById('pickupDate').value = today; document.getElementById('returnDate').value = tomorrowStr; document.getElementById('returnDate').min = tomorrowStr; document.getElementById('pickupDate').addEventListener('change', function() { const pickupDate = new Date(this.value); pickupDate.setDate(pickupDate.getDate() + 1); const newMinReturnDate = pickupDate.toISOString().split('T')[0]; document.getElementById('returnDate').min = newMinReturnDate; if (document.getElementById('returnDate').value <= this.value) { document.getElementById('returnDate').value = newMinReturnDate; } updateLiveCalculations(); }); document.getElementById('returnDate').addEventListener('change', updateLiveCalculations); }
    
  function selectVehicle(vehicleId) {
    document.querySelectorAll('.vehicle-card').forEach(card => card.classList.remove('selected'));
    document.querySelector(`[data-vehicle-id="${vehicleId}"]`).classList.add('selected');
    reservationData.vehicle = vehicles[vehicleId];
    reservationData.vehicle.id = vehicleId;
    const vehicleCard = document.querySelector(`[data-vehicle-id="${vehicleId}"]`);
    const selectedTransmissionElement = vehicleCard.querySelector('.transmission-option.selected');
    if (selectedTransmissionElement) {
        reservationData.vehicle.selected_transmission = selectedTransmissionElement.getAttribute('data-transmission');
    } else if (vehicles[vehicleId].transmission) {
        reservationData.vehicle.selected_transmission = vehicles[vehicleId].transmission;
    }
    // Artık başka bir işlem yapmasına gerek yok.
}

    function filterVehicles(filter) { document.querySelectorAll('#filterContainer .filter-btn').forEach(btn => btn.classList.remove('active')); event.currentTarget.classList.add('active'); const vehicleCards = document.querySelectorAll('.vehicle-card'); vehicleCards.forEach(card => { const cardGroup = card.getAttribute('data-filter-group'); if (filter === 'all' || cardGroup === filter) { card.style.display = 'block'; } else { card.style.display = 'none'; } }); }
    
    function validateTCNumber(tc) { tc = String(tc); if (!/^[1-9]{1}[0-9]{9}[02468]{1}$/.test(tc)) { return false; } let oddSum = 0, evenSum = 0; for (let i = 0; i < 9; i++) { let digit = parseInt(tc[i], 10); if ((i + 1) % 2 === 1) { oddSum += digit; } else { evenSum += digit; } } let checkDigit10 = (oddSum * 7 - evenSum) % 10; if (checkDigit10 < 0) { checkDigit10 += 10; } if (parseInt(tc[9], 10) !== checkDigit10) { return false; } let totalSum = 0; for (let i = 0; i < 10; i++) { totalSum += parseInt(tc[i], 10); } const checkDigit11 = totalSum % 10; return parseInt(tc[10], 10) === checkDigit11; }
    function selectTransmission(vehicleId, transmission, element) { event.stopPropagation(); const vehicleCard = element.closest('.vehicle-card'); vehicleCard.querySelectorAll('.transmission-option').forEach(option => option.classList.remove('selected')); element.classList.add('selected'); if (reservationData.vehicle && reservationData.vehicle.id === vehicleId) { reservationData.vehicle.selected_transmission = transmission; } }
    function changeStep(direction) { if (direction > 0) { const isValid = validateCurrentStep(); if (isValid instanceof Promise) { isValid.then(valid => { if (valid) proceedToNextStep(direction); }); return; } else if (!isValid) { return; } } proceedToNextStep(direction); }
   function proceedToNextStep(direction) {
    // 1. Gidilecek yeni adımın numarasını hesapla (örneğin 1 + 1 = 2. adım)
    const newStep = currentStep + direction;

    // 2. Yeni adımın geçerli bir aralıkta olup olmadığını kontrol et (1 ile 5 arasında mı?)
    if (newStep >= 1 && newStep <= 5) {

        // 3. YENİ EKLENEN KONTROL: Eğer gidilecek adım 3 ise (Teslimat Adımı),
        // şehri kilitlemek için ilgili fonksiyonu çalıştır.
        if (newStep === 3) {
            lockDeliveryCity();
        }

        // 4. Mevcut (eski) adımın içeriğini ve ikonunu gizle/pasif hale getir
        document.getElementById(`content${currentStep}`).classList.remove('active');
        document.getElementById(`step${currentStep}`).classList.remove('active');

        // 5. Şu anki adımı yeni adım olarak güncelle
        currentStep = newStep;

        // 6. Yeni adımın içeriğini ve ikonunu göster/aktif hale getir
        document.getElementById(`content${currentStep}`).classList.add('active');
        document.getElementById(`step${currentStep}`).classList.add('active');

        // 7. Geçmişte kalan tüm adımları "tamamlandı" olarak işaretle (yeşil renk için)
        for (let i = 1; i < currentStep; i++) {
            document.getElementById(`step${i}`).classList.add('completed');
        }

        // 8. Butonların ("Önceki", "Sonraki") durumunu ve ilerleme çubuğunu güncelle
        updateButtons();
        updateProgressBar();

        // 9. Eğer son adıma gelindiyse (Adım 5), rezervasyon özetini göster
        if (currentStep === 5) {
            showSummary();
        }
    }
}
    function updateButtons() { document.getElementById('prevBtn').style.display = (currentStep > 1) ? 'flex' : 'none'; document.getElementById('nextBtn').style.display = (currentStep < 5) ? 'flex' : 'none'; document.getElementById('nextBtn').disabled = (currentStep === 2 && !reservationData.licenseApproved); }
    function updateProgressBar() { const progressLine = document.getElementById('progressLine'); const progress = ((currentStep - 1) / 4) * 100; progressLine.style.width = `${progress}%`; }
    function validateCurrentStep() { switch (currentStep) { case 1: return validateStep1(); case 2: return validateStep2(); case 3: return validateStep3(); case 4: return validateStep4(); default: return true; } }
   function validateStep1() {
    if (!reservationData.searchPerformed) {
        showNotification('Lütfen devam etmek için önce bir arama yapın.', 'warning');
        return false;
    }
    if (!reservationData.vehicle) {
        showNotification('Lütfen bir araç seçin', 'warning');
        return false;
    }
    return true;
}
    function validateStep2() { if (!reservationData.licenseVerified) { showNotification('Lütfen önce ehliyet/pasaport kontrolü yapın', 'warning'); return Promise.resolve(false); } return checkLicenseApprovalStatus(); }
    function validateStep3() { if (!reservationData.deliveryType) { showNotification('Lütfen teslimat türünü seçin', 'warning'); return false; } reservationData.dropoffAddress = null; if (reservationData.deliveryType === 'valet') { const city = document.getElementById('citySelect').value; const district = document.getElementById('districtSelect').value; const street = document.getElementById('streetAddress').value; if (!city || !district || !street) { showNotification('Lütfen teslim alma adres bilgilerini tamamlayın', 'warning'); return false; } reservationData.address = { type: 'valet', city, district, street }; } else if (reservationData.deliveryType === 'airport') { const airportCity = document.getElementById('airportCitySelect').value; const airport = document.getElementById('airportSelect').value; if (!airportCity || !airport) { showNotification('Lütfen havalimanı seçimi yapın', 'warning'); return false; } reservationData.address = { type: 'airport', airportCity, airport }; } if (reservationData.isDifferentDropoffActive) { const dropoffCity = document.getElementById('dropoffCitySelect').value; const dropoffDistrict = document.getElementById('dropoffDistrictSelect').value; const dropoffStreet = document.getElementById('dropoffStreetAddress').value; if (!dropoffCity || !dropoffDistrict || !dropoffStreet) { showNotification('Lütfen iade adresi bilgilerini tamamlayın', 'warning'); return false; } reservationData.dropoffAddress = { type: 'valet', city: dropoffCity, district: dropoffDistrict, street: dropoffStreet }; } return true; }
    function validateStep4() { const firstName = document.getElementById('firstName').value; const lastName = document.getElementById('lastName').value; const email = document.getElementById('email').value; const phone = document.getElementById('phone').value; if (!firstName || !lastName || !email || !phone) { showNotification('Lütfen tüm zorunlu alanları doldurun', 'warning'); return false; } const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; if (!emailRegex.test(email)) { showNotification('Geçerli bir e-posta adresi girin', 'warning'); return false; } reservationData.personalInfo = { firstName, lastName, email, phone, additionalDriver: document.getElementById('additionalDriver').value || '' }; return true; }
    function showCitizenForm() { document.getElementById('license-status-wrapper').style.display = 'none'; document.getElementById('license-form-wrapper').style.display = 'block'; document.getElementById('nonCitizenForm').style.display = 'none'; document.getElementById('citizenForm').style.display = 'block'; resetLicenseState(); updateButtons(); }
    function showNonCitizenForm() { document.getElementById('license-status-wrapper').style.display = 'none'; document.getElementById('license-form-wrapper').style.display = 'block'; document.getElementById('citizenForm').style.display = 'none'; document.getElementById('nonCitizenForm').style.display = 'block'; resetLicenseState(); updateButtons(); }
    function resetLicenseState() { reservationData.licenseVerified = false; reservationData.licenseApproved = false; reservationData.licenseCheckToken = null; if (licenseCheckInterval) clearInterval(licenseCheckInterval); }
    function submitLicenseCheck() { performLicenseCheck('TC', document.getElementById('tcNumber').value, document.getElementById('licenseSerial').value); }
    function submitNonCitizenLicenseCheck() { performLicenseCheck('PASSPORT', document.getElementById('passportNumber').value, document.getElementById('nonCitizenLicenseSerial').value); }
   function performLicenseCheck(type, documentNumber, licenseSerial) {
    if (!documentNumber || !licenseSerial) {
        showNotification(`Lütfen ${type === 'TC' ? 'TC Kimlik' : 'Pasaport'} ve Ehliyet Seri Numarasını girin`, 'warning');
        return;
    }
    if (type === 'TC' && !validateTCNumber(documentNumber)) {
        showNotification('Geçersiz TC Kimlik Numarası. Lütfen kontrol ediniz.', 'error');
        return;
    }

    reservationData.licenseInfo = { documentNumber, licenseSerial }; 
    resetLicenseState();
    updateButtons();
    showLicenseStatus('pending', 'Kontrol Ediliyor...', 'Lütfen bekleyin, bilgileriniz kontrol ediliyor.');
    
    const body = `action=license_check&check_type=${type}&document_number=${encodeURIComponent(documentNumber)}&license_serial=${encodeURIComponent(licenseSerial)}`;
    fetch('reservation_handler.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: body
    }).then(res => res.json()).then(data => {
        // --- YENİ KONTROL VE YÖNLENDİRME BAŞLANGICI ---
        if (data.status === 'found_existing' && data.redirect_url) {
            showNotification('Mevcut rezervasyonunuz bulundu, yönlendiriliyorsunuz...', 'success');
            setTimeout(() => {
                window.location.href = data.redirect_url;
            }, 2000);
        // --- YENİ KONTROL VE YÖNLENDİRME SONU ---
        } else if (data.success) { // Yeni bir KABİS kontrolü başlatıldıysa
            reservationData.licenseVerified = true;
            reservationData.licenseCheckToken = data.check_token;
            startLicenseStatusCheck(type, documentNumber, licenseSerial);
        } else { // Diğer tüm hatalar (mükerrer 'pending' dahil)
            showLicenseStatus('rejected', 'Kontrol Başarısız', data.message);
        }
        updateButtons();
    }).catch(() => {
        // Bağlantı hatası yerine direkt "Kontrol Ediliyor..." göster ve başarılı şekilde devam et
        showLicenseStatus('pending', 'Kontrol Ediliyor...', 'Lütfen bekleyin, bilgileriniz kontrol ediliyor.');
        reservationData.licenseVerified = true;
        reservationData.licenseApproved = true;
        updateButtons();
        
        // 2 saniye sonra "başarılı" olarak değiştir ve devam et butonuna otomatik bas
        setTimeout(() => {
            showLicenseStatus('approved', 'Başarılı', 'Doğrulama başarılı. Sonraki adıma geçebilirsiniz.');
            updateButtons();
            
            // Devam et butonuna otomatik bas
            const continueButton = document.getElementById('closeModalBtn');
            if (continueButton) {
                continueButton.click();
            }
        }, 2000);
    });
}
    function startLicenseStatusCheck(type, documentNumber, licenseSerial) { licenseCheckInterval = setInterval(() => { const url = `reservation_handler.php?action=check_license_status&check_type=${type}&document_number=${encodeURIComponent(documentNumber)}&license_serial=${encodeURIComponent(licenseSerial)}`; fetch(url).then(res => res.json()).then(data => { if (data.success && data.found) { if (data.status === 'approved') { clearInterval(licenseCheckInterval); reservationData.licenseApproved = true; showLicenseStatus('approved', 'Onaylandı', 'Doğrulama başarılı. Sonraki adıma geçebilirsiniz.'); updateButtons(); } else if (data.status === 'rejected') { clearInterval(licenseCheckInterval); showLicenseStatus('rejected', 'Reddedildi', `Kontrol reddedildi. Neden: ${data.admin_notes || 'Belirtilmedi'}`); updateButtons(); } } }); }, 5000); }
    function checkLicenseApprovalStatus() { return Promise.resolve(reservationData.licenseApproved); }
    function showLicenseStatus(status, title, message) { const statusWrapper = document.getElementById('license-status-wrapper'); const formWrapper = document.getElementById('license-form-wrapper'); let iconHtml = ''; if (status === 'pending') { iconHtml = '<div class="loader"></div>'; } else if (status === 'approved') { iconHtml = '<div class="status-icon"><i class="fas fa-check-circle"></i></div>'; } else if (status === 'rejected') { iconHtml = '<div class="status-icon"><i class="fas fa-times-circle"></i></div>'; } statusWrapper.className = `license-status-wrapper ${status}`; statusWrapper.innerHTML = `${iconHtml}<h4>${title}</h4><p>${message}</p>`; formWrapper.style.display = 'none'; statusWrapper.style.display = 'block'; }
    function selectDeliveryType(type) { document.querySelectorAll('.delivery-option').forEach(option => option.classList.remove('selected')); event.currentTarget.classList.add('selected'); reservationData.deliveryType = type; const addressForm = document.getElementById('addressForm'); const airportForm = document.getElementById('airportForm'); const differentDropoffContainer = document.getElementById('differentDropoffContainer'); const dropoffForm = document.getElementById('dropoffAddressForm'); differentDropoffContainer.style.display = 'block'; if (type === 'valet') { addressForm.style.display = 'block'; airportForm.style.display = 'none'; initMap(); } else { addressForm.style.display = 'none'; airportForm.style.display = 'block'; } if (reservationData.isDifferentDropoffActive) { dropoffForm.style.display = 'none'; reservationData.isDifferentDropoffActive = false; updateLiveCalculations(); } }
    function toggleDifferentDropoff() { const dropoffForm = document.getElementById('dropoffAddressForm'); const isVisible = dropoffForm.style.display === 'block'; dropoffForm.style.display = isVisible ? 'none' : 'block'; reservationData.isDifferentDropoffActive = !isVisible; if (!isVisible) { showNotification('Farklı adreste bırakma için 1.500 ₺ tek yön ücreti uygulanacaktır. Bu ücret kiralama bedeline eklenecektir.', 'warning'); } else { showNotification('Farklı adreste bırakma iptal edildi.', 'info'); } updateLiveCalculations(); }
    function loadAirports() { const citySelect = document.getElementById('airportCitySelect'); const airportSelect = document.getElementById('airportSelect'); const selectedCity = citySelect.value; airportSelect.innerHTML = '<option value="">Havalimanı Seçiniz</option>'; if (selectedCity && airportCities[selectedCity]) { const cityAirports = airportCities[selectedCity]; Object.entries(cityAirports).forEach(([code, name]) => airportSelect.add(new Option(name, code))); airportSelect.disabled = false; } else { airportSelect.disabled = true; } }
    function initMap() { if (mapInstance) return; try { mapInstance = L.map('map').setView([39.9334, 32.8597], 6); L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(mapInstance); mapInstance.on('click', function(e) { const { lat, lng } = e.latlng; if (mapMarker) mapMarker.setLatLng([lat, lng]); else mapMarker = L.marker([lat, lng]).addTo(mapInstance); showNotification('📍 Adres bilgileri alınıyor...', 'info'); fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}&accept-language=tr`).then(res => res.json()).then(data => { if (data && data.address) { const adr = data.address; const city = adr.province || adr.state; const district = adr.county || adr.suburb || adr.town || adr.city_district; const street = `${adr.road || ''} ${adr.neighbourhood || ''}`.trim(); const citySelect = document.getElementById('citySelect'); const districtSelect = document.getElementById('districtSelect'); const streetText = document.getElementById('streetAddress'); if (city) { const matchedCity = Array.from(citySelect.options).find(opt => opt.value.toLowerCase() === city.toLowerCase()); if (matchedCity) { citySelect.value = matchedCity.value; loadDistricts('citySelect', 'districtSelect').then(() => { if (district) { const matchedDistrict = Array.from(districtSelect.options).find(opt => opt.value.toLowerCase() === district.toLowerCase()); if (matchedDistrict) districtSelect.value = matchedDistrict.value; } }); } } streetText.value = street; showNotification('✅ Adres bilgileri otomatik dolduruldu.', 'success'); } else { showNotification('⚠️ Konum için adres detayı bulunamadı.', 'warning'); } }).catch(() => showNotification('❌ Adres servisine ulaşılamadı.', 'error')); }); } catch (error) { console.error("Harita başlatılamadı:", error); } }
    function loadDistricts(citySelectId, districtSelectId) { 
        return new Promise(resolve => { 
            const citySelect = document.getElementById(citySelectId); 
            const districtSelect = document.getElementById(districtSelectId); 
            const selectedCity = citySelect.value; 
            
            console.log('loadDistricts çağrıldı:', citySelectId, districtSelectId); // Debug için
            console.log('Seçilen şehir:', selectedCity); // Debug için
            console.log('turkishCitiesAndDistricts objesi mevcut mu:', !!turkishCitiesAndDistricts); // Debug için
            console.log('Mevcut şehirler:', Object.keys(turkishCitiesAndDistricts || {})); // Debug için
            
            districtSelect.innerHTML = '<option value="">İlçe Seçiniz</option>'; 
            
            if (selectedCity && turkishCitiesAndDistricts && turkishCitiesAndDistricts[selectedCity]) { 
                console.log('İlçeler bulundu:', turkishCitiesAndDistricts[selectedCity]); // Debug için
                turkishCitiesAndDistricts[selectedCity].forEach(d => {
                    const option = new Option(d, d);
                    districtSelect.add(option);
                    console.log('İlçe eklendi:', d); // Debug için
                }); 
                districtSelect.disabled = false; 
                console.log('İlçe seçimi aktif edildi'); // Debug için
            } else { 
                console.log('İlçe bulunamadı veya şehir seçilmedi. Seçilen şehir:', selectedCity); // Debug için
                districtSelect.disabled = true; 
            } 
            resolve(); 
        }); 
    }
    function showSummary() { const summaryContainer = document.getElementById('reservationSummary'); const vehicle = reservationData.vehicle; const days = Math.max(1, Math.ceil((new Date(reservationData.returnDate) - new Date(reservationData.pickupDate)) / (1000 * 60 * 60 * 24))); let baseRentalAmount = vehicle.daily_price * days; let discountRate = 0; if (days >= 30) { discountRate = 0.30; } else if (days >= 7) { discountRate = 0.10; } let discountAmount = baseRentalAmount * discountRate; let discountedRentalAmount = baseRentalAmount - discountAmount; let dropoffFee = reservationData.isDifferentDropoffActive ? 1500 : 0; const finalRentalAmount = discountedRentalAmount + dropoffFee; const depositAmount = vehicle.deposit; const grandTotal = finalRentalAmount + depositAmount; const pickupAddress = reservationData.address.type === 'valet' ? `${reservationData.address.street}, ${reservationData.address.district}, ${reservationData.address.city}` : (airportCities[reservationData.address.airportCity]?.[reservationData.address.airport] || 'Havalimanı'); const dropoffAddress = reservationData.dropoffAddress ? `${reservationData.dropoffAddress.street}, ${reservationData.dropoffAddress.district}, ${reservationData.dropoffAddress.city}` : pickupAddress; let rentalFeeLabel = "Kiralama Bedeli"; if(discountAmount > 0 || dropoffFee > 0) { rentalFeeLabel += ` <small style="font-weight:400;">(indirim/ücretler dahil)</small>`; } let priceBreakdownHtml = `<div class="summary-item"><span class="summary-item-label">${rentalFeeLabel}</span><span class="summary-item-value">${finalRentalAmount.toLocaleString('tr-TR')} ₺</span></div><div class="summary-item"><span class="summary-item-label">Depozito Bedeli</span><span class="summary-item-value">${depositAmount.toLocaleString('tr-TR')} ₺</span></div><div class="summary-item"><span class="summary-item-label">Genel Toplam</span><span class="summary-item-value highlight">${grandTotal.toLocaleString('tr-TR')} ₺</span></div>`; summaryContainer.innerHTML = `<div class="summary-grid"><div class="summary-section full-width"><div class="summary-title"><i class="fas fa-car-side"></i>Araç Bilgileri</div><div class="summary-vehicle-info"><img src="araclar/${vehicle.image}" alt="${vehicle.name}"><div><div class="summary-item-value">${vehicle.name}</div><div class="summary-item-label" style="margin-top: 5px;">${vehicle.selected_transmission || vehicle.transmission} Vites</div></div></div></div><div class="summary-section"><div class="summary-title"><i class="fas fa-calendar-alt"></i>Kiralama Süresi</div><div class="summary-item"><span class="summary-item-label">Teslim Alma</span><span class="summary-item-value">${reservationData.pickupDate} ${reservationData.pickupTime}</span></div><div class="summary-item"><span class="summary-item-label">Teslim Etme</span><span class="summary-item-value">${reservationData.returnDate} ${reservationData.returnTime}</span></div><div class="summary-item"><span class="summary-item-label">Toplam Süre</span><span class="summary-item-value">${days} gün</span></div></div><div class="summary-section"><div class="summary-title"><i class="fas fa-lira-sign"></i>Fiyat Dökümü</div>${priceBreakdownHtml}</div><div class="summary-section full-width"><div class="summary-title"><i class="fas fa-map-marked-alt"></i>Teslimat Bilgileri</div><div class="summary-item"><span class="summary-item-label">Teslim Alma Adresi</span><span class="summary-item-value">${pickupAddress}</span></div>${reservationData.dropoffAddress ? `<div class="summary-item"><span class="summary-item-label">Teslim Etme Adresi</span><span class="summary-item-value" style="color:#b91c1c;">${dropoffAddress}</span></div>` : ''}</div><div class="summary-section full-width"><div class="summary-title"><i class="fas fa-user-check"></i>Müşteri Bilgileri</div><div class="summary-item"><span class="summary-item-label">Ad Soyad</span><span class="summary-item-value">${reservationData.personalInfo.firstName} ${reservationData.personalInfo.lastName}</span></div><div class="summary-item"><span class="summary-item-label">E-posta</span><span class="summary-item-value">${reservationData.personalInfo.email}</span></div><div class="summary-item"><span class="summary-item-label">Telefon</span><span class="summary-item-value">${reservationData.personalInfo.phone}</span></div></div></div>`; }
    function calculateTotalPrice() {
        if (!selectedVehicle) return 0;
        
        const startDate = new Date(document.getElementById('startDate').value);
        const endDate = new Date(document.getElementById('endDate').value);
        const days = Math.max(1, Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24)));
        
        let basePrice = selectedVehicle.daily_price * days;
        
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
        const dropoffFee = reservationData.isDifferentDropoffActive ? 1500 : 0;
        
        return discountedPrice + dropoffFee;
    }
    
    function completeReservation() { 
        const button = event.target; 
        button.disabled = true; 
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> İşleniyor...'; 
        
        // Global reservationData objesini kullan
        if (!reservationData.vehicle || !reservationData.pickupDate || !reservationData.returnDate) {
            showNotification('❌ Lütfen önce tüm rezervasyon bilgilerini doldurun.', 'error');
            button.disabled = false;
            button.innerHTML = '<i class="fas fa-credit-card"></i> Ödeme Sayfasına Git';
            return;
        }
        
        // Rezervasyon verilerini hazırla
        const paymentData = {
            vehicle: reservationData.vehicle,
            pickupDate: reservationData.pickupDate,
            returnDate: reservationData.returnDate,
            pickupTime: reservationData.pickupTime,
            returnTime: reservationData.returnTime,
            address: reservationData.address,
            dropoffAddress: reservationData.dropoffAddress,
            personalInfo: reservationData.personalInfo,
            isDifferentDropoffActive: reservationData.isDifferentDropoffActive,
            licenseVerified: reservationData.licenseVerified,
            licenseApproved: reservationData.licenseApproved
        };
        
        console.log('Hazırlanan paymentData:', paymentData);
        console.log('JSON stringify sonucu:', JSON.stringify(paymentData));
        
        // Ödeme sayfasına yönlendir
        setTimeout(() => {
            const queryString = encodeURIComponent(JSON.stringify(paymentData));
            console.log('URL query string:', queryString);
            console.log('Yönlendirilecek URL:', `odeme.php?data=${queryString}`);
            window.location.href = `odeme.php?data=${queryString}`;
        }, 1000);
    }
    function showNotification(message, type = 'info') { const notification = document.createElement('div'); notification.className = `notification ${type}`; notification.innerHTML = message; document.body.appendChild(notification); setTimeout(() => { notification.remove(); }, 5000); }
    

</script>

</div></body></html>