<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed"]);
    exit;
}

// --- CONFIGURATION ---
$to_email = "theboothtrend@gmail.com"; // Replace with your email ID if different
$brand_name = "LP Booth";

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

$mobile = isset($data['mobile']) ? preg_replace('/[^0-9+\-\s()]/', '', trim($data['mobile'])) : '';
$media_type = isset($data['media_type']) ? preg_replace('/[^a-zA-Z0-9_-]/', '', trim($data['media_type'])) : 'image';
$shared_at = date("Y-m-d H:i:s");

if (strlen(preg_replace('/\D/', '', $mobile)) < 10) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid mobile number"]);
    exit;
}

// Send email notification only (no server storage)
$domain = preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'theboothtrend.fun');
$from_email = "noreply@" . $domain;

$subject = "$brand_name - Customer Shared Media ($mobile)";
$body = "A customer just shared their $brand_name $media_type!\n\n"
      . "Mobile Number: $mobile\n"
      . "Shared At: $shared_at\n\n"
      . "Call this number to offer their discount.";

$headers = "MIME-Version: 1.0\r\n"
         . "Content-Type: text/plain; charset=UTF-8\r\n"
         . "From: $brand_name <$from_email>\r\n"
         . "Reply-To: $to_email\r\n"
         . "X-Mailer: PHP/" . phpversion();

$mail_sent = @mail($to_email, $subject, $body, $headers);

echo json_encode([
    "success" => $mail_sent
]);