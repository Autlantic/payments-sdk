<p align="center">
  <img src="https://autlantic.com/brand/autlantic-icon-1024-master.png" alt="Autlantic" width="96" height="96" />
</p>

<h1 align="center">Autlantic Billing for Magento 2</h1>

<p align="center">
  <strong>USDC or EURC payments on Base</strong><br />
  Official Magento payment method: single-use payment links, hosted checkout, signed webhooks, and invoice refunds.
</p>

<p align="center">
  <a href="https://docs.autlantic.com/guide/commerce"><img src="https://img.shields.io/badge/docs-docs.autlantic.com-5672cd?style=flat-square" alt="Docs" /></a>
  <a href="https://github.com/Autlantic/magento-autlantic"><img src="https://img.shields.io/badge/mirror-magento--autlantic-111827?style=flat-square" alt="Mirror" /></a>
  <a href="https://github.com/Autlantic/payments-sdk/blob/main/LICENSE"><img src="https://img.shields.io/badge/license-MIT-blue?style=flat-square" alt="MIT License" /></a>
  <a href="https://autlantic.com"><img src="https://img.shields.io/badge/product-autlantic.com-111827?style=flat-square" alt="Autlantic" /></a>
</p>

---

Part of [Autlantic Payments SDK](https://github.com/Autlantic/payments-sdk). Composer package `autlantic/module-billing` **1.1.3** · Magento module `Autlantic_Magento`. Uses [`autlantic/billing`](../../sdks/php).

USD/USDC settle USDC. EUR/EURC settle EURC. Funds settle to your merchant payout wallet. Autlantic does not custody checkout funds.

## Why this module

Same hosted Billing API as WooCommerce and the PHP SDK. Create a payment link, redirect the buyer to hosted checkout, verify `x-autlantic-signature`, invoice the Magento order. Secrets stay in Magento admin (encrypted), scoped per website.

## Install

**Production (Packagist)**

```bash
# Magento root (resolves autlantic/billing from Packagist automatically)
composer require autlantic/module-billing:^1.1
bin/magento module:enable Autlantic_Magento
bin/magento setup:upgrade
bin/magento cache:flush
```

Package: [`autlantic/module-billing`](https://packagist.org/packages/autlantic/module-billing) (published **1.1.2**; this tree is **1.1.3**) · depends on [`autlantic/billing`](https://packagist.org/packages/autlantic/billing) **^0.1.3**.

**Fallback (VCS mirror)** if Packagist is unavailable:

```bash
composer config repositories.autlantic-magento vcs https://github.com/Autlantic/magento-autlantic.git
composer require autlantic/module-billing:^1.1
```

**Monorepo / development**

```bash
composer config repositories.autlantic-php path /path/to/payments-sdk/sdks/php
composer config repositories.autlantic-magento path /path/to/payments-sdk/integrations/magento
composer require autlantic/module-billing:@dev
bin/magento module:enable Autlantic_Magento
bin/magento setup:upgrade
bin/magento cache:flush
```

Requires Magento Open Source / Adobe Commerce **2.4.6+**, PHP **8.1+** (`ext-curl`, `ext-json`, `ext-hash`). Store currency **USD**, **USDC**, **EUR**, or **EURC**.

## Quick start

1. Stores → Configuration → Sales → Payment Methods → **Autlantic Billing**
2. Enable; paste API key (`abk_test_…` / `abk_live_…`) and webhook signing secret
3. Use **Test connection**, then register the shown webhook URL in the Autlantic portal
4. Place a test order with Autlantic → pay on hosted checkout → order invoices on `payment.paid`

## What it does

| Feature | Behavior |
|---------|----------|
| One-time checkout | `POST /v1/payment-links` (`maxUses: 1`), redirect via `autlantic/payment/redirect` |
| Webhooks | `POST /autlantic/webhook` with HMAC verify across website secrets |
| Refunds | Credit memo → `refundPayment` (one-time) or `refundInvoice` when an invoice id is on the order; `payment.refunded` / `invoice.refunded` webhooks |
| Admin tools | Test readiness, last checkout error, recent webhook activity, order Autlantic panel |
| Subscriptions | Not included in this module |

## Webhooks

Verify `x-autlantic-signature` with the portal endpoint secret that matches the API key mode (Test or Live). Multi-website installs try each configured website secret. Bare HMAC without a timestamp is rejected. Event ids are idempotent. Reject activity is deduped briefly.

Handled events: `payment.paid`, `payment.refunded`, `invoice.paid`, `invoice.payment_failed`, `invoice.refunded`.

## Documentation

| | |
|--|--|
| [Commerce plugins](https://docs.autlantic.com/guide/commerce) | Woo / Magento / Shopify |
| [Languages](https://docs.autlantic.com/guide/languages) | All SDK surfaces |
| [Webhooks](https://docs.autlantic.com/guide/webhooks) | Signature & events |
| [PHP SDK](https://docs.autlantic.com/api/php) | `autlantic/billing` |
| [Terms](https://autlantic.com/terms) · [Privacy](https://autlantic.com/privacy) · [Security](https://autlantic.com/security) | Legal |

## Develop

```bash
php integrations/magento/bin/unit.php
php integrations/magento/bin/smoke.php
# Runtime E2E against a Mage-OS / Magento 2.4.6+ install (requires billing env):
# MAGE_ROOT=/path/to/mageos php integrations/magento/bin/e2e-mageos.php
```

On tag `integrations/magento/v*`, [`.github/workflows/sync-magento-mirror.yml`](../../.github/workflows/sync-magento-mirror.yml) syncs [magento-autlantic](https://github.com/Autlantic/magento-autlantic).

## Changelog

### 1.1.3
- EUR and EURC store currency settle EURC. Payment links send `settlementToken`.
- Hold the order when `payment.paid` or `invoice.paid` settlementToken does not match.
- Require PHP SDK **0.1.3** (`Settlement` helpers).

### 1.1.2
- Require `autlantic/billing` **^0.1.1** (Packagist `refundPayment`)
- Mage-OS E2E proves sandbox pay → Magento refund → Billing `refunded` + `payment.refunded`

### 1.1.1
- One-time `refundPayment` + `payment.refunded` credit memos (Woo D1 parity)
- Checkout readiness (key + webhook secret + payout path), last checkout error panel
- Hide method at checkout until webhook secret is saved
- Payment-link reuse/disable; amount + store/increment/link match on `payment.paid`
- Reject-log dedupe for failed webhook signatures; bare HMAC already rejected by PHP SDK

### 1.1.0
- Fix checkout success redirect race (`redirectAfterPlaceOrder: false`)
- Website-scoped webhook signature verification
- Indexed Autlantic id → order lookup
- Admin test connection, webhook activity, order panel
- Invoice refunds + `invoice.refunded` / `invoice.payment_failed`

### 1.0.0
- Initial one-time checkout + signed webhooks

## License

MIT · Operated by **Autlantic Limited** (UK company no. 17422039).

Part of [Autlantic Payments SDK](https://github.com/Autlantic/payments-sdk).
