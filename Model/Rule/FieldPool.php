<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Rule;

use Metsoft\BotChallenge\Api\Rule\ConditionFieldInterface;

class FieldPool
{
    /**
     * @param ConditionFieldInterface[] $fields DI-array, keyed by field code (see etc/di.xml)
     */
    public function __construct(private readonly array $fields = [])
    {
    }

    public function get(string $code): ?ConditionFieldInterface
    {
        return $this->fields[$code] ?? null;
    }
}
