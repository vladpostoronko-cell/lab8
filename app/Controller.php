<?php
declare(strict_types=1);

abstract class Controller
{
    public function __construct(protected array $app) {}

    protected function render(string $view, string $title, array $data = []): void
    {
        $current = $this->app['current'];
        $notice = takeFlash();
        extract($data, EXTR_SKIP);
        $viewFile = __DIR__ . '/views/' . $view . '.php';
        require __DIR__ . '/views/layout.php';
    }

    protected function requireAccount(): array
    {
        if ($this->app['current'] === null) {
            flash('Для управления таблицами необходимо войти.');
            redirect('login.php');
        }
        return $this->app['current'];
    }

    protected function fail(int $status, string $message): void
    {
        http_response_code($status);
        $this->render('error', 'Ошибка', ['message' => $message]);
        exit;
    }

    protected function photo(int $id): array
    {
        $photo = $this->app['photos']->find($id);
        if ($photo === null) {
            $this->fail(404, 'Фотография не найдена.');
        }
        return $photo;
    }
}
