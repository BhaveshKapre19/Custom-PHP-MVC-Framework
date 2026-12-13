<?php

declare(strict_types=1);

namespace Tests;

use App\Core\Router;
use PHPUnit\Framework\TestCase;

final class RouterTest extends TestCase
{
    public function testParseUrlHandlesNullAndEmptyStrings(): void
    {
        $this->assertSame([], Router::parseUrl(null));
        $this->assertSame([], Router::parseUrl(''));
        $this->assertSame([], Router::parseUrl('   /  '));
    }

    public function testParseUrlSplitsAndTrimsSegments(): void
    {
        $this->assertSame(['posts', 'viewpost', '42'], Router::parseUrl('/posts/viewpost/42/'));
        $this->assertSame(['Admin', 'editPost', '7'], Router::parseUrl('Admin/editPost/7'));
    }
}
