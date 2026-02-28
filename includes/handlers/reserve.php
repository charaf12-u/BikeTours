<?php
header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// 1. Fetch and Sanitize Input
$bike_id = filter_input(INPUT_POST, 'bike_id', FILTER_VALIDATE_INT);
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS);

// 2. Validation
if (!$bike_id || !$email || !$phone) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all fields correctly.']);
    exit;
}

if (!$pdo) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit;
}

try {
    // 3. Securely Insert Data using Prepared Statements
    $stmt = $pdo->prepare("INSERT INTO reservations (bike_id, user_email, user_phone, status) VALUES (?, ?, ?, 'pending')");

    if ($stmt->execute([$bike_id, $email, $phone])) {
        echo json_encode(['success' => true, 'message' => 'Reservation request sent! We will contact you soon.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Could not save your reservation. Please try again.']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error. Make sure the table exists by running verify_setup.php.']);
}
?>