<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Test\Unit\Model;

use Metsoft\BotChallenge\Model\PathPatternMatcher;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

class PathPatternMatcherTest extends TestCase
{
    public function testMatchesAnyReturnsTrueOnFirstMatch(): void
    {
        $matcher = new PathPatternMatcher($this->createMock(LoggerInterface::class));
        $this->assertTrue($matcher->matchesAny('/checkout/cart', ['#^/customer#', '#^/checkout#']));
    }

    public function testMatchesAnyReturnsFalseWhenNoneMatch(): void
    {
        $matcher = new PathPatternMatcher($this->createMock(LoggerInterface::class));
        $this->assertFalse($matcher->matchesAny('/catalog/category/view', ['#^/customer#', '#^/checkout#']));
    }

    public function testEmptyPatternListNeverMatches(): void
    {
        $matcher = new PathPatternMatcher($this->createMock(LoggerInterface::class));
        $this->assertFalse($matcher->matchesAny('/anything', []));
    }

    public function testInvalidPatternIsSkippedNotFatal(): void
    {
        $matcher = new PathPatternMatcher($this->createMock(LoggerInterface::class));
        $this->assertTrue($matcher->matchesAny('/checkout', ['#(unterminated', '#^/checkout#']));
    }
}
