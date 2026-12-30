<p align="center">
  <img src="https://autlantic.com/brand/autlantic-icon-1024-master.png" alt="Autlantic" width="96" height="96" />
</p>

<h1 align="center">Autlantic Billing — SDKs</h1>

<p align="center">
  <strong>USDC or EURC payments on Base</strong><br />
  Official clients for the same hosted Billing API. Server SDKs hold secrets; mobile Checkout only presents hosted URLs.
</p>

<p align="center">
  <a href="https://docs.autlantic.com/guide/languages"><img src="https://img.shields.io/badge/docs-docs.autlantic.com-5672cd?style=flat-square" alt="Docs" /></a>
  <a href="https://github.com/Autlantic/payments-sdk/blob/main/LICENSE"><img src="https://img.shields.io/badge/license-MIT-blue?style=flat-square" alt="MIT License" /></a>
  <a href="https://autlantic.com"><img src="https://img.shields.io/badge/product-autlantic.com-111827?style=flat-square" alt="Autlantic" /></a>
</p>

---

Stripe-style clients for the **same** hosted Billing API (`https://billing.autlantic.com`). The Node reference implementation is [`@autlantic/payments-recurring`](../packages/payments-recurring) under `packages/`.

README layout for every package: **[README.STANDARD.md](./README.STANDARD.md)**.

## Matrix

| Surface | Status | Package / artifact | Secrets |
|---------|--------|--------------------|---------|
| **Hosted HTTP API** | Available | [OpenAPI](https://docs.autlantic.com/api/openapi) · `https://billing.autlantic.com` | Server API key |
| **Node.js / TypeScript** | Available | [`@autlantic/payments-recurring`](https://www.npmjs.com/package/@autlantic/payments-recurring) **0.3.27** | Server only |
| **Python** | Available | [`autlantic-billing`](./python) · [PyPI](https://pypi.org/project/autlantic-billing/) **0.1.1** (`get_account` in **0.1.2**) | Server only |
| **Go** | Available | [`sdks/go`](./go) tag `sdks/go/v0.1.1` (`GetAccount` in **v0.1.2**) | Server only |
| **PHP** | Available on Packagist | [`autlantic/billing`](./php) · [Packagist](https://packagist.org/packages/autlantic/billing) **0.1.3** · [billing-php](https://github.com/Autlantic/billing-php) | Server only |
| **Java** | Available on Maven Central | [`com.autlantic:billing`](https://central.sonatype.com/artifact/com.autlantic/billing) **0.1.2** (`getAccount` in **0.1.3**) | Server only |
| **.NET** | Available on NuGet | [`Autlantic.Billing`](https://www.nuget.org/packages/Autlantic.Billing) **0.1.1** (`GetAccount` in **0.1.2**) | Server only |
| **iOS (Swift)** | Available (SPM) | [`AutlanticCheckout`](./ios) tag `sdks/ios/v0.1.1` | **None** |
| **Android (Kotlin)** | Available on Maven Central | [`com.autlantic:checkout`](https://central.sonatype.com/artifact/com.autlantic/checkout) **0.1.1** | **None** |
| **Flutter** | Available on pub.dev | [`autlantic_checkout`](https://pub.dev/packages/autlantic_checkout) **0.1.1** | **None** |
| **React Native** | Available on npm | [`@autlantic/checkout`](https://www.npmjs.com/package/@autlantic/checkout) **0.1.1** | **None** |
| **WooCommerce** | Available (**1.1.9**) | [WordPress.org](https://wordpress.org/plugins/autlantic-billing-for-woocommerce/) · [woocommerce-autlantic](https://github.com/Autlantic/woocommerce-autlantic) | Server API key + webhook secret |
| **Magento 2** | Available on Packagist (**1.1.3**) | [`autlantic/module-billing`](https://packagist.org/packages/autlantic/module-billing) · [`integrations/magento`](../integrations/magento) | Server API key + webhook secret |
| **Shopify** | Checkout blocked (external); custom wiring OK | [`integrations/shopify`](../integrations/shopify) · [commerce docs](https://docs.autlantic.com/guide/commerce#shopify) | Server API key + webhook secret (+ app credentials for payments app) |

## Who installs what

```text
Merchant backend  →  Node / Python / Go / PHP / Java / .NET SDK  →  billing-api (/v1 + webhooks)
Merchant mobile   →  iOS / Android / Flutter / RN Checkout  →  opens hosted checkoutUrl
WooCommerce store →  Autlantic Billing plugin  →  PHP SDK → billing-api + webhooks
Magento store     →  Autlantic Billing module  →  PHP SDK → billing-api + webhooks
Shopify store     →  payments app (Partner) OR custom wiring (server SDK + payment links)
```

- **Server SDKs** create subscriptions, payments, and payment links; verify webhooks; unlock access.
- **Mobile SDKs** only present the hosted checkout URL and handle return deep links. They never accept `abk_*` keys or webhook secrets.
- **Commerce plugins** are full gateways / payment methods (not language SDKs). They use the server SDKs and merchant portal credentials.

## Rules

1. Server SDKs call `/v1/*` only. Send `Autlantic-Version`, `Idempotency-Key` on POSTs, and a clear `User-Agent`.
2. Mobile SDKs only present hosted `checkoutUrl` / payment-link `url` and handle return deep links.
3. Do not port in-process `AutlanticBilling.sandbox()` / `billing-engine` into these languages. Test mode uses `abk_test_*` against the hosted API.
4. Hand-write webhook verification to match `packages/payments-recurring/src/webhook.ts`.
5. Publish packages before Autlantic platform (or any merchant) depends on them.

## Docs

| | |
|--|--|
| [Languages](https://docs.autlantic.com/guide/languages) | Matrix & who installs what |
| [Mobile apps](https://docs.autlantic.com/guide/mobile) | Checkout presenters |
| [API versioning](https://docs.autlantic.com/guide/api-versioning) | `Autlantic-Version` |
| [Publishing](./PUBLISHING.md) | Maintainer release steps |

## License

MIT · Operated by **Autlantic Limited** (UK company no. 17422039).

Part of [Autlantic Payments SDK](https://github.com/Autlantic/payments-sdk).
