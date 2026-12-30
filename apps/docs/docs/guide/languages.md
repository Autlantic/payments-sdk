# Languages and SDKs

Autlantic Billing is **one hosted API** for **USDC or EURC on Base**. Official SDKs are thin clients around that API (Stripe-style). They are not separate billing backends. Package READMEs and API pages share the branding layout in [`sdks/README.STANDARD.md`](https://github.com/Autlantic/payments-sdk/blob/main/sdks/README.STANDARD.md).

## Matrix

| Surface | Status | Package / artifact | Secrets |
|---------|--------|--------------------|---------|
| **Hosted HTTP API** | Available | [OpenAPI](/api/openapi) · `https://billing.autlantic.com` | Server API key |
| **Node.js / TypeScript** | Available | [`@autlantic/payments-recurring`](https://www.npmjs.com/package/@autlantic/payments-recurring) **0.3.27** | Server only |
| **Python** | Available | [`autlantic-billing`](https://pypi.org/project/autlantic-billing/) **0.1.1** on PyPI (`get_account` in **0.1.2**) | Server only |
| **Go** | Available | [`github.com/Autlantic/payments-sdk/sdks/go`](https://github.com/Autlantic/payments-sdk/tree/main/sdks/go) tag `sdks/go/v0.1.1` (`GetAccount` in **v0.1.2**) | Server only |
| **PHP** | Available on Packagist | [`autlantic/billing`](https://packagist.org/packages/autlantic/billing) **0.1.3** | Server only |
| **Java** | Available on Maven Central | [`com.autlantic:billing`](https://central.sonatype.com/artifact/com.autlantic/billing) **0.1.2** (`getAccount` in **0.1.3**) | Server only |
| **.NET** | Available on NuGet | [`Autlantic.Billing`](https://www.nuget.org/packages/Autlantic.Billing) **0.1.1** (`GetAccount` in **0.1.2**) | Server only |
| **iOS (Swift)** | Available (SPM) | [`AutlanticCheckout`](https://github.com/Autlantic/payments-sdk/tree/main/sdks/ios) tag `sdks/ios/v0.1.1` | **None** |
| **Android (Kotlin)** | Available on Maven Central | [`com.autlantic:checkout`](https://central.sonatype.com/artifact/com.autlantic/checkout) **0.1.1** | **None** |
| **Flutter** | Available on pub.dev | [`autlantic_checkout`](https://pub.dev/packages/autlantic_checkout) **0.1.1** | **None** |
| **React Native** | Available on npm | [`@autlantic/checkout`](https://www.npmjs.com/package/@autlantic/checkout) **0.1.1** | **None** |
| **WooCommerce** | Available (**1.1.9**) | [WordPress.org](https://wordpress.org/plugins/autlantic-billing-for-woocommerce/) · [GitHub releases](https://github.com/Autlantic/woocommerce-autlantic/releases) | Server API key + webhook secret |
| **Magento 2** | Available on Packagist | [`autlantic/module-billing`](https://packagist.org/packages/autlantic/module-billing) **1.1.3** | Server API key + webhook secret |
| **Shopify** | Checkout blocked (external) on Payments Partner; custom wiring OK | [`shopify-autlantic`](https://github.com/Autlantic/shopify-autlantic) · [custom wiring](/guide/commerce#shopify) | Server API key + webhook secret (+ app credentials only for payments app) |

## Who installs what

```text
Merchant backend  →  Node / Python / Go / PHP / Java / .NET SDK  →  billing-api (/v1 + webhooks)
Merchant mobile   →  iOS / Android / Flutter / RN Checkout  →  opens hosted checkoutUrl
WooCommerce store →  Autlantic Billing plugin  →  PHP SDK → billing-api + webhooks
Magento store     →  Autlantic Billing module  →  PHP SDK → billing-api + webhooks
Shopify store     →  payments app (Partner) OR custom wiring (any server SDK + payment links + Admin API)
```

- **Server SDKs** create subscriptions, payments, and payment links; verify webhooks; unlock access.
- **Mobile SDKs** only present the hosted checkout URL and handle return deep links. They never accept `abk_*` keys or webhook secrets.
- **Commerce plugins** are full gateways / payment methods (not language SDKs). Shopify native checkout needs Payments Partner; custom wiring uses a server SDK. See [Commerce plugins](/guide/commerce).

## Docs by platform

| Platform | Guide |
|----------|--------|
| Node | [Node.js SDK](/api/nodejs) |
| Python | [Python SDK](/api/python) |
| Go | [Go SDK](/api/go) |
| PHP | [PHP SDK](/api/php) |
| Java | [Java SDK](/api/java) |
| .NET | [.NET SDK](/api/dotnet) |
| iOS | [iOS Checkout](/api/ios) · [Mobile apps](/guide/mobile) |
| Android | [Android Checkout](/api/android) · [Mobile apps](/guide/mobile) |
| Flutter | [Flutter Checkout](/api/flutter) · [Mobile apps](/guide/mobile) |
| React Native | [React Native Checkout](/api/react-native) · [Mobile apps](/guide/mobile) |
| WooCommerce / Magento / Shopify | [Commerce plugins](/guide/commerce) |
| Any language | [Hosted HTTP API](/api/http) · [OpenAPI](/api/openapi) |

## Related

- [Commerce plugins](/guide/commerce)
- [Mobile apps](/guide/mobile)
- [API versioning](/guide/api-versioning)
- [15-minute integration](/guide/integration)
- [Security](/guide/security)
