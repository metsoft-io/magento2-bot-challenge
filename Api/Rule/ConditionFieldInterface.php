<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Api\Rule;

interface ConditionFieldInterface
{
    /**
     * @return string|int|null
     */
    public function getValue(RequestContextInterface $context);
}
