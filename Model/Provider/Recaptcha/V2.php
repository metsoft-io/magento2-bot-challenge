<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Provider\Recaptcha;

use Metsoft\BotChallenge\Model\Provider\AbstractProvider;

class V2 extends AbstractProvider
{
    public function getRenderConfig(): array
    {
        return [
            'widget' => 'recaptcha_v2',
            'scriptSrc' => 'https://www.google.com/recaptcha/api.js',
            'siteKey' => $this->getSiteKey(),
            'tokenField' => 'g-recaptcha-response',
        ];
    }
}
