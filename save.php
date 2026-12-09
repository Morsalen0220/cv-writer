<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

// JSON বা সাধারণ Form ডেটা—দুটোই রিসিভ করবে
$input = json_decode(file_get_contents('php://input'), true);
$email = trim($input['email'] ?? $_POST['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'সঠিক ইমেইল দিন।']);
    exit;
}

$file = __DIR__ . '/subscribers.csv';
$date = date('Y-m-d H:i:s');

// ফাইলটি না থাকলে হেডারসহ তৈরি করবে
if (!file_exists($file)) {
    $fp = fopen($file, 'w');
    fputcsv($fp, ['Email', 'Subscribed At']);
    fclose($fp);
}

// নতুন ইমেইল এবং সময় সেভ করবে
$fp = fopen($file, 'a');
if ($fp && flock($fp, LOCK_EX)) {
    fputcsv($fp, [$email, $date]);
    flock($fp, LOCK_UN);
    fclose($fp);
    echo json_encode(['status' => 'success', 'message' => 'ধন্যবাদ! লঞ্চ হলে আপনাকে জানানো হবে।']);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'সেভ করতে সমস্যা হয়েছে।']);
}
?>
