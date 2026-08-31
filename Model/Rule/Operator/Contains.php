<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Rule\Operator;

use Metsoft\BotChallenge\Api\Rule\OperatorInterface;

class Contains implements OperatorInterface
{
    public function evaluate($fieldValue, string $ruleValue): bool
    {
        if ($fieldValue === null || $ruleValue === '') {
            return false;
        }

        return stripos((string)$fieldValue, $ruleValue) !== false;
    }
}
