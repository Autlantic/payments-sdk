<p align="center">
  <img src="https://autlantic.com/brand/autlantic-icon-1024-master.png" alt="Autlantic" width="72" height="72" />
</p>

<h1 align="center">@autlantic/payments-recurring-core</h1>

<p align="center">
  Shared types and pure billing rules for Autlantic recurring USDC or EURC payments on Base.
</p>

<p align="center">
  <a href="https://docs.autlantic.com"><img src="https://img.shields.io/badge/docs-docs.autlantic.com-5672cd?style=flat-square" alt="Docs" /></a>
  <a href="https://www.npmjs.com/package/@autlantic/payments-recurring-core"><img src="https://img.shields.io/npm/v/@autlantic/payments-recurring-core?style=flat-square&color=5672cd" alt="npm" /></a>
  <a href="https://github.com/autlantic/payments-sdk/blob/main/LICENSE"><img src="https://img.shields.io/badge/license-MIT-blue?style=flat-square" alt="MIT" /></a>
</p>

---

No network I/O. Safe for workers, tests, and edge runtimes.

## Install

```bash
npm install @autlantic/payments-recurring-core
```

Most apps should install [`@autlantic/payments-recurring`](https://www.npmjs.com/package/@autlantic/payments-recurring) instead. That client re-exports the types you need day to day.

## What this package provides

- Billing intervals and period helpers
- Subscription / invoice TypeScript types
- Default retry policy for failed charges
- Webhook event type helpers
- Input validation utilities

## Docs

- Product: [autlantic.com](https://autlantic.com)
- Docs: [docs.autlantic.com](https://docs.autlantic.com)
- Spec: [recurring-payments-spec.md](https://github.com/autlantic/payments-sdk/blob/main/docs/recurring-payments-spec.md)
- Source: [github.com/autlantic/payments-sdk](https://github.com/autlantic/payments-sdk)

## License

[MIT](https://github.com/autlantic/payments-sdk/blob/main/LICENSE) © Autlantic
