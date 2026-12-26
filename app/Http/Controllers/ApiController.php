<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\User;
use App\Services\DigiflazzService;
use App\Services\FonnteService;
use App\Services\TripayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ApiController extends Controller
{
    private function authenticateReseller(Request $request): ?User
    {
        $key = $request->header('X-API-Key')
            ?? $request->bearerToken()
            ?? $request->input('api_key');

        if (!$key || !is_string($key)) {
            return null;
        }

        return User::where('api_key', trim($key))->first();
    }

    public function v1Profile(Request $request)
    {
        $user = $this->authenticateReseller($request);
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'API Key tidak valid atau tidak ditemukan.'], 401);
        }

        return response()->json([
            'status' => true,
            'data' => [
                'name' => $user->name,
                'tier' => $user->tier,
                'balance' => $user->balance,
                'points' => $user->points,
            ],
        ]);
    }

    public function v1Services(Request $request)
    {
        $user = $this->authenticateReseller($request);
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'API Key tidak valid atau tidak ditemukan.'], 401);
        }

        $products = Product::with('game:id,name,slug')
            ->where('is_active', true)
            ->orderBy('game_id')
            ->orderBy('sort_order')
            ->get()
            ->map(fn($p) => [
                'pid' => $p->pid,
                'game' => $p->game->name ?? '-',
                'game_slug' => $p->game->slug ?? '-',
                'name' => $p->name,
                'price' => $p->priceForTier($user->tier),
                'status' => $p->is_active ? 'active' : 'inactive',
            ]);

        return response()->json(['status' => true, 'data' => $products]);
    }

    public function v1Order(Request $request, DigiflazzService $digiflazz, FonnteService $fonnte)
    {
        $user = $this->authenticateReseller($request);
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'API Key tidak valid atau tidak ditemukan.'], 401);
        }

        $validated = $request->validate([
            'pid' => 'required|string',
            'target' => 'required|string|max:100',
            'zone' => 'nullable|string|max:100',
            'whatsapp' => 'nullable|string|max:25',
        ]);

        $product = Product::with('game')->where('pid', $validated['pid'])->where('is_active', true)->first();
        if (!$product) {
            return response()->json(['status' => false, 'message' => 'PID produk tidak ditemukan atau nonaktif.'], 404);
        }

        $price = $product->priceForTier($user->tier);
        if ($user->balance < $price) {
            return response()->json(['status' => false, 'message' => 'Saldo akun Anda tidak mencukupi.'], 422);
        }

        $saldoPayment = PaymentMethod::where('code', 'SALDO')->firstOrFail();
        $invoiceNumber = 'H2H' . now()->format('Ymd') . strtoupper(Str::random(7));

        $order = DB::transaction(function () use ($user, $product, $saldoPayment, $validated, $price, $invoiceNumber) {
            $user->decrement('balance', $price);

            return Order::create([
                'invoice_number' => $invoiceNumber,
                'user_id' => $user->id,
                'game_id' => $product->game_id,
                'product_id' => $product->id,
                'payment_method_id' => $saldoPayment->id,
                'target_user_id' => $validated['target'],
                'target_zone_id' => $validated['zone'] ?? null,
                'whatsapp' => $validated['whatsapp'] ?? $user->phone,
                'price' => $price,
                'fee' => 0,
                'discount' => 0,
                'unique_code' => 0,
                'total_amount' => $price,
                'status' => 'paid',
                'paid_at' => now(),
                'expires_at' => now()->addHours(3),
            ]);
        });

        $digiflazz->topup($order);
        $order->refresh();
        $fonnte->sendOrderNotification($order);

        return response()->json([
            'status' => true,
            'data' => [
                'invoice' => $order->invoice_number,
                'pid' => $product->pid,
                'target' => $order->target_user_id,
                'zone' => $order->target_zone_id,
                'price' => $order->total_amount,
                'order_status' => $order->status,
                'sn' => $order->sn,
            ],
        ]);
    }

    public function v1Status(Request $request)
    {
        $user = $this->authenticateReseller($request);
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'API Key tidak valid atau tidak ditemukan.'], 401);
        }

        $invoice = trim((string) $request->input('invoice', ''));
        $order = Order::with(['game', 'product'])
            ->where('invoice_number', $invoice)
            ->where('user_id', $user->id)
            ->first();

        if (!$order) {
            return response()->json(['status' => false, 'message' => 'Transaksi tidak ditemukan.'], 404);
        }

        return response()->json([
            'status' => true,
            'data' => [
                'invoice' => $order->invoice_number,
                'game' => $order->game->name ?? '-',
                'product' => $order->product->name ?? '-',
                'order_status' => $order->status,
                'sn' => $order->sn,
                'total' => $order->total_amount,
            ],
        ]);
    }

    public function tripayWebhook(Request $request, TripayService $tripay, DigiflazzService $digiflazz, FonnteService $fonnte)
    {
        $raw = $request->getContent();
        $signature = (string) $request->header('X-Callback-Signature', '');

        if ($tripay->isConfigured() && !$tripay->verifyCallbackSignature($raw, $signature)) {
            return response()->json(['success' => false, 'message' => 'Invalid signature'], 403);
        }

        $payload = json_decode($raw, true) ?? $request->all();
        $merchantRef = $payload['merchant_ref'] ?? null;
        $status = strtoupper((string) ($payload['status'] ?? ''));

        $order = Order::where('invoice_number', $merchantRef)->first();
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        if ($status === 'PAID' && $order->status === 'pending') {
            $order->update(['status' => 'paid', 'paid_at' => now()]);
            $digiflazz->topup($order);
            $fonnte->sendOrderNotification($order->refresh());
        } elseif (in_array($status, ['EXPIRED', 'FAILED'])) {
            $order->update(['status' => 'cancelled']);
        }

        return response()->json(['success' => true]);
    }

    public function digiflazzWebhook(Request $request, DigiflazzService $digiflazz, FonnteService $fonnte)
    {
        $raw = $request->getContent();
        $secret = $digiflazz->webhookSecret();
        if ($secret !== '') {
            $expected = 'sha1=' . hash_hmac('sha1', $raw, $secret);
            if (!hash_equals($expected, (string) $request->header('X-Hub-Signature', ''))) {
                return response()->json(['success' => false, 'message' => 'Invalid webhook signature'], 403);
            }
        }

        $payload = json_decode($raw, true) ?? $request->all();
        $data = $payload['data'] ?? $payload;
        $refId = $data['ref_id'] ?? null;
        $dfStatus = strtolower((string) ($data['status'] ?? ''));

        $order = Order::where('invoice_number', $refId)->first();
        if ($order) {
            $mapped = match ($dfStatus) {
                'sukses', 'success' => 'success',
                'gagal', 'failed' => 'cancelled',
                default => 'processing',
            };
            $order->update([
                'status' => $mapped,
                'sn' => $data['sn'] ?? $order->sn,
                'provider_response' => $raw,
                'completed_at' => $mapped === 'success' ? now() : null,
            ]);
            $fonnte->sendOrderNotification($order->refresh());
        }

        return response()->json(['success' => true]);
    }
}
