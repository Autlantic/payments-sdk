<?php

declare(strict_types=1);

namespace Autlantic\Billing\Tests;

use Autlantic\Billing\AutlanticBillingException;
use Autlantic\Billing\Settlement;
use PHPUnit\Framework\TestCase;

final class SettlementTest extends TestCase
{
    public function testUsdAndUsdcMapToUsdc(): void
    {
        self::assertTrue(Settlement::isSupportedStoreCurrency('usd'));
        self::assertSame('USDC', Settlement::settlementTokenForStoreCurrency('USD'));
        self::assertSame('USDC', Settlement::settlementTokenForStoreCurrency(' usdc '));
    }

    public function testEurAndEurcMapToEurc(): void
    {
        self::assertTrue(Settlement::isSupportedStoreCurrency('EUR'));
        self::assertSame('EURC', Settlement::settlementTokenForStoreCurrency('eur'));
        self::assertSame('EURC', Settlement::settlementTokenForStoreCurrency('EURC'));
        self::assertSame('EUR', Settlement::displayCurrencyForSettlementToken('EURC'));
    }

    public function testUnsupportedCurrencyIsRejected(): void
    {
        self::assertFalse(Settlement::isSupportedStoreCurrency('GBP'));
        $this->expectException(AutlanticBillingException::class);
        Settlement::settlementTokenForStoreCurrency('GBP');
    }

    public function testWebhookTokenMatchAllowsOmittedAndRejectsMismatch(): void
    {
        self::assertTrue(Settlement::webhookTokenMatches(null, 'EURC'));
        self::assertTrue(Settlement::webhookTokenMatches('', 'USDC'));
        self::assertTrue(Settlement::webhookTokenMatches('eurc', 'EURC'));
        self::assertFalse(Settlement::webhookTokenMatches('USDC', 'EURC'));
    }
}
