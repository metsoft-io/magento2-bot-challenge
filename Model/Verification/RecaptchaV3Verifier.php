<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Verification;

use Magento\Framework\HTTP\Client\Curl;
use Metsoft\BotChallenge\Model\Config;
use Psr\Log\LoggerInterface;

class RecaptchaV3Verifier extends SiteVerifyVerifier
{
    public function __construct(
        Curl $curl,
        LoggerInterface $logger,
        string $endpoint,
        private readonly Config $config
    ) {
        parent::__construct($curl, $logger, $endpoint);
    }

    public function verify(string $token, string $secretKey, string $remoteIp): bool
    {
        $result = $this->requestSiteVerify($token, $secretKey, $remoteIp);
        if ($result === null || empty($result['success'])) {
            return false;
        }

        $score = isset($result['score']) ? (float)$result['score'] : 0.0;
        return $score >= $this->config->getRecaptchaV3Threshold();
    }
}
