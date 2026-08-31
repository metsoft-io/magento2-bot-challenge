<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Test\Unit\Model\Rule\Operator;

use Metsoft\BotChallenge\Model\Rule\Operator\Regex;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

class RegexTest extends TestCase
{
    public function testMatchingPattern(): void
    {
        $operator = new Regex($this->createMock(LoggerInterface::class));
        $this->assertTrue($operator->evaluate('curl/8.0.1', '#^curl/#i'));
    }

    public function testNonMatchingPattern(): void
    {
        $operator = new Regex($this->createMock(LoggerInterface::class));
        $this->assertFalse($operator->evaluate('Mozilla/5.0', '#^curl/#i'));
    }

    public function testNullFieldValueNeverMatches(): void
    {
        $operator = new Regex($this->createMock(LoggerInterface::class));
        $this->assertFalse($operator->evaluate(null, '#.*#'));
    }

    public function testInvalidPatternLogsWarningAndReturnsFalse(): void
    {
        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->once())->method('warning');

        $operator = new Regex($logger);
        $this->assertFalse($operator->evaluate('anything', '#(unterminated'));
    }
}
