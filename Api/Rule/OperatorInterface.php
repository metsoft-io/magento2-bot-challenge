<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Api\Rule;

interface OperatorInterface
{
    /**
     * @param string|int|null $fieldValue
     */
    public function evaluate($fieldValue, string $ruleValue): bool;
}
