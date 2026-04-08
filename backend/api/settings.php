<?php
require_once '../config.php';
require_once '../db.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

if ($action === 'get_profile') {
    $user = findUserById($_SESSION['user_id']);
    if ($user) {
        echo json_encode([
            'success' => true,
            'user' => [
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'] ?? 'user'
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found.']);
    }
} elseif ($action === 'update_profile') {
    $name = sanitize($input['name'] ?? '');
    $email = sanitize($input['email'] ?? '');
    if (empty($name) || empty($email)) {
        echo json_encode(['success' => false, 'message' => 'Name and email are required.']);
        exit;
    }
    $existing = findUserByEmail($email);
    if ($existing && $existing['id'] != $_SESSION['user_id']) {
        echo json_encode(['success' => false, 'message' => 'Email already in use.']);
        exit;
    }
    updateUser($_SESSION['user_id'], ['name' => $name, 'email' => $email]);
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email'] = $email;
    echo json_encode(['success' => true, 'message' => 'Profile updated.']);
} elseif ($action === 'change_password') {
    $current = $input['current_password'] ?? '';
    $newPass = $input['new_password'] ?? '';
    if (strlen($newPass) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters.']);
        exit;
    }
    $user = findUserById($_SESSION['user_id']);
    if (!password_verify($current, $user['password_hash'])) {
        echo json_encode(['success' => false, 'message' => 'Current password is incorrect.']);
        exit;
    }
    updateUser($_SESSION['user_id'], ['password_hash' => password_hash($newPass, PASSWORD_DEFAULT)]);
    echo json_encode(['success' => true, 'message' => 'Password changed.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action.']);
}
