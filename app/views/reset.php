<h1>Восстановление пароля</h1>
<section class="panel form-panel auth-panel">
    <p class="muted">Введите email аккаунта и одноразовый код, полученный при регистрации или предыдущем восстановлении.</p>
    <?php if ($error !== ''): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <form method="post" class="form">
        <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
        <label>Email <input type="email" name="email" value="<?= e($email) ?>" autocomplete="username" maxlength="254" required></label>
        <label>Код восстановления <input name="code" autocomplete="off" maxlength="32" required></label>
        <label>Новый пароль <input name="password" type="password" minlength="8" autocomplete="new-password" required></label>
        <label>Повторите пароль <input name="confirm" type="password" minlength="8" autocomplete="new-password" required></label>
        <button type="submit">Изменить пароль</button>
    </form>
    <p><a href="login.php">Вернуться ко входу</a></p>
</section>
