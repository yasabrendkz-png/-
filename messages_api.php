<?php
/*
 * messages_api.php — «Байланыс» формасының хабарламалары
 *   GET  → барлық хабарламалар тізімі (жаңалары бірінші)
 *   POST → жаңа хабарламаны деректер қорына сақтау {name, email, message}
 */
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $rows = db()->query('SELECT id, name, email, message, created_at FROM messages ORDER BY id DESC')->fetchAll();
    respond(['ok' => true, 'count' => count($rows), 'messages' => $rows]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in      = body();
    $name    = trim($in['name'] ?? '');
    $email   = trim($in['email'] ?? '');
    $message = trim($in['message'] ?? '');

    if ($name === '' || $email === '' || $message === '') {
        respond(['ok' => false, 'error' => 'Барлық өрісті толтырыңыз.'], 400);
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        respond(['ok' => false, 'error' => 'Email дұрыс емес.'], 400);
    }
    if (mb_strlen($name) > 100 || mb_strlen($message) > 3000) {
        respond(['ok' => false, 'error' => 'Мәтін тым ұзын.'], 400);
    }

    // Дайындалған сұраныс (prepared statement) — SQL-инъекциядан қорғайды
    $st = db()->prepare('INSERT INTO messages (name, email, message) VALUES (?, ?, ?)');
    $st->execute([$name, $email, $message]);
    respond(['ok' => true, 'id' => (int) db()->lastInsertId()], 201);
}

respond(['ok' => false, 'error' => 'Әдіс қолдау көрсетілмейді.'], 405);
