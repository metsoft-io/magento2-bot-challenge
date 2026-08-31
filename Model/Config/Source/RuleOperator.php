<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class RuleOperator implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => 'equals', 'label' => __('Equals')],
            ['value' => 'contains', 'label' => __('Contains')],
            ['value' => 'regex', 'label' => __('Matches Regex')],
            ['value' => 'in_list', 'label' => __('In List (comma-separated)')],
        ];
    }
}
