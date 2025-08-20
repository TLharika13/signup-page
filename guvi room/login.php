<?php
header('Content-Type: application/json');
require 'db_mysql.php';
require 'db_redis.php';
require 'db_mongo.php';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    echo json_encode(['success' => false, 'message' => 'All fields required']);
    exit;
}

try {
    $pdo = getPDO();

    $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE email = :email');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        logLoginActivity(null, $email, false); // Log failed attempt in MongoDB
        echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
        exit;
    }

    $sessionToken = bin2hex(random_bytes(32));
    storeSession($sessionToken, $user['id']);

    logLoginActivity($user['id'], $email, true); // Log successful login

    echo json_encode(['success' => true, 'sessionToken' => $sessionToken]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
?>
