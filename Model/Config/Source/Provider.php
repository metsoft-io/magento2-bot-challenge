<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;
use Metsoft\BotChallenge\Api\Provider\ProviderPoolInterface;

class Provider implements OptionSourceInterface
{
    public function __construct(private readonly ProviderPoolInterface $providerPool)
    {
    }

    public function toOptionArray(): array
    {
        $options = [];
        foreach ($this->providerPool->getAll() as $provider) {
            $options[] = ['value' => $provider->getCode(), 'label' => $provider->getLabel()];
        }

        return $options;
    }
}
