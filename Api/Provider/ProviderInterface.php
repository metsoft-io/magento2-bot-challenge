<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Api\Provider;

use Metsoft\BotChallenge\Api\Verification\VerifierInterface;

interface ProviderInterface
{
    public function getCode(): string;

    public function getLabel(): string;

    public function getSiteKey(): string;

    public function getSecretKey(): string;

    public function getVerifier(): VerifierInterface;

    /**
     * Data passed to the frontend template to render the widget
     * (widget JS src, data-sitekey attribute, callback field name, etc).
     *
     * @return array<string, mixed>
     */
    public function getRenderConfig(): array;
}
