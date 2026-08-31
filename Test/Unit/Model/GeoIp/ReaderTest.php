<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Test\Unit\Model\GeoIp;

use Magento\Framework\Filesystem\Driver\File;
use Metsoft\BotChallenge\Model\GeoIp\DatabasePathProvider;
use Metsoft\BotChallenge\Model\GeoIp\Reader;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

/**
 * Verifies the reader degrades gracefully (returns null, never throws) before
 * the first cron download has populated the .mmdb files. Lookups against a
 * real MaxMind database are exercised manually against MaxMind's published
 * GeoLite2-City-Test.mmdb / GeoLite2-ASN-Test.mmdb fixtures once deployed.
 */
class ReaderTest extends TestCase
{
    public function testCountryLookupReturnsNullWhenDatabaseMissing(): void
    {
        $pathProvider = $this->createMock(DatabasePathProvider::class);
        $pathProvider->method('getCityDatabasePath')->willReturn('/nonexistent/GeoLite2-City.mmdb');

        $reader = new Reader($pathProvider, new File(), $this->createMock(LoggerInterface::class));

        $this->assertNull($reader->getCountry('8.8.8.8'));
    }

    public function testAsnLookupReturnsNullWhenDatabaseMissing(): void
    {
        $pathProvider = $this->createMock(DatabasePathProvider::class);
        $pathProvider->method('getAsnDatabasePath')->willReturn('/nonexistent/GeoLite2-ASN.mmdb');

        $reader = new Reader($pathProvider, new File(), $this->createMock(LoggerInterface::class));

        $this->assertNull($reader->getAsn('8.8.8.8'));
    }
}
