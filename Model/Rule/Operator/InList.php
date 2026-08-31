<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Rule\Operator;

use Metsoft\BotChallenge\Api\Rule\OperatorInterface;

/**
 * Rule value is a comma-separated list, e.g. "US,CA,GB".
 */
class InList implements OperatorInterface
{
    public function evaluate($fieldValue, string $ruleValue): bool
    {
        if ($fieldValue === null) {
            return false;
        }

        $list = array_map('trim', explode(',', $ruleValue));
        return in_array((string)$fieldValue, $list, true);
    }
}
