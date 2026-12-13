<div class="page-heading"><h1>Загрузка фотографии</h1></div>
<section class="panel form-panel">
    <?php if ($error !== ''): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="form">
        <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
        <?php if ($current === null): ?>
            <label>Имя автора <input name="name" value="<?= e($name) ?>" maxlength="100" required></label>
            <label>Email автора (необязательно) <input name="email" type="email" value="<?= e($email) ?>" maxlength="254"></label>
        <?php else: ?>
            <label>Имя автора <input value="<?= e($current['name']) ?>" readonly></label>
            <label>Email автора <input value="<?= e($current['email']) ?>" readonly></label>
        <?php endif; ?>
        <label>Изображение
            <input type="file" name="photo" accept="image/jpeg,image/png,image/gif,image/webp" required>
            <span class="hint">JPG, PNG, GIF, WebP; до 5 МБ.</span>
        </label>
        <label>Title <input name="title" maxlength="150" value="<?= e($titleValue) ?>" placeholder="Название изображения"></label>
        <label>Alt <input name="alt" maxlength="200" value="<?= e($altValue) ?>" placeholder="Краткое описание изображения"></label>
        <button type="submit">Загрузить</button>
    </form>
</section>
