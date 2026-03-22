<?php
// php/create-link.php
require_once 'config.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'কোন ডাটা পাওয়া যায়নি']);
    exit;
}

$name = $data['name'] ?? '';
$mobile = $data['mobile'] ?? '';
$bkash = $data['bkash'] ?? null;
$nagad = $data['nagad'] ?? null;
$note = $data['note'] ?? '';

if (empty($mobile)) {
    echo json_encode(['success' => false, 'message' => 'মোবাইল নম্বর দিন']);
    exit;
}

if (empty($bkash) && empty($nagad)) {
    echo json_encode(['success' => false, 'message' => 'বিকাশ বা নগদ নম্বর দিন']);
    exit;
}

try {
    // ইউজার চেক বা তৈরি
    $stmt = $pdo->prepare("SELECT id FROM users WHERE mobile = ?");
    $stmt->execute([$mobile]);
    $user = $stmt->fetch();
    
    if (!$user) {
        $stmt = $pdo->prepare("INSERT INTO users (name, mobile, bkash_number, nagad_number) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $mobile, $bkash, $nagad]);
        $userId = $pdo->lastInsertId();
    } else {
        $userId = $user['id'];
        $stmt = $pdo->prepare("UPDATE users SET name = ?, bkash_number = ?, nagad_number = ? WHERE id = ?");
        $stmt->execute([$name, $bkash, $nagad, $userId]);
    }
    
    // ইউনিক লিংক কোড
    $linkCode = uniqid() . bin2hex(random_bytes(8));
    
    $stmt = $pdo->prepare("INSERT INTO salami_links (user_id, link_code, note, bkash_number, nagad_number) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$userId, $linkCode, $note, $bkash, $nagad]);
    
    $fullLink = SITE_URL . "/?link=" . $linkCode;
    
    echo json_encode([
        'success' => true,
        'link' => $fullLink,
        'user_id' => $userId,
        'message' => 'লিংক সফলভাবে তৈরি হয়েছে'
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'ডাটাবেস ত্রুটি: ' . $e->getMessage()]);
}
?>