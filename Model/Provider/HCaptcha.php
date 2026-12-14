<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Provider;

use Metsoft\BotChallenge\Api\Provider\RenderConfigInterface;

class HCaptcha extends AbstractProvider
{
    public function getRenderConfig(): RenderConfigInterface
    {
        return new RenderConfig(
            renderable: true,
            widgetClass: 'h-captcha',
            siteKey: $this->getSiteKey(),
            tokenField: 'h-captcha-response',
            scriptSrc: 'https://js.hcaptcha.com/1/api.js'
        );
    }
}
