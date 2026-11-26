<?php
/*
 * config.php — MySQL деректер қорына қосылу (XAMPP).
 * XAMPP-та әдепкі баптаулар: хост localhost, пайдаланушы root, пароль бос.
 */
const DB_HOST = 'localhost';
const DB_NAME = 'yasmin_book';
const DB_USER = 'root';
const DB_PASS = '';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        // Тестілеу үшін DB_DSN орта айнымалысы арқылы басқа деректер қорын беруге болады
        $dsn = getenv('DB_DSN') ?: 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}

function respond($data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function body(): array {
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : $_POST;
}

try {
    db();
} catch (PDOException $e) {
    respond(['ok' => false, 'error' => 'Деректер қорына қосылу мүмкін болмады. XAMPP-та MySQL іске қосылғанын және database.sql импортталғанын тексеріңіз.'], 500);
}
