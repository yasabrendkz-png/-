<?php
/*
 * tasks_api.php — қосымшадағы «Тапсырмалар» тізімі
 *   GET                         → барлық тапсырмалар
 *   POST {action:"add",title}   → жаңа тапсырма қосу
 *   POST {action:"toggle",id}   → орындалды / орындалмады
 *   POST {action:"delete",id}   → тапсырманы өшіру
 *   POST {action:"replace",tasks:[{t,d}]} → тізімді толық сақтау (қосымшадан синхрондау)
 */
require __DIR__ . '/config.php';

function all_tasks(): array {
    return db()->query('SELECT id, title, done, created_at FROM tasks ORDER BY id DESC')->fetchAll();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    respond(['ok' => true, 'tasks' => all_tasks()]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['ok' => false, 'error' => 'Әдіс қолдау көрсетілмейді.'], 405);
}

$in = body();
$action = $in['action'] ?? '';

switch ($action) {
    case 'add':
        $title = trim($in['title'] ?? '');
        if ($title === '') respond(['ok' => false, 'error' => 'Тапсырма мәтіні бос.'], 400);
        db()->prepare('INSERT INTO tasks (title) VALUES (?)')->execute([mb_substr($title, 0, 200)]);
        break;
    case 'toggle':
        db()->prepare('UPDATE tasks SET done = 1 - done WHERE id = ?')->execute([(int) ($in['id'] ?? 0)]);
        break;
    case 'delete':
        db()->prepare('DELETE FROM tasks WHERE id = ?')->execute([(int) ($in['id'] ?? 0)]);
        break;
    case 'replace':
        $tasks = is_array($in['tasks'] ?? null) ? $in['tasks'] : [];
        $pdo = db();
        $pdo->beginTransaction();
        $pdo->exec('DELETE FROM tasks');
        $st = $pdo->prepare('INSERT INTO tasks (title, done) VALUES (?, ?)');
        foreach (array_reverse($tasks) as $t) {           // соңғы қосылған тапсырма жоғарыда болуы үшін
            $title = trim((string) ($t['t'] ?? ''));
            if ($title !== '') $st->execute([mb_substr($title, 0, 200), empty($t['d']) ? 0 : 1]);
        }
        $pdo->commit();
        break;
    default:
        respond(['ok' => false, 'error' => 'Белгісіз әрекет.'], 400);
}
respond(['ok' => true, 'tasks' => all_tasks()]);
