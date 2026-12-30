using Autlantic.Billing;

namespace Autlantic.Billing.Tests;

public class ClientTests
{
    [Fact]
    public void FromEnvRequiresKey()
    {
        var ex = Assert.Throws<AutlanticBillingException>(
            () => AutlanticBilling.FromEnv(new Dictionary<string, string?>()));
        Assert.Equal("configuration", ex.Code);
    }

    [Fact]
    public void ModeFromKey()
    {
        Assert.Equal("test", AutlanticBilling.BillingModeFromApiKey("abk_test_x"));
        Assert.Equal("live", AutlanticBilling.BillingModeFromApiKey("abk_live_x"));
    }

    [Fact]
    public void ConstructPinsVersionConstants()
    {
        using var client = new AutlanticBilling("abk_test_demo");
        Assert.Equal("test", client.Mode);
        Assert.Equal("0.1.2", Version.SdkVersion);
        Assert.Equal("2026-01-01", Version.AutlanticApiVersion);
        Assert.Contains("autlantic-dotnet/", Version.UserAgent);
    }

    [Fact]
    public void ParitySurfaceMethodsExist()
    {
        using var client = new AutlanticBilling("abk_test_demo");
        var type = client.GetType();
        var names = type.GetMethods().Select(m => m.Name).ToHashSet();
        foreach (var name in new[]
                 {
                     "GetAccount",
                     "GetInvoice",
                     "RefundInvoice",
                     "RefundPayment",
                     "VoidInvoice",
                     "ProvisionConnectedMerchant",
                     "ListConnectedMerchants",
                     "GetConnectedMerchant",
                     "UpdateConnectedMerchant",
                     "DisableConnectedMerchant",
                     "CreateConnectedApiKey",
                     "ListConnectedWebhookEndpoints",
                     "CreateConnectedWebhookEndpoint",
                 })
        {
            Assert.Contains(name, names);
        }
    }

    [Fact]
    public void GetAccountGetsExpectedPath()
    {
        var listener = new System.Net.HttpListener();
        var port = GetFreePort();
        var prefix = $"http://127.0.0.1:{port}/";
        listener.Prefixes.Add(prefix);
        listener.Start();
        string? method = null;
        string? path = null;
        var serve = Task.Run(() =>
        {
            var ctx = listener.GetContext();
            method = ctx.Request.HttpMethod;
            path = ctx.Request.Url?.AbsolutePath;
            var bytes = System.Text.Encoding.UTF8.GetBytes(
                "{\"merchantId\":\"m_1\",\"mode\":\"test\",\"kycStatus\":\"not_started\",\"maxAmountUsdc\":500}");
            ctx.Response.StatusCode = 200;
            ctx.Response.ContentType = "application/json";
            ctx.Response.OutputStream.Write(bytes, 0, bytes.Length);
            ctx.Response.Close();
        });

        try
        {
            using var client = new AutlanticBilling("abk_test_demo", prefix.TrimEnd('/'), null);
            var account = client.GetAccount();
            Assert.True(serve.Wait(TimeSpan.FromSeconds(5)));
            Assert.Equal("GET", method);
            Assert.Equal("/v1/account", path);
            Assert.Equal(500, account["maxAmountUsdc"]!.GetValue<int>());
        }
        finally
        {
            listener.Stop();
            listener.Close();
        }
    }

    private static int GetFreePort()
    {
        var listener = new System.Net.Sockets.TcpListener(System.Net.IPAddress.Loopback, 0);
        listener.Start();
        var port = ((System.Net.IPEndPoint)listener.LocalEndpoint).Port;
        listener.Stop();
        return port;
    }
}
