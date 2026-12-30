<p align="center">
  <img src="https://autlantic.com/brand/autlantic-icon-1024-master.png" alt="Autlantic" width="96" height="96" />
</p>

<h1 align="center">Autlantic Billing — Integrations</h1>

<p align="center">
  <strong>USDC or EURC payments on Base</strong><br />
  Official commerce plugins for WooCommerce, Magento 2, and Shopify.
</p>

<p align="center">
  <a href="https://docs.autlantic.com/guide/commerce"><img src="https://img.shields.io/badge/docs-docs.autlantic.com-5672cd?style=flat-square" alt="Docs" /></a>
  <a href="https://github.com/Autlantic/payments-sdk/blob/main/LICENSE"><img src="https://img.shields.io/badge/license-MIT-blue?style=flat-square" alt="MIT License" /></a>
  <a href="https://autlantic.com"><img src="https://img.shields.io/badge/product-autlantic.com-111827?style=flat-square" alt="Autlantic" /></a>
</p>

---

Part of [Autlantic Payments SDK](https://github.com/Autlantic/payments-sdk). Language clients live under [`sdks/`](../sdks).

| Integration | Path | Status | Install |
|-------------|------|--------|---------|
| WooCommerce | [`woocommerce/`](./woocommerce) | Published (**1.1.8**) | [WordPress.org](https://wordpress.org/plugins/autlantic-billing-for-woocommerce/) · [GitHub release](https://github.com/Autlantic/woocommerce-autlantic/releases) |
| Magento 2 | [`magento/`](./magento) | Published (Packagist **1.1.2**) | [`composer require autlantic/module-billing:^1.1`](https://packagist.org/packages/autlantic/module-billing) |
| Shopify | [`shopify/`](./shopify) | Source published; checkout **blocked (external)** on Payments Partner; [custom wiring](https://docs.autlantic.com/guide/commerce#shopify) | [shopify-autlantic](https://github.com/Autlantic/shopify-autlantic) |

## Shared behavior

- One-time checkout uses single-use Autlantic **payment links** and hosted checkout
- Webhooks use `x-autlantic-signature` and the portal endpoint secret
- Published Woo **1.1.8** and Magento **1.1.2** accept USD or USDC. Next builds (Woo **1.1.9**, Magento **1.1.3**, Shopify **1.1.3**) also accept EUR or EURC.
- WooCommerce **1.1.5+** one-time refunds via `refundPayment` / `payment.refunded`; Magento credit memo still invoice-backed; invoice refunds apply where an Autlantic invoice id exists (Woo subscriptions path)

Publishing / mirrors: [`sdks/PUBLISHING.md`](../sdks/PUBLISHING.md) · Docs: [Commerce plugins](https://docs.autlantic.com/guide/commerce).

## License

MIT · Operated by **Autlantic Limited** (UK company no. 17422039).
