<?php

declare(strict_types=1);

namespace Autlantic\Billing;

/**
 * Merchant server client for https://billing.autlantic.com (hosted only).
 */
final class AutlanticBilling
{
    private const RETRYABLE_STATUS = [408, 429, 500, 502, 503, 504];

    public readonly string $apiKey;
    public readonly string $apiBaseUrl;
    public readonly ?string $merchantId;
    public readonly float $timeoutSec;
    public readonly int $maxRetries;
    public readonly string $mode;
    private Transport $transport;

    public function __construct(
        string $apiKey,
        string $apiBaseUrl = 'https://billing.autlantic.com',
        ?string $merchantId = null,
        float $timeoutSec = 30.0,
        int $maxRetries = 2,
        ?Transport $transport = null,
    ) {
        $apiKey = trim($apiKey);
        if ($apiKey === '') {
            throw new AutlanticBillingException('api_key is required', 'configuration');
        }
        $this->apiKey = $apiKey;
        $this->apiBaseUrl = rtrim($apiBaseUrl, '/');
        $this->merchantId = $merchantId;
        $this->timeoutSec = $timeoutSec;
        $this->maxRetries = max(0, $maxRetries);
        $this->mode = self::billingModeFromApiKey($apiKey);
        $this->transport = $transport ?? self::defaultTransport();
    }

    private static function defaultTransport(): Transport
    {
        if (function_exists('wp_remote_request')) {
            return new WordPressTransport();
        }
        // CurlTransport is omitted from the WordPress.org package on purpose.
        if (class_exists(CurlTransport::class)) {
            return new CurlTransport();
        }

        throw new AutlanticBillingException('No HTTP transport available', 'configuration');
    }

    /**
     * @param array<string, string>|null $env
     */
    public static function fromEnv(?array $env = null): self
    {
        $e = $env ?? $_ENV + $_SERVER;
        $apiKey = trim((string) ($e['AUTLANTIC_BILLING_API_KEY'] ?? getenv('AUTLANTIC_BILLING_API_KEY') ?: ''));
        if ($apiKey === '') {
            throw new AutlanticBillingException(
                'AUTLANTIC_BILLING_API_KEY is required',
                'configuration',
            );
        }
        $base = trim((string) ($e['AUTLANTIC_BILLING_API_URL'] ?? getenv('AUTLANTIC_BILLING_API_URL') ?: 'https://billing.autlantic.com'));
        $merchant = trim((string) ($e['AUTLANTIC_BILLING_MERCHANT_ID'] ?? getenv('AUTLANTIC_BILLING_MERCHANT_ID') ?: ''));

        return new self(
            apiKey: $apiKey,
            apiBaseUrl: $base !== '' ? $base : 'https://billing.autlantic.com',
            merchantId: $merchant !== '' ? $merchant : null,
        );
    }

    public static function billingModeFromApiKey(?string $apiKey): string
    {
        $key = trim((string) $apiKey);

        return str_contains($key, '_live_') ? 'live' : 'test';
    }

    /**
     * Merchant account limits for the API key (KYC status + maxAmountUsdc).
     *
     * @return array<string, mixed>
     */
    public function getAccount(): array
    {
        return $this->request('GET', '/v1/account');
    }

    /** @return array<string, mixed> */
    public function listProducts(): array
    {
        return $this->request('GET', '/v1/products');
    }

    /** @param array<string, mixed> $body @return array<string, mixed> */
    public function createSubscription(array $body): array
    {
        return $this->request('POST', '/v1/subscriptions', $body);
    }

    /** @return array<string, mixed> */
    public function getSubscription(string $subscriptionId): array
    {
        return $this->request('GET', '/v1/subscriptions/' . rawurlencode($subscriptionId));
    }

    /** @return array<string, mixed> */
    public function activateSubscription(string $subscriptionId): array
    {
        return $this->request('POST', '/v1/subscriptions/' . rawurlencode($subscriptionId) . '/activate', []);
    }

    /**
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function cancelSubscription(string $subscriptionId, ?array $body = null): array
    {
        return $this->request(
            'POST',
            '/v1/subscriptions/' . rawurlencode($subscriptionId) . '/cancel',
            $body ?? [],
        );
    }

    /** @param array<string, mixed> $body @return array<string, mixed> */
    public function createPayment(array $body): array
    {
        return $this->request('POST', '/v1/payments', $body);
    }

    /** @return array<string, mixed> */
    public function getPayment(string $paymentId): array
    {
        return $this->request('GET', '/v1/payments/' . rawurlencode($paymentId));
    }

    /** @param array<string, mixed> $body @return array<string, mixed> */
    public function createPaymentLink(array $body): array
    {
        return $this->request('POST', '/v1/payment-links', $body);
    }

    /** @return array<string, mixed> */
    public function listPaymentLinks(): array
    {
        return $this->request('GET', '/v1/payment-links');
    }

    /** @return array<string, mixed> */
    public function getPaymentLink(string $linkId): array
    {
        return $this->request('GET', '/v1/payment-links/' . rawurlencode($linkId));
    }

    /** @return array<string, mixed> */
    public function disablePaymentLink(string $linkId): array
    {
        return $this->request('POST', '/v1/payment-links/' . rawurlencode($linkId) . '/disable', []);
    }

    /** @return array<string, mixed> */
    public function listInvoices(?string $subscriptionId = null): array
    {
        $path = '/v1/invoices';
        if ($subscriptionId !== null && $subscriptionId !== '') {
            $path .= '?subscriptionId=' . rawurlencode($subscriptionId);
        }

        return $this->request('GET', $path);
    }

    /** @return array<string, mixed> */
    public function getInvoice(string $invoiceId): array
    {
        return $this->request('GET', '/v1/invoices/' . rawurlencode($invoiceId));
    }

    /**
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function refundInvoice(string $invoiceId, ?array $body = null): array
    {
        return $this->request(
            'POST',
            '/v1/invoices/' . rawurlencode($invoiceId) . '/refund',
            $body ?? [],
        );
    }

    /**
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function refundPayment(string $paymentId, ?array $body = null): array
    {
        return $this->request(
            'POST',
            '/v1/payments/' . rawurlencode($paymentId) . '/refund',
            $body ?? [],
        );
    }

    /** @return array<string, mixed> */
    public function voidInvoice(string $invoiceId): array
    {
        return $this->request('POST', '/v1/invoices/' . rawurlencode($invoiceId) . '/void', []);
    }

    /**
     * Provision a connected store under this platform merchant.
     * Requires ops-granted `isPlatform` on the API key’s merchant.
     *
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     */
    public function provisionConnectedMerchant(array $body): array
    {
        return $this->request('POST', '/v1/platform/connected-merchants', $body);
    }

    /**
     * @param array{limit?: int, startingAfter?: string}|null $opts
     * @return array<string, mixed>
     */
    public function listConnectedMerchants(?array $opts = null): array
    {
        $path = '/v1/platform/connected-merchants';
        $q = [];
        if ($opts !== null) {
            if (isset($opts['limit'])) {
                $q['limit'] = (string) $opts['limit'];
            }
            if (isset($opts['startingAfter']) && $opts['startingAfter'] !== '') {
                $q['startingAfter'] = (string) $opts['startingAfter'];
            }
        }
        if ($q !== []) {
            $path .= '?' . http_build_query($q);
        }

        return $this->request('GET', $path);
    }

    /** @return array<string, mixed> */
    public function getConnectedMerchant(string $connectedId): array
    {
        return $this->request(
            'GET',
            '/v1/platform/connected-merchants/' . rawurlencode($connectedId),
        );
    }

    /**
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     */
    public function updateConnectedMerchant(string $connectedId, array $body): array
    {
        return $this->request(
            'PATCH',
            '/v1/platform/connected-merchants/' . rawurlencode($connectedId),
            $body,
            false,
        );
    }

    /**
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function disableConnectedMerchant(string $connectedId, ?array $body = null): array
    {
        return $this->request(
            'POST',
            '/v1/platform/connected-merchants/' . rawurlencode($connectedId) . '/disable',
            $body ?? [],
        );
    }

    /**
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function createConnectedApiKey(string $connectedId, ?array $body = null): array
    {
        return $this->request(
            'POST',
            '/v1/platform/connected-merchants/' . rawurlencode($connectedId) . '/api-keys',
            $body ?? [],
        );
    }

    /** @return array<string, mixed> */
    public function listConnectedWebhookEndpoints(string $connectedId): array
    {
        return $this->request(
            'GET',
            '/v1/platform/connected-merchants/' . rawurlencode($connectedId) . '/webhook-endpoints',
        );
    }

    /**
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     */
    public function createConnectedWebhookEndpoint(string $connectedId, array $body): array
    {
        return $this->request(
            'POST',
            '/v1/platform/connected-merchants/' . rawurlencode($connectedId) . '/webhook-endpoints',
            $body,
        );
    }

    /**
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    private function request(string $method, string $path, ?array $body = null, bool $idempotent = true): array
    {
        $requestId = sprintf('req_%x_%s', (int) (microtime(true) * 1000), bin2hex(random_bytes(4)));
        $url = $this->apiBaseUrl . $path;
        $payload = $body === null ? null : json_encode($body, JSON_THROW_ON_ERROR);
        $idemKey = null;
        if ($method === 'POST' && $idempotent) {
            $idemKey = sprintf('sdk_%d_%s', (int) (microtime(true) * 1000), bin2hex(random_bytes(4)));
        }

        $attempts = $this->maxRetries + 1;
        $lastError = null;

        for ($attempt = 0; $attempt < $attempts; $attempt++) {
            $headers = [
                'Accept' => 'application/json',
                'User-Agent' => Version::USER_AGENT,
                'X-Autlantic-Api-Key' => $this->apiKey,
                'X-Autlantic-Sdk-Version' => Version::SDK_VERSION,
                'X-Autlantic-Client-Request-Id' => $requestId,
                'Autlantic-Version' => Version::AUTLANTIC_API_VERSION,
            ];
            if ($payload !== null) {
                $headers['Content-Type'] = 'application/json';
            }
            if ($idemKey !== null) {
                $headers['Idempotency-Key'] = $idemKey;
            }

            $result = $this->transport->request($method, $url, $headers, $payload, $this->timeoutSec);
            $status = $result['status'];
            $responseBody = $result['body'];
            $transportError = $result['error'];

            if ($transportError !== null) {
                $lastError = new AutlanticBillingException(
                    'Network error: ' . $transportError,
                    'network_error',
                    null,
                    $requestId,
                );
                if ($attempt + 1 < $attempts) {
                    usleep((int) (250_000 * (2 ** $attempt)));
                    continue;
                }
                throw $lastError;
            }

            $decoded = $responseBody === '' ? [] : json_decode($responseBody, true);
            if ($status >= 200 && $status < 300) {
                if (!is_array($decoded)) {
                    throw new AutlanticBillingException(
                        'Unexpected response shape',
                        null,
                        $status,
                        $requestId,
                        $decoded,
                    );
                }

                /** @var array<string, mixed> $decoded */
                return $decoded;
            }

            $message = is_array($decoded) && isset($decoded['error'])
                ? (string) $decoded['error']
                : ('HTTP ' . $status);
            $code = is_array($decoded) && isset($decoded['code']) && is_string($decoded['code'])
                ? $decoded['code']
                : null;
            $lastError = new AutlanticBillingException(
                $message,
                $code,
                $status,
                $requestId,
                $decoded,
            );
            if (in_array($status, self::RETRYABLE_STATUS, true) && $attempt + 1 < $attempts) {
                usleep((int) (250_000 * (2 ** $attempt)));
                continue;
            }
            throw $lastError;
        }

        if ($lastError instanceof AutlanticBillingException) {
            throw $lastError;
        }

        throw new AutlanticBillingException('Request failed', 'network_error', null, $requestId);
    }
}
