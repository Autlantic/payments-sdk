# PHP SDK

Official Autlantic Billing **server client** for PHP.
Part of the [Autlantic Payments SDK](https://github.com/Autlantic/payments-sdk) · [Languages](/guide/languages).

**USDC or EURC on Base** · secrets server-only.

```bash
composer require autlantic/billing
```

Packagist: [`autlantic/billing`](https://packagist.org/packages/autlantic/billing) **0.1.3** (`Settlement`, `getAccount()`, refundPayment, Connect client methods). Mirror: [`Autlantic/billing-php`](https://github.com/Autlantic/billing-php). Source of truth remains `sdks/php` in payments-sdk.

VCS fallback (if you cannot use Packagist):

```bash
composer config repositories.autlantic vcs https://github.com/Autlantic/billing-php.git
composer require autlantic/billing:^0.1
```

Or a path repo to `payments-sdk/sdks/php`.

## Quick start

```php
use Autlantic\Billing\AutlanticBilling;
use Autlantic\Billing\Webhook;

$billing = AutlanticBilling::fromEnv(); // AUTLANTIC_BILLING_API_KEY

$link = $billing->createPaymentLink([
  'amountUsdc' => 42,
  'merchantRefPrefix' => 'invoice',
  'successUrl' => 'myapp://billing/success',
  'cancelUrl' => 'myapp://billing/cancel',
]);
// Share $link['url'] or open it with the mobile Checkout SDK
```

## Environment

| Env var | Purpose |
|---------|---------|
| `AUTLANTIC_BILLING_API_KEY` | `abk_test_…` or `abk_live_…` (required) |
| `AUTLANTIC_BILLING_API_URL` | Default `https://billing.autlantic.com` |
| `AUTLANTIC_BILLING_MERCHANT_ID` | Optional merchant id |

Hosted mode only. Pins `Autlantic-Version: 2026-01-01`. Idempotent POSTs and retries on 429/5xx.

## Client methods

| Method | Description |
|--------|-------------|
| `getAccount()` | Merchant KYC status and `maxAmountUsdc` (**0.1.2+**) |
| `Settlement` | Store-currency mapping: USD/USDC → USDC, EUR/EURC → EURC (**0.1.3**, unreleased on Packagist) |
| `listProducts()` | Catalog |
| `createSubscription($body)` | Incomplete subscription + checkout URL (optional `intervalCount`) |
| `getSubscription($id)` | Fetch |
| `activateSubscription($id)` | Activate |
| `cancelSubscription($id, $body)` | Cancel |
| `createPayment($body)` | One-time payment |
| `getPayment($id)` | Fetch |
| `refundPayment($id, $body)` | One-time refund (`payment.refunded`) |
| `refundInvoice($id, $body)` | Invoice refund |
| `createPaymentLink($body)` | Shareable link |
| `listPaymentLinks()` | List |
| `getPaymentLink($id)` | Fetch |
| `disablePaymentLink($id)` | Disable |
| `listInvoices($subscriptionId)` | List invoices |
| `getInvoice($id)` / `voidInvoice($id)` | Invoice fetch / void |
| `provisionConnectedMerchant` / `listConnectedMerchants` / `getConnectedMerchant` / `updateConnectedMerchant` / `disableConnectedMerchant` | Platform Connect (**0.1.1+**) |
| `createConnectedApiKey` / `createConnectedWebhookEndpoint` / `listConnectedWebhookEndpoints` | Connected store keys / webhooks (**0.1.1+**) |

## Webhooks

```php
$ok = Webhook::verify($secret, $rawBody, $signatureHeader);
$event = Webhook::parseEvent($rawBody);
```

Also: `Webhook::verifyDetailed`, `Webhook::signBody` (tests). Header: `x-autlantic-signature`. See [Webhooks](/guide/webhooks).

## Errors

`AutlanticBillingException` exposes `codeName`, `statusCode`, `requestId`, and `body`.

Sample merchant backend: [`examples/mobile-checkout/php`](https://github.com/Autlantic/payments-sdk/tree/main/examples/mobile-checkout/php) (port 3058).

## Related

- [Languages and SDKs](/guide/languages)
- [Mobile apps](/guide/mobile)
- [Security](/guide/security)
- [Python SDK](/api/python)
- [Go SDK](/api/go)
- [Node.js SDK](/api/nodejs)
- [API versioning](/guide/api-versioning)
