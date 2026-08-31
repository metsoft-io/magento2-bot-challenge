<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Provider;

use Magento\Framework\Exception\LocalizedException;
use Metsoft\BotChallenge\Api\Provider\ProviderInterface;
use Metsoft\BotChallenge\Api\Provider\ProviderPoolInterface;
use Metsoft\BotChallenge\Model\Config;

class Pool implements ProviderPoolInterface
{
    /**
     * @param ProviderInterface[] $providers DI-array, keyed by provider code (see etc/di.xml)
     */
    public function __construct(
        private readonly Config $config,
        private readonly array $providers = []
    ) {
    }

    public function getActive(): ProviderInterface
    {
        return $this->get($this->config->getActiveProviderCode());
    }

    public function get(string $code): ProviderInterface
    {
        if (!isset($this->providers[$code])) {
            throw new LocalizedException(__('Unknown bot-challenge captcha provider "%1".', $code));
        }

        return $this->providers[$code];
    }

    public function getAll(): array
    {
        return $this->providers;
    }
}
