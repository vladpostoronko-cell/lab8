<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> — Фотогалерея</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="index.php">Фотогалерея</a>
        <nav aria-label="Основное меню">
            <a href="index.php">Галерея</a>
            <a href="upload.php">Загрузить</a>
            <?php if ($current !== null): ?>
                <a href="users.php">Пользователи</a>
                <a href="comments.php">Комментарии</a>
                <span class="account"><?= e($current['name']) ?> (<?= isAdmin($current) ? 'администратор' : 'пользователь' ?>)</span>
                <form class="logout-form" method="post" action="logout.php">
                    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                    <button type="submit" class="link-button">Выйти</button>
                </form>
            <?php else: ?>
                <a href="login.php">Войти</a>
                <a href="register.php">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="page">
    <?php if ($notice !== ''): ?>
        <p class="notice success" role="status"><?= e($notice) ?></p>
    <?php endif; ?>
    <?php require $viewFile; ?>
</main>
</body>
</html>
