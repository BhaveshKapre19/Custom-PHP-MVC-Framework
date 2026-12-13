<?php

declare(strict_types=1);

namespace App\Helpers;

use finfo;
use RuntimeException;

final class FileUploader
{
    private const MAX_BYTES = 2 * 1024 * 1024; // 2 MB

    /** @var array<string, string> */
    private const ALLOWED_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Validate and store an uploaded image. Returns generated filename or null if no file was uploaded.
     *
     * @param array<string, mixed> $file Single $_FILES['field'] entry
     */
    public static function uploadImage(array $file, string $targetDir): ?string
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException('File upload failed with error code ' . $error . '.');
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        if ($tmpPath === '' || !is_file($tmpPath)) {
            throw new RuntimeException('Uploaded file is missing.');
        }

        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > self::MAX_BYTES) {
            throw new RuntimeException('Image must be between 1 byte and 2 MB.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmpPath);
        if (!is_string($mime) || !isset(self::ALLOWED_MIMES[$mime])) {
            throw new RuntimeException('Only JPG, PNG, and WebP images are allowed.');
        }

        if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            throw new RuntimeException('Unable to create upload directory.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . self::ALLOWED_MIMES[$mime];
        $destination = rtrim($targetDir, "/\\") . DIRECTORY_SEPARATOR . $filename;

        $moved = is_uploaded_file($tmpPath)
            ? move_uploaded_file($tmpPath, $destination)
            : rename($tmpPath, $destination);

        if (!$moved) {
            throw new RuntimeException('Failed to store uploaded image.');
        }

        return $filename;
    }
}
