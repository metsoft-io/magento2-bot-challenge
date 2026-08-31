<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model;

use Psr\Log\LoggerInterface;

/**
 * Matches a request path (or IP / user-agent string) against an admin-configured
 * list of regex patterns, e.g. protected route patterns or exclusion lists.
 */
class PathPatternMatcher
{
    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    /**
     * @param string[] $patterns
     */
    public function matchesAny(string $subject, array $patterns): bool
    {
        foreach ($patterns as $pattern) {
            $result = @preg_match($pattern, $subject);
            if ($result === false) {
                $this->logger->warning("BotChallenge: invalid pattern '{$pattern}'");
                continue;
            }
            if ($result === 1) {
                return true;
            }
        }

        return false;
    }
}
