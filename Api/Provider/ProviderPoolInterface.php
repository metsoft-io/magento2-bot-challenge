<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Api\Provider;

interface ProviderPoolInterface
{
    public function getActive(): ProviderInterface;

    public function get(string $code): ProviderInterface;

    /**
     * @return ProviderInterface[]
     */
    public function getAll(): array;
}
