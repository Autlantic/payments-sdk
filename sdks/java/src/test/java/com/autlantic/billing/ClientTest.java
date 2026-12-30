package com.autlantic.billing;

import static org.junit.jupiter.api.Assertions.assertEquals;
import static org.junit.jupiter.api.Assertions.assertThrows;
import static org.junit.jupiter.api.Assertions.assertTrue;

import com.sun.net.httpserver.HttpServer;
import java.net.InetSocketAddress;
import java.nio.charset.StandardCharsets;
import java.util.Map;
import java.util.concurrent.atomic.AtomicReference;
import org.junit.jupiter.api.Test;

final class ClientTest {
  @Test
  void fromEnvRequiresKey() {
    assertThrows(
        AutlanticBillingException.class, () -> AutlanticBilling.fromEnv(Map.of()));
  }

  @Test
  void modeFromKey() {
    assertEquals("test", AutlanticBilling.billingModeFromApiKey("abk_test_x"));
    assertEquals("live", AutlanticBilling.billingModeFromApiKey("abk_live_x"));
  }

  @Test
  void constructPinsVersionConstants() {
    AutlanticBilling client = new AutlanticBilling("abk_test_demo");
    assertEquals("test", client.getMode());
    assertEquals("0.1.3", Version.SDK_VERSION);
    assertEquals("2026-01-01", Version.AUTLANTIC_API_VERSION);
    assertTrue(Version.USER_AGENT.contains("autlantic-java/"));
  }

  @Test
  void paritySurfaceMethodsExist() {
    AutlanticBilling client = new AutlanticBilling("abk_test_demo");
    assertTrue(client.getClass().getMethods().length > 0);
    for (String name :
        new String[] {
          "getAccount",
          "getInvoice",
          "refundInvoice",
          "refundPayment",
          "voidInvoice",
          "provisionConnectedMerchant",
          "listConnectedMerchants",
          "getConnectedMerchant",
          "updateConnectedMerchant",
          "disableConnectedMerchant",
          "createConnectedApiKey",
          "listConnectedWebhookEndpoints",
          "createConnectedWebhookEndpoint"
        }) {
      boolean found = false;
      for (var m : client.getClass().getMethods()) {
        if (m.getName().equals(name)) {
          found = true;
          break;
        }
      }
      assertTrue(found, name);
    }
  }

  @Test
  void getAccountGetsExpectedPath() throws Exception {
    AtomicReference<String> method = new AtomicReference<>();
    AtomicReference<String> path = new AtomicReference<>();
    HttpServer server = HttpServer.create(new InetSocketAddress("127.0.0.1", 0), 0);
    server.createContext("/v1/account", exchange -> {
      method.set(exchange.getRequestMethod());
      path.set(exchange.getRequestURI().getPath());
      byte[] body =
          "{\"merchantId\":\"m_1\",\"mode\":\"test\",\"kycStatus\":\"not_started\",\"maxAmountUsdc\":500}"
              .getBytes(StandardCharsets.UTF_8);
      exchange.getResponseHeaders().add("Content-Type", "application/json");
      exchange.sendResponseHeaders(200, body.length);
      exchange.getResponseBody().write(body);
      exchange.close();
    });
    server.start();
    try {
      AutlanticBilling client =
          new AutlanticBilling(
              "abk_test_demo",
              "http://127.0.0.1:" + server.getAddress().getPort(),
              null);
      Map<String, Object> out = client.getAccount();
      assertEquals("GET", method.get());
      assertEquals("/v1/account", path.get());
      assertEquals(500, ((Number) out.get("maxAmountUsdc")).intValue());
    } finally {
      server.stop(0);
    }
  }
}
