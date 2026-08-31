<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Provider;

use Metsoft\BotChallenge\Api\Provider\ProviderInterface;
use Metsoft\BotChallenge\Api\Verification\VerifierInterface;
use Metsoft\BotChallenge\Model\Config;

abstract class AbstractProvider implements ProviderInterface
{
    public function __construct(
        protected readonly Config $config,
        private readonly VerifierInterface $verifier,
        private readonly string $code,
        private readonly string $label
    ) {
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getSiteKey(): string
    {
        return $this->config->getProviderSiteKey($this->code);
    }

    public function getSecretKey(): string
    {
        return $this->config->getProviderSecretKey($this->code);
    }

    public function getVerifier(): VerifierInterface
    {
        return $this->verifier;
    }
}
