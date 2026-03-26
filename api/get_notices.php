<?php
header('Content-Type: application/json');
require_once '../db.php';

try {
    $stmt = $pdo->query("SELECT id, message, created_at FROM notices ORDER BY id DESC");
    $notices = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($notices);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
}
?>
