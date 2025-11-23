<?php
// Veritabanı bağlantısı
$db_host = 'localhost';
$db_name = 'avis_admin';
$db_user = 'root';
$db_pass = '';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Veritabanı bağlantı hatası']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Geçersiz istek']);
    exit();
}

// Dosya yükleme kontrolü
if (!isset($_FILES['paymentProof']) || $_FILES['paymentProof']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'Dosya yükleme hatası']);
    exit();
}

$file = $_FILES['paymentProof'];
$paymentNote = $_POST['paymentNote'] ?? '';
$paymentDate = $_POST['paymentDate'] ?? '';
$reservationData = $_POST['reservationData'] ?? '';

// Dosya türü kontrolü
$allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'application/pdf'];
if (!in_array($file['type'], $allowedTypes)) {
    echo json_encode(['success' => false, 'message' => 'Sadece resim ve PDF dosyaları kabul edilir']);
    exit();
}

// Dosya boyutu kontrolü (5MB)
if ($file['size'] > 5 * 1024 * 1024) {
    echo json_encode(['success' => false, 'message' => 'Dosya boyutu 5MB\'dan küçük olmalıdır']);
    exit();
}

// Uploads klasörünü oluştur
$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Benzersiz dosya adı oluştur
$fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
$fileName = 'receipt_' . date('Y-m-d_H-i-s') . '_' . uniqid() . '.' . $fileExtension;
$filePath = $uploadDir . $fileName;

// Dosyayı yükle
if (!move_uploaded_file($file['tmp_name'], $filePath)) {
    echo json_encode(['success' => false, 'message' => 'Dosya yüklenemedi']);
    exit();
}

// Rezervasyon verilerini parse et
$reservationData = urldecode($reservationData);
$reservationData = str_replace('?data=', '', $reservationData);
$reservationData = json_decode($reservationData, true);

// Müşteri bilgilerini al
$customerName = '';
$customerEmail = '';
$vehicleName = '';
$pickupDate = '';
$returnDate = '';
$totalAmount = 0;
$depositAmount = 0;

if ($reservationData) {
    $customerName = $reservationData['personalInfo']['firstName'] . ' ' . ($reservationData['personalInfo']['lastName'] ?? '');
    $customerEmail = $reservationData['personalInfo']['email'] ?? '';
    $vehicleName = $reservationData['vehicle']['name'] ?? '';
    $pickupDate = $reservationData['pickupDate'] ?? '';
    $returnDate = $reservationData['returnDate'] ?? '';
    
    // Toplam tutarı hesapla
    if ($reservationData['vehicle']) {
        $startDate = new DateTime($reservationData['pickupDate']);
        $endDate = new DateTime($reservationData['returnDate']);
        $days = max(1, $endDate->diff($startDate)->days);
        
        $basePrice = $reservationData['vehicle']['daily_price'] * $days;
        
        // İndirim hesaplama
        $discountRate = 0;
        if ($days >= 30) {
            $discountRate = 0.30;
        } elseif ($days >= 7) {
            $discountRate = 0.10;
        }
        
        $discountAmount = $basePrice * $discountRate;
        $discountedPrice = $basePrice - $discountAmount;
        
        // Farklı adreste bırakma ücreti
        $dropoffFee = ($reservationData['isDifferentDropoffActive'] ?? false) ? 1500 : 0;
        
        $totalAmount = $discountedPrice + $dropoffFee;
        $depositAmount = $reservationData['vehicle']['deposit'] ?? 0;
    }
}

try {
    // Veritabanına kaydet
    $stmt = $pdo->prepare("INSERT INTO payment_receipts (customer_name, customer_email, vehicle_name, pickup_date, return_date, total_amount, deposit_amount, receipt_file, payment_note, payment_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->execute([
        $customerName,
        $customerEmail,
        $vehicleName,
        $pickupDate,
        $returnDate,
        $totalAmount,
        $depositAmount,
        $fileName,
        $paymentNote,
        $paymentDate
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Ödeme bilgileri başarıyla kaydedildi']);
    
} catch(PDOException $e) {
    // Hata durumunda dosyayı sil
    if (file_exists($filePath)) {
        unlink($filePath);
    }
    
    echo json_encode(['success' => false, 'message' => 'Veritabanı hatası: ' . $e->getMessage()]);
}
?>
