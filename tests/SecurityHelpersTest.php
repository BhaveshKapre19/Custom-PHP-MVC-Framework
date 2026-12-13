<?php

declare(strict_types=1);

namespace Tests;

use App\Helpers\Csrf;
use PHPUnit\Framework\TestCase;

final class SecurityHelpersTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
    }

    public function testCsrfTokenGenerationAndVerification(): void
    {
        $token = Csrf::token();
        $this->assertSame(64, strlen($token));
        $this->assertTrue(Csrf::verify($token));
        $this->assertFalse(Csrf::verify('invalid-token'));
        $this->assertFalse(Csrf::verify(null));
        $this->assertStringContainsString($token, Csrf::field());

        Csrf::rotate();
        $this->assertFalse(Csrf::verify($token));
    }

    public function testHtmlEscapingHelper(): void
    {
        $this->assertSame('&lt;script&gt;alert(1)&lt;/script&gt;', e('<script>alert(1)</script>'));
        $this->assertSame('', e(null));
    }

    public function testSanitizeRichHtmlStripsDangerousTagsAndAttributes(): void
    {
        $dirty = '<p onclick="alert(1)">Hello</p><script>evil()</script><a href="javascript:alert(2)">Click</a>';
        $clean = sanitizeRichHtml($dirty);

        $this->assertStringNotContainsString('<script>', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringContainsString('<p>Hello</p>', $clean);
    }
}
