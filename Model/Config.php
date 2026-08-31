<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    private const XML_PATH_ENABLED = 'botchallenge/general/enabled';
    private const XML_PATH_COOKIE_TTL = 'botchallenge/general/cookie_ttl';
    private const XML_PATH_MAXMIND_ACCOUNT_ID = 'botchallenge/general/maxmind_account_id';
    private const XML_PATH_MAXMIND_LICENSE_KEY = 'botchallenge/general/maxmind_license_key';

    private const XML_PATH_ACTIVE_PROVIDER = 'botchallenge/providers/active_provider';
    private const XML_PATH_RECAPTCHA_V3_THRESHOLD = 'botchallenge/providers/recaptcha_v3_threshold';

    private const XML_PATH_PROTECTED_PATHS = 'botchallenge/advanced/protected_paths';
    private const XML_PATH_EXCLUDED_PATHS = 'botchallenge/advanced/excluded_paths';
    private const XML_PATH_EXCLUDED_IPS = 'botchallenge/advanced/excluded_ips';
    private const XML_PATH_EXCLUDED_USER_AGENTS = 'botchallenge/advanced/excluded_user_agents';
    private const XML_PATH_RULES = 'botchallenge/advanced/rules';
    private const XML_PATH_MATCH_MODE = 'botchallenge/advanced/match_mode';

    public function __construct(private readonly ScopeConfigInterface $scopeConfig)
    {
    }

    public function isEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_ENABLED, ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function getCookieTtl(?int $storeId = null): int
    {
        return (int)$this->scopeConfig->getValue(self::XML_PATH_COOKIE_TTL, ScopeInterface::SCOPE_STORE, $storeId) ?: 1440;
    }

    public function getMaxMindAccountId(): string
    {
        return (string)$this->scopeConfig->getValue(self::XML_PATH_MAXMIND_ACCOUNT_ID);
    }

    public function getMaxMindLicenseKey(): string
    {
        return (string)$this->scopeConfig->getValue(self::XML_PATH_MAXMIND_LICENSE_KEY);
    }

    public function getActiveProviderCode(?int $storeId = null): string
    {
        return (string)$this->scopeConfig->getValue(self::XML_PATH_ACTIVE_PROVIDER, ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function getRecaptchaV3Threshold(?int $storeId = null): float
    {
        $value = $this->scopeConfig->getValue(self::XML_PATH_RECAPTCHA_V3_THRESHOLD, ScopeInterface::SCOPE_STORE, $storeId);
        return $value !== null ? (float)$value : 0.5;
    }

    public function getProviderSiteKey(string $providerCode, ?int $storeId = null): string
    {
        return (string)$this->scopeConfig->getValue(
            "botchallenge/providers/{$providerCode}_site_key",
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    public function getProviderSecretKey(string $providerCode, ?int $storeId = null): string
    {
        return (string)$this->scopeConfig->getValue(
            "botchallenge/providers/{$providerCode}_secret_key",
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * @return string[]
     */
    public function getProtectedPaths(?int $storeId = null): array
    {
        return $this->getLines(self::XML_PATH_PROTECTED_PATHS, $storeId);
    }

    /**
     * @return string[]
     */
    public function getExcludedPaths(?int $storeId = null): array
    {
        return $this->getLines(self::XML_PATH_EXCLUDED_PATHS, $storeId);
    }

    /**
     * @return string[]
     */
    public function getExcludedIps(?int $storeId = null): array
    {
        return $this->getLines(self::XML_PATH_EXCLUDED_IPS, $storeId);
    }

    /**
     * @return string[]
     */
    public function getExcludedUserAgents(?int $storeId = null): array
    {
        return $this->getLines(self::XML_PATH_EXCLUDED_USER_AGENTS, $storeId);
    }

    /**
     * @return array<int, array{field: string, operator: string, value: string}>
     */
    public function getRules(?int $storeId = null): array
    {
        $raw = $this->scopeConfig->getValue(self::XML_PATH_RULES, ScopeInterface::SCOPE_STORE, $storeId);
        if (!$raw) {
            return [];
        }

        $decoded = json_decode((string)$raw, true);
        if (!is_array($decoded)) {
            return [];
        }

        $rules = [];
        foreach ($decoded as $row) {
            if (!empty($row['field']) && !empty($row['operator']) && isset($row['value'])) {
                $rules[] = [
                    'field' => (string)$row['field'],
                    'operator' => (string)$row['operator'],
                    'value' => (string)$row['value'],
                ];
            }
        }

        return $rules;
    }

    public function getMatchMode(?int $storeId = null): string
    {
        return (string)$this->scopeConfig->getValue(self::XML_PATH_MATCH_MODE, ScopeInterface::SCOPE_STORE, $storeId) ?: 'any';
    }

    /**
     * @return string[]
     */
    private function getLines(string $path, ?int $storeId): array
    {
        $raw = (string)$this->scopeConfig->getValue($path, ScopeInterface::SCOPE_STORE, $storeId);
        if ($raw === '') {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        return array_values(array_filter(array_map('trim', $lines), static fn ($line) => $line !== ''));
    }
}
