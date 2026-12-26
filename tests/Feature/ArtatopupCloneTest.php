<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArtatopupCloneTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_root_redirects_to_id_and_homepage_renders_complete_catalog(): void
    {
        $this->get('/')->assertRedirect('/id');

        $res = $this->get('/id');
        $res->assertStatus(200);
        $res->assertSee('Paling Banyak Dicari!');
        $res->assertSee('Baru Dirilis!');
        $res->assertSee('Top Up Langsung');
        $res->assertSee('Mobile Legends');
        $res->assertSee('Roblox - Via Login');
        $res->assertSee('Petit Planet');
        $res->assertSee('Steam Wallet');
        $res->assertSee('Telkomsel');
        $res->assertSee('Top Up Game Termurah dan Teraman');
    }

    public function test_mobile_legends_order_page_renders_notice_and_exact_nominals(): void
    {
        $res = $this->get('/id/beli/mobile-legends');
        $res->assertStatus(200);
        $res->assertSee('MOHON DIBACA !!');
        $res->assertSee('Detail Formulir Pemesanan');
        $res->assertSee('5 Diamonds');
        $res->assertSee('Rp. 1.576');
        $res->assertSee('WDP x1');
        $res->assertSee('Rp. 30.553');
        $res->assertSee('Ulasan & Penilaian');
        $res->assertSee('Rekomendasi');
        $res->assertDontSee(':5173/@vite/client');
    }

    public function test_ajax_endpoints_search_nickname_and_promo_work(): void
    {
        $this->postJson('/api/search', ['search' => 'Roblox'])
            ->assertStatus(200)
            ->assertJsonFragment(['slug' => 'roblox-via-login']);

        $this->postJson('/api/check-nickname', [
            'game_slug' => 'mobile-legends',
            'user_id' => '12345678',
            'zone_id' => '1234',
        ])->assertStatus(200)->assertJson(['valid' => true]);

        $this->postJson('/api/check-promo', [
            'code' => 'ARTAHEMAT',
            'amount' => 85370,
        ])->assertStatus(200)->assertJson([
            'valid' => true,
            'code' => 'ARTAHEMAT',
            'discount' => 4269,
        ]);
    }

    public function test_end_to_end_order_invoice_payment_simulation_and_review(): void
    {
        $game = Game::where('slug', 'mobile-legends')->firstOrFail();
        $product = Product::where('pid', 'MLID296')->firstOrFail();
        $qris = PaymentMethod::where('code', 'QRIS')->firstOrFail();

        $response = $this->post('/id/order', [
            'game_id' => $game->id,
            'product_id' => $product->id,
            'payment_method_id' => $qris->id,
            'target_user_id' => '12345678',
            'target_zone_id' => '1234',
            'target_nickname' => 'ArtaPro_78',
            'promo_code' => 'ARTAHEMAT',
            'whatsapp' => '081234567890',
        ]);

        $order = Order::latest('id')->firstOrFail();
        $response->assertRedirect('/id/invoice/' . $order->invoice_number);
        $this->assertEquals('pending', $order->status);
        $this->assertGreaterThan(0, $order->discount);

        // View Invoice
        $this->get('/id/invoice/' . $order->invoice_number)
            ->assertStatus(200)
            ->assertSee($order->invoice_number)
            ->assertSee('296 Diamonds');

        // Simulate Payment
        $this->post('/id/invoice/' . $order->invoice_number . '/simulate-pay')
            ->assertRedirect('/id/invoice/' . $order->invoice_number);

        $order->refresh();
        $this->assertEquals('success', $order->status);
        $this->assertNotNull($order->sn);

        // Submit Review
        $this->post('/id/invoice/' . $order->invoice_number . '/review', [
            'rating' => 5,
            'comment' => 'mantap cepat banget!',
        ])->assertRedirect('/id/invoice/' . $order->invoice_number);

        $this->get('/id/reviews?game=mobile-legends')
            ->assertStatus(200)
            ->assertSee('mantap cepat banget!');
    }

    public function test_all_secondary_utility_and_info_pages_render_200(): void
    {
        $routes = [
            '/id/check-transaction',
            '/id/services',
            '/id/check-region-ml',
            '/id/calculator/win-rate',
            '/id/calculator/magic-wheel',
            '/id/calculator/zodiac',
            '/id/reviews',
            '/id/products',
            '/id/about',
            '/id/privacy-policy',
            '/id/terms-and-conditions',
            '/id/support',
            '/id/support/faq',
            '/id/news',
            '/id/minigames',
            '/id/api-docs',
            '/id/auth/login',
            '/id/auth/register',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertStatus(200);
        }

        // POST Check Region MLBB
        $this->post('/id/check-region-ml', [
            'user_id' => '12345678',
            'server_id' => '2134',
        ])->assertStatus(200)->assertSee('Indonesia (ID)');
    }

    public function test_login_member_saldo_checkout_and_admin_flash_sale_toggle(): void
    {
        $this->post('/id/auth/login', [
            'identity' => '085351221602',
            'password' => 'password',
        ])->assertRedirect('/id/admin');

        $admin = User::where('phone', '085351221602')->firstOrFail();
        $this->actingAs($admin)->get('/id/admin')->assertStatus(200)->assertSee('Panel Admin Artatopup');

        // Toggle Flash Sale ON and verify homepage renders FLASH SALE section
        $this->actingAs($admin)->post('/id/admin/toggle-flash-sale')->assertRedirect('/id/admin');
        $this->get('/id')->assertStatus(200)->assertSee('FLASH SALE');

        // Instant Saldo Checkout
        $game = Game::where('slug', 'mobile-legends')->firstOrFail();
        $product = Product::where('pid', 'MLID5')->firstOrFail();
        $saldo = PaymentMethod::where('code', 'SALDO')->firstOrFail();

        $beforeBalance = $admin->balance;
        $this->actingAs($admin)->post('/id/order', [
            'game_id' => $game->id,
            'product_id' => $product->id,
            'payment_method_id' => $saldo->id,
            'target_user_id' => '88889999',
            'target_zone_id' => '2222',
            'whatsapp' => '081234567890',
        ]);

        $admin->refresh();
        $this->assertEquals($beforeBalance - $product->price_pro, $admin->balance);
    }

    public function test_admin_api_settings_reseller_h2h_api_and_webhooks(): void
    {
        $admin = User::where('phone', '085351221602')->firstOrFail();

        // Admin saves API settings
        $this->actingAs($admin)->post('/id/admin/api-settings', [
            'digiflazz_mode' => 'sandbox',
            'tripay_mode' => 'sandbox',
            'fonnte_token' => '',
        ])->assertRedirect('/id/admin');

        // Reseller regenerates API Key
        $reseller = User::where('phone', '081111111111')->firstOrFail();
        $this->actingAs($reseller)->post('/id/dashboard/api-key/regenerate')->assertRedirect('/id/dashboard');
        $reseller->refresh();
        $this->assertStringStartsWith('arta_live_', $reseller->api_key);

        // Unauthorized H2H API call returns 401
        $this->getJson('/api/v1/profile')->assertStatus(401);

        // Authorized H2H API calls
        $headers = ['X-API-Key' => $reseller->api_key];
        $this->getJson('/api/v1/profile', $headers)
            ->assertStatus(200)
            ->assertJson(['status' => true, 'data' => ['tier' => 'pro']]);

        $this->getJson('/api/v1/services', $headers)
            ->assertStatus(200)
            ->assertJsonFragment(['pid' => 'MLID5']);

        $orderRes = $this->postJson('/api/v1/order', [
            'pid' => 'MLID5',
            'target' => '12345678',
            'zone' => '1234',
        ], $headers)->assertStatus(200)->assertJson(['status' => true]);

        $invoice = $orderRes->json('data.invoice');
        $this->postJson('/api/v1/status', ['invoice' => $invoice], $headers)
            ->assertStatus(200)
            ->assertJson(['status' => true, 'data' => ['order_status' => 'success']]);

        // Tripay + Digiflazz Webhooks
        $game = Game::where('slug', 'mobile-legends')->firstOrFail();
        $product = Product::where('pid', 'MLID12')->firstOrFail();
        $qris = PaymentMethod::where('code', 'QRIS')->firstOrFail();
        $pendingOrder = Order::create([
            'invoice_number' => 'ORDERWEBHOOOKTEST1',
            'game_id' => $game->id,
            'product_id' => $product->id,
            'payment_method_id' => $qris->id,
            'target_user_id' => '55566677',
            'whatsapp' => '085351221602',
            'price' => $product->price_member,
            'fee' => 38,
            'total_amount' => $product->price_member + 38,
            'status' => 'pending',
        ]);

        $this->postJson('/api/webhook/tripay', [
            'merchant_ref' => 'ORDERWEBHOOOKTEST1',
            'status' => 'PAID',
        ])->assertStatus(200)->assertJson(['success' => true]);

        $pendingOrder->refresh();
        $this->assertEquals('success', $pendingOrder->status);
    }
}
