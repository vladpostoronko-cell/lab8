<div class="page-heading">
    <div><h1>Пользователи</h1>
        <p class="muted"><?= isAdmin($current) ? 'Администратор может редактировать все записи и роли других аккаунтов.' : 'Вы можете просматривать список пользователей и редактировать свой профиль.' ?></p>
    </div>
</div>
<?php if ($target !== null): ?>
    <section class="panel form-panel">
        <h2>Редактирование пользователя №<?= e($target['id']) ?></h2>
        <?php if ($error !== ''): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
        <form action="users.php" method="post" class="form">
            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
            <input type="hidden" name="id" value="<?= e($target['id']) ?>">
            <label>Имя <input name="name" value="<?= e($name) ?>" maxlength="100" required></label>
            <label>Email <input name="email" type="email" value="<?= e($email) ?>" maxlength="254" <?= $target['password_hash'] !== null ? 'required' : '' ?>></label>
            <?php if (isAdmin($current) && $target['password_hash'] !== null && (int)$target['id'] !== (int)$current['id']): ?>
                <label>Роль
                    <select name="role">
                        <option value="user" <?= $role === 'user' ? 'selected' : '' ?>>Обычный пользователь</option>
                        <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Администратор</option>
                    </select>
                </label>
            <?php endif; ?>
            <div class="actions"><button type="submit">Сохранить</button><a href="users.php">Отмена</a></div>
        </form>
    </section>
<?php endif; ?>
<section class="panel table-panel">
    <div class="table-scroll">
        <table>
            <thead><tr><th>№</th><th>Имя</th><th>Email</th><th>Роль / тип</th><th>Дата создания</th><th>Действие</th></tr></thead>
            <tbody>
            <?php foreach ($users as $person): ?>
                <?php $mayEdit = canEditUser($person, $current); ?>
                <tr>
                    <td><?= e($person['id']) ?></td>
                    <td><?= e($person['name']) ?></td>
                    <td><?= $mayEdit ? e($person['email'] ?? $person['contact_email'] ?? '—') : '—' ?></td>
                    <td><?= $person['registered'] ? ($person['role'] === 'admin' ? 'Администратор' : 'Пользователь') : 'Гость' ?></td>
                    <td><?= e($person['created_at']) ?></td>
                    <td>
                        <?php if ($mayEdit): ?><a href="users.php?edit=<?= e($person['id']) ?>">Редактировать</a><?php else: ?>—<?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
