# Python SDK

Official Autlantic Billing **server client** for Python.
Part of the [Autlantic Payments SDK](https://github.com/Autlantic/payments-sdk) · [Languages](/guide/languages).

**USDC or EURC on Base** · secrets server-only.

```bash
pip install autlantic-billing
```

PyPI: [autlantic-billing](https://pypi.org/project/autlantic-billing/) **0.1.1** · source: `sdks/python` in [payments-sdk](https://github.com/Autlantic/payments-sdk). `get_account()` ships in **0.1.2**.

## Quick start

```python
from autlantic_billing import AutlanticBilling, verify_billing_webhook

billing = AutlanticBilling.from_env()  # AUTLANTIC_BILLING_API_KEY required

link = billing.create_payment_link({
    "amountUsdc": 42,
    "settlementToken": "EURC",  # optional; omitted defaults to USDC
    "merchantRefPrefix": "invoice",
    "description": "Consulting",
    "successUrl": "myapp://billing/success",
    "cancelUrl": "myapp://billing/cancel",
})
# Share link["url"] or open it with the mobile Checkout SDK
```

## Environment

| Env var | Purpose |
|---------|---------|
| `AUTLANTIC_BILLING_API_KEY` | `abk_test_…` or `abk_live_…` (required) |
| `AUTLANTIC_BILLING_API_URL` | Default `https://billing.autlantic.com` |
| `AUTLANTIC_BILLING_MERCHANT_ID` | Optional merchant id |

Hosted mode only (no in-process sandbox). Pins `Autlantic-Version: 2026-01-01`. Sends `Idempotency-Key` on POSTs and retries on 429/5xx.

## Client methods

| Method | Description |
|--------|-------------|
| `get_account()` | Merchant KYC status and `maxAmountUsdc` (**0.1.2+**) |
| `list_products()` | Catalog products and prices |
| `create_subscription(body)` | Incomplete subscription + `checkoutUrl` |
| `get_subscription(id)` | Fetch subscription |
| `activate_subscription(id)` | Activate |
| `cancel_subscription(id, body?)` | Cancel |
| `create_payment(body)` | One-time payment + `checkoutUrl` |
| `get_payment(id)` | Fetch payment |
| `create_payment_link(body)` | Shareable link + `url` |
| `list_payment_links()` | List links |
| `get_payment_link(id)` | Fetch link |
| `disable_payment_link(id)` | Disable link |
| `list_invoices(subscription_id?)` | List invoices |
| `get_invoice(id)` | Fetch invoice |
| `refund_invoice(id, body?)` | Invoice refund |
| `refund_payment(id, body?)` | One-time refund (`payment.refunded`) |
| `void_invoice(id)` | Void invoice |
| `provision_connected_merchant(body)` | Platform Connect provision |
| `list_connected_merchants(limit?, starting_after?)` | List connected merchants |
| `get_connected_merchant(id)` | Fetch connected merchant |
| `update_connected_merchant(id, body)` | Update connected merchant |
| `disable_connected_merchant(id, body?)` | Disable connected merchant |
| `create_connected_api_key(id, body?)` | Issue connected API key |
| `list_connected_webhook_endpoints(id)` | List connected webhook endpoints |
| `create_connected_webhook_endpoint(id, body)` | Create connected webhook endpoint |

`successUrl` / `cancelUrl` are supported on create subscription, payment, and payment link (app deep links). Refund + Connect methods require **0.1.1+**.

## Webhooks

```python
from autlantic_billing import (
    verify_billing_webhook,
    parse_billing_webhook_event,
)

def handle(raw_body: str, signature: str | None, secret: str):
    if not verify_billing_webhook(secret, raw_body, signature):
        raise ValueError("bad signature")
    event = parse_billing_webhook_event(raw_body)
    # Unlock on invoice.paid / payment.paid / subscription.activated
```

Header: `x-autlantic-signature`. Same rules as [Webhooks](/guide/webhooks).

## Errors

`AutlanticBillingError` exposes `message`, `code`, `status_code`, `request_id`, and `body`.

Sample merchant backend: [`examples/mobile-checkout/python`](https://github.com/Autlantic/payments-sdk/tree/main/examples/mobile-checkout/python) (port 3056).

## Related

- [Languages and SDKs](/guide/languages)
- [Mobile apps](/guide/mobile)
- [Security](/guide/security)
- [Go SDK](/api/go)
- [Node.js SDK](/api/nodejs)
- [API versioning](/guide/api-versioning)
