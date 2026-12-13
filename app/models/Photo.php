<?php
declare(strict_types=1);

final class Photo
{
    public function __construct(private PDO $db) {}

    public function allByPopularity(): array
    {
        return $this->db->query(
            'SELECT p.*, u.name AS uploader
             FROM photos p JOIN users u ON u.id = p.user_id
             ORDER BY p.views DESC, p.id DESC'
        )->fetchAll();
    }

    public function find(int $id): ?array
    {
        $query = $this->db->prepare(
            'SELECT p.*, u.name AS uploader
             FROM photos p JOIN users u ON u.id = p.user_id
             WHERE p.id = ?'
        );
        $query->execute([$id]);
        return $query->fetch() ?: null;
    }

    public function incrementViews(int $id): void
    {
        // Атомарное увеличение счётчика средствами MySQL.
        $query = $this->db->prepare('UPDATE photos SET views = views + 1 WHERE id = ?');
        $query->execute([$id]);
    }

    public function create(int $userId, array $image, string $title, string $alt): int
    {
        $query = $this->db->prepare(
            'INSERT INTO photos (user_id, original_file, thumb_file, original_name, mime, title, alt)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $query->execute([
            $userId, $image['original_file'], $image['thumb_file'],
            $image['original_name'], $image['mime'], $title, $alt
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function updateSeo(int $id, string $title, string $alt): void
    {
        $query = $this->db->prepare('UPDATE photos SET title = ?, alt = ? WHERE id = ?');
        $query->execute([$title, $alt, $id]);
    }
}
