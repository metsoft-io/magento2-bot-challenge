<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Block\Adminhtml\System\Config;

use Magento\Config\Block\System\Config\Form\Field\FieldArray\AbstractFieldArray;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;
use Metsoft\BotChallenge\Block\Adminhtml\System\Config\Rule\ColumnFieldRenderer;
use Metsoft\BotChallenge\Block\Adminhtml\System\Config\Rule\ColumnOperatorRenderer;

class RulesField extends AbstractFieldArray
{
    private ?ColumnFieldRenderer $fieldRenderer = null;

    private ?ColumnOperatorRenderer $operatorRenderer = null;

    protected function _prepareToRender(): void
    {
        $this->addColumn('field', ['label' => __('Field'), 'renderer' => $this->getFieldRenderer()]);
        $this->addColumn('operator', ['label' => __('Operator'), 'renderer' => $this->getOperatorRenderer()]);
        $this->addColumn('value', ['label' => __('Value')]);
        $this->_addAfter = false;
        $this->_addButtonLabel = __('Add Rule');
    }

    /**
     * @throws LocalizedException
     */
    protected function _prepareArrayRow(DataObject $row): void
    {
        $options = [];

        $field = $row->getField();
        if ($field !== null) {
            $options['option_' . $this->getFieldRenderer()->calcOptionHash((string)$field)] = 'selected="selected"';
        }

        $operator = $row->getOperator();
        if ($operator !== null) {
            $options['option_' . $this->getOperatorRenderer()->calcOptionHash((string)$operator)] = 'selected="selected"';
        }

        $row->setData('option_extra_attrs', $options);
    }

    private function getFieldRenderer(): ColumnFieldRenderer
    {
        if ($this->fieldRenderer === null) {
            $this->fieldRenderer = $this->getLayout()->createBlock(
                ColumnFieldRenderer::class,
                '',
                ['data' => ['is_render_to_js_template' => true]]
            );
        }

        return $this->fieldRenderer;
    }

    private function getOperatorRenderer(): ColumnOperatorRenderer
    {
        if ($this->operatorRenderer === null) {
            $this->operatorRenderer = $this->getLayout()->createBlock(
                ColumnOperatorRenderer::class,
                '',
                ['data' => ['is_render_to_js_template' => true]]
            );
        }

        return $this->operatorRenderer;
    }
}
