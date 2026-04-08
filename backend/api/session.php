<?php
require_once '../config.php';

header('Content-Type: application/json');

// Handle language change
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (isset($input['lang'])) {
        $_SESSION['lang'] = ($input['lang'] === 'ar') ? 'ar' : 'en';
    }
}

$lang = $_SESSION['lang'] ?? 'en';
$user = null;
if (isLoggedIn()) {
    $user = [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'email' => $_SESSION['user_email'],
        'role' => $_SESSION['user_role'] ?? 'user'
    ];
}

echo json_encode([
    'success' => true,
    'loggedIn' => isLoggedIn(),
    'isAdmin' => isAdmin(),
    'user' => $user,
    'lang' => $lang,
    'config' => [
        'googleMapsApiKey' => $google_maps_api_key,
        'siteName' => $site_name
    ]
]);
