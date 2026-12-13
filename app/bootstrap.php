<?php
declare(strict_types=1);
date_default_timezone_set('Europe/Moscow');
session_name('LAB8SESSID');
session_set_cookie_params([
    'lifetime' => 0, 'path' => '/', 'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax'
]);
session_start();

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/ImageStorage.php';
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Photo.php';
require_once __DIR__ . '/models/Comment.php';
require_once __DIR__ . '/controllers/GalleryController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ManagementController.php';

try {
    $db = Database::connect(require __DIR__ . '/config.php');
} catch (PDOException $error) {
    http_response_code(503);
    // Подсказка для запуска, без публикации пароля или текста исключения.
    echo '<!doctype html><html lang="ru"><meta charset="utf-8"><title>Настройка БД</title>'
        . '<h1>База данных недоступна</h1><p>Запустите MySQL в XAMPP, импортируйте database/schema.sql через phpMyAdmin и проверьте app/config.php.</p></html>';
    exit;
}
$users = new User($db);
$current = isset($_SESSION['user_id']) ? $users->find((int)$_SESSION['user_id']) : null;
if ($current !== null && ($current['password_hash'] === null
    || !hash_equals(hash('sha256', $current['password_hash']), $_SESSION['auth_version'] ?? ''))) {
    $current = null;
}
if ($current === null) {
    unset($_SESSION['user_id'], $_SESSION['auth_version']);
}
$app = [
    'db' => $db,
    'users' => $users,
    'photos' => new Photo($db),
    'comments' => new Comment($db),
    'storage' => new ImageStorage(dirname(__DIR__) . '/storage'),
    'current' => $current,
];
