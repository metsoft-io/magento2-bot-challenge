<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Api\Rule;

interface RequestContextInterface
{
    public function getIp(): string;

    public function getUserAgent(): string;

    public function getUriPath(): string;

    public function getCountry(): ?string;

    public function getAsn(): ?int;

    public function getAsnOrganization(): ?string;
}
