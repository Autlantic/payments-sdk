import type { BillingCatalogProduct } from "@autlantic/payments-recurring";

export type CatalogInterval = "month" | "year" | "once";

export function intervalTitle(interval: CatalogInterval): string {
  if (interval === "month") return "Monthly";
  if (interval === "year") return "Yearly";
  return "One-time";
}

/**
 * Features for a portal product card.
 * Uses metadata.features (comma / newline / pipe separated) when present.
 * Never surfaces raw price or product IDs.
 */
export function featuresFromProduct(
  product: BillingCatalogProduct,
  interval: CatalogInterval,
): string[] {
  const raw = product.metadata?.features?.trim();
  if (raw) {
    return raw
      .split(/[\n,|]/)
      .map((s) => s.trim())
      .filter(Boolean)
      .slice(0, 8);
  }

  if (interval === "once") {
    return ["Pay once", "No renewals", "USDC or EURC on Base"];
  }
  if (interval === "year") {
    return ["Billed yearly", "Cancel anytime", "USDC or EURC on Base"];
  }
  return ["Billed monthly", "Cancel anytime", "USDC or EURC on Base"];
}

/** Card description: portal text, else a short interval default (no jargon). */
export function descriptionFromProduct(
  product: BillingCatalogProduct,
  interval: CatalogInterval,
): string {
  const text = product.description?.trim();
  if (text) return text;
  if (interval === "once") return "Single USDC or EURC payment. No mandate.";
  if (interval === "year") return "Billed yearly in USDC or EURC.";
  return "Billed monthly in USDC or EURC.";
}

/** Display name when a product has multiple active prices of the same kind. */
export function catalogDisplayName(
  productName: string,
  interval: CatalogInterval,
  multi: boolean,
): string {
  if (!multi) return productName;
  return `${productName} (${intervalTitle(interval)})`;
}

export function formatUsdc(amount: number): string {
  return amount.toFixed(2);
}

/** Missing settlementToken on legacy rows is USDC. */
export function settlementTokenOf(
  value?: string | null,
): "USDC" | "EURC" {
  return value === "EURC" ? "EURC" : "USDC";
}
