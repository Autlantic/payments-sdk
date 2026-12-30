/**
 * Store-currency to settlement-token mapping for Shopify payment sessions.
 * USD/USDC settle USDC. EUR/EURC settle EURC. No FX. Unsupported currencies fail closed.
 */

export const TOKEN_USDC = "USDC";
export const TOKEN_EURC = "EURC";
export const STORE_CURRENCIES = ["USD", "USDC", "EUR", "EURC"] as const;

export type SettlementToken = typeof TOKEN_USDC | typeof TOKEN_EURC;

export function normalizeCurrency(value: unknown): string {
  return String(value ?? "")
    .trim()
    .toUpperCase();
}

export function isSupportedStoreCurrency(currency: unknown): boolean {
  return (STORE_CURRENCIES as readonly string[]).includes(normalizeCurrency(currency));
}

export function settlementTokenForStoreCurrency(currency: unknown): SettlementToken {
  const code = normalizeCurrency(currency);
  if (code === "EUR" || code === "EURC") return TOKEN_EURC;
  if (code === "USD" || code === "USDC") return TOKEN_USDC;
  throw new Error("Autlantic Billing supports USD, USDC, EUR, or EURC store currency.");
}

/** Older webhooks may omit settlementToken. A present token must match the session token. */
export function webhookTokenMatches(payloadToken: unknown, expectedToken: string): boolean {
  const payload = normalizeCurrency(payloadToken);
  if (payload === "") return true;
  return payload === normalizeCurrency(expectedToken);
}
