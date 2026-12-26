<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\Review;
use App\Services\DigiflazzService;
use App\Services\FonnteService;
use App\Services\TripayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function show(Request $request, string $locale, string $slug)
    {
        session(['locale' => $locale]);

        $game = Game::where('slug', $slug)
            ->where('is_active', true)
            ->with(['productGroups.products', 'reviews' => fn($q) => $q->limit(5)])
            ->firstOrFail();

        $recommendations = Game::where('is_active', true)
            ->where('is_popular', true)
            ->orderBy('popular_order')
            ->limit(8)
            ->get();

        $paymentGroups = PaymentMethod::orderBy('sort_order')
            ->get()
            ->groupBy('group_name');

        $publicPromos = PromoCode::where('is_active', true)
            ->where('is_public', true)
            ->get();

        $userTier = auth()->check() ? auth()->user()->tier : 'member';

        // Prepare structured JS catalog for reactive Alpine checkout state
        $productsForJs = [];
        foreach ($game->productGroups as $group) {
            foreach ($group->products as $prod) {
                $productsForJs[$prod->id] = [
                    'id' => $prod->id,
                    'pid' => $prod->pid,
                    'group_id' => $group->id,
                    'name' => $prod->name,
                    'price' => $prod->priceForTier($userTier),
                    'original_price' => $prod->original_price,
                    'icon' => $prod->icon,
                ];
            }
        }

        $paymentsForJs = [];
        foreach ($paymentGroups as $gName => $methods) {
            foreach ($methods as $pm) {
                $paymentsForJs[$pm->id] = [
                    'id' => $pm->id,
                    'code' => $pm->code,
                    'name' => $pm->name,
                    'logo' => $pm->logo,
                    'info' => $pm->info,
                    'fee_percent' => (float) $pm->fee_percent,
                    'fee_flat' => (int) $pm->fee_flat,
                    'min_amount' => (int) $pm->min_amount,
                    'is_maintenance' => (bool) $pm->is_maintenance,
                    'requires_login' => (bool) $pm->requires_login,
                ];
            }
        }

        return view('order.show', compact(
            'game',
            'recommendations',
            'paymentGroups',
            'publicPromos',
            'userTier',
            'productsForJs',
            'paymentsForJs'
        ));
    }

    public function checkNickname(Request $request)
    {
        $userId = trim((string) $request->input('user_id', ''));
        $zoneId = trim((string) $request->input('zone_id', ''));
        $slug = trim((string) $request->input('game_slug', ''));

        if (strlen($userId) < 4) {
            return response()->json(['valid' => false, 'message' => 'ID terlalu pendek']);
        }

        // Deterministic realistic gamer nickname generator for local verification
        $prefixes = ['Arta', 'RRQ', 'ONIC', 'EVOS', 'AE', 'BTR', 'Kairi', 'Sanz', 'Skylar', 'Xinnn', 'Jess', 'Lemon'];
        $suffixes = ['King', 'Pro', ' Slayer', 'TZ', 'God', '99', 'IDN', 'Xyz', 'Prime', 'V2'];
        $hash = crc32($slug . ':' . $userId . ':' . $zoneId);
        $nick = $prefixes[$hash % count($prefixes)] . $suffixes[($hash >> 4) % count($suffixes)] . '_' . substr(preg_replace('/\D/', '9', $userId), -2);

        $regionCode = 'ID (Indonesia)';
        if ($zoneId !== '') {
            $zNum = (int) preg_replace('/\D/', '', $zoneId);
            if ($zNum >= 10000) {
                $regionCode = 'MY/SG (SEA)';
            } elseif ($zNum >= 5000 && $zNum < 6000) {
                $regionCode = 'PH (Philippines)';
            }
        }

        return response()->json([
            'valid' => true,
            'nickname' => $nick,
            'region' => $regionCode,
        ]);
    }

    public function checkPromo(Request $request)
    {
        $code = strtoupper(trim((string) $request->input('code', '')));
        $amount = (int) $request->input('amount', 0);

        if ($code === '') {
            return response()->json(['valid' => false, 'message' => 'Masukkan kode promo terlebih dahulu.']);
        }

        $promo = PromoCode::where('code', $code)->where('is_active', true)->first();
        if (!$promo) {
            return response()->json(['valid' => false, 'message' => 'Kode promo tidak ditemukan atau sudah tidak berlaku.']);
        }

        if ($amount < $promo->min_purchase) {
            return response()->json([
                'valid' => false,
                'message' => 'Minimal pembelian untuk promo ini adalah Rp. ' . number_format($promo->min_purchase, 0, ',', '.'),
            ]);
        }

        $discount = $promo->calculateDiscount($amount);
        if ($discount <= 0) {
            return response()->json(['valid' => false, 'message' => 'Kuota promo telah habis atau kedaluwarsa.']);
        }

        return response()->json([
            'valid' => true,
            'code' => $promo->code,
            'title' => $promo->title,
            'discount' => $discount,
            'message' => 'Promo ' . $promo->code . ' berhasil dipasang! Hemat Rp. ' . number_format($discount, 0, ',', '.'),
        ]);
    }

    public function store(Request $request, string $locale = 'id', TripayService $tripay = null, DigiflazzService $digiflazz = null, FonnteService $fonnte = null)
    {
        $tripay ??= app(TripayService::class);
        $digiflazz ??= app(DigiflazzService::class);
        $fonnte ??= app(FonnteService::class);
        $validated = $request->validate([
            'game_id' => 'required|exists:games,id',
            'product_id' => 'required|exists:products,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'target_user_id' => 'required|string|max:100',
            'target_zone_id' => 'nullable|string|max:100',
            'target_nickname' => 'nullable|string|max:100',
            'promo_code' => 'nullable|string|max:50',
            'whatsapp' => 'required|string|min:8|max:25',
        ]);

        $game = Game::findOrFail($validated['game_id']);
        $product = Product::where('id', $validated['product_id'])
            ->where('game_id', $game->id)
            ->where('is_active', true)
            ->firstOrFail();
        $payment = PaymentMethod::findOrFail($validated['payment_method_id']);

        if ($payment->is_maintenance) {
            return back()->with('error', 'Metode pembayaran ' . $payment->name . ' sedang gangguan/maintenance.');
        }

        $user = auth()->user();
        if ($payment->requires_login && !$user) {
            return redirect("/{$locale}/auth/login")->with('error', 'Silakan masuk terlebih dahulu untuk membayar menggunakan Saldo.');
        }

        $tier = $user ? $user->tier : 'member';
        $basePrice = $product->priceForTier($tier);

        $discount = 0;
        $appliedPromo = null;
        if (!empty($validated['promo_code'])) {
            $promo = PromoCode::where('code', strtoupper(trim($validated['promo_code'])))->where('is_active', true)->first();
            if ($promo) {
                $discount = $promo->calculateDiscount($basePrice);
                if ($discount > 0) {
                    $appliedPromo = $promo;
                }
            }
        }

        $discountedBase = max(0, $basePrice - $discount);
        if ($discountedBase < $payment->min_amount) {
            return back()->with('error', 'Minimal pembayaran untuk ' . $payment->name . ' adalah Rp. ' . number_format($payment->min_amount, 0, ',', '.'));
        }

        $fee = $payment->calculateFee($discountedBase);
        $uniqueCode = ($payment->code === 'SALDO' || $payment->code === 'QRIS') ? 0 : random_int(11, 99);
        $totalAmount = $discountedBase + $fee + $uniqueCode;

        if ($payment->code === 'SALDO' && $user->balance < $totalAmount) {
            return back()->with('error', 'Saldo akun Anda tidak mencukupi (Saldo: Rp. ' . number_format($user->balance, 0, ',', '.') . ').');
        }

        $invoiceNumber = 'ORDER' . now()->format('Ymd') . strtoupper(Str::random(7));
        $paymentRef = match (true) {
            $payment->code === 'QRIS' => '00020101021226610014ID.CO.ARTATOPUP.WWW011893600915' . random_int(10000000, 99999999) . '5802ID5909ARTATOPUP',
            str_ends_with($payment->code, '_VA') => '8801' . random_int(100000000000, 999999999999),
            in_array($payment->code, ['ALFAMART', 'INDOMARET']) => 'ARTA' . random_int(100000000, 999999999),
            default => 'PAY-' . strtoupper(Str::random(12)),
        };

        $order = DB::transaction(function () use (
            $invoiceNumber, $user, $game, $product, $payment, $appliedPromo,
            $validated, $basePrice, $fee, $discount, $uniqueCode, $totalAmount, $paymentRef
        ) {
            $isInstantSaldo = $payment->code === 'SALDO' && $user;

            if ($isInstantSaldo) {
                $user->decrement('balance', $totalAmount);
                if ($product->reward_points > 0) {
                    $user->increment('points', $product->reward_points);
                }
            }

            if ($appliedPromo) {
                $appliedPromo->increment('used_count');
            }

            return Order::create([
                'invoice_number' => $invoiceNumber,
                'user_id' => $user?->id,
                'game_id' => $game->id,
                'product_id' => $product->id,
                'payment_method_id' => $payment->id,
                'promo_code' => $appliedPromo?->code,
                'target_user_id' => $validated['target_user_id'],
                'target_zone_id' => $validated['target_zone_id'] ?? null,
                'target_nickname' => $validated['target_nickname'] ?? null,
                'whatsapp' => $validated['whatsapp'],
                'price' => $basePrice,
                'fee' => $fee,
                'discount' => $discount,
                'unique_code' => $uniqueCode,
                'total_amount' => $totalAmount,
                'payment_reference' => $paymentRef,
                'sn' => null,
                'status' => $isInstantSaldo ? 'paid' : 'pending',
                'paid_at' => $isInstantSaldo ? now() : null,
                'completed_at' => null,
                'expires_at' => now()->addHours(3),
            ]);
        });

        if ($order->status === 'paid') {
            $digiflazz->topup($order);
        } elseif ($tripay->isConfigured()) {
            $tripay->createTransaction($order);
        }
        $fonnte->sendOrderNotification($order->refresh());

        return redirect("/{$locale}/invoice/{$order->invoice_number}")
            ->with('success', $order->status === 'success' ? 'Pembayaran Saldo berhasil! Pesanan Anda telah dikirim instan.' : 'Faktur berhasil dibuat! Silakan selesaikan pembayaran.');
    }

    public function invoice(Request $request, string $locale, string $invoice)
    {
        session(['locale' => $locale]);
        $order = Order::with(['game', 'product', 'paymentMethod'])
            ->where('invoice_number', $invoice)
            ->firstOrFail();

        $existingReview = Review::where('order_id', $order->id)->first();

        return view('order.invoice', compact('order', 'existingReview'));
    }

    public function simulatePayment(Request $request, string $locale, string $invoice, DigiflazzService $digiflazz = null, FonnteService $fonnte = null)
    {
        $digiflazz ??= app(DigiflazzService::class);
        $fonnte ??= app(FonnteService::class);
        $order = Order::with('product')->where('invoice_number', $invoice)->firstOrFail();

        if ($order->status === 'pending') {
            $order->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
            $digiflazz->topup($order);
            $fonnte->sendOrderNotification($order->refresh());

            if ($order->user_id && $order->product && $order->product->reward_points > 0) {
                $order->user?->increment('points', $order->product->reward_points);
            }
        }

        return redirect("/{$locale}/invoice/{$order->invoice_number}")
            ->with('success', 'Pembayaran terverifikasi otomatis! Pesanan telah sukses dikirim ke akun tujuan.');
    }

    public function submitReview(Request $request, string $locale, string $invoice)
    {
        $order = Order::with(['game', 'product'])->where('invoice_number', $invoice)->firstOrFail();

        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:250',
        ]);

        if (!Review::where('order_id', $order->id)->exists()) {
            $wa = preg_replace('/\D/', '', $order->whatsapp);
            if (str_starts_with($wa, '0')) {
                $wa = '62' . substr($wa, 1);
            }
            $masked = substr($wa, 0, 3) . '***' . substr($wa, 5, 4) . '****';

            Review::create([
                'game_id' => $order->game_id,
                'order_id' => $order->id,
                'masked_phone' => $masked,
                'product_name' => $order->product->name ?? 'Top Up Item',
                'rating' => $data['rating'],
                'comment' => $data['comment'] ?? '',
                'reviewed_label' => now()->format('d M Y, H:i:s'),
            ]);

            $order->game->increment('rating_count');
        }

        return redirect("/{$locale}/invoice/{$order->invoice_number}")
            ->with('success', 'Terima kasih atas ulasan dan penilaian Anda!');
    }
}
