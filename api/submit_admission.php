<?php
header('Content-Type: application/json');
require_once '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and grab POST data
    $fname = htmlspecialchars(trim($_POST['fname'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $department = htmlspecialchars(trim($_POST['department'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    // Validate
    if (empty($fname) || empty($email) || empty($phone) || empty($department)) {
        echo json_encode(["status" => "error", "message" => "Please fill all required fields."]);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO enquiries (fname, email, phone, department, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$fname, $email, $phone, $department, $message]);
        
        echo json_encode(["status" => "success", "message" => "Admission enquiry saved successfully."]);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>
