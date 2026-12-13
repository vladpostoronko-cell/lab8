<a class="back-link" href="index.php">← К галерее</a>
<div class="page-heading">
    <h1><?= e($title) ?></h1>
    <?php if ($canEdit): ?>
        <a class="button secondary" href="edit.php?id=<?= e($photo['id']) ?>">Редактировать title и alt</a>
    <?php endif; ?>
</div>
<figure class="panel photo-detail">
    <a href="image.php?id=<?= e($photo['id']) ?>" target="_blank" rel="noopener">
        <img src="image.php?id=<?= e($photo['id']) ?>" alt="<?= e($photo['alt']) ?>" title="<?= e($photo['title']) ?>">
    </a>
    <figcaption>
        <p class="views-count">Просмотров: <?= e($photo['views']) ?></p>
        <p class="muted">Загрузил: <?= e($photo['uploader']) ?> · <?= e($photo['created_at']) ?></p>
        <a href="image.php?id=<?= e($photo['id']) ?>" target="_blank" rel="noopener">Открыть оригинал в новой вкладке</a>
    </figcaption>
</figure>

<section class="panel comment-section" id="comments">
    <h2>Комментарии (<?= count($comments) ?>)</h2>
    <?php if (!$comments): ?>
        <p class="muted">Комментариев пока нет.</p>
    <?php endif; ?>
    <?php foreach ($comments as $comment): ?>
        <article class="comment">
            <div class="comment-head">
                <strong><?= e($comment['author_name']) ?></strong>
                <time><?= e($comment['created_at']) ?></time>
            </div>
            <p><?= nl2br(e($comment['message'])) ?></p>
            <?php if (canEditComment($comment, $current)): ?>
                <a href="comments.php?edit=<?= e($comment['id']) ?>">Редактировать</a>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
    <h3>Добавить комментарий</h3>
    <?php if ($error !== ''): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <form action="photo.php?id=<?= e($photo['id']) ?>#comments" method="post" class="form">
        <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
        <label>Имя <input name="author_name" value="<?= e($authorName) ?>" maxlength="100" required></label>
        <label>Комментарий <textarea name="message" maxlength="2000" rows="4" required><?= e($message) ?></textarea></label>
        <button type="submit">Отправить комментарий</button>
    </form>
</section>
