# Changelog

## Language SDKs - hosted getAccount

- Go `sdks/go` **v0.1.2** is tagged and includes `GetAccount()` for `GET /v1/account` (`kycStatus`, `maxAmountUsdc`).
- Source for Python `autlantic-billing` **0.1.2**, Java `com.autlantic:billing` **0.1.3**, and .NET `Autlantic.Billing` **0.1.2** adds the same `getAccount` / `GetAccount` helper. Publish those versions before merchants install them.
- The same numeric ceiling applies to USDC or EURC amounts

## Node SDK 0.3.27 - hosted getAccount

- `@autlantic/payments-recurring` **0.3.27** on npm adds `getAccount()` for `GET /v1/account` (`kycStatus`, `maxAmountUsdc`)
- SDK version header matches the package version

## Commerce EURC: Woo 1.1.9, Magento 1.1.3, Shopify 1.1.3, PHP 0.1.3

Commerce plugins map store currency to the hosted settlement token. USD and USDC settle USDC. EUR and EURC settle EURC. No FX. Unsupported currencies such as GBP stay hidden. Payment links and Woo subscriptions send `settlementToken`. A present webhook token that does not match the order or session is held or rejected. Omitted webhook tokens remain allowed for older events. The same numeric KYC ceiling applies to EURC amounts.

- PHP [`autlantic/billing`](https://packagist.org/packages/autlantic/billing) **0.1.3** on Packagist (`Settlement`, `getAccount()`)
- WooCommerce **1.1.9** on [WordPress.org](https://wordpress.org/plugins/autlantic-billing-for-woocommerce/) and [GitHub releases](https://github.com/Autlantic/woocommerce-autlantic/releases)
- Magento [`autlantic/module-billing`](https://packagist.org/packages/autlantic/module-billing) **1.1.3** on Packagist
- Shopify app **1.1.3**. Checkout listing remains **blocked (external)** on Shopify Payments Partner.
- Hosted create routes reject unknown `settlementToken` values such as `GBP` with 400. Omitted tokens still default to USDC.

## Woo 1.1.8 + PHP 0.1.2 - merchant KYC USDC ceiling

- Hosted `GET /v1/account` returns `kycStatus` and `maxAmountUsdc` (500 until KYC approved, then 50000 unless overridden)
- PHP `getAccount()` (**0.1.2+**)
- WooCommerce **1.1.8**: hide Autlantic above this merchant's ceiling, show the limit on cart and checkout, fail closed to 500 if the account route is unavailable

## Node SDK - EURC settlement token (Base)

Per-plan USDC **or** EURC settlement on Base. Checkout follows the plan/price token (no FX, no “pay with either”).

| Package | Version |
|---------|---------|
| `@autlantic/payments-recurring-core` | **0.2.15** |
| `@autlantic/chain-evm` | **0.2.21** |
| `@autlantic/billing-engine` | **0.3.30** |
| `@autlantic/payments-recurring` | **0.3.26** |

- `settlementToken: "USDC" \| "EURC"` on catalog prices, subscriptions, invoices, payments, payment links (default USDC)
- Circle EURC addresses on Base + Base Sepolia via `tokenAddressFor`
- Checkout session view adds `settlementToken` + `tokenAddress` (`usdcAddress` remains the ERC-20 to approve/transfer for back-compat)
- Hosted API + vault routing land in billing-hosting after these pins
- **0.2.21 / 0.3.30 / 0.3.26:** republish past stuck npm-staged `chain-evm@0.2.20` (E409). Prefer these over 0.2.20 / 0.3.29 / 0.3.25.

## Docs - Woo 1.1.7 on WordPress.org + GitHub

- WooCommerce **1.1.7**: Blocks registration race, create-before-disable payment links, absolute USDC ceiling UX (hosted API raises ceiling after KYC approval)

## Mobile Checkout 0.1.1 - URL validation

- iOS SPM tag `sdks/ios/v0.1.1`: reject empty return schemes and non-http(s)/sandbox checkout URLs
- Android `com.autlantic:checkout` **0.1.1**: `requireValidCheckoutUrl` + unit tests; Maven Central via `sdks/android/v0.1.1`
- Flutter `autlantic_checkout` **0.1.1** (pub.dev): same URL scheme guards
- React Native `@autlantic/checkout` **0.1.1** (npm): same URL scheme guards

```bash
git tag -a sdks/ios/v0.1.1 -m "AutlanticCheckout 0.1.1"
git push origin sdks/ios/v0.1.1
git tag -a sdks/android/v0.1.1 -m "com.autlantic:checkout 0.1.1"
git push origin sdks/android/v0.1.1
git tag -a sdks/flutter/v0.1.1 -m "autlantic_checkout 0.1.1"
git push origin sdks/flutter/v0.1.1
git tag -a sdks/react-native/v0.1.1 -m "@autlantic/checkout 0.1.1"
git push origin sdks/react-native/v0.1.1
```

## Server SDKs - Refund + Connect parity (Python / Go / Java / .NET)

Align non-Node server clients to the PHP **0.1.1** surface: `getInvoice` / `refundInvoice` / `refundPayment` / `voidInvoice`, plus platform Connect methods.

| Package | Version |
|---------|---------|
| Python `autlantic-billing` | **0.1.1** (PyPI) |
| Go `sdks/go` | **v0.1.1** (`go get …@v0.1.1`) |
| Java `com.autlantic:billing` | **0.1.2** (Maven Central) |
| .NET `Autlantic.Billing` | **0.1.1** (NuGet; Trusted Publishing via `publish-dotnet.yml`) |
| PHP `autlantic/billing` | **0.1.1** (already) |
| Node `@autlantic/payments-recurring` | **0.3.24** (already) |

Languages matrix + API pages updated. See [Languages](/guide/languages) and [Platform connected merchants](/guide/platform-connected-merchants).

## Magento module-billing 1.1.2 - Require billing PHP 0.1.1

- Composer require `autlantic/billing` **^0.1.1** so Packagist installs include `refundPayment`
- Mage-OS E2E strengthened for sandbox pay → Magento refund → Billing `refunded` + `payment.refunded`

```bash
git tag -a integrations/magento/v1.1.2 -m "autlantic/module-billing 1.1.2"
git push origin integrations/magento/v1.1.2
```

## Magento module-billing 1.1.1 - Woo parity (refunds + readiness)

- One-time `refundPayment` + `payment.refunded` credit memos
- Test readiness (key / webhook secret / payout path), last checkout error, hide checkout until webhook secret saved
- Payment-link reuse/disable; amount + store/increment/link match; reject-log dedupe

```bash
git tag -a integrations/magento/v1.1.1 -m "autlantic/module-billing 1.1.1"
git push origin integrations/magento/v1.1.1
```

## Docs - Woo 1.1.6 on WordPress.org + SDK matrix refresh

- WooCommerce **1.1.6** live on [WordPress.org](https://wordpress.org/plugins/autlantic-billing-for-woocommerce/) and GitHub releases; commerce / languages / integrations READMEs updated
- Languages matrix: Node `@autlantic/payments-recurring` **0.3.24**; PHP Packagist **0.1.1** (refunds + Connect)
- Node API page: `refundPayment`, `intervalCount`, platform Connect methods; packages + trials engine pin **0.3.28**

## payments-recurring 0.3.24 - Fix published dependency pins

Republish of the platform connected-merchant client with `workspace:*` rewritten to numeric pins (`pnpm publish`). Do not use **0.3.23** (broken workspace deps).

```bash
pnpm --filter @autlantic/payments-recurring publish --access public --no-git-checks
```

## payments-recurring 0.3.23 / PHP 0.1.1 - Platform connected-merchant client

Node `@autlantic/payments-recurring` and PHP `autlantic/billing` wrap `/v1/platform/connected-merchants` (provision, list, get, update, disable, api-keys, webhook-endpoints). Hosted only; sandbox throws `configuration_error`. OpenAPI + [Platform connected merchants](/guide/platform-connected-merchants) guide.

```bash
pnpm --filter @autlantic/payments-recurring publish --access public --no-git-checks
```

## payments-recurring 0.3.22 / billing-engine 0.3.28 / core 0.2.14 - Subscription intervalCount

`intervalCount` on create/subscription (week/month **1–12**; year and `five_minute` **1** only). Period math and vault `periodDurationSeconds` scale by count. WooCommerce plugin **1.1.6** maps WCS billing interval into `interval` + `intervalCount`.

```bash
pnpm --filter @autlantic/payments-recurring-core publish --access public --no-git-checks
pnpm --filter @autlantic/billing-engine publish --access public --no-git-checks
pnpm --filter @autlantic/payments-recurring publish --access public --no-git-checks
```

## payments-recurring 0.3.21 / billing-engine 0.3.27 / core 0.2.13 - One-time payment refunds

`refundOneTimePayment` / `refundPayment` / `POST /v1/payments/:id/refund`. Paid one-time (and payment-link) payments can be marked refunded with optional partial `amountUsdc` and `payment.refunded` webhook. Ledger only for non-custodial settlement (optional `refundTxHash` when the merchant already sent USDC back).

```bash
pnpm --filter @autlantic/payments-recurring-core publish --access public --no-git-checks
pnpm --filter @autlantic/billing-engine publish --access public --no-git-checks
pnpm --filter @autlantic/payments-recurring publish --access public --no-git-checks
```

## billing-engine 0.3.26 - Pin payments-recurring-core 0.2.12

Republish so npm `dependencies` resolve `@autlantic/payments-recurring-core` to **0.2.12** (was still **0.2.10** on 0.3.25). No API changes. Use `pnpm publish` so `workspace:*` rewrites to numeric versions.

```bash
pnpm --filter @autlantic/billing-engine publish --access public --no-git-checks
```


## Docs - Autlantic PAY / SUBSCRIBE button (merchant drop-in)

Guide for the ready-to-use React start CTA from `@autlantic/billing-checkout-ui`: install, copy-paste SUBSCRIBE / PAY, link to `checkoutUrl`. Chip stays Autlantic indigo; use only on product start (not inside hosted checkout). See [Autlantic PAY button](/guide/autlantic-pay-button).

## payments-recurring-core 0.2.11 - Derive access expired for ended trials

`isSubscriptionAccessExpired(sub, now)` — shared rule for hosted portal / member UIs. Engine has no discrete `expired` status; a `trialing` row past `currentPeriodEnd` (no conversion charge yet) is treated as access expired, same as canceled / cancel-at-period-end past period end. `active` / `past_due` past period end stay not-expired (renewal or fix-payment may still run).

```bash
pnpm --filter @autlantic/payments-recurring-core publish --access public --no-git-checks
```

## billing-engine 0.3.25 - Trial cancel at period end

Period-end cancel during `trialing` no longer force-cancels immediately. It sets `cancelAtPeriodEnd`, voids the conversion invoice (no first charge), and stays resumable until trial end. `finalizeCancelAtPeriodEnd(store, now)` flips those rows to `canceled` after `currentPeriodEnd` (worker must call it each cycle). Immediate cancel (`immediate: true`) still ends the trial now.

```bash
pnpm --filter @autlantic/billing-engine publish --access public --no-git-checks
```

## billing-engine 0.3.24 - Trial checkout wallet sync

`updateSubscriptionCustomerWallet` allows `trialing` while the mandate is still pending (trials create as `trialing`, not `incomplete`). Rejects once the mandate is active.

```bash
pnpm --filter @autlantic/billing-engine publish --access public --no-git-checks
```

## billing-engine / payments-recurring-core / payments-recurring - Subscription trials (engine)

Wallet mandate now, first USDC charge after `trialDays`.

- Core: `SubscriptionStatus` includes `trialing`; `CreateSubscriptionInput.trialDays`; `trialEndFromStart` / `normalizeTrialDays`
- Engine: create with `trialDays > 0` → `trialing`, first invoice `dueAt` = trial end; activate/mandate does not charge while not due; paid charge converts to `active`; cancel-in-trial voids open invoice
- Client: optional sandbox `trialDays` on `createSubscription`
- Docs: [Trials](/guide/trials) + lifecycle `trialing` path
- **Enterprise status:** hosted **API** + **checkout UI** (test mode) proven — `$0` due today, mandate-only activate, `trial_active` / Trial started; API matrix includes test-clock due charge → active and cancel-in-trial `$0`. Live-mode + multi-merchant isolation remain **not proven**.

```bash
pnpm --filter @autlantic/payments-recurring-core publish --access public --no-git-checks
pnpm --filter @autlantic/billing-engine publish --access public --no-git-checks
pnpm --filter @autlantic/payments-recurring publish --access public --no-git-checks
# then pin billing-hosting and run hosted E2E before calling trials enterprise-proven
```

## payments-recurring-core 0.2.9 - Default allowance cap 3× (was 12×)

`defaultAllowanceCapUsdc` now approves **3 billing periods** of USDC (month/week/year/five_minute), not 12. New checkouts only; existing mandates keep their stored cap.

```bash
pnpm --filter @autlantic/payments-recurring-core publish --access public --no-git-checks
# then republish chain-evm / billing-engine / payments-recurring against 0.2.9 and bump hosting pins
```

## chain-evm 0.2.17 - Charge when this period is payable (use this, not 0.2.16)

Same as 0.2.16: `preflightLiveCharge` no longer hard-blocks on the rolling cap when leftover approval still covers **this** invoice.

**Do not use 0.2.16.** It was published with bare `npm publish` and left a broken `workspace:*` dependency on npm. Use **0.2.17** (`pnpm publish` so deps resolve to `payments-recurring-core@0.2.9`).

```bash
pnpm --filter @autlantic/chain-evm publish --access public --no-git-checks
# bump billing-hosting pins to chain-evm@0.2.17
```

## chain-evm 0.2.16 - BROKEN publish (workspace:* deps)

Published incorrectly via `npm publish`. Use **0.2.17** instead.

## billing-engine 0.3.19 / chain-evm 0.2.15 / payments-recurring-core 0.2.8 - Quiet defer for CHARGE_NOT_DUE

Renewal worker must not treat vault `NOT_DUE` (off-chain due clock ahead of on-chain `periodEnd`) as a failed customer payment.

- Core: first-class `CHARGE_NOT_DUE`, `isChargeNotDueFailure`, `deferRetryAtFromOnChainPeriodEnd`
- chain-evm: `preflightLiveCharge` returns `CHARGE_NOT_DUE` + `periodEndUnix` (no longer `RELAYER_ERROR`)
- Engine: `deferInvoiceUntilOnChainDue`; `processDueInvoicesLive` accepts `{ defer: true, retryAt }` and never emits `invoice.payment_failed` / burns attempts for not-due
- Aligns off-chain `dueAt` / `currentPeriodEnd` forward to on-chain `periodEnd` when deferring
- Hosting must bump pins and return defer from the live submit callback; platform must skip `renewal_payment_failed` email for not-due (defense in depth)

```bash
pnpm --filter @autlantic/payments-recurring-core publish --access public --no-git-checks
pnpm --filter @autlantic/chain-evm publish --access public --no-git-checks
pnpm --filter @autlantic/billing-engine publish --access public --no-git-checks
pnpm --filter @autlantic/payments-recurring publish --access public --no-git-checks
# bump billing-hosting pins; wire worker defer; platform notify skip
```

## billing-engine 0.3.18 / chain-evm 0.2.14 - Checkout vault bind + one-time txHash exclusivity

P0 money-finalization hardening for hosted checkout:

- `setOnChainSubscriptionId` refuses an on-chain id already owned by another non-canceled subscription
- `listAllOneTimePayments` + `findOneTimePaymentByTxHash`; `confirmOneTimePayment` rejects reused live `0x` hashes
- `assertVaultSubscriptionMatchesCheckout` verifies vault customer / merchant / amount before activate bind

```bash
pnpm --filter @autlantic/chain-evm publish --access public --no-git-checks
pnpm --filter @autlantic/billing-engine publish --access public --no-git-checks
# bump billing-hosting pins to chain-evm@0.2.14 and billing-engine@0.3.18
```


## billing-engine 0.3.15 / payments-recurring 0.3.16 - cancelSubscriptionsMatching

Enterprise store offboarding: cancel all merchant subscriptions for a `metadata.creatorId`.

- Engine: `cancelSubscriptionsMatching({ merchantId, creatorId, billingKinds?, immediate?, reason?, statuses? })`
- Immediate cancel voids open invoices; `attemptInvoiceCharge` / due processors skip `canceled` subscriptions
- SDK: `AutlanticBilling.cancelSubscriptionsMatching(...)` → `POST /v1/subscriptions/cancel-matching`
- Idempotent: already-canceled rows return in `alreadyTerminal`
- Metadata: Autlantic uses `billingKind` = `platform` | `platform_lifetime` | `creator_membership` | `creator_pass` plus `creatorId`

```bash
pnpm --filter @autlantic/billing-engine publish --access public --no-git-checks
pnpm --filter @autlantic/payments-recurring publish --access public --no-git-checks
# bump billing-hosting + Autlantic platform pins
```

## billing-engine 0.3.14 - Workspace bands, plan-change proration, and usage metering

Published on npm. Hosting pins **0.3.14** and wires portal/API/ops; Autlantic platform pin bump is optional (feature is hosting-side).

### Workspace bands (Phase 1)

- Exported workspace band constants: Live free **100** successful charges / UTC month, Growth **$49** USDC/month, 7-day soft overage grace, error code `workspace_plan_required`
- Pure helpers: `isLiveFreeBandExceeded`, `workspaceEntitlementFromState`, `countsTowardLiveSuccessfulCharges`, `isWorkspaceGrowthFeeMetadata`, `utcMonthKey`
- Test mode never enforces bands; Growth fee metadata is excluded from the free-band counter
- No % take rate (flat workspace fee only)

### Plan-change proration (Phase 4)

- `previewPlanChangeProration` / `changeSubscriptionPlan` for mid-cycle upgrades and downgrades
- Credits unused time on the old plan, charges remaining time on the new plan; net due floored at 0 with leftover credit in invoice metadata
- Hosting: `POST /v1/subscriptions/:id/change-plan` (`priceId` or `amountUsdc`)

### Usage metering (Phase 5)

- `createUsageRecord`, `aggregateUsageQuantity`, `usageAmountUsdc`, `aggregateUsageIntoInvoice`, `createMemoryUsageStore`
- Metered quantity aggregation into open invoices (idempotent keys, increment/set actions)
- Hosting: `POST /v1/usage_records`, `GET /v1/subscriptions/:id/usage`, `POST /v1/subscriptions/:id/usage/aggregate`

```bash
pnpm --filter @autlantic/billing-engine publish --access public --no-git-checks
# bump billing-hosting pins to billing-engine 0.3.14
```

## payments-recurring 0.3.15 - couponCode on create

- `CreateSubscriptionRequest.couponCode` / `CreatePaymentRequest.couponCode` (optional)
- Hosted API applies the coupon at create (same math as checkout apply; `duration: once` → first open invoice / payment only)
- Local sandbox stores `couponCode` in metadata only (no coupon store)

```bash
pnpm --filter @autlantic/payments-recurring publish --access public --no-git-checks
# bump billing-hosting + Autlantic platform pins to 0.3.15
```

## billing-engine 0.3.13 - Reload must not resurrect deleted payment links

- `replaceSnapshot` on memory + write-through stores: full in-memory replace **without** queuing Prisma upserts
- `reloadPersistedBillingStore` uses `replaceSnapshot` so portal delete + concurrent reload cannot resurrect rows
- Fixes inconsistent Payment links UI (deleted links returning on refresh; empty vs disabled flicker)

```bash
pnpm --filter @autlantic/billing-engine publish --access public --no-git-checks
# bump billing-hosting pins to 0.3.13
```

## billing-engine 0.3.12 - Correct npm publish (pnpm)

- Republish payment-link flush/edit/delete after `0.3.11` was published with `npm publish` and left broken `workspace:*` dependency ranges
- Always use `pnpm --filter @autlantic/billing-engine publish` so peer workspace deps rewrite to registry versions

```bash
pnpm --filter @autlantic/billing-engine publish --access public
# bump billing-hosting pins to 0.3.12
```

## billing-engine 0.3.11 - Payment link disable flush, edit, delete (do not install)

Published incorrectly via `npm publish` (`workspace:*` deps). Use **0.3.12** instead.

- `flushBillingStorePersist`: await write-through Prisma/file queue so portal disable survives reload
- `updatePaymentLink` / `deletePaymentLink` for merchant-editable fields and hard delete
- `resolvePaymentLinkStatus` treats `disabledAt` as disabled

## Docs - Magento Packagist, Woo 1.1.3, Shopify custom wiring

- Magento install is Packagist-first: `composer require autlantic/module-billing:^1.1` ([Packagist](https://packagist.org/packages/autlantic/module-billing) **1.1.0**)
- WooCommerce docs/examples use zip **1.1.3**
- [Commerce plugins](/guide/commerce): Shopify **custom wiring** (SDK + payment links + Admin API) while native checkout stays **blocked (external)** on Payments Partner
- [Languages](/guide/languages) matrix and SDK README aligned

## billing-engine 0.3.10 - Incomplete checkout reuse and expiry

- `createOrReuseSubscription`: resume the same incomplete checkout for the same merchantRef (or plan + customer) instead of minting duplicates
- `expireIncompleteCheckouts`: cancel abandoned incomplete sessions after 24h (configurable) and void open invoices
- `processDueInvoicesLive`: skip incomplete checkouts that never called `vault.subscribe()` so they are not charged or emailed as renewals

```bash
pnpm --filter @autlantic/billing-engine publish --access public
# bump billing-hosting pins to 0.3.10, then deploy billing-api + billing-worker
```

## Docs - Commerce plugins (WooCommerce, Magento, Shopify)

- New guide: [Commerce plugins](/guide/commerce) — payment-link checkout, webhooks, install links
- [Languages](/guide/languages) matrix includes WooCommerce, Magento 2, and Shopify
- Mirrors: [woocommerce-autlantic](https://github.com/Autlantic/woocommerce-autlantic), [magento-autlantic](https://github.com/Autlantic/magento-autlantic), [shopify-autlantic](https://github.com/Autlantic/shopify-autlantic)
- Shopify checkout listing still requires Shopify Payments Partner approval

## 0.3.14 / core 0.2.7 / chain-evm 0.2.11 / billing-engine 0.3.6 - Fractional allowance caps

- Round default allowance caps to 6 USDC decimals (fixes `0.1 × 12` float noise)
- Compare allowance / balance checks in USDC micros in `@autlantic/chain-evm` preflight

```bash
pnpm publish:sdk
# bump billing-hosting + Autlantic platform pins, then pnpm install
```


## 0.3.13 - Catalog product/price writes and coupon CRUD (npm pending)

Hosted `/v1/coupons` is live. Client helpers and catalog writes land in `@autlantic/payments-recurring` **0.3.13** on `main` but are **not on npm yet** (latest published: **0.3.12**). Until publish, call HTTP directly or pin from git.

- SDK (source): `createProduct`, `updateProduct`, `createPrice`, `updatePrice`; `listProducts({ includeInactive })`; `listCoupons`, `createCoupon`, `updateCoupon`, `deleteCoupon`
- Hosted API: `POST/PATCH /v1/products`, `POST /v1/products/:id/prices`, `PATCH /v1/prices/:id`, `GET /v1/products?includeInactive=1`
- Catalog intervals on write: `month` | `year` | `once` | `week` | `five_minute`
- Coupons HTTP: `GET/POST /v1/coupons`, `PATCH/DELETE /v1/coupons/:id` (optional `scopeKey`, `metadata`, `expiresAt`)
- OpenAPI: `/v1/coupons` + `BillingCoupon`. Guide: [Coupons](/guide/coupons). Creator/platform metadata: `source`, `creatorId`, `planId`, `oncePerMember`. Billing is coupon SoT.

Publish when ready (OTP on npm):

```bash
cd /path/to/payments-sdk
git checkout main && git pull
pnpm publish:sdk
# then: promote main → production for docs; bump Autlantic platform pin to 0.3.13
```

## Docs - Registries, status, and trust

Package versions still **0.3.12** on npm until 0.3.13 publishes. Documents registry publishes, status, and portal/trust docs since 0.3.12:

- PHP: [`autlantic/billing`](https://packagist.org/packages/autlantic/billing) **0.1.0** on Packagist (GitHub auto-update enabled) · [PHP docs](/api/php)
- Public status: **[status.autlantic.com](https://status.autlantic.com)** live (API, portal, docs probes; `/api/status` and `/healthz`) · [Status](/resources/status)
- Merchant portal: optional **Google OIDC** sign-in (`AUTH_GOOGLE_ID` / `AUTH_GOOGLE_SECRET`) with Google Identity-compliant button
- Docs: [SOC 2 readiness](/guide/soc2-readiness) outline (not a certification claim)
- Android: [`com.autlantic:checkout`](https://central.sonatype.com/artifact/com.autlantic/checkout) **0.1.0** on Maven Central · [Android docs](/api/android)
- Java: [`com.autlantic:billing`](https://central.sonatype.com/artifact/com.autlantic/billing) **0.1.1** on Maven Central · [Java docs](/api/java)
- Enterprise readiness (Phases 1–6, brief): hosted API key rotation, audit log, and durable webhook retries; API versioning, rate limits, and idempotency docs; merchant test clock; reconciliation CSV exports and customer self-serve portal on hosting; [Trust center](/guide/trust), [Status](/resources/status), and [DPA outline template](/resources/dpa-template) (pending counsel, not legal advice). No SOC 2 claim.
- .NET: [`Autlantic.Billing`](https://www.nuget.org/packages/Autlantic.Billing) **0.1.0** on NuGet · [.NET docs](/api/dotnet)
- Flutter: [`autlantic_checkout`](https://pub.dev/packages/autlantic_checkout) **0.1.0** on pub.dev · [Flutter docs](/api/flutter)
- React Native: [`@autlantic/checkout`](https://www.npmjs.com/package/@autlantic/checkout) **0.1.0** on npm · [React Native docs](/api/react-native)
- SDK READMEs and API docs aligned to shared Autlantic branding standard (`sdks/README.STANDARD.md`)
- Guide: [Device smoke test](/guide/device-smoke) (Test-key phone / simulator walkthrough)
- Flutter / RN / .NET: registry publish steps in `sdks/PUBLISHING.md`
- Java: `com.autlantic:billing` **0.1.0** under `sdks/java` · [Java docs](/api/java)
- Example: `examples/mobile-checkout/java` (port 3059), `examples/mobile-checkout/dotnet` (port 3060)

## 0.3.12 - Multi-language and mobile SDKs

- `@autlantic/payments-recurring` **0.3.12** on npm: `AUTLANTIC_API_VERSION` (`2026-01-01`), `Autlantic-Version` header, `successUrl` / `cancelUrl` on create subscription, payment, and payment link
- Hosted API live pin: `Autlantic-Version: 2026-01-01` on `billing.autlantic.com`
- Python: [`autlantic-billing`](https://pypi.org/project/autlantic-billing/) **0.1.0** on PyPI
- Go: module tag `sdks/go/v0.1.0`
- PHP: `autlantic/billing` **0.1.0** (`sdks/php` / `sdks/php/v0.1.0`)
- iOS Checkout (SPM): tag `sdks/ios/v0.1.0` · [iOS docs](/api/ios)
- Android Checkout: source in `sdks/android` · [Android docs](/api/android) (Maven Central pending)
- Docs: [Languages](/guide/languages), [Mobile](/guide/mobile), [API versioning](/guide/api-versioning), [Python](/api/python), [Go](/api/go)
- Example: `examples/mobile-checkout` (`pnpm example:mobile`) with openable iOS/Android apps and Python/Go hosted backends
- Autlantic platform dogfood pin: `@autlantic/payments-recurring` **0.3.12**

## 0.3.11 - Fix npm dependency pins

- Republish with resolved semver deps (0.3.10 tarball incorrectly contained `workspace:*`)

## 0.3.10 - Legal readme update

- npm README: Autlantic Limited operator line, About, Terms, Privacy, and Billing Terms links
- Root README and LICENSE: copyright holder **Autlantic Limited** (UK co. 17422039)

## 0.3.7 - Portal webhooks only

- Removed deprecated `billingWebhookUrl()` / `AUTLANTIC_BILLING_WEBHOOK_URL` delivery helper from `@autlantic/billing-engine`
- Docs and npm README: merchants register webhook URL + secret in the **portal**; billing delivers only via those endpoints
- `@autlantic/billing-engine` **0.3.5**, `@autlantic/payments-recurring` **0.3.7**

## 0.3.6 - Mode from API key

- `fromEnv()` sandbox follows API key mode (`abk_test_*` / `abk_live_*`); live break-glass via `AUTLANTIC_BILLING_ALLOW_LIVE_SANDBOX`
- Helpers: `billingModeFromApiKey`, `sandboxFromApiKeyAndEnv`
- `@autlantic/payments-recurring` **0.3.6**

## 0.3.5 - Resume + first-period charge fix

- `resumeSubscription(id)` undoes cancel-at-period-end (hosted `POST /v1/subscriptions/:id/resume`)
- First invoice payment no longer advances `currentPeriodStart` / `currentPeriodEnd` (renewals still advance)
- `@autlantic/billing-engine` **0.3.4**, `@autlantic/payments-recurring` **0.3.5**

## 0.3.4 - Unwrap getSubscription / getInvoice

- `getSubscription` and `getInvoice` now return the resource object (same as `getPayment`), not the `{ subscription }` / `{ invoice }` API wrapper
- Fixes remote-mode ownership checks that read `metadata` / `status` on an undefined nested object

## 0.3.3 - Docs and npm positioning

- npm / README: non-custodial settlement, relayer gas-only wording, product security links
- Docs: Test / Live wording without Stripe-as-model framing; example store custody notes
- Package versions: `@autlantic/payments-recurring` / `@autlantic/billing-engine` **0.3.3**, `@autlantic/chain-evm` **0.2.8**

## 0.3.2 - Enterprise SDK diagnostics

- Pluggable **`BillingLogger`** + opt-in **`debug`** / `AUTLANTIC_BILLING_DEBUG`
- Redacted HTTP request/response traces (`X-Autlantic-Client-Request-Id`, sdk version header)
- Typed **`AutlanticBillingError`** (`code`, `type`, `statusCode`, `requestId`)
- Webhook **`verifyBillingWebhookDetailed`**, **`parseBillingWebhookEventDetailed`**, **`assertBillingWebhook`**
- Write-through store persist failures no longer hardcode `console.error` (optional `onPersistError`)
- `logRelayerIntent` is silent unless a log fn is passed
- Docs: [Debugging](/guide/debugging); fixed webhook verify argument order
- Docs DX: [15-minute integration](/guide/integration), [Local webhooks](/guide/local-webhooks), [FAQ](/guide/faq), [OpenAPI](/api/openapi), [Postman](/resources/postman)

Package versions: `@autlantic/payments-recurring` / `@autlantic/billing-engine` **0.3.2**, `@autlantic/chain-evm` **0.2.7**.

## 0.3.1 - Align engine with hosted portal / billing

Upstream features required by Autlantic hosted billing (portal, API, worker) so npm matches production behavior:

- Test/Live `mode` on customers, subscriptions, invoices, and one-time payments
- `resumeSubscription` for cancel-at-period-end undo
- `chainIdForBillingMode("test" | "live")` (Sepolia vs Base)
- `processDueInvoices` / `processDueInvoicesLive` optional `mode` filter
- Checkout session extras: coupons, `listAmountUsdc`, `nextPaymentAt`, merchant branding
- `BillingPersistAdapter.loadPaymentLink?` for cross-process link loads
- Payment links stamp `mode` on minted one-time payments

Package versions: `@autlantic/payments-recurring` / `@autlantic/billing-engine` **0.3.1**, `@autlantic/payments-recurring-core` / `@autlantic/chain-evm` **0.2.6**.

## 0.3.0 - Payment links (URL / QR)

- Shareable **payment links**: fixed USDC amount, optional max uses / expiry
- SDK: `createPaymentLink`, `listPaymentLinks`, `getPaymentLink`, `disablePaymentLink`, `openPaymentLink`
- Hosted: `POST /v1/payment-links`, public `/checkout/link/:id` (opens into one-time pay checkout)
- Merchant portal: **Payment links** page with copy URL and QR
- Webhooks: `payment.created` / `payment.paid` when a link is opened and paid
- E2E smoke: `pnpm test:e2e:payment-links`

## Docs - Test / Live API keys

- Document Test and Live: portal toggle, `abk_test_` / `abk_live_` keys, Sepolia vs Base mainnet
- Webhook docs use per-mode endpoint signing secrets
- Clarify `AUTLANTIC_BILLING_SANDBOX` is not the primary hosted mode switch

## 0.2.6 - Catalog products + example store

- `listProducts()` and `priceId` on `createSubscription`
- Hosted `GET /v1/products`
- Example storefront in the public [payments-sdk](https://github.com/autlantic/payments-sdk/tree/main/examples/subscription-store) repo

## 0.2.1 - Public docs alignment

- Marketing and getting-started samples match the real `AutlanticBilling` API
- Clarify that `activateSubscription` charges the first invoice
- Docs site no longer links to the private GitHub repo

## 0.2.0 - Recurring USDC on Base

- `@autlantic/payments-recurring` merchant SDK
- `@autlantic/payments-recurring-core` types and retry policy
- `@autlantic/chain-evm` Base + USDC adapter
- `@autlantic/billing-engine` subscriptions, invoices, webhooks
- Hosted `billing-api` and `billing-worker`

## 0.1.x - Legacy (removed)

Tron USDT one-off checkout (`@autlantic/payments`, `@autlantic/chain-tron`) has been removed from this monorepo.
