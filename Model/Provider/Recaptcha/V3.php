<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Provider\Recaptcha;

use Metsoft\BotChallenge\Model\Provider\AbstractProvider;

class V3 extends AbstractProvider
{
    public function getRenderConfig(): array
    {
        return [
            'widget' => 'recaptcha_v3',
            'scriptSrc' => 'https://www.google.com/recaptcha/api.js?render=' . $this->getSiteKey(),
            'siteKey' => $this->getSiteKey(),
            'tokenField' => 'g-recaptcha-response',
            'action' => 'bot_challenge',
        ];
    }
}
