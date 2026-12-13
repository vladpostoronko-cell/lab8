<?php
declare(strict_types=1);

final class GalleryController extends Controller
{
    public function index(): void
    {
        $this->render('gallery', 'Фотогалерея', [
            'photos' => $this->app['photos']->allByPopularity()
        ]);
    }

    public function show(): void
    {
        $id = positiveId($_GET);
        $photo = $this->photo($id);
        $error = '';
        $name = input($_POST, 'author_name', $this->app['current']['name'] ?? '');
        $message = input($_POST, 'message');

        if (isPost()) {
            checkCsrf();
            try {
                $name = cleanText($name, 100, 'Имя');
                $message = cleanText($message, 2000, 'Комментарий');
                $userId = $this->app['current'] !== null ? (int)$this->app['current']['id'] : null;
                $this->app['comments']->create($id, $userId, $name, $message);
                flash('Комментарий добавлен.');
                returnToPhoto($id);
            } catch (DomainException $exception) {
                $error = $exception->getMessage();
            }
        } else {
            $skip = $_SESSION['skip_view'] ?? null;
            unset($_SESSION['skip_view']);
            if ($skip !== $id) {
                $this->app['photos']->incrementViews($id);
                $photo = $this->photo($id);
            }
        }

        $this->render('photo', $photo['title'] !== '' ? $photo['title'] : $photo['original_name'], [
            'photo' => $photo,
            'comments' => $this->app['comments']->forPhoto($id),
            'canEdit' => canEditPhoto($photo, $this->app['current']),
            'authorName' => $name,
            'message' => $message,
            'error' => $error,
        ]);
    }

    public function upload(): void
    {
        $current = $this->app['current'];
        $name = input($_POST, 'name', $current['name'] ?? '');
        $email = input($_POST, 'email', $current['email'] ?? '');
        $titleValue = input($_POST, 'title');
        $altValue = input($_POST, 'alt');
        $error = '';

        if (isPost()) {
            checkCsrf();
            $image = null;
            $db = $this->app['db'];
            try {
                $name = $current !== null ? $current['name'] : cleanText($name, 100, 'Имя автора');
                $contact = $current !== null ? null : cleanEmail($email, false);
                $titleValue = cleanText($titleValue, 150, 'Title', false);
                $altValue = cleanText($altValue, 200, 'Alt', false);
                $file = $_FILES['photo'] ?? [];
                $image = $this->app['storage']->save(is_array($file) ? $file : []);

                // Пользователь и фотография записываются в одну транзакцию.
                $db->beginTransaction();
                $userId = $current !== null
                    ? (int)$current['id']
                    : $this->app['users']->addGuest($name, $contact);
                $id = $this->app['photos']->create($userId, $image, $titleValue, $altValue);
                $db->commit();

                if ($current === null) {
                    $_SESSION['guest_photos'][] = $id;
                }
                flash('Фотография успешно загружена.');
                returnToPhoto($id);
            } catch (Throwable $exception) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                if ($image !== null) {
                    $this->app['storage']->remove($image);
                }
                $error = $exception instanceof DomainException
                    ? $exception->getMessage()
                    : 'Не удалось сохранить фотографию. Проверьте доступ к хранилищу и базу данных.';
            }
        }

        $this->render('upload', 'Загрузка фотографии', [
            'name' => $name, 'email' => $email, 'titleValue' => $titleValue,
            'altValue' => $altValue, 'error' => $error,
        ]);
    }

    public function edit(): void
    {
        $photo = $this->photo(positiveId($_GET));
        if (!canEditPhoto($photo, $this->app['current'])) {
            $this->fail(403, 'Редактировать фотографию может загрузивший её пользователь или администратор.');
        }
        $titleValue = input($_POST, 'title', $photo['title']);
        $altValue = input($_POST, 'alt', $photo['alt']);
        $error = '';
        if (isPost()) {
            checkCsrf();
            try {
                $titleValue = cleanText($titleValue, 150, 'Title', false);
                $altValue = cleanText($altValue, 200, 'Alt', false);
                $this->app['photos']->updateSeo((int)$photo['id'], $titleValue, $altValue);
                flash('Атрибуты title и alt сохранены.');
                returnToPhoto((int)$photo['id']);
            } catch (DomainException $exception) {
                $error = $exception->getMessage();
            }
        }
        $this->render('edit', 'Редактирование фотографии', [
            'photo' => $photo, 'titleValue' => $titleValue, 'altValue' => $altValue, 'error' => $error,
        ]);
    }

    public function image(): void
    {
        $photo = $this->app['photos']->find(positiveId($_GET));
        if ($photo === null) {
            http_response_code(404);
            exit;
        }
        $this->app['storage']->send($photo, input($_GET, 'size') === 'thumb');
    }
}
