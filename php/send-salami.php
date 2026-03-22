<?php
// php/send-salami.php
require_once 'config.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'কোন ডাটা পাওয়া যায়নি']);
    exit;
}

$linkCode = $data['link_code'] ?? '';
$senderName = $data['sender_name'] ?? '';
$senderMobile = $data['sender_mobile'] ?? '';
$paymentMethod = $data['payment_method'] ?? '';
$paymentNumber = $data['payment_number'] ?? '';
$amount = $data['amount'] ?? '';
$note = $data['note'] ?? '';

if (empty($linkCode) || empty($senderMobile) || empty($paymentMethod) || empty($paymentNumber) || empty($amount)) {
    echo json_encode(['success' => false, 'message' => 'সব তথ্য দিন']);
    exit;
}

try {
    // লিংক খুঁজুন
    $stmt = $pdo->prepare("SELECT * FROM salami_links WHERE link_code = ?");
    $stmt->execute([$linkCode]);
    $link = $stmt->fetch();
    
    if (!$link) {
        echo json_encode(['success' => false, 'message' => 'ভালিড লিংক পাওয়া যায়নি']);
        exit;
    }
    
    // ট্রানজেকশন সেভ
    $stmt = $pdo->prepare("INSERT INTO transactions (link_id, sender_name, sender_mobile, sender_bkash, sender_nagad, amount, note) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    $bkash = ($paymentMethod == 'bkash') ? $paymentNumber : null;
    $nagad = ($paymentMethod == 'nagad') ? $paymentNumber : null;
    
    $stmt->execute([$link['id'], $senderName, $senderMobile, $bkash, $nagad, $amount, $note]);
    
    echo json_encode(['success' => true, 'message' => 'সালামি সফলভাবে পাঠানো হয়েছে']);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'ডাটাবেস ত্রুটি: ' . $e->getMessage()]);
}
?>