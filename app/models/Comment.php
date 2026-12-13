<?php
declare(strict_types=1);

final class Comment
{
    public function __construct(private PDO $db) {}

    public function forPhoto(int $id): array
    {
        $query = $this->db->prepare(
            'SELECT * FROM comments WHERE photo_id = ? ORDER BY id ASC'
        );
        $query->execute([$id]);
        return $query->fetchAll();
    }

    public function create(int $photoId, ?int $userId, string $name, string $message): void
    {
        $query = $this->db->prepare(
            'INSERT INTO comments (photo_id, user_id, author_name, message)
             VALUES (?, ?, ?, ?)'
        );
        $query->execute([$photoId, $userId, $name, $message]);
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT c.*, p.title AS photo_title, p.original_name
             FROM comments c JOIN photos p ON p.id = c.photo_id
             ORDER BY c.id DESC'
        )->fetchAll();
    }

    public function find(int $id): ?array
    {
        $query = $this->db->prepare('SELECT * FROM comments WHERE id = ?');
        $query->execute([$id]);
        return $query->fetch() ?: null;
    }

    public function update(int $id, string $name, string $message): void
    {
        $query = $this->db->prepare(
            'UPDATE comments SET author_name = ?, message = ? WHERE id = ?'
        );
        $query->execute([$name, $message, $id]);
    }
}
