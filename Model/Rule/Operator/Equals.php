<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Rule\Operator;

use Metsoft\BotChallenge\Api\Rule\OperatorInterface;

class Equals implements OperatorInterface
{
    public function evaluate($fieldValue, string $ruleValue): bool
    {
        if ($fieldValue === null) {
            return false;
        }

        return strcasecmp((string)$fieldValue, $ruleValue) === 0;
    }
}
