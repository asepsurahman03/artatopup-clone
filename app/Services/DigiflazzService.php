<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class DigiflazzService
{
    public function username(): string
    {
        return (string) SiteSetting::getValue('digiflazz_username', env('DIGIFLAZZ_USERNAME', ''));
    }

    public function apiKey(): string
    {
        return (string) SiteSetting::getValue('digiflazz_api_key', env('DIGIFLAZZ_API_KEY', ''));
    }

    public function webhookSecret(): string
    {
        return (string) SiteSetting::getValue('digiflazz_webhook_secret', env('DIGIFLAZZ_WEBHOOK_SECRET', ''));
    }

    public function isSandbox(): bool
    {
        return SiteSetting::getValue('digiflazz_mode', 'sandbox') !== 'live';
    }

    public function isConfigured(): bool
    {
        return $this->username() !== '' && $this->apiKey() !== '';
    }

    /**
     * Dispatch a top-up order to Digiflazz H2H API (or simulate if unconfigured).
     */
    public function topup(Order $order): array
    {
        $order->loadMissing('product');

        if (!$this->isConfigured()) {
            $sn = 'SN-SIM-' . strtoupper(Str::random(10));
            $order->update([
                'status' => 'success',
                'sn' => $sn,
                'provider_ref' => 'DF-SIM-' . strtoupper(Str::random(8)),
                'provider_response' => json_encode(['mode' => 'local_simulation', 'sn' => $sn]),
                'completed_at' => now(),
            ]);

            return ['ok' => true, 'mode' => 'simulation', 'status' => 'success', 'sn' => $sn];
        }

        $buyerSku = $order->product->pid;
        $customerNo = $order->target_user_id . ($order->target_zone_id ?? '');
        $refId = $order->invoice_number;
        $sign = md5($this->username() . $this->apiKey() . $refId);

        $payload = [
            'username' => $this->username(),
            'buyer_sku_code' => $buyerSku,
            'customer_no' => $customerNo,
            'ref_id' => $refId,
            'sign' => $sign,
        ];

        if ($this->isSandbox()) {
            $payload['testing'] = true;
        }

        try {
            $response = Http::timeout(20)->post('https://api.digiflazz.com/v1/transaction', $payload);
            $json = $response->json() ?? [];
            $data = $json['data'] ?? [];
            $dfStatus = strtolower((string) ($data['status'] ?? 'pending'));

            $mappedStatus = match ($dfStatus) {
                'sukses', 'success' => 'success',
                'gagal', 'failed' => 'cancelled',
                default => 'processing',
            };

            $order->update([
                'status' => $mappedStatus,
                'sn' => $data['sn'] ?? $order->sn,
                'provider_ref' => $data['trx_id'] ?? $refId,
                'provider_response' => $response->body(),
                'completed_at' => $mappedStatus === 'success' ? now() : null,
            ]);

            return [
                'ok' => $mappedStatus !== 'cancelled',
                'mode' => 'digiflazz',
                'status' => $mappedStatus,
                'sn' => $data['sn'] ?? null,
                'message' => $data['message'] ?? 'Diproses oleh Digiflazz',
            ];
        } catch (\Throwable $e) {
            $order->update([
                'status' => 'processing',
                'provider_response' => $e->getMessage(),
            ]);

            return ['ok' => false, 'mode' => 'digiflazz', 'status' => 'processing', 'message' => $e->getMessage()];
        }
    }

    public function checkBalance(): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'message' => 'Username & API Key Digiflazz belum diisi.'];
        }

        $sign = md5($this->username() . $this->apiKey() . 'depo');
        try {
            $res = Http::timeout(12)->post('https://api.digiflazz.com/v1/cek-saldo', [
                'cmd' => 'deposit',
                'username' => $this->username(),
                'sign' => $sign,
            ]);
            $json = $res->json() ?? [];
            $deposit = $json['data']['deposit'] ?? null;

            if ($deposit === null) {
                return ['ok' => false, 'message' => $json['data']['message'] ?? 'Gagal mengecek saldo Digiflazz.'];
            }

            return ['ok' => true, 'balance' => (int) $deposit];
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }
}
