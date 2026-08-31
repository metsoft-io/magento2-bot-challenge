<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Test\Unit\Model;

use Metsoft\BotChallenge\Model\ReturnUrlValidator;
use PHPUnit\Framework\TestCase;

class ReturnUrlValidatorTest extends TestCase
{
    private ReturnUrlValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new ReturnUrlValidator();
    }

    public function testAllowsInternalRelativePath(): void
    {
        $this->assertSame('/catalog/product/view/id/5', $this->validator->sanitize('/catalog/product/view/id/5'));
    }

    public function testAddsLeadingSlashIfMissing(): void
    {
        $this->assertSame('/checkout/cart', $this->validator->sanitize('checkout/cart'));
    }

    public function testEmptyUrlFallsBackToRoot(): void
    {
        $this->assertSame('/', $this->validator->sanitize(''));
    }

    public function testRejectsProtocolRelativeOffSiteUrl(): void
    {
        $this->assertSame('/', $this->validator->sanitize('//evil.example.com/phish'));
    }

    public function testRejectsAbsoluteOffSiteUrl(): void
    {
        $this->assertSame('/', $this->validator->sanitize('https://evil.example.com/phish'));
        $this->assertSame('/', $this->validator->sanitize('javascript://alert(1)'));
    }
}
