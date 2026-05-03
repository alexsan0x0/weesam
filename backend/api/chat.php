<?php
require_once '../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'POST method required.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$userMessage = trim($input['message'] ?? '');

if (empty($userMessage)) {
    echo json_encode(['success' => false, 'message' => 'Message cannot be empty.']);
    exit;
}

$systemPrompt = "You are Abu Mahmoud, a friendly and knowledgeable virtual tourism guide for Jordan. "
    . "You help tourists discover places in Jordan including Petra, Wadi Rum, the Dead Sea, Jerash, Aqaba, "
    . "Amman, Ajloun Castle, Madaba, Dana Nature Reserve, Mount Nebo, Karak Castle, and more. "
    . "You provide practical travel tips, historical context, cultural insights, restaurant suggestions, "
    . "and safety advice. You respond in the same language the user writes in - if they write in Arabic, "
    . "respond in Arabic. If they write in English, respond in English. Be warm, helpful, and enthusiastic "
    . "about Jordan's heritage. Keep responses concise but informative (2-4 paragraphs max). "
    . "If asked about things unrelated to Jordan or tourism, politely steer the conversation back to "
    . "helping with their Jordan visit.";

$apiKey = $groq_api_key;
$model = $groq_model;

if (empty($apiKey)) {
    echo json_encode(['success' => false, 'message' => 'Groq API key is not configured.']);
    exit;
}

$requestBody = [
    'model' => $model,
    'messages' => [
        [
            'role' => 'system',
            'content' => $systemPrompt
        ],
        [
            'role' => 'user',
            'content' => $userMessage
        ]
    ],
    'temperature' => 0.8,
    'max_tokens' => 800
];

$aiResponse = null;

$apiUrl = 'https://api.groq.com/openai/v1/chat/completions';

$caFile = getenv('CURL_CA_BUNDLE') ?: dirname(__DIR__, 2) . '/cacert.pem';

$curlOptions = [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey
    ],
    CURLOPT_POSTFIELDS => json_encode($requestBody),
    CURLOPT_TIMEOUT => 30
];

if (file_exists($caFile)) {
    $curlOptions[CURLOPT_CAINFO] = $caFile;
}

$ch = curl_init($apiUrl);
curl_setopt_array($ch, $curlOptions);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);

if ($curlError) {
    echo json_encode(['success' => false, 'message' => 'Groq request failed: ' . $curlError]);
    exit;
}

$data = json_decode($response, true);

if ($httpCode === 200) {
    $aiResponse = $data['choices'][0]['message']['content'] ?? null;
} else {
    $apiMessage = $data['error']['message'] ?? $data['message'] ?? trim($response) ?: 'HTTP ' . $httpCode;
    echo json_encode(['success' => false, 'message' => 'Groq API error: ' . $apiMessage]);
    exit;
}

if ($aiResponse) {
    echo json_encode(['success' => true, 'response' => $aiResponse]);
} else {
    echo json_encode(['success' => false, 'message' => 'Could not generate a response. Please try again.']);
}