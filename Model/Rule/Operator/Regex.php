<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Rule\Operator;

use Metsoft\BotChallenge\Api\Rule\OperatorInterface;
use Psr\Log\LoggerInterface;

class Regex implements OperatorInterface
{
    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    public function evaluate($fieldValue, string $ruleValue): bool
    {
        if ($fieldValue === null || $ruleValue === '') {
            return false;
        }

        $result = @preg_match($ruleValue, (string)$fieldValue);
        if ($result === false) {
            $this->logger->warning("BotChallenge: invalid regex rule pattern '{$ruleValue}'");
            return false;
        }

        return $result === 1;
    }
}
