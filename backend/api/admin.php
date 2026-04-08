<?php
require_once '../config.php';
require_once '../db.php';

header('Content-Type: application/json');

if (!isLoggedIn() || !isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

if ($action === 'stats') {
    $db = getDB();
    $users = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $places = $db->query("SELECT COUNT(*) FROM places")->fetchColumn();
    $favorites = $db->query("SELECT COUNT(*) FROM favorites")->fetchColumn();
    echo json_encode(['success' => true, 'stats' => ['users' => $users, 'places' => $places, 'favorites' => $favorites]]);
} elseif ($action === 'get_places') {
    $places = getAllPlaces();
    echo json_encode(['success' => true, 'places' => $places]);
} elseif ($action === 'get_users') {
    $db = getDB();
    $stmt = $db->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC");
    echo json_encode(['success' => true, 'users' => $stmt->fetchAll()]);
} elseif ($action === 'create_place') {
    $id = sanitize($input['id'] ?? '');
    $name = sanitize($input['name'] ?? '');
    if (empty($id) || empty($name)) {
        echo json_encode(['success' => false, 'message' => 'ID and name are required.']);
        exit;
    }
    createPlace($input);
    echo json_encode(['success' => true, 'message' => 'Place created.']);
} elseif ($action === 'update_place') {
    $id = sanitize($input['place_id'] ?? '');
    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'Place ID is required.']);
        exit;
    }
    updatePlace($id, $input);
    echo json_encode(['success' => true, 'message' => 'Place updated.']);
} elseif ($action === 'delete_place') {
    $id = sanitize($input['place_id'] ?? '');
    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'Place ID is required.']);
        exit;
    }
    deletePlace($id);
    echo json_encode(['success' => true, 'message' => 'Place deleted.']);
} elseif ($action === 'update_user') {
    $userId = $input['user_id'] ?? '';
    $data = [];
    if (!empty($input['name'])) $data['name'] = sanitize($input['name']);
    if (!empty($input['email'])) $data['email'] = sanitize($input['email']);
    if (!empty($input['role'])) $data['role'] = sanitize($input['role']);
    if (empty($userId) || empty($data)) {
        echo json_encode(['success' => false, 'message' => 'User ID and data required.']);
        exit;
    }
    updateUser($userId, $data);
    echo json_encode(['success' => true, 'message' => 'User updated.']);
} elseif ($action === 'delete_user') {
    $userId = $input['user_id'] ?? '';
    if (empty($userId)) {
        echo json_encode(['success' => false, 'message' => 'User ID is required.']);
        exit;
    }
    deleteUser($userId);
    echo json_encode(['success' => true, 'message' => 'User deleted.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action.']);
}
