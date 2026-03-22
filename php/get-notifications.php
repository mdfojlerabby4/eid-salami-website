<?php
// php/get-notifications.php
require_once 'config.php';

header('Content-Type: application/json');

$userId = $_GET['user_id'] ?? 0;

try {
    $stmt = $pdo->prepare("SELECT id FROM salami_links WHERE user_id = ?");
    $stmt->execute([$userId]);
    $links = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($links)) {
        echo json_encode(['success' => true, 'notifications' => []]);
        exit;
    }
    
    $placeholders = implode(',', array_fill(0, count($links), '?'));
    $stmt = $pdo->prepare("SELECT * FROM transactions WHERE link_id IN ($placeholders) ORDER BY created_at DESC");
    $stmt->execute($links);
    $transactions = $stmt->fetchAll();
    
    echo json_encode(['success' => true, 'notifications' => $transactions]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>