<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Provider\Recaptcha;

use Metsoft\BotChallenge\Api\Provider\RenderConfigInterface;
use Metsoft\BotChallenge\Model\Provider\AbstractProvider;
use Metsoft\BotChallenge\Model\Provider\RenderConfig;

class V2 extends AbstractProvider
{
    public function getRenderConfig(): RenderConfigInterface
    {
        return new RenderConfig(
            renderable: true,
            widgetClass: 'g-recaptcha',
            siteKey: $this->getSiteKey(),
            tokenField: 'g-recaptcha-response',
            scriptSrc: 'https://www.google.com/recaptcha/api.js'
        );
    }
}
