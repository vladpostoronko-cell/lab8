<div class="page-heading">
    <div><h1>Комментарии</h1>
        <p class="muted"><?= isAdmin($current) ? 'Администратор может редактировать все комментарии.' : 'Вы можете просматривать все комментарии и редактировать свои.' ?></p>
    </div>
</div>
<?php if ($target !== null): ?>
    <section class="panel form-panel">
        <h2>Редактирование комментария №<?= e($target['id']) ?></h2>
        <?php if ($error !== ''): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
        <form action="comments.php" method="post" class="form">
            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
            <input type="hidden" name="id" value="<?= e($target['id']) ?>">
            <label>Автор <input name="name" value="<?= e($name) ?>" maxlength="100" required></label>
            <label>Комментарий <textarea name="message" rows="4" maxlength="2000" required><?= e($message) ?></textarea></label>
            <div class="actions"><button type="submit">Сохранить</button><a href="comments.php">Отмена</a></div>
        </form>
    </section>
<?php endif; ?>
<section class="panel table-panel">
    <?php if (!$comments): ?>
        <p>Комментариев пока нет.</p>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead><tr><th>№</th><th>Фото</th><th>Автор</th><th>Текст комментария</th><th>Дата</th><th>Действие</th></tr></thead>
                <tbody>
                <?php foreach ($comments as $comment): ?>
                    <tr>
                        <td><?= e($comment['id']) ?></td>
                        <td><a href="photo.php?id=<?= e($comment['photo_id']) ?>"><?= e($comment['photo_title'] !== '' ? $comment['photo_title'] : $comment['original_name']) ?></a></td>
                        <td><?= e($comment['author_name']) ?></td>
                        <td class="message-cell"><?= nl2br(e($comment['message'])) ?></td>
                        <td><?= e($comment['created_at']) ?></td>
                        <td><?php if (canEditComment($comment, $current)): ?><a href="comments.php?edit=<?= e($comment['id']) ?>">Редактировать</a><?php else: ?>—<?php endif; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
