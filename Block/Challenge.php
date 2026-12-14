<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Block;

use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Metsoft\BotChallenge\Api\Provider\ProviderPoolInterface;
use Metsoft\BotChallenge\Api\Provider\RenderConfigInterface;

class Challenge extends Template
{
    public function __construct(
        Context $context,
        private readonly ProviderPoolInterface $providerPool,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    public function getRenderConfig(): RenderConfigInterface
    {
        return $this->providerPool->getActive()->getRenderConfig();
    }

    public function getReturnUrl(): string
    {
        $url = (string)$this->getRequest()->getParam('return_url', '/');
        return $url !== '' ? $url : '/';
    }

    public function getVerifyUrl(): string
    {
        return $this->getUrl('botchallenge/index/verify');
    }
}
