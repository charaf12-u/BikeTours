<?php
require_once '../includes/core/auth.php';
require_login();
require_once '../includes/core/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$action = $_POST['action'] ?? '';
$id = $_POST['id'] ?? 0;
$type = $_POST['type'] ?? ''; // 'reservation' or 'message'

if (!$id || !$type) {
    echo json_encode(['success' => false, 'message' => 'Missing ID or type.']);
    exit;
}

try {
    if ($action === 'delete') {
        if ($type === 'reservation') {
            $stmt = $pdo->prepare("DELETE FROM reservations WHERE id = ?");
        } elseif ($type === 'message') {
            $stmt = $pdo->prepare("DELETE FROM contact_submissions WHERE id = ?");
        } else {
            throw new Exception("Invalid type.");
        }

        if ($stmt->execute([$id])) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Delete failed.']);
        }
    } elseif ($action === 'update_status') {
        $status = $_POST['status'] ?? '';
        if (!in_array($status, ['pending', 'confirmed'])) {
            throw new Exception("Invalid status.");
        }

        $stmt = $pdo->prepare("UPDATE reservations SET status = ? WHERE id = ?");
        if ($stmt->execute([$status, $id])) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Status update failed.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action.']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>