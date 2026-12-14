<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\HTTP\PhpEnvironment\RemoteAddress;
use Metsoft\BotChallenge\Api\Provider\ProviderPoolInterface;
use Metsoft\BotChallenge\Model\Cookie\VerifiedVisitorManager;
use Metsoft\BotChallenge\Model\ReturnUrlValidator;

class Verify extends Action implements HttpPostActionInterface
{
    public function __construct(
        Context $context,
        private readonly ProviderPoolInterface $providerPool,
        private readonly VerifiedVisitorManager $visitorManager,
        private readonly RemoteAddress $remoteAddress,
        private readonly ReturnUrlValidator $returnUrlValidator
    ) {
        parent::__construct($context);
    }

    public function execute(): Redirect
    {
        $provider = $this->providerPool->getActive();
        $renderConfig = $provider->getRenderConfig();
        $token = (string)$this->getRequest()->getParam($renderConfig->getTokenField(), '');
        $returnUrl = $this->returnUrlValidator->sanitize((string)$this->getRequest()->getParam('return_url', ''));

        /** @var Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();

        $remoteIp = (string)$this->remoteAddress->getRemoteAddress();
        $verified = $token !== '' && $provider->getVerifier()->verify($token, $provider->getSecretKey(), $remoteIp);

        if (!$verified) {
            $this->messageManager->addErrorMessage(__('Verification failed, please try again.'));
            $resultRedirect->setUrl($this->_url->getUrl('botchallenge/index/index', ['_query' => ['return_url' => $returnUrl]]));
            return $resultRedirect;
        }

        $this->visitorManager->markVerified();
        $resultRedirect->setUrl($this->_url->getBaseUrl() . ltrim($returnUrl, '/'));

        return $resultRedirect;
    }
}
