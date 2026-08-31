<?php

declare(strict_types=1);

namespace Metsoft\BotChallenge\Test\Unit\Model;

use Metsoft\BotChallenge\Api\Rule\RequestContextInterface;
use Metsoft\BotChallenge\Model\BotDetector;
use Metsoft\BotChallenge\Model\Config;
use Metsoft\BotChallenge\Model\Rule\Field\Country;
use Metsoft\BotChallenge\Model\Rule\Field\UserAgent;
use Metsoft\BotChallenge\Model\Rule\FieldPool;
use Metsoft\BotChallenge\Model\Rule\Operator\Equals;
use Metsoft\BotChallenge\Model\Rule\OperatorPool;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

class BotDetectorTest extends TestCase
{
    private FieldPool $fieldPool;

    private OperatorPool $operatorPool;

    protected function setUp(): void
    {
        $this->fieldPool = new FieldPool([
            'country' => new Country(),
            'user_agent' => new UserAgent(),
        ]);
        $this->operatorPool = new OperatorPool([
            'equals' => new Equals(),
        ]);
    }

    public function testReturnsNullWhenNoRulesConfigured(): void
    {
        $detector = $this->makeDetector([], 'any');
        $this->assertNull($detector->detect($this->context('RU', 'curl/8.0')));
    }

    public function testAnyModeFlagsOnFirstMatch(): void
    {
        $rules = [
            ['field' => 'country', 'operator' => 'equals', 'value' => 'RU'],
            ['field' => 'user_agent', 'operator' => 'equals', 'value' => 'never-matches'],
        ];
        $detector = $this->makeDetector($rules, 'any');

        $this->assertNotNull($detector->detect($this->context('RU', 'curl/8.0')));
        $this->assertNull($detector->detect($this->context('US', 'Mozilla/5.0')));
    }

    public function testAllModeRequiresEveryRuleToMatch(): void
    {
        $rules = [
            ['field' => 'country', 'operator' => 'equals', 'value' => 'RU'],
            ['field' => 'user_agent', 'operator' => 'equals', 'value' => 'curl/8.0'],
        ];
        $detector = $this->makeDetector($rules, 'all');

        $this->assertNotNull($detector->detect($this->context('RU', 'curl/8.0')));
        $this->assertNull($detector->detect($this->context('RU', 'Mozilla/5.0')));
    }

    public function testUnknownFieldOrOperatorIsSkippedNotFatal(): void
    {
        $rules = [
            ['field' => 'unknown_field', 'operator' => 'equals', 'value' => 'x'],
        ];
        $detector = $this->makeDetector($rules, 'any');

        $this->assertNull($detector->detect($this->context('RU', 'curl/8.0')));
    }

    private function makeDetector(array $rules, string $matchMode): BotDetector
    {
        $config = $this->createMock(Config::class);
        $config->method('getRules')->willReturn($rules);
        $config->method('getMatchMode')->willReturn($matchMode);

        return new BotDetector($config, $this->fieldPool, $this->operatorPool, $this->createMock(LoggerInterface::class));
    }

    private function context(string $country, string $userAgent): RequestContextInterface
    {
        $context = $this->createMock(RequestContextInterface::class);
        $context->method('getCountry')->willReturn($country);
        $context->method('getUserAgent')->willReturn($userAgent);

        return $context;
    }
}
