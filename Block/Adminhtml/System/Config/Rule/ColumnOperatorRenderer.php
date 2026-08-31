<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Block\Adminhtml\System\Config\Rule;

use Magento\Framework\View\Element\Context;
use Magento\Framework\View\Element\Html\Select;
use Metsoft\BotChallenge\Model\Config\Source\RuleOperator;

class ColumnOperatorRenderer extends Select
{
    public function __construct(
        Context $context,
        private readonly RuleOperator $source,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    public function setInputName(string $value): self
    {
        return $this->setName($value);
    }

    public function _toHtml(): string
    {
        if (!$this->getOptions()) {
            foreach ($this->source->toOptionArray() as $option) {
                $this->addOption($option['value'], $option['label']);
            }
        }

        return parent::_toHtml();
    }
}
