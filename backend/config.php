<?php

session_start();

$env_file = dirname(__DIR__) . '/.env';
if (file_exists($env_file)) {
    foreach (file($env_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $env_line) {
        if (strpos(trim($env_line), '#') === 0 || strpos($env_line, '=') === false) {
            continue;
        }
        [$env_key, $env_value] = array_map('trim', explode('=', $env_line, 2));
        if ($env_key !== '' && getenv($env_key) === false) {
            putenv($env_key . '=' . trim($env_value, "\"'"));
        }
    }
}

$db_host = 'ep-calm-lab-alag0l8u-pooler.c-3.eu-central-1.aws.neon.tech';
$db_port = '5432';
$db_name = 'neondb';
$db_user = 'neondb_owner';
$db_pass = 'npg_PrOcKE2Za9Gh';

$google_maps_api_key = 'AIzaSyDb9lDX6ULJGKE74MK9iNJJFpdnKUgWThE';
$groq_api_key = getenv('GROQ_API_KEY') ?: '';
$groq_model = getenv('GROQ_MODEL') ?: 'llama-3.1-8b-instant';

$site_name = 'Dalili';
$site_url = 'http://102.203.200.31:9001';

$upload_dir = __DIR__ . '/uploads';
$upload_url = '/uploads'; 

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

date_default_timezone_set('Asia/Amman');

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = ($_GET['lang'] === 'ar') ? 'ar' : 'en';
}
$lang = $_SESSION['lang'] ?? 'en';
$isArabic = ($lang === 'ar');

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function getCurrentUser() {
    if (isLoggedIn()) {
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'role' => $_SESSION['user_role'] ?? 'user'
        ];
    }
    return null;
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function t($en, $ar) {
    global $isArabic;
    return $isArabic ? $ar : $en;
}
