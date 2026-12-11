/**
 * Local EURC rail proof (memory store; no chain / Railway).
 * Create EURC subscription → renew stays EURC; USDC path unchanged.
 */
import assert from "node:assert/strict";
import { describe, it } from "node:test";
import {
  EURC_BASE_SEPOLIA,
  USDC_BASE_SEPOLIA,
  VAULT_PLACEHOLDER_BASE_SEPOLIA,
  defaultSandboxChainId,
} from "@autlantic/chain-evm";
import {
  buildCheckoutSessionView,
  completeMandate,
  createMemoryBillingStore,
  createRenewalInvoice,
  createSubscription,
} from "./index.ts";

const PAYOUT = "0x1111111111111111111111111111111111111111";
const WALLET = "0x742d35Cc6634C0532925a3b844Bc9e7595f0bEb0";

describe("EURC local E2E (memory store)", () => {
  it("EUR plan: checkout + renew stay EURC; USDC plan unchanged", () => {
    const store = createMemoryBillingStore();

    const eur = createSubscription(store, {
      merchantId: "mer_local",
      merchantRef: "eur-plan-1",
      walletAddress: WALLET,
      payoutAddressEvm: PAYOUT,
      amountUsdc: 12.5,
      settlementToken: "EURC",
      interval: "month",
      chainId: defaultSandboxChainId(),
      vaultAddress: VAULT_PLACEHOLDER_BASE_SEPOLIA,
    });
    assert.equal(eur.subscription.settlementToken, "EURC");
    assert.equal(eur.invoice.settlementToken, "EURC");

    completeMandate(store, eur.subscription.id);
    const afterMandate = store.getSubscription(eur.subscription.id)!;
    store.saveSubscription({ ...afterMandate, status: "active" });

    const session = buildCheckoutSessionView(store, eur.subscription.id, {
      vaultAddress: VAULT_PLACEHOLDER_BASE_SEPOLIA,
      sandbox: true,
    });
    assert.equal(session?.settlementToken, "EURC");
    assert.equal(session?.tokenAddress, EURC_BASE_SEPOLIA);

    const renewal = createRenewalInvoice(store, eur.subscription.id);
    assert.ok(renewal);
    assert.equal(renewal!.settlementToken, "EURC");

    const usd = createSubscription(store, {
      merchantId: "mer_local",
      merchantRef: "usd-plan-1",
      walletAddress: WALLET,
      payoutAddressEvm: PAYOUT,
      amountUsdc: 19.99,
      settlementToken: "USDC",
      interval: "month",
      chainId: defaultSandboxChainId(),
      vaultAddress: VAULT_PLACEHOLDER_BASE_SEPOLIA,
    });
    assert.equal(usd.subscription.settlementToken, "USDC");
    assert.equal(usd.invoice.settlementToken, "USDC");
    const usdSession = buildCheckoutSessionView(store, usd.subscription.id, {
      vaultAddress: VAULT_PLACEHOLDER_BASE_SEPOLIA,
      sandbox: true,
    });
    assert.equal(usdSession?.settlementToken, "USDC");
    assert.equal(usdSession?.tokenAddress, USDC_BASE_SEPOLIA);
  });
});
