<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Api\Provider;

use Metsoft\BotChallenge\Api\Verification\VerifierInterface;

interface ProviderInterface
{
    public function getCode(): string;

    public function getLabel(): string;

    public function getSiteKey(): string;

    public function getSecretKey(): string;

    public function getVerifier(): VerifierInterface;

    public function getRenderConfig(): RenderConfigInterface;
}
