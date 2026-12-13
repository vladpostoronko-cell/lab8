<?php
declare(strict_types=1);

final class ManagementController extends Controller
{
    public function users(): void
    {
        $current = $this->requireAccount();
        $target = null;
        $error = '';
        $name = '';
        $email = '';
        $role = 'user';
        $id = isPost() ? positiveId($_POST) : positiveId($_GET, 'edit');

        if ($id > 0) {
            $target = $this->app['users']->find($id);
            if ($target === null) {
                $this->fail(404, 'Пользователь не найден.');
            }
            if (!canEditUser($target, $current)) {
                $this->fail(403, 'Разрешено редактировать только свой профиль.');
            }
            $isGuest = $target['password_hash'] === null;
            $name = input($_POST, 'name', $target['name']);
            $email = input($_POST, 'email', $isGuest ? ($target['contact_email'] ?? '') : $target['email']);
            $role = $target['role'];

            if (isPost()) {
                checkCsrf();
                try {
                    $name = cleanText($name, 100, 'Имя');
                    $email = cleanEmail($email, !$isGuest);
                    // Администратор редактирует роли других аккаунтов; свою роль менять нельзя.
                    if (isAdmin($current) && !$isGuest && $id !== (int)$current['id']) {
                        $role = input($_POST, 'role', $role);
                        if (!in_array($role, ['user', 'admin'], true)) {
                            throw new DomainException('Неизвестная роль.');
                        }
                    }
                    $this->app['users']->update($target, $name, $email, $role);
                    flash('Пользователь обновлён.');
                    redirect('users.php');
                } catch (DomainException $exception) {
                    $error = $exception->getMessage();
                } catch (PDOException $exception) {
                    $error = $exception->getCode() === '23000'
                        ? 'Этот email уже занят.' : 'Не удалось сохранить пользователя.';
                }
            }
        } elseif (isPost()) {
            $this->fail(400, 'Не выбран пользователь.');
        }

        $this->render('users', 'Пользователи', [
            'users' => $this->app['users']->all(), 'target' => $target,
            'name' => $name, 'email' => $email, 'role' => $role, 'error' => $error,
        ]);
    }

    public function comments(): void
    {
        $current = $this->requireAccount();
        $target = null;
        $error = '';
        $name = '';
        $message = '';
        $id = isPost() ? positiveId($_POST) : positiveId($_GET, 'edit');

        if ($id > 0) {
            $target = $this->app['comments']->find($id);
            if ($target === null) {
                $this->fail(404, 'Комментарий не найден.');
            }
            if (!canEditComment($target, $current)) {
                $this->fail(403, 'Разрешено редактировать только свои комментарии.');
            }
            $name = input($_POST, 'name', $target['author_name']);
            $message = input($_POST, 'message', $target['message']);
            if (isPost()) {
                checkCsrf();
                try {
                    $name = cleanText($name, 100, 'Имя');
                    $message = cleanText($message, 2000, 'Комментарий');
                    $this->app['comments']->update($id, $name, $message);
                    flash('Комментарий обновлён.');
                    redirect('comments.php');
                } catch (DomainException $exception) {
                    $error = $exception->getMessage();
                }
            }
        } elseif (isPost()) {
            $this->fail(400, 'Не выбран комментарий.');
        }

        $this->render('comments', 'Комментарии', [
            'comments' => $this->app['comments']->all(), 'target' => $target,
            'name' => $name, 'message' => $message, 'error' => $error,
        ]);
    }
}
