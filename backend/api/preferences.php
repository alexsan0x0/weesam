<?php
require_once '../config.php';
require_once '../db.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $prefs = getUserPreferences($user_id);
    echo json_encode([
        'success' => true,
        'preferences' => $prefs
    ]);
    exit;
}

if ($method === 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    $preferences = $data['preferences'] ?? $_POST['preferences'] ?? [];

    if (!is_array($preferences)) {
        echo json_encode(['success' => false, 'message' => 'Invalid preferences array.']);
        exit;
    }

    $allowed = ['Historical', 'Nature', 'Religious', 'Adventure', 'City'];
    $validPrefs = array_intersect($preferences, $allowed);

    updateUserPreferences($user_id, array_values($validPrefs));

    echo json_encode([
        'success' => true,
        'message' => 'Preferences saved.',
        'preferences' => array_values($validPrefs)
    ]);
    exit;
}
