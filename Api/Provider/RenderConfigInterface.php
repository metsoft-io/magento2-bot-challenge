<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Api\Provider;

/**
 * What the challenge template needs to embed a provider's widget, without
 * knowing anything provider-specific itself (no per-provider branching).
 */
interface RenderConfigInterface
{
    /**
     * Whether this provider needs a visible widget element on the page
     * (false for score-based/invisible providers like reCAPTCHA v3, which
     * run and submit the form on their own).
     */
    public function isRenderable(): bool;

    /**
     * CSS class the provider's script looks for to auto-render its widget,
     * e.g. "g-recaptcha". Empty when isRenderable() is false.
     */
    public function getWidgetClass(): string;

    public function getSiteKey(): string;

    /**
     * Form field name the token should be submitted under.
     */
    public function getTokenField(): string;

    /**
     * URL of the provider's widget script.
     */
    public function getScriptSrc(): string;

    /**
     * Extra raw JS the template should emit verbatim (e.g. reCAPTCHA v3's
     * execute-and-auto-submit call). Empty string when nothing is needed.
     */
    public function getInlineScript(): string;
}
