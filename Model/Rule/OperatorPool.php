<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Rule;

use Metsoft\BotChallenge\Api\Rule\OperatorInterface;

class OperatorPool
{
    /**
     * @param OperatorInterface[] $operators DI-array, keyed by operator code (see etc/di.xml)
     */
    public function __construct(private readonly array $operators = [])
    {
    }

    public function get(string $code): ?OperatorInterface
    {
        return $this->operators[$code] ?? null;
    }
}
