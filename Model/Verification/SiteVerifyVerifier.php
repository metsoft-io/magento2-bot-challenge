<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Verification;

use Magento\Framework\HTTP\Client\Curl;
use Metsoft\BotChallenge\Api\Verification\VerifierInterface;
use Psr\Log\LoggerInterface;

/**
 * reCAPTCHA (v2/v3), Turnstile, and hCaptcha all expose the same
 * secret/response/remoteip siteverify POST shape - one implementation,
 * parametrized per-provider by endpoint via etc/di.xml virtual types.
 */
class SiteVerifyVerifier implements VerifierInterface
{
    public function __construct(
        private readonly Curl $curl,
        private readonly LoggerInterface $logger,
        private readonly string $endpoint
    ) {
    }

    public function verify(string $token, string $secretKey, string $remoteIp): bool
    {
        $result = $this->requestSiteVerify($token, $secretKey, $remoteIp);
        return $result !== null && !empty($result['success']);
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function requestSiteVerify(string $token, string $secretKey, string $remoteIp): ?array
    {
        try {
            $this->curl->post($this->endpoint, [
                'secret' => $secretKey,
                'response' => $token,
                'remoteip' => $remoteIp,
            ]);

            $body = $this->curl->getBody();
            $decoded = json_decode($body, true);

            return is_array($decoded) ? $decoded : null;
        } catch (\Throwable $e) {
            $this->logger->warning('BotChallenge captcha verification request failed: ' . $e->getMessage());
            return null;
        }
    }
}
