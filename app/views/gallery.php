<div class="page-heading">
    <div>
        <h1>Фотогалерея</h1>
        <p class="muted">Фотографии отсортированы по числу просмотров.</p>
    </div>
    <a class="button" href="upload.php">Загрузить фотографию</a>
</div>
<?php if (!$photos): ?>
    <section class="panel empty">
        <h2>Пока нет фотографий</h2>
        <p class="muted">Загрузите изображение, чтобы оно появилось в галерее.</p>
        <a class="button" href="upload.php">Добавить фотографию</a>
    </section>
<?php else: ?>
    <div class="gallery-grid">
        <?php foreach ($photos as $photo): ?>
            <article class="photo-card">
                <a class="thumbnail" href="photo.php?id=<?= e($photo['id']) ?>">
                    <img src="image.php?id=<?= e($photo['id']) ?>&amp;size=thumb"
                        alt="<?= e($photo['alt']) ?>" title="<?= e($photo['title']) ?>" loading="lazy">
                </a>
                <div class="photo-card-body">
                    <h2><a href="photo.php?id=<?= e($photo['id']) ?>"><?= e($photo['title'] !== '' ? $photo['title'] : $photo['original_name']) ?></a></h2>
                    <p class="muted">Автор: <?= e($photo['uploader']) ?></p>
                    <p class="views-count">Просмотров: <?= e($photo['views']) ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
