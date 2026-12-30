import json
from http.server import BaseHTTPRequestHandler, HTTPServer
from threading import Thread

from autlantic_billing import (
    AutlanticBilling,
    AutlanticBillingError,
    AUTLANTIC_API_VERSION,
    SDK_VERSION,
)
from autlantic_billing.client import billing_mode_from_api_key


def test_api_version_pin():
    assert AUTLANTIC_API_VERSION == "2026-01-01"
    assert SDK_VERSION == "0.1.2"


def test_parity_surface():
    client = AutlanticBilling(api_key="abk_test_demo")
    for name in (
        "get_account",
        "get_invoice",
        "refund_invoice",
        "refund_payment",
        "void_invoice",
        "provision_connected_merchant",
        "list_connected_merchants",
        "get_connected_merchant",
        "update_connected_merchant",
        "disable_connected_merchant",
        "create_connected_api_key",
        "list_connected_webhook_endpoints",
        "create_connected_webhook_endpoint",
    ):
        assert hasattr(client, name), name


def test_mode_from_key():
    assert billing_mode_from_api_key("abk_test_x") == "test"
    assert billing_mode_from_api_key("abk_live_x") == "live"


def test_from_env_requires_key():
    try:
        AutlanticBilling.from_env({})
        assert False, "expected error"
    except AutlanticBillingError as exc:
        assert exc.code == "configuration"


def test_get_account_gets_expected_path():
    calls: list[tuple[str, str]] = []

    class Handler(BaseHTTPRequestHandler):
        def do_GET(self) -> None:  # noqa: N802
            calls.append((self.command, self.path))
            body = json.dumps(
                {
                    "merchantId": "m_1",
                    "mode": "test",
                    "kycStatus": "not_started",
                    "maxAmountUsdc": 500,
                }
            ).encode("utf-8")
            self.send_response(200)
            self.send_header("Content-Type", "application/json")
            self.send_header("Content-Length", str(len(body)))
            self.end_headers()
            self.wfile.write(body)

        def log_message(self, format: str, *args: object) -> None:  # noqa: A003
            return

    server = HTTPServer(("127.0.0.1", 0), Handler)
    thread = Thread(target=server.serve_forever, daemon=True)
    thread.start()
    try:
        host, port = server.server_address
        client = AutlanticBilling(
            api_key="abk_test_demo",
            api_base_url=f"http://{host}:{port}",
        )
        out = client.get_account()
        assert out["maxAmountUsdc"] == 500
        assert calls == [("GET", "/v1/account")]
    finally:
        server.shutdown()
        server.server_close()
