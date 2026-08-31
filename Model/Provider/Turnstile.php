<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Provider;

class Turnstile extends AbstractProvider
{
    public function getRenderConfig(): array
    {
        return [
            'widget' => 'turnstile',
            'scriptSrc' => 'https://challenges.cloudflare.com/turnstile/v0/api.js',
            'siteKey' => $this->getSiteKey(),
            'tokenField' => 'cf-turnstile-response',
        ];
    }
}
