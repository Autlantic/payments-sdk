import { describe, it } from "node:test";
import assert from "node:assert/strict";
import {
  parseSettlementToken,
  normalizeSettlementToken,
  settlementTokenForDisplayCurrency,
  displayCurrencyForSettlementToken,
  isSettlementToken,
} from "./settlement";

describe("settlementToken", () => {
  it("defaults missing to USDC", () => {
    assert.equal(parseSettlementToken(undefined), "USDC");
    assert.equal(parseSettlementToken(null), "USDC");
    assert.equal(parseSettlementToken(""), "USDC");
  });

  it("accepts USDC and EURC case-insensitively", () => {
    assert.equal(parseSettlementToken("usdc"), "USDC");
    assert.equal(parseSettlementToken("EURC"), "EURC");
    assert.equal(parseSettlementToken(" eurc "), "EURC");
  });

  it("rejects unknown tokens", () => {
    assert.throws(() => parseSettlementToken("USDT"), /Unsupported settlementToken/);
    assert.throws(() => parseSettlementToken(1), /must be USDC or EURC/);
  });

  it("normalizeSettlementToken never throws", () => {
    assert.equal(normalizeSettlementToken("nope"), "USDC");
  });

  it("maps display currency", () => {
    assert.equal(settlementTokenForDisplayCurrency("EUR"), "EURC");
    assert.equal(settlementTokenForDisplayCurrency("USD"), "USDC");
    assert.equal(settlementTokenForDisplayCurrency("gbp"), "USDC");
    assert.equal(displayCurrencyForSettlementToken("EURC"), "EUR");
    assert.equal(displayCurrencyForSettlementToken("USDC"), "USD");
  });

  it("isSettlementToken", () => {
    assert.equal(isSettlementToken("USDC"), true);
    assert.equal(isSettlementToken("EURC"), true);
    assert.equal(isSettlementToken("USDT"), false);
  });
});
