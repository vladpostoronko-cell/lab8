<?php
declare(strict_types=1);

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function input(array $source, string $key, string $default = ''): string
{
    return isset($source[$key]) && is_string($source[$key])
        ? $source[$key] : $default;
}

function positiveId(array $source, string $key = 'id'): int
{
    $result = filter_var(input($source, $key), FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]);
    return $result === false ? 0 : $result;
}

function isPost(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function checkCsrf(): void
{
    if (!hash_equals(csrf(), input($_POST, 'csrf'))) {
        http_response_code(403);
        exit('Недействительный запрос. Обновите страницу.');
    }
}

function redirect(string $url): void
{
    header('Location: ' . $url, true, 303);
    exit;
}

function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function takeFlash(): string
{
    $message = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    return $message;
}

function textLength(string $text): int
{
    return mb_strlen($text, 'UTF-8');
}

function cleanText(string $text, int $max, string $label, bool $required = true): string
{
    $text = trim($text);
    if (($required && $text === '') || textLength($text) > $max) {
        throw new DomainException($label . ': допустимо ' . ($required ? '1' : '0') . '–' . $max . ' символов.');
    }
    return $text;
}

function cleanEmail(string $email, bool $required = true): ?string
{
    $email = trim($email);
    if ($email === '' && !$required) {
        return null;
    }
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new DomainException('Введите корректный email.');
    }
    return strtolower($email);
}

function validatePassword(string $password, string $confirmation): void
{
    if (textLength($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
        throw new DomainException('Пароль должен содержать не менее 8 символов и не более 72 байт.');
    }
    if ($password !== $confirmation) {
        throw new DomainException('Пароли не совпадают.');
    }
}

function isAdmin(?array $user): bool
{
    return $user !== null && $user['role'] === 'admin' && $user['password_hash'] !== null;
}

function canEditPhoto(array $photo, ?array $user): bool
{
    return isAdmin($user)
        || ($user !== null && (int)$photo['user_id'] === (int)$user['id'])
        || in_array((int)$photo['id'], $_SESSION['guest_photos'] ?? [], true);
}

function canEditUser(array $target, ?array $user): bool
{
    return $user !== null && (isAdmin($user) || (int)$target['id'] === (int)$user['id']);
}

function canEditComment(array $comment, ?array $user): bool
{
    return $user !== null && (isAdmin($user)
        || ($comment['user_id'] !== null && (int)$comment['user_id'] === (int)$user['id']));
}

// При возврате после редактирования/комментария не засчитываем повторный просмотр.
function returnToPhoto(int $id): void
{
    $_SESSION['skip_view'] = $id;
    redirect('photo.php?id=' . $id);
}
