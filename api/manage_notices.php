<?php
require_once '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? '';

    if ($action == 'add') {
        $message = htmlspecialchars(trim($_POST['message'] ?? ''));
        if (!empty($message)) {
            $stmt = $pdo->prepare("INSERT INTO notices (message) VALUES (?)");
            $stmt->execute([$message]);
        }
    } elseif ($action == 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM notices WHERE id = ?");
            $stmt->execute([$id]);
        }
    }
}
// Redirect back to admin panel
header("Location: ../admin.php");
exit;
?>
