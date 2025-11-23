<?php
require_once 'config.php';
requireAdminLogin();

// Çıkış işlemi
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit();
}

// Banka bilgilerini getir
$bankInfo = null;
try {
    $stmt = $pdo->query("SELECT * FROM bank_info WHERE is_active = 1 LIMIT 1");
    $bankInfo = $stmt->fetch();
} catch(PDOException $e) {
    $error = 'Banka bilgileri yüklenemedi: ' . $e->getMessage();
}

// WhatsApp numarasını getir
$whatsappInfo = null;
try {
    $stmt = $pdo->query("SELECT * FROM whatsapp_settings WHERE is_active = 1 LIMIT 1");
    $whatsappInfo = $stmt->fetch();
} catch(PDOException $e) {
    $error = 'WhatsApp bilgileri yüklenemedi: ' . $e->getMessage();
}

// Dekontları getir
$receipts = [];
try {
    $stmt = $pdo->query("SELECT * FROM payment_receipts ORDER BY created_at DESC");
    $receipts = $stmt->fetchAll();
} catch(PDOException $e) {
    $error = 'Dekontlar yüklenemedi: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AVIS Admin - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            color: #333;
        }
        
        .container { max-width: 1400px; margin: 0 auto; padding: 20px; }
        
        /* Header */
        .header { 
            background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%); 
            border-radius: 20px; 
            padding: 30px; 
            text-align: center; 
            margin-bottom: 30px; 
            box-shadow: 0 20px 40px rgba(220, 38, 38, 0.2); 
            color: white; 
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 { font-size: 32px; font-weight: 800; margin: 0; }
        .header .user-info { text-align: right; }
        .header .user-info p { margin: 5px 0; opacity: 0.9; }
        
        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }
        
        /* Ana İçerik */
        .main-content { 
            background: rgba(255, 255, 255, 0.95); 
            backdrop-filter: blur(20px); 
            border-radius: 20px; 
            padding: 40px; 
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1); 
            min-height: 600px; 
        }
        
        .section-title { 
            font-size: 24px; 
            font-weight: 700; 
            color: #1e293b; 
            margin-bottom: 20px; 
            display: flex; 
            align-items: center; 
            gap: 15px; 
        }
        
        /* Kartlar */
        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f1f5f9;
        }
        
        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
        }
        
        .edit-btn {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 500;
        }
        
        .edit-btn:hover {
            background: #2563eb;
            transform: translateY(-1px);
        }
        
        /* Form Stilleri */
        .form-group { margin-bottom: 20px; }
        .form-group label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: 600; 
            color: #374151; 
        }
        .form-group input, .form-group textarea { 
            width: 100%; 
            padding: 12px; 
            border: 2px solid #e5e7eb; 
            border-radius: 8px; 
            font-size: 14px; 
            transition: border-color 0.3s ease; 
            font-family: inherit; 
        }
        .form-group input:focus, .form-group textarea:focus { 
            outline: none; 
            border-color: #3b82f6; 
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); 
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .save-btn {
            background: #10b981;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 600;
        }
        
        .save-btn:hover {
            background: #059669;
            transform: translateY(-1px);
        }
        
        /* Dekont Tablosu */
        .receipts-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .receipts-table th,
        .receipts-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .receipts-table th {
            background: #f8fafc;
            font-weight: 600;
            color: #374151;
        }
        
        .receipts-table tr:hover {
            background: #f8fafc;
        }
        
        .delete-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 12px;
        }
        
        .delete-btn:hover {
            background: #dc2626;
        }
        
        .status-badge {
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-approved { background: #d1fae5; color: #065f46; }
        .status-rejected { background: #fee2e2; color: #991b1b; }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container { padding: 15px; }
            .main-content { padding: 25px; }
            .form-row { grid-template-columns: 1fr; }
            .header { flex-direction: column; gap: 20px; }
            .receipts-table { font-size: 14px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-tachometer-alt"></i> AVIS Admin Dashboard</h1>
            <div class="user-info">
                <p>Hoş geldin, <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong></p>
                <a href="?logout=1" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Çıkış Yap
                </a>
            </div>
        </div>
        
        <!-- Ana İçerik -->
        <div class="main-content">
            <!-- Banka Bilgileri -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-university"></i> Banka Hesap Bilgileri
                    </div>
                    <button class="edit-btn" onclick="toggleEdit('bankForm')">
                        <i class="fas fa-edit"></i> Düzenle
                    </button>
                </div>
                
                <div id="bankInfo">
                    <?php if ($bankInfo): ?>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Banka Adı</label>
                                <input type="text" value="<?php echo htmlspecialchars($bankInfo['bank_name']); ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label>Hesap Sahibi</label>
                                <input type="text" value="<?php echo htmlspecialchars($bankInfo['account_holder']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>IBAN</label>
                                <input type="text" value="<?php echo htmlspecialchars($bankInfo['iban']); ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label>Şube Kodu</label>
                                <input type="text" value="<?php echo htmlspecialchars($bankInfo['branch_code']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Hesap Numarası</label>
                            <input type="text" value="<?php echo htmlspecialchars($bankInfo['account_number']); ?>" readonly>
                        </div>
                    <?php else: ?>
                        <p>Banka bilgileri bulunamadı.</p>
                    <?php endif; ?>
                </div>
                
                <form id="bankForm" method="POST" action="update_bank.php" style="display: none;">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="bank_name">Banka Adı</label>
                            <input type="text" id="bank_name" name="bank_name" value="<?php echo $bankInfo ? htmlspecialchars($bankInfo['bank_name']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="account_holder">Hesap Sahibi</label>
                            <input type="text" id="account_holder" name="account_holder" value="<?php echo $bankInfo ? htmlspecialchars($bankInfo['account_holder']) : ''; ?>" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="iban">IBAN</label>
                            <input type="text" id="iban" name="iban" value="<?php echo $bankInfo ? htmlspecialchars($bankInfo['iban']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="branch_code">Şube Kodu</label>
                            <input type="text" id="branch_code" name="branch_code" value="<?php echo $bankInfo ? htmlspecialchars($bankInfo['branch_code']) : ''; ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="account_number">Hesap Numarası</label>
                        <input type="text" id="account_number" name="account_number" value="<?php echo $bankInfo ? htmlspecialchars($bankInfo['account_number']) : ''; ?>" required>
                    </div>
                    <button type="submit" class="save-btn">
                        <i class="fas fa-save"></i> Kaydet
                    </button>
                </form>
            </div>
            
            <!-- WhatsApp Ayarları -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fab fa-whatsapp"></i> WhatsApp Numarası
                    </div>
                    <button class="edit-btn" onclick="toggleEdit('whatsappForm')">
                        <i class="fas fa-edit"></i> Düzenle
                    </button>
                </div>
                
                <div id="whatsappInfo">
                    <?php if ($whatsappInfo): ?>
                        <div class="form-group">
                            <label>WhatsApp Numarası</label>
                            <input type="text" value="<?php echo htmlspecialchars($whatsappInfo['phone_number']); ?>" readonly>
                        </div>
                    <?php else: ?>
                        <p>WhatsApp numarası bulunamadı.</p>
                    <?php endif; ?>
                </div>
                
                <form id="whatsappForm" method="POST" action="update_whatsapp.php" style="display: none;">
                    <div class="form-group">
                        <label for="phone_number">WhatsApp Numarası</label>
                        <input type="text" id="phone_number" name="phone_number" value="<?php echo $whatsappInfo ? htmlspecialchars($whatsappInfo['phone_number']) : ''; ?>" placeholder="+905555555555" required>
                    </div>
                    <button type="submit" class="save-btn">
                        <i class="fas fa-save"></i> Kaydet
                    </button>
                </form>
            </div>
            
            <!-- Dekontlar -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-receipt"></i> Ödeme Dekontları
                    </div>
                </div>
                
                <?php if (empty($receipts)): ?>
                    <p>Henüz dekont yüklenmemiş.</p>
                <?php else: ?>
                    <table class="receipts-table">
                        <thead>
                            <tr>
                                <th>Müşteri</th>
                                <th>Araç</th>
                                <th>Tarih</th>
                                <th>Tutar</th>
                                <th>Durum</th>
                                <th>Dekont</th>
                                <th>İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($receipts as $receipt): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($receipt['customer_name'] ?: 'Belirtilmemiş'); ?></strong><br>
                                        <small><?php echo htmlspecialchars($receipt['customer_email'] ?: 'E-posta yok'); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($receipt['vehicle_name'] ?: 'Belirtilmemiş'); ?></td>
                                    <td>
                                        <?php echo htmlspecialchars($receipt['pickup_date']); ?> - <?php echo htmlspecialchars($receipt['return_date']); ?>
                                    </td>
                                    <td>
                                        <strong><?php echo number_format($receipt['total_amount'], 2); ?> ₺</strong><br>
                                        <small>Depozito: <?php echo number_format($receipt['deposit_amount'], 2); ?> ₺</small>
                                    </td>
                                    <td>
                                        <span class="status-badge status-<?php echo $receipt['status']; ?>">
                                            <?php 
                                            switch($receipt['status']) {
                                                case 'pending': echo 'Beklemede'; break;
                                                case 'approved': echo 'Onaylandı'; break;
                                                case 'rejected': echo 'Reddedildi'; break;
                                            }
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="../uploads/<?php echo htmlspecialchars($receipt['receipt_file']); ?>" target="_blank" class="edit-btn">
                                            <i class="fas fa-eye"></i> Görüntüle
                                        </a>
                                    </td>
                                    <td>
                                        <button class="delete-btn" onclick="deleteReceipt(<?php echo $receipt['id']; ?>)">
                                            <i class="fas fa-trash"></i> Sil
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        function toggleEdit(formId) {
            const form = document.getElementById(formId);
            const info = formId === 'bankForm' ? document.getElementById('bankInfo') : document.getElementById('whatsappInfo');
            
            if (form.style.display === 'none') {
                form.style.display = 'block';
                info.style.display = 'none';
            } else {
                form.style.display = 'none';
                info.style.display = 'block';
            }
        }
        
        function deleteReceipt(id) {
            if (confirm('Bu dekontu silmek istediğinizden emin misiniz?')) {
                fetch('delete_receipt.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'id=' + id
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Hata: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Bir hata oluştu');
                });
            }
        }
    </script>
</body>
</html>
