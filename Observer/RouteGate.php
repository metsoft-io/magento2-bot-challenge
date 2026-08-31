<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Observer;

use Magento\Framework\App\ActionFlag;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Event\Observer as EventObserver;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\HTTP\PhpEnvironment\RemoteAddress;
use Magento\Framework\UrlInterface;
use Metsoft\BotChallenge\Model\BotDetector;
use Metsoft\BotChallenge\Model\Config;
use Metsoft\BotChallenge\Model\Cookie\VerifiedVisitorManager;
use Metsoft\BotChallenge\Model\PathPatternMatcher;
use Metsoft\BotChallenge\Model\Rule\RequestContextFactory;
use Psr\Log\LoggerInterface;

/**
 * Gates protected routes on controller_action_predispatch (etc/frontend/events.xml),
 * mirroring the interception point used by the inspiration module
 * (hryvinskyi/magento2-invisible-captcha) rather than a plugin.
 */
class RouteGate implements ObserverInterface
{
    private const FRONT_NAME = 'botchallenge';

    public function __construct(
        private readonly Config $config,
        private readonly PathPatternMatcher $pathMatcher,
        private readonly VerifiedVisitorManager $visitorManager,
        private readonly BotDetector $botDetector,
        private readonly RequestContextFactory $requestContextFactory,
        private readonly RemoteAddress $remoteAddress,
        private readonly UrlInterface $url,
        private readonly ActionFlag $actionFlag,
        private readonly LoggerInterface $logger
    ) {
    }

    public function execute(EventObserver $observer): void
    {
        if (!$this->config->isEnabled()) {
            return;
        }

        /** @var RequestInterface $request */
        $request = $observer->getEvent()->getRequest();

        if ($request->getModuleName() === self::FRONT_NAME) {
            return; // never gate our own challenge/verify controllers
        }

        $path = (string)$request->getPathInfo();
        $ip = (string)$this->remoteAddress->getRemoteAddress();
        $userAgent = (string)$request->getServer('HTTP_USER_AGENT', '');

        if ($this->pathMatcher->matchesAny($path, $this->config->getExcludedPaths())) {
            return;
        }
        if (in_array($ip, $this->config->getExcludedIps(), true)) {
            return;
        }
        if ($this->pathMatcher->matchesAny($userAgent, $this->config->getExcludedUserAgents())) {
            return;
        }
        if (!$this->pathMatcher->matchesAny($path, $this->config->getProtectedPaths())) {
            return;
        }
        if ($this->visitorManager->isVerified()) {
            return;
        }

        $context = $this->requestContextFactory->create([
            'ip' => $ip,
            'userAgent' => $userAgent,
            'uriPath' => $path,
        ]);

        $matchedRule = $this->botDetector->detect($context);
        if ($matchedRule === null) {
            return;
        }

        $this->logger->info("BotChallenge flagged {$ip} on {$path}: {$matchedRule}");

        $this->actionFlag->set('', ActionFlag::FLAG_NO_DISPATCH, true);

        $queryString = (string)$request->getServer('QUERY_STRING', '');
        $returnUrl = $path . ($queryString !== '' ? '?' . $queryString : '');

        $challengeUrl = $this->url->getUrl('botchallenge/index/index', ['_query' => ['return_url' => $returnUrl]]);

        $observer->getEvent()->getControllerAction()->getResponse()->setRedirect($challengeUrl);
    }
}
