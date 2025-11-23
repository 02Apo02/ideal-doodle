<?php
require_once 'config.php';
requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit();
}

$bank_name = $_POST['bank_name'] ?? '';
$account_holder = $_POST['account_holder'] ?? '';
$iban = $_POST['iban'] ?? '';
$branch_code = $_POST['branch_code'] ?? '';
$account_number = $_POST['account_number'] ?? '';

if (empty($bank_name) || empty($account_holder) || empty($iban) || empty($branch_code) || empty($account_number)) {
    header('Location: dashboard.php?error=missing_fields');
    exit();
}

try {
    // Mevcut aktif banka bilgisini pasif yap
    $stmt = $pdo->prepare("UPDATE bank_info SET is_active = 0");
    $stmt->execute();
    
    // Yeni banka bilgisini ekle
    $stmt = $pdo->prepare("INSERT INTO bank_info (bank_name, account_holder, iban, branch_code, account_number, is_active) VALUES (?, ?, ?, ?, ?, 1)");
    $stmt->execute([$bank_name, $account_holder, $iban, $branch_code, $account_number]);
    
    header('Location: dashboard.php?success=bank_updated');
} catch(PDOException $e) {
    header('Location: dashboard.php?error=update_failed');
}
exit();
?>
