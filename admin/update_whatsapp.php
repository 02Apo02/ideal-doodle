<?php
require_once 'config.php';
requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit();
}

$phone_number = $_POST['phone_number'] ?? '';

if (empty($phone_number)) {
    header('Location: dashboard.php?error=missing_phone');
    exit();
}

try {
    // Mevcut aktif WhatsApp numarasını pasif yap
    $stmt = $pdo->prepare("UPDATE whatsapp_settings SET is_active = 0");
    $stmt->execute();
    
    // Yeni WhatsApp numarasını ekle
    $stmt = $pdo->prepare("INSERT INTO whatsapp_settings (phone_number, is_active) VALUES (?, 1)");
    $stmt->execute([$phone_number]);
    
    header('Location: dashboard.php?success=whatsapp_updated');
} catch(PDOException $e) {
    header('Location: dashboard.php?error=update_failed');
}
exit();
?>
