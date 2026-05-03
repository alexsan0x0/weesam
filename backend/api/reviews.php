<?php
require_once '../config.php';
require_once '../db.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $place_id = $_GET['place_id'] ?? '';
    if (!$place_id) {
        echo json_encode(['success' => false, 'message' => 'place_id required']);
        exit;
    }

    $reviewsRaw = getReviewsForPlace($place_id);
    $reviews = [];
    $totalRating = 0;

    foreach ($reviewsRaw as $r) {
        $totalRating += $r['rating'];
        $reviews[] = [
            'id' => $r['id'],
            'user_name' => $r['user_name'],
            'user_initial' => mb_strtoupper(mb_substr($r['user_name'], 0, 1)),
            'rating' => $r['rating'],
            'comment' => $r['comment'],
            'images' => json_decode($r['images'] ?? '[]', true),
            'date' => empty($r['created_at']) ? date('M j, Y') : date('M j, Y', strtotime($r['created_at'])), 
            'is_own' => isLoggedIn() && $_SESSION['user_id'] == $r['user_id'],
        ];
    }
    
    $count = count($reviews);
    $avg = $count > 0 ? $totalRating / $count : null;

    echo json_encode([
        'success' => true,
        'reviews' => $reviews,
        'avg_rating' => $avg ? round($avg, 1) : null,
        'count' => $count
    ]);
    exit;
}

if ($method === 'POST') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $action = $_POST['action'] ?? '';
    $user_id = $_SESSION['user_id'];

    if ($action === 'delete') {
        $review_id = intval($_POST['review_id'] ?? 0);
        $db = getDB();
        $stmt = $db->prepare("SELECT user_id FROM reviews WHERE id = ?");
        $stmt->execute([$review_id]);
        $owner = $stmt->fetchColumn();

        if ($owner == $user_id || isAdmin()) {
            deleteReview($review_id);
            echo json_encode(['success' => true, 'message' => 'Review deleted.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        }
        exit;
    }

    $place_id = $_POST['place_id'] ?? '';
    $rating = intval($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');

    if (!$place_id || $rating < 1 || $rating > 5) {
        echo json_encode(['success' => false, 'message' => 'Invalid data.']);
        exit;
    }

    $images = [];
    if (isset($_FILES['images']) && is_array($_FILES['images']['name'])) {
        $upload_dir = '../uploads/reviews';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $count = count($_FILES['images']['name']);
        for ($i = 0; $i < $count; $i++) {
            if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
                $tmp = $_FILES['images']['tmp_name'][$i];
                $name = $_FILES['images']['name'][$i];
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                if (in_array($ext, $allowed)) {
                    $newName = uniqid() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                    $dest = $upload_dir . '/' . $newName;
                    if (move_uploaded_file($tmp, $dest)) {
                        $images[] = '/uploads/reviews/' . $newName;
                    }
                }
            }
        }
    }

    $success = addReview($user_id, $place_id, $rating, $comment, $images);
    echo json_encode(['success' => $success, 'message' => $success ? 'Review saved.' : 'Error saving review.']);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid method']);
