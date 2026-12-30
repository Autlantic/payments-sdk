package billing

import (
	"encoding/json"
	"net/http"
	"net/http/httptest"
	"testing"
)

func TestAPIVersion(t *testing.T) {
	if APIVersion != "2026-01-01" {
		t.Fatalf("unexpected APIVersion %s", APIVersion)
	}
	if SDKVersion != "0.1.2" {
		t.Fatalf("unexpected SDKVersion %s", SDKVersion)
	}
}

func TestNewRequiresKey(t *testing.T) {
	_, err := New("", DefaultAPIBaseURL, "")
	if err == nil {
		t.Fatal("expected error")
	}
}

func TestModeFromLiveKey(t *testing.T) {
	c, err := New("abk_live_demo", DefaultAPIBaseURL, "mer_x")
	if err != nil {
		t.Fatal(err)
	}
	if c.Mode != "live" {
		t.Fatalf("mode=%s", c.Mode)
	}
}

func TestParitySurfaceMethodsExist(t *testing.T) {
	c, err := New("abk_test_demo", DefaultAPIBaseURL, "")
	if err != nil {
		t.Fatal(err)
	}
	_ = c.GetAccount
	_ = c.ListInvoices
	_ = c.GetInvoice
	_ = c.RefundInvoice
	_ = c.RefundPayment
	_ = c.VoidInvoice
	_ = c.ProvisionConnectedMerchant
	_ = c.ListConnectedMerchants
	_ = c.GetConnectedMerchant
	_ = c.UpdateConnectedMerchant
	_ = c.DisableConnectedMerchant
	_ = c.CreateConnectedApiKey
	_ = c.ListConnectedWebhookEndpoints
	_ = c.CreateConnectedWebhookEndpoint
}

func TestGetAccountGetsExpectedPath(t *testing.T) {
	var gotMethod, gotPath string
	srv := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		gotMethod = r.Method
		gotPath = r.URL.Path
		_ = json.NewEncoder(w).Encode(map[string]any{
			"merchantId":    "m_1",
			"mode":          "test",
			"kycStatus":     "not_started",
			"maxAmountUsdc": 500,
		})
	}))
	defer srv.Close()

	c, err := New("abk_test_demo", srv.URL, "")
	if err != nil {
		t.Fatal(err)
	}
	out, err := c.GetAccount()
	if err != nil {
		t.Fatal(err)
	}
	if gotMethod != "GET" || gotPath != "/v1/account" {
		t.Fatalf("got %s %s", gotMethod, gotPath)
	}
	if out["maxAmountUsdc"] != float64(500) {
		t.Fatalf("maxAmountUsdc=%v", out["maxAmountUsdc"])
	}
}
