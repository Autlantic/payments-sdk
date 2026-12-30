<?php

declare(strict_types=1);

namespace Autlantic\Billing;

/**
 * Store-currency to settlement-token mapping for Autlantic Billing on Base.
 * USD/USDC settle USDC. EUR/EURC settle EURC. No FX.
 */
final class Settlement
{
    public const TOKEN_USDC = 'USDC';
    public const TOKEN_EURC = 'EURC';

    /** @var list<string> */
    public const STORE_CURRENCIES = ['USD', 'USDC', 'EUR', 'EURC'];

    public static function normalizeCurrency(mixed $currency): string
    {
        return strtoupper(trim((string) $currency));
    }

    public static function isSupportedStoreCurrency(mixed $currency): bool
    {
        return in_array(self::normalizeCurrency($currency), self::STORE_CURRENCIES, true);
    }

    /**
     * Map a supported store currency to the hosted settlement token.
     *
     * @throws AutlanticBillingException when the currency is not USD, USDC, EUR, or EURC
     */
    public static function settlementTokenForStoreCurrency(mixed $currency): string
    {
        $code = self::normalizeCurrency($currency);
        if ($code === 'EUR' || $code === 'EURC') {
            return self::TOKEN_EURC;
        }
        if ($code === 'USD' || $code === 'USDC') {
            return self::TOKEN_USDC;
        }

        throw new AutlanticBillingException(
            'Autlantic Billing supports USD, USDC, EUR, or EURC store currency.',
            'validation',
        );
    }

    public static function displayCurrencyForSettlementToken(string $token): string
    {
        return strtoupper(trim($token)) === self::TOKEN_EURC ? 'EUR' : 'USD';
    }

    /**
     * Older webhooks may omit settlementToken. A present token must match the order token.
     */
    public static function webhookTokenMatches(mixed $payloadToken, string $expectedToken): bool
    {
        $payload = self::normalizeCurrency($payloadToken);
        if ($payload === '') {
            return true;
        }

        return $payload === self::normalizeCurrency($expectedToken);
    }
}
