<?php
// save_lead.php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
    exit;
}

$name        = trim((string)($_POST['name'] ?? ''));
$phone       = trim((string)($_POST['phone'] ?? ''));
$serviceType = trim((string)($_POST['service_type'] ?? ''));
$message     = trim((string)($_POST['message'] ?? ''));
$ip          = $_SERVER['REMOTE_ADDR'] ?? null;

if ($name === '' || $phone === '') {
    http_response_code(422);
    echo json_encode(['status' => 'error', 'message' => 'الاسم ورقم الهاتف مطلوبان']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO leads (client_name, phone, service_type, message, status, ip_address)
        VALUES (:name, :phone, :service_type, :message, 'new', :ip)
    ");
    $stmt->execute([
        ':name'         => mb_substr($name, 0, 150),
        ':phone'        => mb_substr($phone, 0, 50),
        ':service_type' => mb_substr($serviceType, 0, 100),
        ':message'      => mb_substr($message, 0, 2000),
        ':ip'           => $ip,
    ]);

    echo json_encode(['status' => 'success']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error']);
}