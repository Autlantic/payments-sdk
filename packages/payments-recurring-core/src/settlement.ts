/**
 * On-chain settlement asset for Autlantic Billing on Base.
 * Catalog still uses fiat labels (USD / EUR); this is what checkout charges.
 *
 * `amountUsdc` fields remain major units of this token (6 decimals), not USD-only.
 */
export const SETTLEMENT_TOKENS = ["USDC", "EURC"] as const;

export type SettlementToken = (typeof SETTLEMENT_TOKENS)[number];

export const DEFAULT_SETTLEMENT_TOKEN: SettlementToken = "USDC";

export function isSettlementToken(value: unknown): value is SettlementToken {
  return value === "USDC" || value === "EURC";
}

/**
 * Parse a settlement token. Empty / missing → USDC (backward compatible).
 * Invalid non-empty values throw.
 */
export function parseSettlementToken(value: unknown): SettlementToken {
  if (value == null || value === "") return DEFAULT_SETTLEMENT_TOKEN;
  if (typeof value !== "string") {
    throw new Error("settlementToken must be USDC or EURC");
  }
  const trimmed = value.trim().toUpperCase();
  if (trimmed === "USDC" || trimmed === "EURC") return trimmed;
  throw new Error(`Unsupported settlementToken: ${value}`);
}

/** Normalize without throwing: unknown → USDC. */
export function normalizeSettlementToken(value: unknown): SettlementToken {
  try {
    return parseSettlementToken(value);
  } catch {
    return DEFAULT_SETTLEMENT_TOKEN;
  }
}

/**
 * Map catalog display currency to settlement token.
 * USD → USDC, EUR → EURC. Unknown → USDC.
 */
export function settlementTokenForDisplayCurrency(currency: unknown): SettlementToken {
  if (typeof currency !== "string") return DEFAULT_SETTLEMENT_TOKEN;
  const c = currency.trim().toUpperCase();
  if (c === "EUR" || c === "EURC") return "EURC";
  return "USDC";
}

export function displayCurrencyForSettlementToken(token: SettlementToken): "USD" | "EUR" {
  return token === "EURC" ? "EUR" : "USD";
}
