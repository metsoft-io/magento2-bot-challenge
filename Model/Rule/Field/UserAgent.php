<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Rule\Field;

use Metsoft\BotChallenge\Api\Rule\ConditionFieldInterface;
use Metsoft\BotChallenge\Api\Rule\RequestContextInterface;

class UserAgent implements ConditionFieldInterface
{
    public function getValue(RequestContextInterface $context)
    {
        return $context->getUserAgent();
    }
}
