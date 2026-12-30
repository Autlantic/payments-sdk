<?php

declare(strict_types=1);

/**
 * Pure unit checks for Order_Match and webhook reject dedupe (no WordPress).
 * Usage: php bin/unit.php
 */

$root = dirname(__DIR__);
if (!defined('ABSPATH')) {
    define('ABSPATH', $root . '/');
}
if (!defined('HOUR_IN_SECONDS')) {
    define('HOUR_IN_SECONDS', 3600);
}
if (!function_exists('__')) {
    /**
     * @param string $text
     * @param string|null $domain
     */
    function __($text, $domain = null)
    {
        return $text;
    }
}
$autoload = $root . '/vendor/autoload.php';
if (!is_readable($autoload)) {
    fwrite(STDERR, "vendor autoload missing\n");
    exit(1);
}
require_once $autoload;
require_once $root . '/includes/Order_Match.php';
require_once $root . '/includes/Webhook_Controller.php';
require_once $root . '/includes/Subscriptions.php';
require_once $root . '/includes/Amount_Limit.php';
require_once $root . '/includes/Order_Meta.php';

use Autlantic\Billing\Settlement;
use Autlantic\WooCommerce\Amount_Limit;
use Autlantic\WooCommerce\Order_Match;
use Autlantic\WooCommerce\Order_Meta;
use Autlantic\WooCommerce\Subscriptions;
use Autlantic\WooCommerce\Webhook_Controller;

$failed = 0;

function expect(bool $cond, string $label) : void
{
    global $failed;
    if ($cond) {
        echo "ok  $label\n";
        return;
    }
    echo "FAIL $label\n";
    $failed++;
}

$meta = [
    'woo_site' => 'https://shop.example/',
    'woo_order_key' => 'wc_order_abc',
    'paymentLinkId' => 'plink_1',
];

expect(
    Order_Match::site_matches($meta, 'https://shop.example'),
    'site_matches ignores trailing slash',
);
expect(
    !Order_Match::site_matches($meta, 'https://other.example/'),
    'site_matches rejects other host',
);
expect(
    Order_Match::order_key_matches($meta, 'wc_order_abc'),
    'order_key_matches',
);
expect(
    !Order_Match::order_key_matches($meta, 'wc_order_other'),
    'order_key rejects mismatch',
);
expect(
    Order_Match::payment_link_matches('plink_1', 'plink_1'),
    'payment_link matches',
);
expect(
    !Order_Match::payment_link_matches('plink_1', 'plink_2'),
    'payment_link mismatch',
);
expect(
    !Order_Match::payment_link_matches('plink_1', ''),
    'payment_link requires both when one set',
);
expect(
    Order_Match::payment_link_matches('', ''),
    'payment_link both empty ok',
);
expect(
    Order_Match::amount_matches(10.0, 10.0),
    'amount exact',
);
expect(
    Order_Match::amount_matches(10.0000004, 10.0),
    'amount within tolerance',
);
expect(
    !Order_Match::amount_matches(9.5, 10.0),
    'amount mismatch',
);

$ok = Order_Match::identity_ok($meta, 'https://shop.example/', 'wc_order_abc', 'plink_1', 'plink_1');
expect(($ok['ok'] ?? false) === true, 'identity_ok pass');

$badSite = Order_Match::identity_ok($meta, 'https://evil.example/', 'wc_order_abc', 'plink_1', 'plink_1');
expect(($badSite['ok'] ?? true) === false && ($badSite['reason'] ?? '') === 'woo_site_mismatch', 'identity site fail');

$paid = Order_Match::payment_paid_ok(26.0, 26.0, 'plink_1', 'plink_1');
expect(($paid['ok'] ?? false) === true, 'payment_paid_ok');

$paidBad = Order_Match::payment_paid_ok(1.0, 26.0, 'plink_1', 'plink_1');
expect(($paidBad['reason'] ?? '') === 'amount_mismatch', 'payment_paid amount fail');

expect(Webhook_Controller::should_log_reject(null) === true, 'dedupe log first time');
expect(Webhook_Controller::should_log_reject(['ok' => false, 'logged' => true]) === false, 'dedupe skip second');
expect(Webhook_Controller::should_log_reject(['ok' => false]) === true, 'dedupe log when not marked');
expect(Webhook_Controller::should_log_reject(['ok' => true]) === false, 'dedupe no log on ok');

$every3Months = Subscriptions::map_billing_period('month', 3);
expect(
    ($every3Months['interval'] ?? '') === 'month' && ($every3Months['intervalCount'] ?? 0) === 3,
    'map every 3 months',
);
$every2Weeks = Subscriptions::map_billing_period('week', 2);
expect(
    ($every2Weeks['interval'] ?? '') === 'week' && ($every2Weeks['intervalCount'] ?? 0) === 2,
    'map every 2 weeks',
);
expect(Subscriptions::map_billing_period('year', 1)['interval'] === 'year', 'map every 1 year');
expect(Subscriptions::map_billing_period('year', 2) === null, 'reject every 2 years');
expect(Subscriptions::map_billing_period('month', 13) === null, 'reject month interval 13');
expect(Subscriptions::map_billing_period('day', 1) === null, 'reject day period');

// 1.1.7 source guards (no WordPress bootstrap)
$pluginPhp = file_get_contents($root . '/includes/Plugin.php');
expect(
    is_string($pluginPhp) && str_contains($pluginPhp, "did_action('woocommerce_blocks_loaded')"),
    'blocks register when woocommerce_blocks_loaded already fired',
);
$gatewayPhp = file_get_contents($root . '/includes/Gateway.php');
expect(
    is_string($gatewayPhp) && str_contains($gatewayPhp, 'Create the new link first'),
    'create payment link before disable previous',
);
expect(
    is_string($gatewayPhp) && str_contains($gatewayPhp, 'max_amount_usdc'),
    'gateway exposes max_amount_usdc ceiling',
);
expect(
    Amount_Limit::parse_max_amount_usdc(['maxAmountUsdc' => 500]) === 500.0,
    'parse account max 500',
);
expect(
    Amount_Limit::parse_max_amount_usdc(['maxAmountUsdc' => 50000]) === 50000.0,
    'parse account max 50000',
);
expect(
    Amount_Limit::parse_max_amount_usdc([]) === Amount_Limit::FALLBACK,
    'parse missing max falls back to 500',
);
expect(
    is_string($gatewayPhp) && str_contains($gatewayPhp, 'Amount_Limit::max_amount_usdc'),
    'gateway uses merchant account ceiling',
);
$blocksJs = file_get_contents($root . '/assets/js/blocks.js');
expect(
    is_string($blocksJs) && str_contains($blocksJs, 'maxAmountUsdc'),
    'blocks canMakePayment uses maxAmountUsdc',
);
$pluginPhp = file_get_contents($root . '/includes/Plugin.php');
expect(
    is_string($pluginPhp) && str_contains($pluginPhp, 'woocommerce_store_api_cart_errors'),
    'plugin surfaces amount ceiling on Blocks cart errors',
);
$amountPhp = file_get_contents($root . '/includes/Amount_Limit.php');
expect(
    is_string($amountPhp) && str_contains($amountPhp, 'store_api_cart_errors'),
    'amount limit handles Store API cart errors',
);
$mainPhp = file_get_contents($root . '/autlantic-billing.php');
expect(
    is_string($mainPhp) && str_contains($mainPhp, "Version:           1.1.9"),
    'plugin version 1.1.9',
);
expect(Settlement::settlementTokenForStoreCurrency('USD') === 'USDC', 'USD maps to USDC');
expect(Settlement::settlementTokenForStoreCurrency('EUR') === 'EURC', 'EUR maps to EURC');
expect(!Settlement::isSupportedStoreCurrency('GBP'), 'GBP is unsupported');
expect(
    Settlement::webhookTokenMatches('', 'EURC') && !Settlement::webhookTokenMatches('USDC', 'EURC'),
    'webhook token match allows omitted and rejects mismatch',
);
expect(
    is_string($gatewayPhp) && str_contains($gatewayPhp, "'settlementToken' => \$token"),
    'gateway sends settlementToken on checkout',
);
$blocksPhp = file_get_contents($root . '/includes/Blocks_Payment_Method.php');
expect(
    is_string($blocksPhp) && str_contains($blocksPhp, 'Subscriptions::gateway_supports()'),
    'blocks advertise subscription supports when Woo Subscriptions is active',
);
$amountPhpNotice = file_get_contents($root . '/includes/Amount_Limit.php');
expect(
    is_string($amountPhpNotice) && str_contains($amountPhpNotice, '%1$s payments are available up to'),
    'ceiling notice names the store token',
);
expect(
    Order_Meta::resolved_checkout_title('USDC (Autlantic)') === Order_Meta::default_checkout_title(),
    'default USDC title follows store token',
);
expect(
    Order_Meta::resolved_checkout_description('Pay with USDC on Base via Autlantic.') === Order_Meta::default_checkout_description(),
    'legacy USDC checkout description follows store token',
);

if ($failed > 0) {
    fwrite(STDERR, "$failed assertion(s) failed\n");
    exit(1);
}

echo "unit ok\n";
