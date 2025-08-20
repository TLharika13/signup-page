<?php
header('Content-Type: application/json');
require 'db_mysql.php';
require 'db_redis.php';

$sessionToken = $_POST['sessionToken'] ?? '';
$action = $_POST['action'] ?? '';

if (!$sessionToken) {
    echo json_encode(['success' => false, 'message' => 'Missing session token']);
    exit;
}

$userId = getUserIdBySession($sessionToken);
if (!$userId) {
    echo json_encode(['success' => false, 'message' => 'Invalid session']);
    exit;
}

try {
    $pdo = getPDO();

    if ($action === 'fetch') {
        $stmt = $pdo->prepare('SELECT username, age, dob, contact FROM users WHERE id = :id');
        $stmt->execute([':id' => $userId]);
        $profile = $stmt->fetch();

        if ($profile) {
            echo json_encode(['success' => true, 'data' => $profile]);
        } else {
            echo json_encode(['success' => false, 'message' => 'User not found']);
        }
    } elseif ($action === 'update') {
        $age = $_POST['age'] ?? null;
        $dob = $_POST['dob'] ?? null;
        $contact = $_POST['contact'] ?? null;

        $stmt = $pdo->prepare('UPDATE users SET age = :age, dob = :dob, contact = :contact WHERE id = :id');
        $stmt->execute([
            ':age' => $age,
            ':dob' => $dob,
            ':contact' => $contact,
            ':id' => $userId,
        ]);

        echo json_encode(['success' => true, 'message' => 'Profile updated']);
    } elseif ($action === 'logout') {
        removeSession($sessionToken);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
?>
