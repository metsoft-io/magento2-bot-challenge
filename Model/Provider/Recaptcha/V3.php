<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Provider\Recaptcha;

use Metsoft\BotChallenge\Api\Provider\RenderConfigInterface;
use Metsoft\BotChallenge\Model\Provider\AbstractProvider;
use Metsoft\BotChallenge\Model\Provider\RenderConfig;

class V3 extends AbstractProvider
{
    private const ACTION = 'bot_challenge';

    public function getRenderConfig(): RenderConfigInterface
    {
        $siteKey = $this->getSiteKey();

        $inlineScript = sprintf(
            <<<'JS'
            window.addEventListener('load', function () {
                grecaptcha.ready(function () {
                    grecaptcha.execute(%s, {action: %s}).then(function (token) {
                        botchallengeOnToken(token);
                        document.getElementById('botchallenge-form').submit();
                    });
                });
            });
            JS,
            json_encode($siteKey),
            json_encode(self::ACTION)
        );

        return new RenderConfig(
            renderable: false,
            widgetClass: '',
            siteKey: $siteKey,
            tokenField: 'g-recaptcha-response',
            scriptSrc: 'https://www.google.com/recaptcha/api.js?render=' . $siteKey,
            inlineScript: $inlineScript
        );
    }
}
