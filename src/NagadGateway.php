<?php

namespace Sabuj073\Nagad;

use Illuminate\Support\Facades\Http;

class NagadGateway
{
    protected array $config;
    protected string $baseUrl;

    public function __construct(array $config)
    {
        $this->config = $config;
        $this->baseUrl = $config['sandbox']
            ? 'http://sandbox.mynagad.com:10080/remote-payment-gateway-1.0/api/dfs'
            : 'https://api.mynagad.com/api/dfs';
    }

    public function createPayment(string $amount, string $invoiceId, array $additionalInfo = []): array
    {
        $datetime = now()->format('YmdHis');
        $merchantId = $this->config['merchant_id'];
        $merchantNumber = $this->config['merchant_number'];

        $payload = [
            'merchantId' => $merchantId,
            'orderId' => $invoiceId,
            'datetime' => $datetime,
            'challenge' => $this->generateChallenge(),
            'amount' => (float) $amount,
            'currency' => 'BDT',
            'additionalMerchantInfo' => $additionalInfo,
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post("{$this->baseUrl}/verify/payment", $payload);

        $data = $response->json();
        if (!$response->successful() || empty($data['paymentReferenceId'])) {
            throw new \RuntimeException('Nagad create payment failed: ' . ($data['message'] ?? $response->body()));
        }

        $paymentRefId = $data['paymentReferenceId'];
        $paymentUri = $this->buildPaymentUri($paymentRefId, $amount, $invoiceId, $datetime);

        return [
            'payment_reference_id' => $paymentRefId,
            'payment_uri' => $paymentUri,
            'redirect_url' => $this->baseUrl . '/verify/payment/' . $paymentRefId,
        ];
    }

    protected function generateChallenge(): string
    {
        return bin2hex(random_bytes(16));
    }

    protected function buildPaymentUri(string $paymentRefId, string $amount, string $invoiceId, string $datetime): string
    {
        $path = "/verify/payment/{$paymentRefId}";
        $params = [
            'amount' => $amount,
            'orderId' => $invoiceId,
            'datetime' => $datetime,
            'merchantId' => $this->config['merchant_id'],
        ];
        return $this->baseUrl . $path . '?' . http_build_query($params);
    }

    public function verifyPayment(string $paymentRefId): array
    {
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->get("{$this->baseUrl}/verify/payment/status/{$paymentRefId}");

        return $response->json();
    }

    public function refund(string $paymentRefId, string $amount, string $reason = ''): array
    {
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post("{$this->baseUrl}/refund", [
            'paymentReferenceId' => $paymentRefId,
            'amount' => (float) $amount,
            'reason' => $reason,
        ]);

        return $response->json();
    }

    public function getRedirectUrl(array $createResponse): string
    {
        return $createResponse['payment_uri'] ?? $createResponse['redirect_url'] ?? '';
    }
}
