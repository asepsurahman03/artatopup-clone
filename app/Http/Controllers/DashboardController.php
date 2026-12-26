<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Order;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, string $locale = 'id')
    {
        session(['locale' => $locale]);
        $user = auth()->user();

        if (!$user->api_key) {
            $user->generateApiKey();
        }

        $myOrders = Order::with(['game', 'product', 'paymentMethod'])
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('whatsapp', $user->phone);
            })
            ->latest()
            ->paginate(10);

        return view('dashboard.index', compact('user', 'myOrders'));
    }

    public function regenerateApiKey(Request $request, string $locale = 'id')
    {
        $user = auth()->user();
        $user->generateApiKey();

        return redirect("/{$locale}/dashboard")
            ->with('success', 'API Key Reseller H2H baru berhasil dibuat!');
    }

    public function topupBalance(Request $request, string $locale = 'id')
    {
        $data = $request->validate([
            'amount' => 'required|integer|min:10000|max:10000000',
        ]);

        $user = auth()->user();
        $user->increment('balance', $data['amount']);

        return redirect("/{$locale}/dashboard")
            ->with('success', 'Deposit Saldo Rp. ' . number_format($data['amount'], 0, ',', '.') . ' berhasil ditambahkan!');
    }

    public function upgradeTier(Request $request, string $locale = 'id')
    {
        $data = $request->validate([
            'tier' => 'required|in:member,silver,gold,pro',
        ]);

        $user = auth()->user();
        if (!$user->isAdmin()) {
            $user->update(['tier' => $data['tier']]);
        }

        return redirect("/{$locale}/dashboard")
            ->with('success', 'Level akun berhasil diubah ke ' . strtoupper($data['tier']) . '! Harga katalog otomatis menyesuaikan.');
    }

    public function admin(Request $request, string $locale = 'id')
    {
        session(['locale' => $locale]);
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403);

        $stats = [
            'revenue' => Order::whereIn('status', ['paid', 'success'])->sum('total_amount'),
            'orders_count' => Order::count(),
            'games_count' => Game::count(),
            'products_count' => Product::count(),
            'users_count' => User::count(),
        ];

        $flashSaleEnabled = SiteSetting::getValue('flash_sale_enabled', '0') === '1';
        $orders = Order::with(['game', 'product', 'paymentMethod'])->latest()->limit(15)->get();
        $promos = PromoCode::latest()->get();
        $apiSettings = [
            'digiflazz_username' => SiteSetting::getValue('digiflazz_username', ''),
            'digiflazz_api_key' => SiteSetting::getValue('digiflazz_api_key', ''),
            'digiflazz_webhook_secret' => SiteSetting::getValue('digiflazz_webhook_secret', ''),
            'digiflazz_mode' => SiteSetting::getValue('digiflazz_mode', 'sandbox'),
            'tripay_merchant_code' => SiteSetting::getValue('tripay_merchant_code', ''),
            'tripay_api_key' => SiteSetting::getValue('tripay_api_key', ''),
            'tripay_private_key' => SiteSetting::getValue('tripay_private_key', ''),
            'tripay_mode' => SiteSetting::getValue('tripay_mode', 'sandbox'),
            'fonnte_token' => SiteSetting::getValue('fonnte_token', ''),
        ];

        return view('dashboard.admin', compact('stats', 'flashSaleEnabled', 'orders', 'promos', 'apiSettings'));
    }

    public function saveApiSettings(Request $request, string $locale = 'id')
    {
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403);

        $keys = [
            'digiflazz_username',
            'digiflazz_api_key',
            'digiflazz_webhook_secret',
            'digiflazz_mode',
            'tripay_merchant_code',
            'tripay_api_key',
            'tripay_private_key',
            'tripay_mode',
            'fonnte_token',
        ];

        foreach ($keys as $k) {
            SiteSetting::updateOrCreate(
                ['key' => $k],
                ['value' => trim((string) $request->input($k, ''))]
            );
        }

        return redirect("/{$locale}/admin")
            ->with('success', 'Konfigurasi API Key (Digiflazz, Tripay, Fonnte) berhasil disimpan!');
    }

    public function toggleFlashSale(Request $request, string $locale = 'id')
    {
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403);

        $current = SiteSetting::getValue('flash_sale_enabled', '0') === '1';
        SiteSetting::updateOrCreate(['key' => 'flash_sale_enabled'], ['value' => $current ? '0' : '1']);
        SiteSetting::updateOrCreate(['key' => 'flash_sale_ends_at'], ['value' => now()->addHours(12)->toDateTimeString()]);

        return redirect("/{$locale}/admin")
            ->with('success', 'Status Flash Sale Beranda berhasil diubah menjadi ' . (!$current ? 'AKTIF' : 'NONAKTIF') . '!');
    }

    public function updateOrderStatus(Request $request, string $locale, Order $order)
    {
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403);

        $data = $request->validate([
            'status' => 'required|in:pending,paid,processing,success,cancelled',
        ]);

        $order->update([
            'status' => $data['status'],
            'sn' => $data['status'] === 'success' && !$order->sn ? 'SN-' . strtoupper(substr(md5($order->invoice_number), 0, 12)) : $order->sn,
        ]);

        return redirect("/{$locale}/admin")
            ->with('success', 'Status faktur ' . $order->invoice_number . ' diperbarui menjadi ' . $order->status_label . '.');
    }

    public function storePromo(Request $request, string $locale = 'id')
    {
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403);

        $data = $request->validate([
            'code' => 'required|string|max:30|unique:promo_codes,code',
            'title' => 'required|string|max:120',
            'discount_type' => 'required|in:percent,flat',
            'discount_value' => 'required|integer|min:1',
            'min_purchase' => 'required|integer|min:0',
        ]);

        PromoCode::create([
            'code' => strtoupper(trim($data['code'])),
            'title' => $data['title'],
            'description' => 'Minimal pembelian Rp. ' . number_format($data['min_purchase'], 0, ',', '.'),
            'discount_type' => $data['discount_type'],
            'discount_value' => $data['discount_value'],
            'min_purchase' => $data['min_purchase'],
            'quota' => 250,
            'is_public' => true,
            'is_active' => true,
        ]);

        return redirect("/{$locale}/admin")->with('success', 'Kode promo baru berhasil ditambahkan!');
    }
}
