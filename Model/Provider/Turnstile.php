<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Provider;

use Metsoft\BotChallenge\Api\Provider\RenderConfigInterface;

class Turnstile extends AbstractProvider
{
    public function getRenderConfig(): RenderConfigInterface
    {
        return new RenderConfig(
            renderable: true,
            widgetClass: 'cf-turnstile',
            siteKey: $this->getSiteKey(),
            tokenField: 'cf-turnstile-response',
            scriptSrc: 'https://challenges.cloudflare.com/turnstile/v0/api.js'
        );
    }
}
