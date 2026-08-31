<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Test\Unit\Model\Cookie;

use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Framework\Stdlib\Cookie\CookieMetadataFactory;
use Magento\Framework\Stdlib\Cookie\PublicCookieMetadata;
use Magento\Framework\Stdlib\CookieManagerInterface;
use Metsoft\BotChallenge\Model\Config;
use Metsoft\BotChallenge\Model\Cookie\VerifiedVisitorManager;
use PHPUnit\Framework\TestCase;

class VerifiedVisitorManagerTest extends TestCase
{
    public function testNotVerifiedWhenCookieMissing(): void
    {
        $manager = $this->makeManager(null);
        $this->assertFalse($manager->isVerified());
    }

    public function testNotVerifiedWhenCookieIsGarbage(): void
    {
        $encryptor = $this->createMock(EncryptorInterface::class);
        $encryptor->method('decrypt')->willReturn('not json');

        $manager = $this->makeManager('garbage-cookie-value', $encryptor);
        $this->assertFalse($manager->isVerified());
    }

    public function testNotVerifiedWhenExpired(): void
    {
        $encryptor = $this->createMock(EncryptorInterface::class);
        $encryptor->method('decrypt')->willReturn(json_encode(['exp' => time() - 10]));

        $manager = $this->makeManager('expired-cookie-value', $encryptor);
        $this->assertFalse($manager->isVerified());
    }

    public function testVerifiedWhenNotExpired(): void
    {
        $encryptor = $this->createMock(EncryptorInterface::class);
        $encryptor->method('decrypt')->willReturn(json_encode(['exp' => time() + 60]));

        $manager = $this->makeManager('valid-cookie-value', $encryptor);
        $this->assertTrue($manager->isVerified());
    }

    public function testMarkVerifiedEncryptsPayloadAndSetsCookie(): void
    {
        $encryptor = $this->createMock(EncryptorInterface::class);
        $encryptor->expects($this->once())
            ->method('encrypt')
            ->with($this->callback(static function (string $payload): bool {
                $decoded = json_decode($payload, true);
                return isset($decoded['exp']) && $decoded['exp'] > time();
            }))
            ->willReturn('encrypted-value');

        $cookieManager = $this->createMock(CookieManagerInterface::class);
        $cookieManager->expects($this->once())
            ->method('setPublicCookie')
            ->with('botchallenge_verified', 'encrypted-value', $this->isInstanceOf(PublicCookieMetadata::class));

        $metadata = $this->createMock(PublicCookieMetadata::class);
        $metadata->method('setDuration')->willReturnSelf();
        $metadata->method('setPath')->willReturnSelf();
        $metadata->method('setHttpOnly')->willReturnSelf();
        $metadata->method('setSameSite')->willReturnSelf();

        $metadataFactory = $this->createMock(CookieMetadataFactory::class);
        $metadataFactory->method('createPublicCookieMetadata')->willReturn($metadata);

        $config = $this->createMock(Config::class);
        $config->method('getCookieTtl')->willReturn(1440);

        $manager = new VerifiedVisitorManager($cookieManager, $metadataFactory, $encryptor, $config);
        $manager->markVerified();
    }

    private function makeManager(?string $cookieValue, ?EncryptorInterface $encryptor = null): VerifiedVisitorManager
    {
        $cookieManager = $this->createMock(CookieManagerInterface::class);
        $cookieManager->method('getCookie')->willReturn($cookieValue);

        return new VerifiedVisitorManager(
            $cookieManager,
            $this->createMock(CookieMetadataFactory::class),
            $encryptor ?? $this->createMock(EncryptorInterface::class),
            $this->createMock(Config::class)
        );
    }
}
