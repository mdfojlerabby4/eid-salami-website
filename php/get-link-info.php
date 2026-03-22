<?php
// php/get-link-info.php
require_once 'config.php';

header('Content-Type: application/json');

$linkCode = $_GET['code'] ?? '';

try {
    $stmt = $pdo->prepare("
        SELECT l.*, u.name, u.mobile 
        FROM salami_links l 
        JOIN users u ON l.user_id = u.id 
        WHERE l.link_code = ?
    ");
    $stmt->execute([$linkCode]);
    $link = $stmt->fetch();
    
    if ($link) {
        echo json_encode(['success' => true, 'link' => $link]);
    } else {
        echo json_encode(['success' => false, 'message' => 'লিংক পাওয়া যায়নি']);
    }
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>