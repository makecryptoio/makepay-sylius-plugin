<?php

declare(strict_types=1);

namespace MakePay\SyliusMakePayPlugin\Client;

use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class MakePayClient
{
    private readonly HttpClientInterface $httpClient;

    public function __construct(?HttpClientInterface $httpClient = null)
    {
        $this->httpClient = $httpClient ?? HttpClient::create();
    }

    /**
     * @param array<string, mixed> $config
     * @param array<string, string> $metadata
     *
     * @return array{checkoutUrl: string, sessionId?: string, paymentId?: string}
     */
    public function createCheckout(array $config, int $amountMinor, string $currency, string $externalId, string $description, array $metadata): array
    {
        $apiToken = (string) ($config['api_token'] ?? '');
        if ($apiToken === '') {
            throw new \RuntimeException('MakePay API token is not configured.');
        }

        $baseUrl = rtrim((string) ($config['api_base_url'] ?? 'https://api.makepay.io'), '/');
        $response = $this->httpClient->request('POST', $baseUrl . '/v1/checkout/sessions', [
            'headers' => [
                'Authorization' => 'Bearer ' . $apiToken,
                'Accept' => 'application/json',
            ],
            'json' => [
                'amountMinor' => $amountMinor,
                'currency' => $currency,
                'externalId' => $externalId,
                'description' => $description,
                'metadata' => $metadata,
            ],
        ]);

        /** @var array{checkoutUrl?: string, sessionId?: string, paymentId?: string} $payload */
        $payload = $response->toArray(false);
        if (!isset($payload['checkoutUrl']) || $payload['checkoutUrl'] === '') {
            throw new \RuntimeException('MakePay checkout response did not include checkoutUrl.');
        }

        return [
            'checkoutUrl' => $payload['checkoutUrl'],
            'sessionId' => $payload['sessionId'] ?? '',
            'paymentId' => $payload['paymentId'] ?? '',
        ];
    }

    /**
     * @param array<string, mixed> $config
     *
     * @return array{status: string, paymentId?: string}
     */
    public function getPaymentStatus(array $config, string $paymentId): array
    {
        $apiToken = (string) ($config['api_token'] ?? '');
        if ($apiToken === '') {
            return ['status' => 'pending', 'paymentId' => $paymentId];
        }

        $baseUrl = rtrim((string) ($config['api_base_url'] ?? 'https://api.makepay.io'), '/');
        $response = $this->httpClient->request('GET', $baseUrl . '/v1/payments/' . rawurlencode($paymentId), [
            'headers' => [
                'Authorization' => 'Bearer ' . $apiToken,
                'Accept' => 'application/json',
            ],
        ]);

        /** @var array{status?: string, paymentId?: string} $payload */
        $payload = $response->toArray(false);

        return [
            'status' => $payload['status'] ?? 'pending',
            'paymentId' => $payload['paymentId'] ?? $paymentId,
        ];
    }
}
