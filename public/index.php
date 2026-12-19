<?php
declare(strict_types=1);
header('Content-Type: application/json');
header('Cache-Control: no-store');
if (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) === '/healthz') {
    echo json_encode(['status' => 'ok']);
    exit;
}
try {
    $secret = getenv('DB_PASSWORD_FILE') ?: '/run/secrets/db_password';
    $password = file_get_contents($secret);
    if ($password === false || trim($password) === '') {
        throw new RuntimeException('Missing database credentials');
    }
    $host = getenv('DB_HOST') ?: 'db';
    $db = getenv('DB_DATABASE') ?: 'app_db';
    $pdo = new PDO("mysql:host={$host};dbname={$db};charset=utf8mb4", getenv('DB_USER') ?: 'app_user', trim($password), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 3,
    ]);
    $pdo->query('SELECT 1')->fetchColumn();
    echo json_encode(['status' => 'ok', 'database' => 'connected']);
} catch (Throwable $e) {
    error_log('Database readiness check failed: ' . get_class($e));
    http_response_code(503);
    echo json_encode(['status' => 'unavailable']);
}
