<?php
require_once 'config.php';
requireAdminLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Geçersiz istek']);
    exit();
}

$id = $_POST['id'] ?? 0;

if (empty($id) || !is_numeric($id)) {
    echo json_encode(['success' => false, 'message' => 'Geçersiz ID']);
    exit();
}

try {
    // Dekont dosyasını bul
    $stmt = $pdo->prepare("SELECT receipt_file FROM payment_receipts WHERE id = ?");
    $stmt->execute([$id]);
    $receipt = $stmt->fetch();
    
    if ($receipt) {
        // Fiziksel dosyayı sil
        $file_path = "../uploads/" . $receipt['receipt_file'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
        
        // Veritabanından sil
        $stmt = $pdo->prepare("DELETE FROM payment_receipts WHERE id = ?");
        $stmt->execute([$id]);
        
        echo json_encode(['success' => true, 'message' => 'Dekont başarıyla silindi']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Dekont bulunamadı']);
    }
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Veritabanı hatası: ' . $e->getMessage()]);
}
exit();
?>
