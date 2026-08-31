<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Block\Adminhtml\System\Config;

use Magento\Backend\Block\Widget\Button;
use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;

class DownloadNow extends Field
{
    protected $_template = 'Metsoft_BotChallenge::system/config/download_now.phtml';

    protected function _getElementHtml(AbstractElement $element): string
    {
        return $this->_toHtml();
    }

    public function getAjaxUrl(): string
    {
        return $this->getUrl('botchallenge/system_config/downloadnow');
    }

    public function getButtonHtml(): string
    {
        /** @var Button $button */
        $button = $this->getLayout()->createBlock(Button::class)
            ->setData([
                'id' => 'botchallenge_download_now',
                'label' => __('Download Now'),
            ]);

        return $button->toHtml();
    }
}
