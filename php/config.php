<?php
// php/config.php
session_start();

// ডাটাবেস কানেকশন
$host = 'sql301.infinityfree.com';
$dbname = 'if0_41402918_eid_salami';
$username = 'if0_41402918';
$password = 'Rabby1814';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . $e->getMessage()
    ]);
    die();
}

// ওয়েবসাইট URL
define('SITE_URL', 'http://mdfojlerabby.kesug.com');
?>