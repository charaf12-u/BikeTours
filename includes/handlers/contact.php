<?php
header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

// 1. Fetch and Sanitize Input
$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_SPECIAL_CHARS);
$message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS);

// 2. Validation
if (!$name || !$email || !$subject || !$message) {
    echo json_encode(['status' => 'error', 'message' => 'Please fill in all fields correctly.']);
    exit;
}

if (!$pdo) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed.']);
    exit;
}

try {
    // 3. Securely Insert Data using Prepared Statements
    $stmt = $pdo->prepare("INSERT INTO contact_submissions (name, email, subject, message, ip_address) VALUES (?, ?, ?, ?, ?)");
    $ip_address = $_SERVER['REMOTE_ADDR'];

    if ($stmt->execute([$name, $email, $subject, $message, $ip_address])) {
        echo json_encode(['status' => 'success', 'message' => 'Thank you! Your message has been sent successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Could not save your message. Please try again.']);
    }
} catch (PDOException $e) {
    // Log error in production
    echo json_encode(['status' => 'error', 'message' => 'A database error occurred. Ensure the table exists.']);
}
?>