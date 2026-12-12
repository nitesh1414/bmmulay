<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Safe image uploads: validates real image contents, re-encodes (stripping
 * metadata / embedded scripts) and stores under /uploads/YYYY/MM/.
 */
final class Upload
{
    private const ALLOWED = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * @return array{ok: bool, path?: string, error?: string}
     */
    public static function image(array $file, string $prefix = 'img'): array
    {
        if (!isset($file['tmp_name'], $file['error'])) {
            return ['ok' => false, 'error' => 'No file was uploaded.'];
        }
        if (is_array($file['error'])) {
            return ['ok' => false, 'error' => 'Only one file can be uploaded at a time.'];
        }
        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            return ['ok' => false, 'error' => 'No file was uploaded.'];
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Upload failed (error code ' . $file['error'] . ').'];
        }
        if (!is_uploaded_file($file['tmp_name']) && !defined('BMM_ALLOW_CLI_UPLOAD')) {
            return ['ok' => false, 'error' => 'Invalid upload.'];
        }
        if ((int) $file['size'] > (int) config('app.upload_max_bytes', 4194304)) {
            $mb = round(((int) config('app.upload_max_bytes', 4194304)) / 1048576, 1);
            return ['ok' => false, 'error' => "Image is too large. Maximum size is {$mb} MB."];
        }

        $info = @getimagesize($file['tmp_name']);
        $mime = is_array($info) ? ($info['mime'] ?? '') : '';
        if (!isset(self::ALLOWED[$mime])) {
            return ['ok' => false, 'error' => 'Please upload a JPG, PNG or WebP image.'];
        }

        $ext = self::ALLOWED[$mime];
        $uniq = bin2hex(random_bytes(6));
        $subdir = date('Y/m');
        $slug = slugify(pathinfo((string) ($file['name'] ?? 'image'), PATHINFO_FILENAME));
        $slug = substr($slug, 0, 48) ?: 'image';
        $filename = $prefix . '-' . $slug . '-' . $uniq . '.' . $ext;

        $dir = BMM_ROOT . '/' . trim((string) config('app.uploads_path', 'uploads'), '/') . '/' . $subdir;
        if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
            return ['ok' => false, 'error' => 'Could not create the uploads folder. Check file permissions.'];
        }

        $destination = $dir . '/' . $filename;
        $saved = self::reencode($file['tmp_name'], $destination, $mime);
        if (!$saved && !move_uploaded_file($file['tmp_name'], $destination)) {
            return ['ok' => false, 'error' => 'Could not save the uploaded file.'];
        }

        @chmod($destination, 0644);

        return ['ok' => true, 'path' => $subdir . '/' . $filename];
    }

    /** Re-encode through GD when available so EXIF/polyglot payloads are dropped. */
    private static function reencode(string $source, string $destination, string $mime): bool
    {
        if (!function_exists('imagecreatefromstring')) {
            return false;
        }
        $data = @file_get_contents($source);
        if ($data === false) {
            return false;
        }
        $image = @imagecreatefromstring($data);
        if (!$image) {
            return false;
        }

        // Cap the stored width at 2000px to keep pages fast.
        $width = imagesx($image);
        $height = imagesy($image);
        if ($width > 2000) {
            $newWidth = 2000;
            $newHeight = (int) round($height * (2000 / $width));
            $resized = imagescale($image, $newWidth, $newHeight, IMG_BICUBIC);
            if ($resized) {
                imagedestroy($image);
                $image = $resized;
            }
        }

        $ok = match ($mime) {
            'image/png'  => imagepng($image, $destination, 8),
            'image/webp' => function_exists('imagewebp') ? imagewebp($image, $destination, 84) : false,
            default      => imagejpeg($image, $destination, 86),
        };
        imagedestroy($image);
        return (bool) $ok;
    }

    /** Delete a previously stored image (path relative to /uploads). */
    public static function delete(?string $relativePath): void
    {
        if (!$relativePath) {
            return;
        }
        $relativePath = ltrim($relativePath, '/');
        if (str_contains($relativePath, '..')) {
            return;
        }
        $file = BMM_ROOT . '/' . trim((string) config('app.uploads_path', 'uploads'), '/') . '/' . $relativePath;
        if (is_file($file)) {
            @unlink($file);
        }
    }

    /** Public URL for a stored upload or bundled asset image. */
    public static function url(?string $path, string $fallback = 'img/blog/placeholder.jpg'): string
    {
        if (!$path) {
            return asset($fallback);
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        if (str_starts_with($path, 'assets/')) {
            return asset(substr($path, 7));
        }
        return upload_url($path);
    }
}
