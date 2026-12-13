<h1>Вход</h1>
<section class="panel form-panel auth-panel">
    <?php if ($error !== ''): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <form method="post" class="form">
        <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
        <label>Email <input type="email" name="email" value="<?= e($email) ?>" maxlength="254" autocomplete="username" required></label>
        <label>Пароль <input type="password" name="password" autocomplete="current-password" required></label>
        <button type="submit">Войти</button>
    </form>
    <p><a href="reset.php">Забыли пароль?</a></p>
    <p>Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
</section>
