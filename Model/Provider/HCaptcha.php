<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Provider;

class HCaptcha extends AbstractProvider
{
    public function getRenderConfig(): array
    {
        return [
            'widget' => 'hcaptcha',
            'scriptSrc' => 'https://js.hcaptcha.com/1/api.js',
            'siteKey' => $this->getSiteKey(),
            'tokenField' => 'h-captcha-response',
        ];
    }
}
