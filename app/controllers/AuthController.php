<?php
declare(strict_types=1);

final class AuthController extends Controller
{
    private function newCode(): string
    {
        return bin2hex(random_bytes(16));
    }

    private function displayCode(string $route): bool
    {
        if (input($_GET, 'done') === '1' && isset($_SESSION['recovery_code'])) {
            $code = $_SESSION['recovery_code'];
            unset($_SESSION['recovery_code']);
            header('Cache-Control: no-store');
            $this->render('recovery_code', 'Код восстановления', ['code' => $code, 'route' => $route]);
            return true;
        }
        return false;
    }

    public function register(): void
    {
        if ($this->app['current'] !== null) {
            redirect('index.php');
        }
        if ($this->displayCode('register')) { return; }
        $error = '';
        $name = input($_POST, 'name');
        $email = input($_POST, 'email');
        if (isPost()) {
            checkCsrf();
            try {
                $name = cleanText($name, 100, 'Имя');
                $email = cleanEmail($email);
                $password = input($_POST, 'password');
                validatePassword($password, input($_POST, 'confirm'));
                if ($this->app['users']->findAccount($email) !== null) {
                    throw new DomainException('Пользователь с таким email уже зарегистрирован.');
                }
                $code = $this->newCode();
                $this->app['users']->register($name, $email, $password, $code);
                session_regenerate_id(true);
                $_SESSION['recovery_code'] = $code;
                redirect('register.php?done=1');
            } catch (DomainException $exception) {
                $error = $exception->getMessage();
            } catch (PDOException $exception) {
                $error = $exception->getCode() === '23000'
                    ? 'Этот email уже используется.'
                    : 'Не удалось зарегистрировать пользователя.';
            }
        }
        $this->render('register', 'Регистрация', ['name' => $name, 'email' => $email, 'error' => $error]);
    }

    public function login(): void
    {
        if ($this->app['current'] !== null) {
            redirect('index.php');
        }
        $error = '';
        $email = input($_POST, 'email');
        if (isPost()) {
            checkCsrf();
            if (time() < ($_SESSION['login_block_until'] ?? 0)) {
                $error = 'Слишком много попыток входа. Повторите через минуту.';
            } else {
                $account = $this->app['users']->findAccount(strtolower(trim($email)));
                if ($account !== null && password_verify(input($_POST, 'password'), $account['password_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = (int)$account['id'];
                    $_SESSION['auth_version'] = hash('sha256', $account['password_hash']);
                    unset($_SESSION['login_attempts'], $_SESSION['login_block_until']);
                    flash('Вы вошли в систему.');
                    redirect('index.php');
                }
                $error = 'Неверный email или пароль.';
                $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
                if ($_SESSION['login_attempts'] >= 5) {
                    $_SESSION['login_attempts'] = 0;
                    $_SESSION['login_block_until'] = time() + 60;
                }
            }
        }
        $this->render('login', 'Вход', ['email' => $email, 'error' => $error]);
    }

    public function reset(): void
    {
        if ($this->displayCode('reset')) { return; }
        $error = '';
        $email = input($_POST, 'email');
        if (isPost()) {
            checkCsrf();
            try {
                $email = cleanEmail($email);
                $password = input($_POST, 'password');
                validatePassword($password, input($_POST, 'confirm'));
                $code = trim(input($_POST, 'code'));
                $account = $this->app['users']->findAccount($email);
                if ($account === null || !$account['recovery_hash']
                    || !password_verify($code, $account['recovery_hash'])) {
                    throw new DomainException('Неверный email или код восстановления.');
                }
                $newCode = $this->newCode();
                if (!$this->app['users']->resetPassword($account, $password, $newCode)) {
                    throw new DomainException('Код восстановления уже использован.');
                }
                // Новый пароль аннулирует старые сессии аккаунта.
                unset($_SESSION['user_id'], $_SESSION['auth_version']);
                session_regenerate_id(true);
                $_SESSION['recovery_code'] = $newCode;
                redirect('reset.php?done=1');
            } catch (DomainException $exception) {
                $error = $exception->getMessage();
            }
        }
        $this->render('reset', 'Восстановление пароля', ['email' => $email, 'error' => $error]);
    }

    public function logout(): void
    {
        if (!isPost()) { redirect('index.php'); }
        checkCsrf();
        unset($_SESSION['user_id'], $_SESSION['auth_version']);
        session_regenerate_id(true);
        flash('Вы вышли из аккаунта.');
        redirect('index.php');
    }
}
