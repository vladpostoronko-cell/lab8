<?php
// Для встроенного PHP-сервера: php -S localhost:8000 router.php
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
if (preg_match('~(?:^|/)(app|database|storage)(?:/|$)~i', $path)
    || preg_match('~(?:^|/)\.[^/]+~', $path)) {
    http_response_code(403);
    exit('Доступ запрещён.');
}
return false;
