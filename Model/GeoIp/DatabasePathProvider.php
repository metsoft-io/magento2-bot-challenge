<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\GeoIp;

use Magento\Framework\Filesystem;
use Magento\Framework\Filesystem\DirectoryList;

/**
 * Resolves where the downloaded MaxMind .mmdb files live: var/botchallenge/geoip.
 */
class DatabasePathProvider
{
    private const RELATIVE_DIR = 'botchallenge/geoip';

    public const EDITION_CITY = 'GeoLite2-City';

    public const EDITION_ASN = 'GeoLite2-ASN';

    public function __construct(private readonly Filesystem $filesystem)
    {
    }

    public function getCityDatabasePath(): string
    {
        return $this->getDirectory() . self::EDITION_CITY . '.mmdb';
    }

    public function getAsnDatabasePath(): string
    {
        return $this->getDirectory() . self::EDITION_ASN . '.mmdb';
    }

    public function getPathForEdition(string $editionId): string
    {
        return $this->getDirectory() . $editionId . '.mmdb';
    }

    public function getDirectory(): string
    {
        $varDir = $this->filesystem->getDirectoryRead(DirectoryList::VAR_DIR)->getAbsolutePath();
        return rtrim($varDir, '/') . '/' . self::RELATIVE_DIR . '/';
    }
}
