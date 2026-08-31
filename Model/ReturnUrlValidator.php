<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model;

/**
 * Restricts a post-challenge redirect target to an internal relative path,
 * so an attacker can't use return_url as an open redirect.
 */
class ReturnUrlValidator
{
    public function sanitize(string $url): string
    {
        if ($url === '' || str_starts_with($url, '//') || preg_match('#^[a-z][a-z0-9+.-]*://#i', $url) === 1) {
            return '/';
        }

        return '/' . ltrim($url, '/');
    }
}
