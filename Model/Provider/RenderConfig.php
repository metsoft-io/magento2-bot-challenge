<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Provider;

use Metsoft\BotChallenge\Api\Provider\RenderConfigInterface;

final class RenderConfig implements RenderConfigInterface
{
    public function __construct(
        private readonly bool $renderable,
        private readonly string $widgetClass,
        private readonly string $siteKey,
        private readonly string $tokenField,
        private readonly string $scriptSrc,
        private readonly string $inlineScript = ''
    ) {
    }

    public function isRenderable(): bool
    {
        return $this->renderable;
    }

    public function getWidgetClass(): string
    {
        return $this->widgetClass;
    }

    public function getSiteKey(): string
    {
        return $this->siteKey;
    }

    public function getTokenField(): string
    {
        return $this->tokenField;
    }

    public function getScriptSrc(): string
    {
        return $this->scriptSrc;
    }

    public function getInlineScript(): string
    {
        return $this->inlineScript;
    }
}
