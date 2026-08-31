<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Cron;

use Metsoft\BotChallenge\Model\GeoIp\DatabaseDownloader;
use Psr\Log\LoggerInterface;

class UpdateGeoIpDatabase
{
    public function __construct(
        private readonly DatabaseDownloader $downloader,
        private readonly LoggerInterface $logger
    ) {
    }

    public function execute(): void
    {
        try {
            $this->downloader->downloadAll();
        } catch (\Throwable $e) {
            $this->logger->error('BotChallenge scheduled GeoIP database update failed: ' . $e->getMessage());
        }
    }
}
