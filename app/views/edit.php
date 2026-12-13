<a class="back-link" href="photo.php?id=<?= e($photo['id']) ?>">← К фотографии</a>
<h1>Редактирование фотографии</h1>
<section class="panel form-panel">
    <div class="edit-preview">
        <img src="image.php?id=<?= e($photo['id']) ?>&amp;size=thumb" alt="<?= e($photo['alt']) ?>" title="<?= e($photo['title']) ?>">
    </div>
    <?php if ($error !== ''): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <form method="post" class="form">
        <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
        <label>Title (название)
            <input name="title" value="<?= e($titleValue) ?>" maxlength="150">
        </label>
        <label>Alt (описание)
            <input name="alt" value="<?= e($altValue) ?>" maxlength="200">
        </label>
        <button type="submit">Сохранить</button>
    </form>
</section>
