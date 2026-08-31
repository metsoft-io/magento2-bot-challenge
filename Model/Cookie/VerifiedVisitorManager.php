<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Cookie;

use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Framework\Stdlib\Cookie\CookieMetadataFactory;
use Magento\Framework\Stdlib\CookieManagerInterface;
use Metsoft\BotChallenge\Model\Config;

/**
 * Marks a visitor as "passed the challenge" via a cookie whose value is the
 * app-crypt-key-encrypted (authenticated) expiry timestamp - can't be forged
 * without the Magento crypt key, no separate secret to manage.
 */
class VerifiedVisitorManager
{
    private const COOKIE_NAME = 'botchallenge_verified';

    public function __construct(
        private readonly CookieManagerInterface $cookieManager,
        private readonly CookieMetadataFactory $cookieMetadataFactory,
        private readonly EncryptorInterface $encryptor,
        private readonly Config $config
    ) {
    }

    public function isVerified(): bool
    {
        $value = $this->cookieManager->getCookie(self::COOKIE_NAME);
        if (!$value) {
            return false;
        }

        try {
            $decrypted = $this->encryptor->decrypt($value);
            $payload = json_decode($decrypted, true);
        } catch (\Throwable) {
            return false;
        }

        if (!is_array($payload) || !isset($payload['exp'])) {
            return false;
        }

        return (int)$payload['exp'] > time();
    }

    public function markVerified(): void
    {
        $ttlSeconds = $this->config->getCookieTtl() * 60;
        $expiresAt = time() + $ttlSeconds;

        $value = $this->encryptor->encrypt((string)json_encode(['exp' => $expiresAt]));

        $metadata = $this->cookieMetadataFactory->createPublicCookieMetadata()
            ->setDuration($ttlSeconds)
            ->setPath('/')
            ->setHttpOnly(true)
            ->setSameSite('Lax');

        $this->cookieManager->setPublicCookie(self::COOKIE_NAME, $value, $metadata);
    }
}
