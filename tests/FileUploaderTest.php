<?php

declare(strict_types=1);

namespace Tests;

use App\Helpers\FileUploader;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class FileUploaderTest extends TestCase
{
    private string $tempDir;

    protected function setUp(): void
    {
        $this->tempDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'mtb_upload_test_' . bin2hex(random_bytes(4));
        mkdir($this->tempDir, 0755, true);
    }

    protected function tearDown(): void
    {
        $files = glob($this->tempDir . DIRECTORY_SEPARATOR . '*') ?: [];
        foreach ($files as $f) {
            @unlink($f);
        }
        @rmdir($this->tempDir);
    }

    public function testReturnsNullWhenNoFileUploaded(): void
    {
        $result = FileUploader::uploadImage(['error' => UPLOAD_ERR_NO_FILE], $this->tempDir);
        $this->assertNull($result);
    }

    public function testRejectsPhpFileSpoofingImageExtension(): void
    {
        $tmpFile = tempnam($this->tempDir, 'php');
        file_put_contents($tmpFile, '<?php echo "pwned"; ?>');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Only JPG, PNG, and WebP images are allowed.');

        FileUploader::uploadImage([
            'name' => 'shell.php.jpg',
            'tmp_name' => $tmpFile,
            'error' => UPLOAD_ERR_OK,
            'size' => filesize($tmpFile),
        ], $this->tempDir);
    }

    public function testAcceptsValidPngAndGeneratesRandomFilename(): void
    {
        $tmpFile = tempnam($this->tempDir, 'img');
        // Minimal valid 1x1 transparent PNG
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
        file_put_contents($tmpFile, $pngBytes);

        $savedName = FileUploader::uploadImage([
            'name' => 'original.png',
            'tmp_name' => $tmpFile,
            'error' => UPLOAD_ERR_OK,
            'size' => strlen($pngBytes),
        ], $this->tempDir);

        $this->assertNotNull($savedName);
        $this->assertStringEndsWith('.png', $savedName);
        $this->assertNotSame('original.png', $savedName);
        $this->assertFileExists($this->tempDir . DIRECTORY_SEPARATOR . $savedName);
    }
}
