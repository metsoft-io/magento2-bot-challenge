<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class MatchMode implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => 'any', 'label' => __('Any rule matches')],
            ['value' => 'all', 'label' => __('All rules match')],
        ];
    }
}
