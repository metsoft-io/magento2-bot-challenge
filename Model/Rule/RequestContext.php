<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\Rule;

use Metsoft\BotChallenge\Api\Rule\RequestContextInterface;
use Metsoft\BotChallenge\Model\GeoIp\Reader as GeoIpReader;

/**
 * Built per-request via the auto-generated RequestContextFactory
 * (create(['ip' => ..., 'userAgent' => ..., 'uriPath' => ...])).
 * GeoIP lookups are lazy and memoized since not every rule needs them.
 */
class RequestContext implements RequestContextInterface
{
    private bool $geoLoaded = false;

    private ?string $country = null;

    private ?int $asn = null;

    private ?string $asnOrganization = null;

    public function __construct(
        private readonly GeoIpReader $geoIpReader,
        private readonly string $ip,
        private readonly string $userAgent,
        private readonly string $uriPath
    ) {
    }

    public function getIp(): string
    {
        return $this->ip;
    }

    public function getUserAgent(): string
    {
        return $this->userAgent;
    }

    public function getUriPath(): string
    {
        return $this->uriPath;
    }

    public function getCountry(): ?string
    {
        $this->loadGeoData();
        return $this->country;
    }

    public function getAsn(): ?int
    {
        $this->loadGeoData();
        return $this->asn;
    }

    public function getAsnOrganization(): ?string
    {
        $this->loadGeoData();
        return $this->asnOrganization;
    }

    private function loadGeoData(): void
    {
        if ($this->geoLoaded) {
            return;
        }
        $this->geoLoaded = true;

        $this->country = $this->geoIpReader->getCountry($this->ip);

        $asnData = $this->geoIpReader->getAsn($this->ip);
        if ($asnData !== null) {
            $this->asn = $asnData['asn'];
            $this->asnOrganization = $asnData['organization'];
        }
    }
}
