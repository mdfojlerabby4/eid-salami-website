<?php
// php/send-request.php
require_once 'config.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || $data['type'] != 'request') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$request = $data['data'];

$requesterName = $request['requester_name'] ?? '';
$requesterMobile = $request['requester_mobile'] ?? '';
$targetMobile = $request['target_mobile'] ?? '';
$amount = $request['amount'] ?? null;
$note = $request['note'] ?? null;

if (empty($requesterMobile) || empty($targetMobile)) {
    echo json_encode(['success' => false, 'message' => 'মোবাইল নম্বর দিন']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO requests (requester_name, requester_mobile, target_mobile, note, amount) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$requesterName, $requesterMobile, $targetMobile, $note, $amount]);
    
    echo json_encode([
        'success' => true,
        'message' => 'রিকোয়েস্ট পাঠানো হয়েছে',
        'request_id' => $pdo->lastInsertId()
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'ডাটাবেস ত্রুটি: ' . $e->getMessage()]);
}
?>