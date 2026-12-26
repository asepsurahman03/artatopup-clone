<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;

class FonnteService
{
    public function token(): string
    {
        return (string) SiteSetting::getValue('fonnte_token', env('FONNTE_TOKEN', ''));
    }

    public function isConfigured(): bool
    {
        return $this->token() !== '';
    }

    public function sendOrderNotification(Order $order): void
    {
        if (!$this->isConfigured()) {
            return;
        }

        $order->loadMissing(['game', 'product']);
        $statusText = $order->status === 'success' ? 'SUKSES DIKIRIM' : strtoupper($order->status);

        $msg = "*ARTATOPUP - NOTIFIKASI PESANAN*\n"
            . "Faktur: `{$order->invoice_number}`\n"
            . "Game: {$order->game->name}\n"
            . "Item: {$order->product->name}\n"
            . "Tujuan: {$order->target_user_id}" . ($order->target_zone_id ? " ({$order->target_zone_id})" : '') . "\n"
            . "Total: Rp. " . number_format($order->total_amount, 0, ',', '.') . "\n"
            . "Status: *{$statusText}*\n"
            . ($order->sn ? "SN: `{$order->sn}`\n" : '')
            . "\nLihat Faktur: " . url('/id/invoice/' . $order->invoice_number);

        try {
            Http::withHeaders(['Authorization' => $this->token()])
                ->timeout(10)
                ->asForm()
                ->post('https://api.fonnte.com/send', [
                    'target' => $order->whatsapp,
                    'message' => $msg,
                    'countryCode' => '62',
                ]);
        } catch (\Throwable $e) {
            // Silently ignore notification transport errors so checkout never fails
        }
    }
}
