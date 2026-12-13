<h1><?= $route === 'register' ? 'Регистрация завершена' : 'Пароль изменён' ?></h1>
<section class="panel form-panel auth-panel">
    <h2>Сохраните код восстановления</h2>
    <p>Код показывается только один раз. Он нужен для сброса пароля. После использования будет выдан новый.</p>
    <input class="recovery-input" value="<?= e($code) ?>" readonly aria-label="Код восстановления" onfocus="this.select()">
    <p><a class="button" href="login.php">Войти в аккаунт</a></p>
</section>
