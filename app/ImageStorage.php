<?php
declare(strict_types=1);

final class ImageStorage
{
    public function __construct(private string $root) {}

    public function save(array $file): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
            || !is_string($file['tmp_name'] ?? null)
            || !is_uploaded_file($file['tmp_name'])) {
            throw new DomainException('Выберите изображение. Если файл выбран, проверьте ограничение загрузки PHP.');
        }
        $tmp = $file['tmp_name'];
        $size = filesize($tmp);
        if ($size === false || $size < 1 || $size > 5 * 1024 * 1024) {
            throw new DomainException('Допустимый размер файла — до 5 МБ.');
        }
        if (!extension_loaded('gd')) {
            throw new DomainException('Включите расширение GD в php.ini.');
        }
        $info = @getimagesize($tmp);
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
        $extensions = [
            'image/jpeg' => 'jpg', 'image/png' => 'png',
            'image/gif' => 'gif', 'image/webp' => 'webp',
        ];
        if ($info === false || !isset($extensions[$mime]) || $info['mime'] !== $mime) {
            throw new DomainException('Разрешены только JPG, PNG, GIF и WebP.');
        }
        [$width, $height] = $info;
        if ($width < 1 || $height < 1 || $width * $height > 10000000) {
            throw new DomainException('Максимальное разрешение — 10 миллионов пикселей.');
        }
        $image = @imagecreatefromstring(file_get_contents($tmp));
        if ($image === false) {
            throw new DomainException('Файл не удалось декодировать как изображение.');
        }

        $ratio = min(1, 360 / $width, 270 / $height);
        $w = max(1, (int)round($width * $ratio));
        $h = max(1, (int)round($height * $ratio));
        $thumbnail = imagecreatetruecolor($w, $h);
        if (!$thumbnail) {
            imagedestroy($image);
            throw new RuntimeException('Не удалось создать уменьшенную копию.');
        }

        // Для PNG/GIF/WebP сохраняем прозрачность миниатюры.
        imagealphablending($thumbnail, false);
        imagesavealpha($thumbnail, true);
        imagefill($thumbnail, 0, 0, imagecolorallocatealpha($thumbnail, 0, 0, 0, 127));

        $id = bin2hex(random_bytes(16));
        $original = $id . '.' . $extensions[$mime];
        $thumb = $id . '.png';
        $originalPath = $this->root . '/originals/' . $original;
        $thumbPath = $this->root . '/thumbs/' . $thumb;
        try {
            $scaled = imagecopyresampled($thumbnail, $image, 0, 0, 0, 0, $w, $h, $width, $height);
            if (!$scaled || !imagepng($thumbnail, $thumbPath)
                || !move_uploaded_file($tmp, $originalPath)) {
                throw new RuntimeException('Не удалось сохранить изображение.');
            }
        } catch (Throwable $error) {
            @unlink($thumbPath);
            @unlink($originalPath);
            throw $error;
        } finally {
            imagedestroy($thumbnail);
            imagedestroy($image);
        }

        $name = basename(str_replace('\\', '/', (string)$file['name']));
        return [
            'original_file' => $original,
            'thumb_file' => $thumb,
            'original_name' => mb_substr($name, 0, 255, 'UTF-8'),
            'mime' => $mime,
        ];
    }

    public function remove(array $image): void
    {
        @unlink($this->root . '/originals/' . $image['original_file']);
        @unlink($this->root . '/thumbs/' . $image['thumb_file']);
    }

    public function send(array $photo, bool $thumbnail): void
    {
        $filename = $thumbnail ? $photo['thumb_file'] : $photo['original_file'];
        if (!preg_match('/^[0-9a-f]{32}\.(jpg|png|gif|webp)$/D', $filename)) {
            http_response_code(404);
            exit;
        }
        $path = $this->root . ($thumbnail ? '/thumbs/' : '/originals/') . $filename;
        if (!is_file($path)) {
            http_response_code(404);
            exit;
        }
        $mime = $thumbnail ? 'image/png' : $photo['mime'];
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true)) {
            http_response_code(404);
            exit;
        }
        session_write_close();
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($path));
        header('Content-Disposition: inline');
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }
}
