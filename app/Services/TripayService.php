<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;

class TripayService
{
    public function merchantCode(): string
    {
        return (string) SiteSetting::getValue('tripay_merchant_code', env('TRIPAY_MERCHANT_CODE', ''));
    }

    public function apiKey(): string
    {
        return (string) SiteSetting::getValue('tripay_api_key', env('TRIPAY_API_KEY', ''));
    }

    public function privateKey(): string
    {
        return (string) SiteSetting::getValue('tripay_private_key', env('TRIPAY_PRIVATE_KEY', ''));
    }

    public function baseUrl(): string
    {
        $mode = SiteSetting::getValue('tripay_mode', 'sandbox');
        return $mode === 'live' ? 'https://tripay.co.id/api' : 'https://tripay.co.id/api-sandbox';
    }

    public function isConfigured(): bool
    {
        return $this->merchantCode() !== '' && $this->apiKey() !== '' && $this->privateKey() !== '';
    }

    public function createTransaction(Order $order): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'mode' => 'local_simulation'];
        }

        $order->loadMissing(['game', 'product', 'paymentMethod']);

        $methodMap = [
            'QRIS' => 'QRIS',
            'OVO' => 'OVO',
            'DANA' => 'DANA',
            'SHOPEEPAY' => 'SHOPEEPAY',
            'GOPAY' => 'QRIS',
            'ALFAMART' => 'ALFAMART',
            'INDOMARET' => 'INDOMARET',
            'BRI_VA' => 'BRIVA',
            'BNI_VA' => 'BNIVA',
            'MANDIRI_VA' => 'MANDIRIVA',
            'PERMATA_VA' => 'PERMATAVA',
            'CIMB_VA' => 'CIMBVA',
            'BSI_VA' => 'BSIVA',
        ];

        $channel = $methodMap[$order->paymentMethod->code] ?? 'QRIS';
        $amount = (int) $order->total_amount;
        $signature = hash_hmac('sha256', $this->merchantCode() . $order->invoice_number . $amount, $this->privateKey());

        try {
            $res = Http::withToken($this->apiKey())
                ->timeout(20)
                ->post($this->baseUrl() . '/transaction/create', [
                    'method' => $channel,
                    'merchant_ref' => $order->invoice_number,
                    'amount' => $amount,
                    'customer_name' => 'Pelanggan Artatopup',
                    'customer_email' => 'customer@artatopup.id',
                    'customer_phone' => $order->whatsapp,
                    'order_items' => [[
                        'sku' => $order->product->pid,
                        'name' => $order->game->name . ' - ' . $order->product->name,
                        'price' => $amount,
                        'quantity' => 1,
                    ]],
                    'return_url' => url('/id/invoice/' . $order->invoice_number),
                    'expired_time' => time() + (3 * 3600),
                    'signature' => $signature,
                ]);

            $json = $res->json() ?? [];
            if (!empty($json['success']) && !empty($json['data'])) {
                $d = $json['data'];
                $order->update([
                    'payment_reference' => $d['qr_string'] ?? $d['pay_code'] ?? $order->payment_reference,
                    'provider_ref' => $d['reference'] ?? null,
                    'provider_response' => $res->body(),
                ]);

                return ['ok' => true, 'mode' => 'tripay', 'data' => $d];
            }

            return ['ok' => false, 'mode' => 'tripay', 'message' => $json['message'] ?? 'Tripay error'];
        } catch (\Throwable $e) {
            return ['ok' => false, 'mode' => 'tripay', 'message' => $e->getMessage()];
        }
    }

    public function verifyCallbackSignature(string $rawJson, string $headerSignature): bool
    {
        if ($this->privateKey() === '') {
            return false;
        }
        $expected = hash_hmac('sha256', $rawJson, $this->privateKey());
        return hash_equals($expected, $headerSignature);
    }
}
