<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model\GeoIp;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Filesystem\Driver\File as FileDriver;
use Magento\Framework\HTTP\Client\Curl;
use Metsoft\BotChallenge\Model\Config;
use Psr\Log\LoggerInterface;

/**
 * Downloads a MaxMind database edition (tar.gz), extracts the .mmdb, and
 * atomically swaps it into place so a lookup never sees a half-written file.
 */
class DatabaseDownloader
{
    private const DOWNLOAD_URL = 'https://download.maxmind.com/geoip/databases/%s/download?suffix=tar.gz';

    public function __construct(
        private readonly Config $config,
        private readonly DatabasePathProvider $pathProvider,
        private readonly FileDriver $fileDriver,
        private readonly Curl $curl,
        private readonly LoggerInterface $logger
    ) {
    }

    public function downloadAll(): void
    {
        $this->download(DatabasePathProvider::EDITION_CITY);
        $this->download(DatabasePathProvider::EDITION_ASN);
    }

    public function download(string $editionId): void
    {
        $accountId = $this->config->getMaxMindAccountId();
        $licenseKey = $this->config->getMaxMindLicenseKey();

        if ($accountId === '' || $licenseKey === '') {
            throw new LocalizedException(__('MaxMind account ID / license key are not configured.'));
        }

        $workDir = $this->pathProvider->getDirectory() . 'tmp/';
        $this->fileDriver->createDirectory($workDir, 0750);

        $archivePath = $workDir . $editionId . '.tar.gz';

        try {
            $this->curl->setCredentials($accountId, $licenseKey);
            $this->curl->get(sprintf(self::DOWNLOAD_URL, $editionId));

            $status = $this->curl->getStatus();
            if ($status !== 200) {
                throw new LocalizedException(
                    __('MaxMind download for %1 failed with HTTP status %2.', $editionId, $status)
                );
            }

            $this->fileDriver->filePutContents($archivePath, $this->curl->getBody());

            $mmdbPath = $this->extractMmdb($archivePath, $workDir, $editionId);

            $finalPath = $this->pathProvider->getPathForEdition($editionId);
            $this->fileDriver->rename($mmdbPath, $finalPath);

            $this->logger->info("BotChallenge downloaded and installed GeoIP database: {$editionId}");
        } finally {
            $this->cleanup($workDir);
        }
    }

    private function extractMmdb(string $archivePath, string $workDir, string $editionId): string
    {
        $extractDir = $workDir . 'extract_' . $editionId . '/';
        $this->fileDriver->createDirectory($extractDir, 0750);

        $tar = new \PharData($archivePath);
        $tar->decompress();

        $tarPath = substr($archivePath, 0, -3); // strip trailing .gz
        $tarArchive = new \PharData($tarPath);
        $tarArchive->extractTo($extractDir, null, true);

        $mmdbFiles = glob($extractDir . '*/' . $editionId . '.mmdb');
        if (empty($mmdbFiles)) {
            throw new LocalizedException(
                __('Could not find %1.mmdb in the downloaded MaxMind archive.', $editionId)
            );
        }

        return $mmdbFiles[0];
    }

    private function cleanup(string $workDir): void
    {
        try {
            if ($this->fileDriver->isExists($workDir)) {
                $this->fileDriver->deleteDirectory($workDir);
            }
        } catch (\Throwable $e) {
            $this->logger->warning('BotChallenge GeoIP download cleanup failed: ' . $e->getMessage());
        }
    }
}
