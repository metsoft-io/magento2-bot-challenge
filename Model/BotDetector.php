<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model;

use Metsoft\BotChallenge\Api\Rule\RequestContextInterface;
use Metsoft\BotChallenge\Model\Rule\FieldPool;
use Metsoft\BotChallenge\Model\Rule\OperatorPool;
use Psr\Log\LoggerInterface;

class BotDetector
{
    public function __construct(
        private readonly Config $config,
        private readonly FieldPool $fieldPool,
        private readonly OperatorPool $operatorPool,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * @return string|null Matched rule description if flagged as a possible bot, else null.
     */
    public function detect(RequestContextInterface $context): ?string
    {
        $rules = $this->config->getRules();
        if (empty($rules)) {
            return null;
        }

        $matchAll = $this->config->getMatchMode() === 'all';
        $matchedRules = [];

        foreach ($rules as $rule) {
            $field = $this->fieldPool->get($rule['field']);
            $operator = $this->operatorPool->get($rule['operator']);

            if ($field === null || $operator === null) {
                $this->logger->warning("BotChallenge: unknown rule field/operator '{$rule['field']}'/'{$rule['operator']}'");
                continue;
            }

            $isMatch = $operator->evaluate($field->getValue($context), $rule['value']);

            if ($isMatch) {
                $description = "{$rule['field']} {$rule['operator']} {$rule['value']}";
                if (!$matchAll) {
                    return $description;
                }
                $matchedRules[] = $description;
            } elseif ($matchAll) {
                return null;
            }
        }

        if ($matchAll && count($matchedRules) === count($rules)) {
            return implode(' AND ', $matchedRules);
        }

        return null;
    }
}
