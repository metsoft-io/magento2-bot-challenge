<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\GeoIp;

use GeoIp2\Database\Reader as MaxMindReader;
use GeoIp2\Exception\AddressNotFoundException;
use Magento\Framework\Filesystem\Driver\File as FileDriver;
use Psr\Log\LoggerInterface;

/**
 * Thin wrapper around the MaxMind GeoIP2 reader. Tolerant of missing/corrupt
 * database files (e.g. before the first cron download has run) - callers get
 * nulls instead of exceptions.
 */
class Reader
{
    private ?MaxMindReader $cityReader = null;

    private ?MaxMindReader $asnReader = null;

    private bool $cityLoadAttempted = false;

    private bool $asnLoadAttempted = false;

    public function __construct(
        private readonly DatabasePathProvider $pathProvider,
        private readonly FileDriver $fileDriver,
        private readonly LoggerInterface $logger
    ) {
    }

    public function getCountry(string $ip): ?string
    {
        $reader = $this->getCityReader();
        if ($reader === null) {
            return null;
        }

        try {
            return $reader->city($ip)->country->isoCode ?: null;
        } catch (AddressNotFoundException) {
            return null;
        } catch (\Throwable $e) {
            $this->logger->warning('BotChallenge GeoIP city lookup failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * @return array{asn: int, organization: string}|null
     */
    public function getAsn(string $ip): ?array
    {
        $reader = $this->getAsnReader();
        if ($reader === null) {
            return null;
        }

        try {
            $record = $reader->asn($ip);
            return [
                'asn' => (int)$record->autonomousSystemNumber,
                'organization' => (string)$record->autonomousSystemOrganization,
            ];
        } catch (AddressNotFoundException) {
            return null;
        } catch (\Throwable $e) {
            $this->logger->warning('BotChallenge GeoIP ASN lookup failed: ' . $e->getMessage());
            return null;
        }
    }

    private function getCityReader(): ?MaxMindReader
    {
        if (!$this->cityLoadAttempted) {
            $this->cityLoadAttempted = true;
            $this->cityReader = $this->openDatabase($this->pathProvider->getCityDatabasePath());
        }

        return $this->cityReader;
    }

    private function getAsnReader(): ?MaxMindReader
    {
        if (!$this->asnLoadAttempted) {
            $this->asnLoadAttempted = true;
            $this->asnReader = $this->openDatabase($this->pathProvider->getAsnDatabasePath());
        }

        return $this->asnReader;
    }

    private function openDatabase(string $path): ?MaxMindReader
    {
        if (!$this->fileDriver->isExists($path)) {
            return null;
        }

        try {
            return new MaxMindReader($path);
        } catch (\Throwable $e) {
            $this->logger->warning("BotChallenge could not open GeoIP database at {$path}: " . $e->getMessage());
            return null;
        }
    }
}
