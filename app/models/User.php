<?php
declare(strict_types=1);

final class User
{
    public function __construct(private PDO $db) {}

    public function find(int $id): ?array
    {
        $query = $this->db->prepare('SELECT * FROM users WHERE id = ?');
        $query->execute([$id]);
        return $query->fetch() ?: null;
    }

    public function findAccount(string $email): ?array
    {
        $query = $this->db->prepare(
            'SELECT * FROM users WHERE email = ? AND password_hash IS NOT NULL'
        );
        $query->execute([$email]);
        return $query->fetch() ?: null;
    }

    // Гость, загружающий изображение, также записывается в таблицу пользователей.
    public function addGuest(string $name, ?string $contact): int
    {
        $query = $this->db->prepare(
            'INSERT INTO users (name, contact_email) VALUES (?, ?)'
        );
        $query->execute([$name, $contact]);
        return (int)$this->db->lastInsertId();
    }

    public function register(string $name, string $email, string $password, string $code): int
    {
        $query = $this->db->prepare(
            'INSERT INTO users (name, email, password_hash, recovery_hash)
             VALUES (?, ?, ?, ?)'
        );
        $query->execute([
            $name, $email, password_hash($password, PASSWORD_DEFAULT),
            password_hash($code, PASSWORD_DEFAULT)
        ]);
        return (int)$this->db->lastInsertId();
    }

    // Проверяем старый хеш при обновлении, чтобы код восстановления не использовался дважды.
    public function resetPassword(array $user, string $password, string $newCode): bool
    {
        $query = $this->db->prepare(
            'UPDATE users SET password_hash = ?, recovery_hash = ?
             WHERE id = ? AND recovery_hash = ?'
        );
        $query->execute([
            password_hash($password, PASSWORD_DEFAULT),
            password_hash($newCode, PASSWORD_DEFAULT),
            $user['id'], $user['recovery_hash']
        ]);
        return $query->rowCount() === 1;
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT id, name, email, contact_email, role,
                    (password_hash IS NOT NULL) AS registered, created_at
             FROM users ORDER BY id'
        )->fetchAll();
    }

    public function update(array $target, string $name, ?string $email, string $role): void
    {
        // У обычного гостя не должно появиться прав администратора или учётной записи.
        if ($target['password_hash'] === null) {
            $query = $this->db->prepare('UPDATE users SET name = ?, contact_email = ? WHERE id = ?');
            $query->execute([$name, $email, $target['id']]);
            return;
        }
        $query = $this->db->prepare('UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?');
        $query->execute([$name, $email, $role, $target['id']]);
    }

    public function activeAdmins(): int
    {
        return (int)$this->db->query(
            "SELECT COUNT(*) FROM users WHERE role = 'admin' AND password_hash IS NOT NULL"
        )->fetchColumn();
    }
}
