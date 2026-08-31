<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class RuleField implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => 'country', 'label' => __('Country (ISO code)')],
            ['value' => 'asn', 'label' => __('ASN (number)')],
            ['value' => 'asn_organization', 'label' => __('ASN Organization')],
            ['value' => 'user_agent', 'label' => __('User Agent')],
            ['value' => 'ip', 'label' => __('IP Address')],
        ];
    }
}
