<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Api\Verification;

interface VerifierInterface
{
    public function verify(string $token, string $secretKey, string $remoteIp): bool;
}
