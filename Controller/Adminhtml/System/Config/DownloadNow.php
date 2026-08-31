<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Controller\Adminhtml\System\Config;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;
use Metsoft\BotChallenge\Model\GeoIp\DatabaseDownloader;

class DownloadNow extends Action
{
    public const ADMIN_RESOURCE = 'Metsoft_BotChallenge::config';

    public function __construct(
        Context $context,
        private readonly DatabaseDownloader $downloader,
        private readonly JsonFactory $resultJsonFactory
    ) {
        parent::__construct($context);
    }

    public function execute(): Json
    {
        $result = $this->resultJsonFactory->create();

        try {
            $this->downloader->downloadAll();
            return $result->setData(['message' => (string)__('GeoIP databases downloaded successfully.')]);
        } catch (\Throwable $e) {
            return $result->setData(['message' => (string)__('Download failed: %1', $e->getMessage())]);
        }
    }
}
