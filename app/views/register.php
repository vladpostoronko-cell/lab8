<h1>Регистрация</h1>
<section class="panel form-panel auth-panel">
    <?php if ($error !== ''): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <form method="post" class="form">
        <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
        <label>Имя <input name="name" value="<?= e($name) ?>" maxlength="100" autocomplete="name" required></label>
        <label>Email <input name="email" type="email" value="<?= e($email) ?>" maxlength="254" autocomplete="email" required></label>
        <label>Пароль (от 8 символов) <input name="password" type="password" minlength="8" autocomplete="new-password" required></label>
        <label>Повторите пароль <input name="confirm" type="password" minlength="8" autocomplete="new-password" required></label>
        <button type="submit">Зарегистрироваться</button>
    </form>
    <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
</section>
