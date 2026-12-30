# Examples

Runnable apps that show how to integrate Autlantic Billing (USDC or EURC on Base, settlement to your merchant wallet).

| Example | What it shows |
|---------|----------------|
| [`subscription-store`](./subscription-store) | **Recurring**, **one-time**, and **payment links** via `@autlantic/payments-recurring` in one Next.js store |
| [`mobile-checkout`](./mobile-checkout) | Merchant backend for **iOS/Android/Flutter/RN Checkout**: Node (sandbox/hosted) + Python/Go/PHP/Java/.NET (hosted) + openable native apps |

```bash
pnpm example:store
# → http://localhost:3040

pnpm example:mobile
# → http://localhost:3055
```

Python / Go / PHP / Java / .NET backends (hosted Test keys required): see `mobile-checkout/python`, `go`, `php`, `java`, and `dotnet`.