<?php
require_once '../config.php';

header('Content-Type: application/json');

$lat = floatval($_GET['lat'] ?? 0);
$lng = floatval($_GET['lng'] ?? 0);
$radius = intval($_GET['radius'] ?? 5000);
if (!$lat || !$lng) {
    echo json_encode(['success' => false, 'message' => 'lat/lng required']);
    exit;
}

if ($radius > 50000) $radius = 50000;
if ($radius < 500) $radius = 500;

$apiKey = $google_maps_api_key;

$url = 'https://maps.googleapis.com/maps/api/place/nearbysearch/json?'
    . http_build_query([
        'location' => $lat . ',' . $lng,
        'radius' => $radius,
        'type' => 'lodging',
        'key' => $apiKey,
    ]);

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 15,
    CURLOPT_SSL_VERIFYPEER => false,
]);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

if ($curlError || $httpCode !== 200) {
    echo json_encode(['success' => false, 'message' => 'Failed to fetch hotels: ' . ($curlError ?: 'HTTP ' . $httpCode)]);
    exit;
}

$data = json_decode($response, true);

if ($data['status'] !== 'OK' && $data['status'] !== 'ZERO_RESULTS') {
    echo json_encode(['success' => false, 'message' => 'Google Places error: ' . $data['status']]);
    exit;
}

$hotels = [];
foreach ($data['results'] ?? [] as $place) {
    $photo = null;
    if (!empty($place['photos'][0]['photo_reference'])) {
        $photo = 'https://maps.googleapis.com/maps/api/place/photo?maxwidth=400&photoreference='
            . $place['photos'][0]['photo_reference'] . '&key=' . $apiKey;
    }

    $plat = $place['geometry']['location']['lat'];
    $plng = $place['geometry']['location']['lng'];
    $dlat = deg2rad($plat - $lat);
    $dlng = deg2rad($plng - $lng);
    $a = sin($dlat / 2) * sin($dlat / 2)
       + cos(deg2rad($lat)) * cos(deg2rad($plat)) * sin($dlng / 2) * sin($dlng / 2);
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    $distance = 6371 * $c; // km

    $hotels[] = [
        'place_id' => $place['place_id'],
        'name' => $place['name'],
        'address' => $place['vicinity'] ?? '',
        'lat' => $plat,
        'lng' => $plng,
        'rating' => $place['rating'] ?? null,
        'user_ratings_total' => $place['user_ratings_total'] ?? 0,
        'price_level' => $place['price_level'] ?? null,
        'photo' => $photo,
        'open_now' => $place['opening_hours']['open_now'] ?? null,
        'distance' => round($distance, 1),
    ];
}

usort($hotels, function ($a, $b) {
    return $a['distance'] <=> $b['distance'];
});

echo json_encode(['success' => true, 'hotels' => $hotels, 'count' => count($hotels)]);
