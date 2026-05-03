<?php
require_once '../config.php';
require_once '../db.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? 'index';

try {
    $db = getDB();

    if ($action === 'recommended') {
        $preferences = [];
        if (isLoggedIn()) {
            $preferences = getUserPreferences($_SESSION['user_id']) ?: [];
        }

        $places = searchPlaces();
        
        $stmt = $db->query("SELECT place_id, AVG(rating) as avg_rating, COUNT(*) as review_count FROM reviews GROUP BY place_id");
        $ratingsRaw = $stmt->fetchAll();
        $ratings = [];
        $counts = [];
        foreach ($ratingsRaw as $r) {
            $ratings[$r['place_id']] = $r['avg_rating'];
            $counts[$r['place_id']] = $r['review_count'];
        }

        foreach ($places as &$p) {
            $p['avg_rating'] = isset($ratings[$p['id']]) ? round($ratings[$p['id']], 1) : null;
            $p['review_count'] = $counts[$p['id']] ?? 0;
            $p['images'] = !empty($p['images']) ? json_decode($p['images'], true) : [];
        }
        unset($p);

        if (!empty($preferences)) {
            $preferred = [];
            $others = [];
            $prefsLower = array_map('strtolower', $preferences);
            foreach ($places as $p) {
                if (in_array(strtolower($p['category'] ?? ''), $prefsLower)) {
                    $preferred[] = $p;
                } else {
                    $others[] = $p;
                }
            }
            $places = array_merge($preferred, $others);
        }

        echo json_encode(['success' => true, 'places' => $places]);
        exit;
    }

    if ($action === 'nearby') {
        $lat = floatval($_GET['lat'] ?? 0);
        $lng = floatval($_GET['lng'] ?? 0);
        $radius = floatval($_GET['radius'] ?? 100);

        if (!$lat || !$lng) {
            echo json_encode(['success' => false, 'message' => 'lat/lng required']);
            exit;
        }

        $haversine = "(6371 * acos(cos(radians(?)) * cos(radians(lat)) * cos(radians(lng) - radians(?)) + sin(radians(?)) * sin(radians(lat))))";
        
        $sql = "SELECT *, $haversine AS distance FROM places WHERE $haversine <= ? ORDER BY distance";
        $stmt = $db->prepare($sql);
        $stmt->execute([$lat, $lng, $lat, $lat, $lng, $lat, $radius]);
        $places = $stmt->fetchAll();

        $rStmt = $db->query("SELECT place_id, AVG(rating) as avg_rating FROM reviews GROUP BY place_id");
        $ratingsRaw = $rStmt->fetchAll();
        $ratings = [];
        foreach ($ratingsRaw as $r) {
            $ratings[$r['place_id']] = $r['avg_rating'];
        }

        foreach ($places as &$p) {
            $p['avg_rating'] = isset($ratings[$p['id']]) ? round($ratings[$p['id']], 1) : null;
            $p['distance'] = round($p['distance'], 1);
            $p['images'] = !empty($p['images']) ? json_decode($p['images'], true) : [];
        }
        unset($p);

        echo json_encode(['success' => true, 'places' => $places]);
        exit;
    }

    $category = $_GET['category'] ?? null;
    $search = $_GET['search'] ?? null;

    $places = searchPlaces($search, $category);

    if ($places === false) {
        echo json_encode(['success' => false, 'message' => 'Could not load places data.']);
        exit;
    }

    $rStmt = $db->query("SELECT place_id, AVG(rating) as avg_rating, COUNT(*) as review_count FROM reviews GROUP BY place_id");
    $ratingsRaw = $rStmt->fetchAll();
    $ratings = [];
    $counts = [];
    foreach ($ratingsRaw as $r) {
        $ratings[$r['place_id']] = $r['avg_rating'];
        $counts[$r['place_id']] = $r['review_count'];
    }

    foreach ($places as &$p) {
        $p['avg_rating'] = isset($ratings[$p['id']]) ? round($ratings[$p['id']], 1) : null;
        $p['review_count'] = $counts[$p['id']] ?? 0;
        $p['images'] = !empty($p['images']) ? json_decode($p['images'], true) : [];
    }
    unset($p);

    echo json_encode(['success' => true, 'places' => array_values($places)]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'API Error: ' . $e->getMessage()]);
}