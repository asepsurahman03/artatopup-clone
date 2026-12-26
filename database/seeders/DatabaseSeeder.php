<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Game;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\PromoCode;
use App\Models\Review;
use App\Models\SiteSetting;
use App\Models\Slider;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $cdnArta = 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:artatopup/p/';
        $cdnGi = 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:gigames/p/';
        $cdnCaren = 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:caren/p/';
        $cdnNext = 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:nextopup/p/';
        $appBadge = $cdnGi . '1790323324758_d380d237.webp';
        $flameGif = $cdnArta . '172616500161760unscreen_(1)[1].gif';
        $diamondIcon = $cdnArta . '1767600690_f9461df4.webp';
        $wdpIcon = $cdnArta . '1767602092_4626b80c.webp';
        $chestIcon = $cdnGi . '1770003424626_a9b89983.webp';
        $twilightIcon = $cdnGi . '1770004016454_08c51854.webp';
        $ucIcon = $cdnGi . '1793036385795_59ad4de9.webp';
        $robuxIcon = $cdnArta . '1764497783_b1d52292.webp';
        $vpIcon = $cdnGi . '1793099583920_ef986325.webp';

        // 1. Demo Users (Admin, Reseller Pro, Member)
        User::create([
            'name' => 'Admin Artatopup',
            'phone' => '085351221602',
            'email' => 'admin@artatopup.id',
            'tier' => 'admin',
            'balance' => 2500000,
            'points' => 120,
            'api_key' => 'arta_live_' . bin2hex(random_bytes(20)),
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Reseller Pro Gamer',
            'phone' => '081111111111',
            'email' => 'pro@artatopup.id',
            'tier' => 'pro',
            'balance' => 750000,
            'points' => 45,
            'api_key' => 'arta_live_' . bin2hex(random_bytes(20)),
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Member Artatopup',
            'phone' => '082222222222',
            'email' => 'member@artatopup.id',
            'tier' => 'member',
            'balance' => 150000,
            'points' => 10,
            'api_key' => 'arta_live_' . bin2hex(random_bytes(20)),
            'password' => Hash::make('password'),
        ]);

        // 2. Site Settings (exact values from /v3/user/web_setting)
        $termsHtml = '<p><strong>Umum</strong></p><ol><li>Dengan mendaftar atau telah terdaftar otomatis Anda telah menyetujui ketentuan layanan Artatopup.</li><li>Saldo pada Artatopup tidak dapat di tarik, ke bank, pulsa, maupun ke e-wallet Anda.</li><li>Artatopup berhak memblokir akun bila terdapat melakukan perbuatan yang dapat merugikan kami seperti hacking.</li><li>Artatopup tidak bertanggung jawab atas kehilangan akun Anda.</li><li>Harga layanan kami dapat berubah sewaktu-waktu tanpa pemberitahuan Anda.</li><li>Pesanan dalam status success tidak dapat di refund.</li><li>Artatopup tidak menjamin keamanan akun Anda.</li><li>Kesalahan penulisan format bukan tanggung jawab kami.</li></ol><p><strong>Layanan</strong></p><ol><li>Harga layanan kami dapat berubah sewaktu-waktu tanpa pemberitahuan Anda.</li><li>Harga pada layanan terdapat 4 level yaitu Harga Member, Harga Silver, Harga Gold, dan Harga Pro.</li><li>Layanan yang sudah dibeli tidak dapat direfund.</li><li>Artatopup tidak bertanggung jawab atas kelalaian dalam penulisan format order.</li></ol><p><strong>Pembayaran</strong></p><p>Artatopup bekerjasama dengan penyedia jasa sistem pembayaran resmi yang diawasi oleh Otoritas Jasa Keuangan (OJK). Adapun channel pembayaran yang kami sediakan yaitu :</p><ol><li>Transfer Bank</li><li>Virtual Account</li><li>QRIS</li><li>E-Wallet</li><li>Retail</li></ol><p><strong>Pengguna</strong></p><ol><li>Pengguna dilarang melakukan aktifitas kejahatan seperti hacking, dan lainnya.</li><li>Pengguna yang ingin mendaftar Artatopup harus sesuai data diri yang valid.</li><li>Pengguna jika di bawah 18 tahun agar meminta izin kepada orang tua terlebih dahulu.</li><li>Pengguna dilarang scrape, spamming dll yang merugikan Artatopup.</li><li>Hati-hati terhadap penipuan yang mengatasnamakan Artatopup.</li></ol>';

        $settings = [
            'judul' => 'Artatopup',
            'sub_judul' => 'Top Up Game Termurah dan Teraman',
            'copyright' => 'Copyright © Artatopup Top Up Termurah 2026',
            'logo' => $cdnArta . '1767596360_e2cfd1d9.webp',
            'favicon' => $appBadge,
            'deskripsi_meta' => 'Website Top Up Game dan Voucher Termurah yang dikirim secara otomatis dengan berbagai metode pembayaran yang dijamin aman.',
            'deskripsi_footer' => 'Artatopup adalah platform terpercaya untuk top up game dengan cepat dan kilat. Kami berkomitmen untuk memberikan layanan isi ulang game yang aman, cepat, dan handal. Dengan Artatopup, Anda dapat menikmati kemudahan top up tanpa ribet dan langsung siap digunakan kapan saja dan di mana saja. Bergabunglah dengan ribuan gamer yang telah mempercayai Artatopup untuk kebutuhan top up game mereka. Kepuasan Anda adalah prioritas kami.',
            'whatsapp' => 'https://wa.me/6285351221602',
            'cs_phone' => '6285351221602',
            'instagram' => 'https://instagram.com/codetech.id/',
            'tiktok' => 'https://tiktok.com/@codetech.id',
            'email_cs' => 'mailto:support@codetech.id',
            'community_wa' => 'https://chat.whatsapp.com/Lotwrl2O4ANAVRYxHdOMB4',
            'card_ff_image' => $cdnGi . 'cardFF.png',
            'card_login_image' => $cdnGi . 'babaji.png',
            'about_image' => $cdnCaren . 'aboutimage.png',
            'footer_image' => $cdnCaren . 'footerimage.png',
            'auth_image' => $cdnCaren . 'authimage.png',
            'bg_auth' => $cdnCaren . '046a2deab87b24dfa8e1c8a4d3be2b87.png',
            'bg_subpage' => $cdnGi . 'fcb71eecd50ed7644b65e461653497b8_11zon.png',
            'flash_icon' => $cdnGi . 'flash.webp',
            'flash_ornament' => $cdnGi . 'ornament-flashsale.png',
            'empty_box_gif' => $cdnNext . 'empty-box.gif',
            'success_gif' => $cdnGi . 'Success.gif',
            'pending_gif' => $cdnNext . '1715447817f2d-334b-4a62-93f0-aa98f6503890.gif',
            'cancel_gif' => $cdnNext . 'cancel.gif',
            'flash_sale_enabled' => '0',
            'flash_sale_ends_at' => now()->addHours(14)->toDateTimeString(),
            'about_html' => '<p>Artatopup adalah platform top up termurah di Indonesia, Kami menawarkan beberapa produk seperti Kredit Game, Voucher, serta jasa lainnya.<br>Kami selalu memberikan kenyamanan untuk Anda, maka dari itu kami selalu berinovasi untuk membuat Artatopup selalu diminati oleh masyarakat Indonesia.<br>Artatopup mempunyai visi yaitu menjadikan platform top up termurah untuk masyarakat Indonesia terutama bagi para gamers sejati.</p>',
            'terms_html' => $termsHtml,
            'privacy_html' => $termsHtml,
        ];

        foreach ($settings as $k => $v) {
            SiteSetting::create(['key' => $k, 'value' => $v]);
        }

        // 3. Hero Sliders (exact 4 banners from /v3/user/slider)
        $sliders = [
            ['title' => 'Promo Top Up Artatopup', 'image' => $cdnGi . '1797502725081_84abcf39.webp', 'target_url' => '/id/beli/mobile-legends', 'sort_order' => 1],
            ['title' => 'Semua Kebutuhan Roblox Ada Disini!!', 'image' => $cdnArta . '1764488668_6d71dbb3.webp', 'target_url' => '/id/beli/roblox-via-login', 'sort_order' => 2],
            ['title' => 'Gabung Komunitas WhatsApp Artatopup', 'image' => $cdnArta . '1764488624_a3f271bc.webp', 'target_url' => 'https://chat.whatsapp.com/Lotwrl2O4ANAVRYxHdOMB4', 'sort_order' => 3],
            ['title' => 'Join Reseller Resmi Artatopup', 'image' => $cdnArta . '1764488653_56702e7a.webp', 'target_url' => '/id/auth/register', 'sort_order' => 4],
        ];
        foreach ($sliders as $s) {
            Slider::create($s);
        }

        // 4. Categories (exact 6 tabs under Top Up Langsung)
        $catRecords = [];
        $categories = [
            ['name' => 'Game', 'slug' => 'game', 'sort_order' => 1],
            ['name' => 'Roblox', 'slug' => 'roblox', 'sort_order' => 2],
            ['name' => 'Mobile Legends', 'slug' => 'mobile-legends-cat', 'sort_order' => 3],
            ['name' => 'Free Fire', 'slug' => 'free-fire-cat', 'sort_order' => 4],
            ['name' => 'Voucher', 'slug' => 'voucher', 'sort_order' => 5],
            ['name' => 'Pulsa', 'slug' => 'pulsa', 'sort_order' => 6],
        ];
        foreach ($categories as $c) {
            $catRecords[$c['name']] = Category::create($c);
        }

        // Input schema presets
        $inputUserAndZone = [
            ['name' => 'user_id', 'label' => 'User ID', 'placeholder' => 'User ID', 'type' => 'text'],
            ['name' => 'zone_id', 'label' => 'Server', 'placeholder' => 'Server', 'type' => 'text'],
        ];
        $inputSingleId = [
            ['name' => 'user_id', 'label' => 'User ID', 'placeholder' => 'Masukkan User ID / Player ID', 'type' => 'text'],
        ];
        $inputRiotId = [
            ['name' => 'user_id', 'label' => 'Riot ID', 'placeholder' => 'Contoh: Player#SEA', 'type' => 'text'],
        ];
        $inputGenshin = [
            ['name' => 'user_id', 'label' => 'UID', 'placeholder' => 'Masukkan UID', 'type' => 'text'],
            ['name' => 'zone_id', 'label' => 'Server', 'placeholder' => 'Pilih Server', 'type' => 'select', 'options' => ['Asia', 'America', 'Europe', 'TW, HK, MO']],
        ];
        $inputRobloxUser = [
            ['name' => 'user_id', 'label' => 'Username Roblox', 'placeholder' => 'Masukkan Username Roblox (bukan Display Name)', 'type' => 'text'],
        ];
        $inputRobloxLogin = [
            ['name' => 'user_id', 'label' => 'Username / Email Roblox', 'placeholder' => 'Username atau Email Akun Roblox', 'type' => 'text'],
            ['name' => 'zone_id', 'label' => 'Password & Backup Code', 'placeholder' => 'Password + Kode Backup 2FA', 'type' => 'text'],
        ];
        $inputPhone = [
            ['name' => 'user_id', 'label' => 'Nomor Tujuan', 'placeholder' => 'Contoh: 081234567890', 'type' => 'tel'],
        ];

        $mlbbPopup = [
            'title' => 'MOHON DIBACA !!',
            'subtitle' => 'Produk ini khusus untuk akun region Indonesia',
            'region_check_label' => 'Cek Region Akun MLBB : ',
            'region_check_link_text' => 'klik di sini',
            'region_check_url' => '/id/check-region-ml',
            'regions' => [
                ['label' => 'Region Global', 'slug' => 'mobile-legends-global'],
                ['label' => 'Region Malaysia', 'slug' => 'mobile-legends-malaysia'],
                ['label' => 'Region Philippines', 'slug' => 'mobile-legends-philippines'],
                ['label' => 'Region Brazil', 'slug' => 'mobile-legends-brazil'],
                ['label' => 'Region Singapore', 'slug' => 'mobile-legends-singapore'],
                ['label' => 'Region Russia', 'slug' => 'mobile-legends-russia'],
                ['label' => 'Region Turkey', 'slug' => 'mobile-legends-turkey'],
            ],
            'footer' => 'Terima Kasih',
        ];

        $mlbbSeo = '<h1>Top Up Mobile Legends Murah – Beli Diamond MLBB</h1><p>Ingin top up Mobile Legends dengan mudah? Di <strong>Artatopup</strong>, kamu bisa memilih berbagai nominal Diamond Mobile Legends (MLBB) sesuai kebutuhan. Temukan pilihan diamond yang cocok untuk melengkapi koleksi skin favorit, mendapatkan item dalam game, dan menikmati berbagai event menarik di Mobile Legends: Bang Bang.</p><h2>Beli Diamond ML dengan Mudah</h2><p>Top up diamond ML kini lebih praktis. Pilih nominal diamond atau Weekly Diamond Pass yang tersedia di halaman ini, masukkan User ID dan Zone ID sesuai petunjuk, lalu pilih metode pembayaran yang tersedia. Pastikan data akun sudah benar sebelum menyelesaikan transaksi agar proses top up berjalan lancar.</p><h2>Pilihan Top Up Diamond Mobile Legends</h2><p>Tersedia beragam pilihan nominal Diamond Mobile Legends untuk menyesuaikan kebutuhan dan anggaran kamu. Periksa daftar produk dan harga yang tertera untuk memilih paket yang tepat. Jika tersedia, kamu juga bisa memilih Weekly Diamond Pass sebagai alternatif untuk mendapatkan bonus diamond sesuai ketentuan dalam game.</p><h2>Kenapa Top Up ML di Artatopup?</h2><p>Nikmati pengalaman membeli diamond ML dengan proses pemesanan yang praktis dan informasi harga yang jelas. Kamu dapat memilih produk, memeriksa detail pesanan, serta menyelesaikan pembayaran menggunakan metode yang tersedia pada halaman transaksi.</p><h2>Cara Top Up Mobile Legends</h2><ol><li>Buka halaman top up Mobile Legends di Artatopup.</li><li>Masukkan User ID dan Zone ID sesuai instruksi.</li><li>Pilih nominal Diamond ML atau paket yang tersedia.</li><li>Pilih metode pembayaran yang tersedia.</li><li>Periksa kembali detail pesanan dan selesaikan pembayaran.</li><li>Tunggu hingga transaksi terverifikasi dan pesanan diproses sesuai ketentuan layanan.</li></ol><p>Yuk, pilih nominal <strong>Diamond Mobile Legends</strong> yang sesuai dengan kebutuhanmu dan lakukan top up ML dengan praktis di Artatopup.</p>';

        // 5. Complete Catalog of 44 Games across all 6 categories
        $gamesData = [
            // === CATEGORY: Game (12 primary + 4 new release expandable) ===
            [
                'cat' => 'Game', 'name' => 'Mobile Legends', 'sub_name' => 'Diamonds', 'slug' => 'mobile-legends',
                'thumbnail' => $cdnArta . '1736573101h_Killua_-_MLBB_x_HxH.webp',
                'banner' => $cdnArta . '1736573115h_MLBB_x_HxH.webp',
                'guide_image' => $cdnGi . '1793042385610_73384b26.webp',
                'input_config' => $inputUserAndZone,
                'info_form' => 'Untuk menemukan User ID & Server kamu, klik profile akun game di pojok kiri atas. Contoh : 12345678 (1234)',
                'check_id_enabled' => true,
                'popup_notice' => $mlbbPopup,
                'seo_content' => $mlbbSeo,
                'service_badges' => [
                    ['name' => 'MLBB Instant', 'icon' => $diamondIcon],
                    ['name' => 'Weekly Pass', 'icon' => $wdpIcon],
                    ['name' => 'Other', 'icon' => $flameGif],
                    ['name' => 'Diamonds MLBB', 'icon' => $diamondIcon],
                ],
                'is_popular' => true, 'popular_order' => 1, 'rating_count' => 55732, 'sort_order' => 1,
            ],
            [
                'cat' => 'Game', 'name' => 'PUBG Mobile', 'sub_name' => 'UC', 'slug' => 'pubg-mobile',
                'thumbnail' => $cdnArta . '1729670917opup_-_PUBG_Mobile.webp',
                'guide_image' => $cdnGi . '1793184498644_1f7a79c9.webp',
                'input_config' => $inputSingleId,
                'info_form' => 'Untuk menemukan Character ID kamu, klik profile akun game di pojok kiri atas. Contoh : 5123456789',
                'check_id_enabled' => true,
                'service_badges' => [
                    ['name' => 'Region Indonesia', 'icon' => $ucIcon],
                    ['name' => 'Region Global', 'icon' => $ucIcon],
                ],
                'rating_count' => 14820, 'sort_order' => 2,
            ],
            [
                'cat' => 'Game', 'name' => 'Free Fire', 'sub_name' => 'Diamonds', 'slug' => 'free-fire',
                'thumbnail' => $cdnArta . '1729668359opup_-_Free_Fire.webp',
                'guide_image' => $cdnGi . '1793042392867_d4cce6f2.webp',
                'input_config' => $inputSingleId,
                'info_form' => 'Untuk menemukan Player ID Free Fire kamu, klik avatar profil di pojok kiri atas layar utama.',
                'check_id_enabled' => true,
                'service_badges' => [
                    ['name' => 'Diamonds FF', 'icon' => $diamondIcon],
                    ['name' => 'Membership', 'icon' => $flameGif],
                    ['name' => 'Level Up Pass', 'icon' => $flameGif],
                ],
                'is_popular' => true, 'popular_order' => 3, 'rating_count' => 38410, 'sort_order' => 3,
            ],
            [
                'cat' => 'Game', 'name' => 'Honor of Kings', 'sub_name' => 'Tokens', 'slug' => 'honor-of-kings',
                'thumbnail' => $cdnArta . '1729668352opup_-_Honor_of_Kings.webp',
                'input_config' => $inputSingleId,
                'info_form' => 'Buka profil Honor of Kings > Pengaturan > Lihat UID di pojok kanan atas.',
                'check_id_enabled' => true,
                'service_badges' => [
                    ['name' => 'Weekly Card HOK', 'icon' => $cdnGi . '1793047372749_ebd1c594.webp'],
                    ['name' => 'Tokens', 'icon' => $cdnGi . '1793047373573_d151a23f.webp'],
                ],
                'is_popular' => true, 'popular_order' => 8, 'rating_count' => 9420, 'sort_order' => 4,
            ],
            [
                'cat' => 'Game', 'name' => 'Magic Chess: Go Go', 'sub_name' => 'Diamonds', 'slug' => 'magic-chess-go-go',
                'thumbnail' => $cdnArta . '1741871278opup_-_Magic_Chess_Go_Go.webp',
                'input_config' => $inputUserAndZone,
                'info_form' => 'Masukkan User ID & Zone ID akun Magic Chess: Go Go kamu.',
                'check_id_enabled' => true,
                'service_badges' => [
                    ['name' => 'First Top Up', 'icon' => $cdnGi . '1793089905600_64298574.webp'],
                    ['name' => 'Weekly Card MCGG', 'icon' => $cdnGi . '1793089908451_97ee6f51.webp'],
                    ['name' => 'Diamonds', 'icon' => $diamondIcon],
                ],
                'rating_count' => 5210, 'sort_order' => 5,
            ],
            [
                'cat' => 'Game', 'name' => 'Valorant', 'sub_name' => 'Points', 'slug' => 'valorant',
                'thumbnail' => $cdnArta . '1729670950opup_-_Valorant.webp',
                'input_config' => $inputRiotId,
                'info_form' => 'Masukkan Riot ID lengkap beserta Tagline, contoh: Artatopup#IDN.',
                'check_id_enabled' => true,
                'service_badges' => [
                    ['name' => 'VP', 'icon' => $vpIcon],
                ],
                'is_popular' => true, 'popular_order' => 5, 'rating_count' => 19300, 'sort_order' => 6,
            ],
            [
                'cat' => 'Game', 'name' => 'Call of Duty Mobile', 'sub_name' => 'CP', 'slug' => 'call-of-duty-mobile',
                'thumbnail' => $cdnArta . '1729671170opup_-_Call_of_Duty_Mobile.webp',
                'input_config' => $inputSingleId,
                'info_form' => 'Masukkan OpenID akun Call of Duty Mobile Garena kamu.',
                'service_badges' => [
                    ['name' => 'CP', 'icon' => $cdnArta . '1764496087_ef62b698.webp'],
                ],
                'rating_count' => 6120, 'sort_order' => 7,
            ],
            [
                'cat' => 'Game', 'name' => 'Genshin Impact', 'sub_name' => 'Genesis Crystals', 'slug' => 'genshin-impact',
                'thumbnail' => $cdnArta . '1729670934opup_-_Genshin_Impact.webp',
                'input_config' => $inputGenshin,
                'info_form' => 'Masukkan UID Genshin Impact (pojok kanan bawah layar game) dan pilih Server yang sesuai.',
                'service_badges' => [
                    ['name' => 'Genesis Crystals', 'icon' => $cdnGi . '1793177765467_aa23fec4.webp'],
                    ['name' => 'Blessing Welkin Moon', 'icon' => $cdnGi . '1793177766995_005658e5.webp'],
                    ['name' => 'Chronal Nexus', 'icon' => $cdnGi . '1793177763776_1c56b4ea.webp'],
                ],
                'is_popular' => true, 'popular_order' => 6, 'rating_count' => 16500, 'sort_order' => 8,
            ],
            [
                'cat' => 'Game', 'name' => 'Honkai: Star Rail', 'sub_name' => 'Oneiric Shard', 'slug' => 'honkai-star-rail',
                'thumbnail' => $cdnArta . '1730532040opup_-_Honkai_Star_Rail.webp',
                'input_config' => $inputGenshin,
                'info_form' => 'Masukkan UID Honkai: Star Rail dan pilih Server akunmu.',
                'service_badges' => [
                    ['name' => 'Oneiric Shard', 'icon' => $cdnGi . '1793196646138_9f4b619e.webp'],
                    ['name' => 'Express Supply Pass', 'icon' => $cdnGi . '1793196604911_51cb66b5.webp'],
                ],
                'rating_count' => 7840, 'sort_order' => 9,
            ],
            [
                'cat' => 'Game', 'name' => 'Zenless Zone Zero', 'sub_name' => 'Monochromes', 'slug' => 'zenless-zone-zero',
                'thumbnail' => $cdnArta . '1730532018opup_-_Zenless_Zone_Zero.webp',
                'input_config' => $inputGenshin,
                'info_form' => 'Masukkan UID Zenless Zone Zero dan pilih Server akunmu.',
                'service_badges' => [
                    ['name' => 'Monochromes', 'icon' => $cdnGi . '1793200042019_6f25e2ec.webp'],
                    ['name' => 'Inter-Knot', 'icon' => $cdnGi . '1793200035002_4ec0ea62.webp'],
                ],
                'rating_count' => 5490, 'sort_order' => 10,
            ],
            [
                'cat' => 'Game', 'name' => 'Point Blank', 'sub_name' => 'PB Cash', 'slug' => 'point-blank',
                'thumbnail' => $cdnArta . '1729671245opup_-_Point_Blank.webp',
                'input_config' => $inputSingleId,
                'info_form' => 'Masukkan ID Zepetto Point Blank Indonesia Anda.',
                'service_badges' => [],
                'rating_count' => 4200, 'sort_order' => 11,
            ],
            [
                'cat' => 'Game', 'name' => 'Garena Undawn', 'sub_name' => 'RC', 'slug' => 'garena-undawn',
                'thumbnail' => $cdnArta . '1752749534opup_-_Garena_Undawn.webp',
                'input_config' => $inputSingleId,
                'info_form' => 'Masukkan Role ID Garena Undawn Anda.',
                'service_badges' => [
                    ['name' => 'RC', 'icon' => $cdnGi . '1796204710029_f93b7545.webp'],
                    ['name' => 'Membership', 'icon' => $flameGif],
                ],
                'rating_count' => 2890, 'sort_order' => 12,
            ],
            // New Releases (also expandable under Game > Selengkapnya)
            [
                'cat' => 'Game', 'name' => 'Petit Planet', 'sub_name' => 'Starberry', 'slug' => 'petit-planet',
                'thumbnail' => $cdnGi . '1797015337707_0773ef3e.webp',
                'input_config' => $inputGenshin,
                'info_form' => 'Masukkan UID Petit Planet HoYoverse Anda.',
                'service_badges' => [
                    ['name' => 'Starberry', 'icon' => $cdnGi . '1797015348322_55ff7cc7.webp'],
                    ['name' => 'Planet Nurturing Pass', 'icon' => $cdnGi . '1797015357276_a8597abc.webp'],
                ],
                'is_new_release' => true, 'new_release_order' => 1, 'rating_count' => 920, 'sort_order' => 13,
            ],
            [
                'cat' => 'Game', 'name' => 'Marvel Rivals', 'sub_name' => 'Lattice', 'slug' => 'marvel-rivals',
                'thumbnail' => $cdnGi . '1796131842941_0ffa1d24.webp',
                'input_config' => $inputSingleId,
                'info_form' => 'Masukkan UID akun Marvel Rivals Anda.',
                'service_badges' => [],
                'is_new_release' => true, 'new_release_order' => 2, 'rating_count' => 1650, 'sort_order' => 14,
            ],
            [
                'cat' => 'Game', 'name' => 'BLEACH: Soul Resonance', 'sub_name' => 'Spiritual Jade', 'slug' => 'bleach-soul-resonance',
                'thumbnail' => $cdnGi . '1796113696971_ebee3c20.webp',
                'input_config' => $inputUserAndZone,
                'info_form' => 'Masukkan UID & Server BLEACH: Soul Resonance Anda.',
                'service_badges' => [
                    ['name' => 'Premium Spiritual Jade', 'icon' => $cdnGi . '1796113698295_df84d1bb.webp'],
                    ['name' => 'Package', 'icon' => $flameGif],
                ],
                'is_new_release' => true, 'new_release_order' => 3, 'rating_count' => 1120, 'sort_order' => 15,
            ],
            [
                'cat' => 'Game', 'name' => 'Where Winds Meet', 'sub_name' => 'Echo Beads', 'slug' => 'where-winds-meet',
                'thumbnail' => $cdnGi . '1796062194009_884d27ed.webp',
                'input_config' => $inputSingleId,
                'info_form' => 'Masukkan Character UID Where Winds Meet Anda.',
                'service_badges' => [
                    ['name' => 'Echo Beads', 'icon' => $cdnGi . '1796061363810_371b144b.webp'],
                    ['name' => 'Pass', 'icon' => $flameGif],
                ],
                'is_new_release' => true, 'new_release_order' => 4, 'rating_count' => 840, 'sort_order' => 16,
            ],

            // === CATEGORY: Roblox (4 services) ===
            [
                'cat' => 'Roblox', 'name' => 'Roblox - Via Username', 'sub_name' => 'Robux', 'slug' => 'roblox-via-username',
                'thumbnail' => $cdnGi . '1797442561518_2d91eeb9.webp',
                'input_config' => $inputRobloxUser,
                'info_form' => 'Masukkan Username akun Roblox kamu dan pastikan Gamepass sudah dibuat sesuai nominal.',
                'service_badges' => [['name' => 'Robux Via Username', 'icon' => $robuxIcon]],
                'rating_count' => 18240, 'sort_order' => 1,
            ],
            [
                'cat' => 'Roblox', 'name' => 'Roblox - Via Login', 'sub_name' => 'Robux', 'slug' => 'roblox-via-login',
                'thumbnail' => $cdnGi . '1797442567297_cca7df08.webp',
                'input_config' => $inputRobloxLogin,
                'info_form' => 'Masukkan Username/Email beserta Password & Backup Code 2FA Roblox kamu.',
                'service_badges' => [['name' => 'Robux Via Login', 'icon' => $robuxIcon]],
                'is_popular' => true, 'popular_order' => 2, 'rating_count' => 24190, 'sort_order' => 2,
            ],
            [
                'cat' => 'Roblox', 'name' => 'Roblox - Gift in Game', 'sub_name' => 'Gamepass, Item', 'slug' => 'roblox-gift-in-game',
                'thumbnail' => $cdnGi . '1797442602738_35989b0c.webp',
                'input_config' => $inputRobloxUser,
                'info_form' => 'Masukkan Username Roblox untuk pengiriman Gift Gamepass / Item in-game (Blox Fruits, Fisch, dll).',
                'service_badges' => [],
                'is_popular' => true, 'popular_order' => 4, 'rating_count' => 11900, 'sort_order' => 3,
            ],
            [
                'cat' => 'Roblox', 'name' => 'Roblox - Voucher', 'sub_name' => 'Gift Card', 'slug' => 'roblox-voucher',
                'thumbnail' => $cdnGi . '1797442609276_8d5bad05.webp',
                'input_config' => $inputPhone,
                'info_form' => 'Kode Voucher Roblox Gift Card akan dikirim otomatis pada halaman invoice & WhatsApp.',
                'service_badges' => [],
                'rating_count' => 6340, 'sort_order' => 4,
            ],

            // === CATEGORY: Mobile Legends Regional (7 services) ===
            [
                'cat' => 'Mobile Legends', 'name' => 'Mobile Legends Global', 'sub_name' => 'Diamonds', 'slug' => 'mobile-legends-global',
                'thumbnail' => $cdnArta . '1741463279opup_-_Mobile_Legends_Global.webp',
                'input_config' => $inputUserAndZone,
                'info_form' => 'Khusus akun MLBB Region Global. Masukkan User ID & Zone ID.',
                'service_badges' => [
                    ['name' => 'Diamonds', 'icon' => $diamondIcon],
                    ['name' => 'Weekly Pass', 'icon' => $wdpIcon],
                    ['name' => 'Other', 'icon' => $flameGif],
                ],
                'is_popular' => true, 'popular_order' => 7, 'rating_count' => 12450, 'sort_order' => 1,
            ],
            [
                'cat' => 'Mobile Legends', 'name' => 'Mobile Legends Malaysia', 'sub_name' => 'Diamonds', 'slug' => 'mobile-legends-malaysia',
                'thumbnail' => $cdnArta . '1741464311opup_-_Mobile_Legends_Malaysia.webp',
                'input_config' => $inputUserAndZone,
                'info_form' => 'Khusus akun MLBB Region Malaysia. Masukkan User ID & Zone ID.',
                'service_badges' => [
                    ['name' => 'Other', 'icon' => $flameGif],
                    ['name' => 'Diamonds', 'icon' => $diamondIcon],
                    ['name' => 'Weekly Pass', 'icon' => $wdpIcon],
                ],
                'rating_count' => 4120, 'sort_order' => 2,
            ],
            [
                'cat' => 'Mobile Legends', 'name' => 'Mobile Legends Philippines', 'sub_name' => 'Diamonds', 'slug' => 'mobile-legends-philippines',
                'thumbnail' => $cdnArta . '1741468708opup_-_Mobile_Legends_Philippines.webp',
                'input_config' => $inputUserAndZone,
                'info_form' => 'Khusus akun MLBB Region Philippines. Masukkan User ID & Zone ID.',
                'service_badges' => [
                    ['name' => 'Other', 'icon' => $flameGif],
                    ['name' => 'Diamonds', 'icon' => $diamondIcon],
                    ['name' => 'Weekly Pass', 'icon' => $wdpIcon],
                ],
                'rating_count' => 3810, 'sort_order' => 3,
            ],
            [
                'cat' => 'Mobile Legends', 'name' => 'Mobile Legends Singapore', 'sub_name' => 'Diamonds', 'slug' => 'mobile-legends-singapore',
                'thumbnail' => $cdnArta . '1752656166opup_-_Mobile_Legends_Singapore.webp',
                'input_config' => $inputUserAndZone,
                'info_form' => 'Khusus akun MLBB Region Singapore. Masukkan User ID & Zone ID.',
                'service_badges' => [
                    ['name' => 'Diamonds', 'icon' => $diamondIcon],
                    ['name' => 'Other', 'icon' => $flameGif],
                    ['name' => 'Weekly Pass', 'icon' => $wdpIcon],
                ],
                'rating_count' => 2950, 'sort_order' => 4,
            ],
            [
                'cat' => 'Mobile Legends', 'name' => 'Mobile Legends Brazil', 'sub_name' => 'Diamonds', 'slug' => 'mobile-legends-brazil',
                'thumbnail' => $cdnArta . '1752647004opup_-_Mobile_Legends_Brazil.webp',
                'input_config' => $inputUserAndZone,
                'info_form' => 'Khusus akun MLBB Region Brazil. Masukkan User ID & Zone ID.',
                'service_badges' => [
                    ['name' => 'Other', 'icon' => $flameGif],
                    ['name' => 'Diamonds', 'icon' => $diamondIcon],
                    ['name' => 'Weekly Pass', 'icon' => $wdpIcon],
                ],
                'rating_count' => 2710, 'sort_order' => 5,
            ],
            [
                'cat' => 'Mobile Legends', 'name' => 'Mobile Legends Russia', 'sub_name' => 'Diamonds', 'slug' => 'mobile-legends-russia',
                'thumbnail' => $cdnArta . '1752664044opup_-_Mobile_Legends_Russia.webp',
                'input_config' => $inputUserAndZone,
                'info_form' => 'Khusus akun MLBB Region Russia. Masukkan User ID & Zone ID.',
                'service_badges' => [
                    ['name' => 'Diamonds', 'icon' => $diamondIcon],
                    ['name' => 'Weekly Pass', 'icon' => $wdpIcon],
                ],
                'rating_count' => 1940, 'sort_order' => 6,
            ],
            [
                'cat' => 'Mobile Legends', 'name' => 'Mobile Legends Turkey', 'sub_name' => 'Diamonds', 'slug' => 'mobile-legends-turkey',
                'thumbnail' => $cdnArta . '1752668855opup_-_Mobile_Legends_Turkey.webp',
                'input_config' => $inputUserAndZone,
                'info_form' => 'Khusus akun MLBB Region Turkey. Masukkan User ID & Zone ID.',
                'service_badges' => [
                    ['name' => 'Diamonds', 'icon' => $diamondIcon],
                    ['name' => 'Weekly Pass', 'icon' => $wdpIcon],
                    ['name' => 'Other', 'icon' => $flameGif],
                ],
                'rating_count' => 1820, 'sort_order' => 7,
            ],

            // === CATEGORY: Free Fire Regional (7 services) ===
            ['cat' => 'Free Fire', 'name' => 'Free Fire Global', 'sub_name' => 'Diamonds', 'slug' => 'free-fire-global', 'thumbnail' => $cdnGi . '1796026292964_bf5814d8.webp', 'input_config' => $inputSingleId, 'info_form' => 'Masukkan Player ID Free Fire Global.', 'service_badges' => [], 'sort_order' => 1],
            ['cat' => 'Free Fire', 'name' => 'Free Fire MY/SG', 'sub_name' => 'Diamonds', 'slug' => 'free-fire-my-sg', 'thumbnail' => $cdnGi . '1796026292964_bf5814d8.webp', 'input_config' => $inputSingleId, 'info_form' => 'Masukkan Player ID Free Fire Malaysia/Singapore.', 'service_badges' => [], 'sort_order' => 2],
            ['cat' => 'Free Fire', 'name' => 'Free Fire Philippines', 'sub_name' => 'Diamonds', 'slug' => 'free-fire-philippines', 'thumbnail' => $cdnGi . '1796026292964_bf5814d8.webp', 'input_config' => $inputSingleId, 'info_form' => 'Masukkan Player ID Free Fire Philippines.', 'service_badges' => [], 'sort_order' => 3],
            ['cat' => 'Free Fire', 'name' => 'Free Fire Thailand', 'sub_name' => 'Diamonds', 'slug' => 'free-fire-thailand', 'thumbnail' => $cdnGi . '1796026292964_bf5814d8.webp', 'input_config' => $inputSingleId, 'info_form' => 'Masukkan Player ID Free Fire Thailand.', 'service_badges' => [], 'sort_order' => 4],
            ['cat' => 'Free Fire', 'name' => 'Free Fire Bangladesh', 'sub_name' => 'Diamonds', 'slug' => 'free-fire-bangladesh', 'thumbnail' => $cdnGi . '1796026292964_bf5814d8.webp', 'input_config' => $inputSingleId, 'info_form' => 'Masukkan Player ID Free Fire Bangladesh.', 'service_badges' => [], 'sort_order' => 5],
            ['cat' => 'Free Fire', 'name' => 'Free Fire Brazil', 'sub_name' => 'Diamonds', 'slug' => 'free-fire-brazil', 'thumbnail' => $cdnGi . '1796026292964_bf5814d8.webp', 'input_config' => $inputSingleId, 'info_form' => 'Masukkan Player ID Free Fire Brazil.', 'service_badges' => [], 'sort_order' => 6],
            ['cat' => 'Free Fire', 'name' => 'Free Fire LATAM', 'sub_name' => 'Diamonds', 'slug' => 'free-fire-latam', 'thumbnail' => $cdnGi . '1796026292964_bf5814d8.webp', 'input_config' => $inputSingleId, 'info_form' => 'Masukkan Player ID Free Fire LATAM.', 'service_badges' => [], 'sort_order' => 7],

            // === CATEGORY: Voucher (3 services) ===
            [
                'cat' => 'Voucher', 'name' => 'Steam Wallet', 'sub_name' => 'Voucher Code', 'slug' => 'steam-wallet',
                'thumbnail' => $cdnArta . '1730037794opup_-_Steam_Wallet.webp',
                'input_config' => $inputPhone,
                'info_form' => 'Masukkan nomor WhatsApp aktif untuk menerima kode voucher Steam Wallet secara instan.',
                'service_badges' => [
                    ['name' => 'Steam IDR', 'icon' => $flameGif],
                    ['name' => 'Steam MYR', 'icon' => $flameGif],
                ],
                'sort_order' => 1,
            ],
            [
                'cat' => 'Voucher', 'name' => 'PUBG Mobile - Voucher', 'sub_name' => 'UC Code', 'slug' => 'pubg-mobile-voucher',
                'thumbnail' => $cdnArta . '1755805571opup_-_PUBG_Mobile_Voucher.webp',
                'input_config' => $inputPhone,
                'info_form' => 'Kode Redeem UC Midasbuy akan dikirim otomatis ke halaman invoice dan WhatsApp Anda.',
                'service_badges' => [['name' => 'UC Code', 'icon' => $ucIcon]],
                'sort_order' => 2,
            ],
            [
                'cat' => 'Voucher', 'name' => 'Redfinger Cloud Phone', 'sub_name' => 'VIP Code', 'slug' => 'redfinger-cloud-phone',
                'thumbnail' => $cdnArta . '1767862760_66cf7e28.webp',
                'input_config' => $inputPhone,
                'info_form' => 'Kode aktivasi VIP Redfinger Cloud Phone dikirim otomatis setelah pembayaran berhasil.',
                'service_badges' => [['name' => 'VIP', 'icon' => $cdnArta . '1767866756_b33e3547.webp']],
                'sort_order' => 3,
            ],

            // === CATEGORY: Pulsa (7 operators) ===
            ['cat' => 'Pulsa', 'name' => 'Telkomsel', 'sub_name' => 'Pulsa Reguler', 'slug' => 'telkomsel', 'thumbnail' => $cdnArta . '1729672023opup_-_Telkomsel.webp', 'input_config' => $inputPhone, 'info_form' => 'Masukkan nomor Telkomsel tujuan (0811/0812/0813/0821/0822/0852/0853).', 'service_badges' => [['name' => 'Pulsa Reguler', 'icon' => $flameGif]], 'sort_order' => 1],
            ['cat' => 'Pulsa', 'name' => 'by.U', 'sub_name' => 'Pulsa Reguler', 'slug' => 'by-u', 'thumbnail' => $cdnArta . '1729672040opup_-_by_U.webp', 'input_config' => $inputPhone, 'info_form' => 'Masukkan nomor by.U tujuan (0851).', 'service_badges' => [['name' => 'Pulsa Reguler', 'icon' => $flameGif]], 'sort_order' => 2],
            ['cat' => 'Pulsa', 'name' => 'Indosat', 'sub_name' => 'Pulsa Reguler', 'slug' => 'indosat', 'thumbnail' => $cdnArta . '1731221546opup_-_Indosat.webp', 'input_config' => $inputPhone, 'info_form' => 'Masukkan nomor Indosat IM3 tujuan (0814/0815/0816/0855/0856/0857/0858).', 'service_badges' => [['name' => 'Pulsa Reguler', 'icon' => $flameGif]], 'sort_order' => 3],
            ['cat' => 'Pulsa', 'name' => 'Tri', 'sub_name' => 'Pulsa Reguler', 'slug' => 'tri', 'thumbnail' => $cdnArta . '1729672092opup_-_Tri.webp', 'input_config' => $inputPhone, 'info_form' => 'Masukkan nomor Tri tujuan (0895/0896/0897/0898/0899).', 'service_badges' => [['name' => 'Pulsa Reguler', 'icon' => $flameGif]], 'sort_order' => 4],
            ['cat' => 'Pulsa', 'name' => 'XL', 'sub_name' => 'Pulsa Reguler', 'slug' => 'xl', 'thumbnail' => $cdnArta . '1729672109opup_-_XL.webp', 'input_config' => $inputPhone, 'info_form' => 'Masukkan nomor XL tujuan (0817/0818/0819/0859/0877/0878).', 'service_badges' => [], 'sort_order' => 5],
            ['cat' => 'Pulsa', 'name' => 'Axis', 'sub_name' => 'Pulsa Reguler', 'slug' => 'axis', 'thumbnail' => $cdnArta . '1729672131opup_-_Axis.webp', 'input_config' => $inputPhone, 'info_form' => 'Masukkan nomor Axis tujuan (0831/0832/0833/0838).', 'service_badges' => [], 'sort_order' => 6],
            ['cat' => 'Pulsa', 'name' => 'Smartfren', 'sub_name' => 'Pulsa Reguler', 'slug' => 'smartfren', 'thumbnail' => $cdnArta . '1729672169opup_-_Smartfren.webp', 'input_config' => $inputPhone, 'info_form' => 'Masukkan nomor Smartfren tujuan (0881-0889).', 'service_badges' => [['name' => 'Pulsa Reguler', 'icon' => $flameGif]], 'sort_order' => 7],
        ];

        $gameModels = [];
        foreach ($gamesData as $g) {
            $cat = $catRecords[$g['cat']];
            $defaultDesc = '<p>Top up ' . $g['name'] . ' termurah yang dikirim secara otomatis dengan metode pembayaran yang aman. Tersedia garansi pada setiap pembelian serta layanan pelanggan yang siap membantu 24/7. Nikmati pengalaman top up game favoritmu kapan saja dan di mana saja, hanya di Artatopup!</p>';
            $defaultSeo = '<h1>Top Up ' . $g['name'] . ' Murah & Instan di Artatopup</h1><p>Nikmati kemudahan beli ' . $g['sub_name'] . ' <strong>' . $g['name'] . '</strong> resmi, legal, dan otomatis masuk dalam hitungan detik di Artatopup. Tersedia lengkap pembayaran QRIS, E-Wallet (DANA, OVO, GoPay, ShopeePay), Virtual Account Bank, hingga Alfamart & Indomaret.</p><h2>Cara Top Up ' . $g['name'] . '</h2><ol><li>Masukkan data akun atau ID ' . $g['name'] . ' Anda dengan benar.</li><li>Pilih nominal ' . $g['sub_name'] . ' yang diinginkan.</li><li>Pilih metode pembayaran favorit Anda.</li><li>Masukkan nomor WhatsApp aktif lalu selesaikan pembayaran.</li></ol>';

            $gameModels[$g['slug']] = Game::create([
                'category_id' => $cat->id,
                'name' => $g['name'],
                'sub_name' => $g['sub_name'],
                'slug' => $g['slug'],
                'thumbnail' => $g['thumbnail'],
                'banner' => $g['banner'] ?? $cdnArta . '1736573115h_MLBB_x_HxH.webp',
                'guide_image' => $g['guide_image'] ?? $cdnGi . '1793042385610_73384b26.webp',
                'app_icon' => $appBadge,
                'description' => $g['description'] ?? $defaultDesc,
                'seo_content' => $g['seo_content'] ?? $defaultSeo,
                'input_config' => $g['input_config'],
                'info_form' => $g['info_form'],
                'check_id_enabled' => $g['check_id_enabled'] ?? false,
                'popup_notice' => $g['popup_notice'] ?? null,
                'service_badges' => $g['service_badges'] ?? [],
                'is_popular' => $g['is_popular'] ?? false,
                'popular_order' => $g['popular_order'] ?? 99,
                'is_new_release' => $g['is_new_release'] ?? false,
                'new_release_order' => $g['new_release_order'] ?? 99,
                'rating_avg' => 5.0,
                'rating_count' => $g['rating_count'] ?? 1540,
                'is_active' => true,
                'sort_order' => $g['sort_order'],
            ]);
        }

        // 6. Exact Mobile Legends Products (from /v3/user/produk & /v3/user/daftarProduk)
        $mlGame = $gameModels['mobile-legends'];

        $grpMlDiamonds = ProductGroup::create(['game_id' => $mlGame->id, 'name' => 'Diamonds MLBB', 'icon' => $diamondIcon, 'sort_order' => 1]);
        $grpMlInstant = ProductGroup::create(['game_id' => $mlGame->id, 'name' => 'MLBB Instant', 'icon' => $diamondIcon, 'sort_order' => 2]);
        $grpMlOther = ProductGroup::create(['game_id' => $mlGame->id, 'name' => 'Other', 'icon' => $flameGif, 'sort_order' => 3]);
        $grpMlWdp = ProductGroup::create(['game_id' => $mlGame->id, 'name' => 'Weekly Pass', 'icon' => $wdpIcon, 'sort_order' => 4]);

        $mlDiamondsItems = [
            ['MLID5', '5 Diamonds', 1576, 1561, 1553, 1546, true],
            ['MLID12', '12 Diamonds', 3818, 3781, 3762, 3744, true],
            ['MLID19', '19 Diamonds', 5820, 5763, 5735, 5707, false],
            ['MLID28', '28 Diamonds', 8446, 8364, 8323, 8282, false],
            ['MLID44', '44 Diamonds', 12996, 12870, 12807, 12744, true],
            ['MLID296', '296 Diamonds', 85370, 84541, 84127, 83712, true],
            ['MLID301', '301 Diamonds', 86946, 86102, 85680, 85258, true],
            ['MLID568', '568 Diamonds', 158805, 157263, 156492, 155721, true],
            ['MLID875', '875 Diamonds', 245176, 242795, 241605, 240415, true],
            ['MLID1171', '1171 Diamonds', 330545, 327336, 325731, 324127, true],
            ['MLID1443', '1443 Diamonds', 403980, 400058, 398097, 396136, true],
            ['MLID1750', '1750 Diamonds', 490351, 485590, 483210, 480829, true],
            ['MLID2010', '2010 Diamonds', 531131, 525975, 523396, 520818, true],
            ['MLID2885', '2885 Diamonds', 776306, 768769, 765001, 761232, true],
            ['MLID4020', '4020 Diamonds', 1062262, 1051949, 1046792, 1041636, true],
            ['MLID4830', '4830 Diamonds', 1283318, 1270858, 1264629, 1258399, true],
            ['MLID5705', '5705 Diamonds', 1528493, 1513653, 1506233, 1498813, true],
            ['MLID6840', '6840 Diamonds', 1814448, 1796832, 1788024, 1779216, true],
            ['MLID9660', '9660 Diamonds', 2566635, 2541716, 2529257, 2516797, true],
        ];
        foreach ($mlDiamondsItems as $idx => $it) {
            Product::create([
                'game_id' => $mlGame->id,
                'product_group_id' => $grpMlDiamonds->id,
                'pid' => $it[0],
                'name' => $it[1],
                'icon' => $diamondIcon,
                'price_member' => $it[2],
                'price_silver' => $it[3],
                'price_gold' => $it[4],
                'price_pro' => $it[5],
                'is_active' => $it[6],
                'is_flash_sale' => $it[0] === 'MLID296',
                'original_price' => $it[0] === 'MLID296' ? 92000 : null,
                'flash_sale_stock' => $it[0] === 'MLID296' ? 50 : null,
                'flash_sale_sold' => $it[0] === 'MLID296' ? 37 : 0,
                'sort_order' => $idx + 1,
            ]);
        }

        $mlInstantItems = [
            ['MLID5_S2', '5 Diamonds', 1606, 1591, 1583, 1575],
            ['MLID12_S2', '12 Diamonds (11 + 1 Bonus)', 3738, 3702, 3684, 3666],
            ['MLID19_S2', '19 Diamonds (17 + 2 Bonus)', 5783, 5727, 5699, 5671],
            ['MLID28_S2', '28 Diamonds (25 + 3 Bonus)', 8537, 8454, 8413, 8371],
            ['MLID44_S2', '44 Diamonds (40 + 4 Bonus)', 12630, 12508, 12446, 12385],
            ['MLID59_S2', '59 Diamonds (53 + 6 Bonus)', 16897, 16733, 16651, 16569],
            ['MLID85_S2', '85 Diamonds (77 + 8 Bonus)', 24184, 23949, 23832, 23714],
            ['MLID170_S2', '170 Diamonds (154 + 16 Bonus)', 48638, 48166, 47930, 47693],
            ['MLID240_S2', '240 Diamonds (217 + 23 Bonus)', 69445, 68771, 68434, 68097],
        ];
        foreach ($mlInstantItems as $idx => $it) {
            Product::create([
                'game_id' => $mlGame->id,
                'product_group_id' => $grpMlInstant->id,
                'pid' => $it[0],
                'name' => $it[1],
                'icon' => $diamondIcon,
                'price_member' => $it[2],
                'price_silver' => $it[3],
                'price_gold' => $it[4],
                'price_pro' => $it[5],
                'sort_order' => $idx + 1,
            ]);
        }

        $mlOtherItems = [
            ['MLID_WEB', 'Weekly Elite Bundle', 16242, null],
            ['MLID_FT50', '50 + 50 Diamonds (First Top Up)', 16253, $chestIcon],
            ['MLID_FT150', '150 + 150 Diamonds (First Top Up)', 48483, $chestIcon],
            ['MLID_MEB', 'Monthly Epic Bundle', 80518, null],
            ['MLID_FT250', '250 + 250 Diamonds (First Top Up)', 80815, $chestIcon],
            ['MLID_TWP', 'Twilight Pass', 160614, $twilightIcon],
            ['MLID_FT500', '500 + 500 Diamonds (First Top Up)', 162462, $chestIcon],
        ];
        foreach ($mlOtherItems as $idx => $it) {
            $base = $it[2];
            Product::create([
                'game_id' => $mlGame->id,
                'product_group_id' => $grpMlOther->id,
                'pid' => $it[0],
                'name' => $it[1],
                'icon' => $it[3],
                'price_member' => $base,
                'price_silver' => (int) round($base * 0.99),
                'price_gold' => (int) round($base * 0.985),
                'price_pro' => (int) round($base * 0.98),
                'sort_order' => $idx + 1,
            ]);
        }

        $mlWdpItems = [
            ['MLID_WDP1', 'WDP x1', 30553, 1],
            ['MLID_WDP2', 'Weekly Diamond Pass x2', 61750, 2],
            ['MLID_WDP3', 'Weekly Diamond Pass x3', 92612, 3],
            ['MLID_WDP4', 'Weekly Diamond Pass x4', 123474, 4],
            ['MLID_WDP5', 'Weekly Diamond Pass x5', 154336, 5],
        ];
        foreach ($mlWdpItems as $idx => $it) {
            $base = $it[2];
            Product::create([
                'game_id' => $mlGame->id,
                'product_group_id' => $grpMlWdp->id,
                'pid' => $it[0],
                'name' => $it[1],
                'icon' => $wdpIcon,
                'price_member' => $base,
                'price_silver' => (int) round($base * 0.99),
                'price_gold' => (int) round($base * 0.985),
                'price_pro' => (int) round($base * 0.98),
                'reward_points' => $it[3],
                'is_flash_sale' => $it[0] === 'MLID_WDP1',
                'original_price' => $it[0] === 'MLID_WDP1' ? 33500 : null,
                'flash_sale_stock' => $it[0] === 'MLID_WDP1' ? 100 : null,
                'flash_sale_sold' => $it[0] === 'MLID_WDP1' ? 82 : 0,
                'sort_order' => $idx + 1,
            ]);
        }

        // 7. Seed rich authentic product nominals for ALL remaining 43 games!
        foreach ($gameModels as $slug => $game) {
            if ($slug === 'mobile-legends') {
                continue;
            }

            $prefix = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $slug), 0, 5)) . $game->id;

            if ($game->category->name === 'Pulsa') {
                $grp = ProductGroup::create(['game_id' => $game->id, 'name' => 'Pulsa Reguler', 'icon' => $flameGif, 'sort_order' => 1]);
                $nominals = [
                    ['Pulsa 5.000', 6350],
                    ['Pulsa 10.000', 11250],
                    ['Pulsa 15.000', 16100],
                    ['Pulsa 20.000', 20950],
                    ['Pulsa 25.000', 25800],
                    ['Pulsa 50.000', 50450],
                    ['Pulsa 100.000', 99800],
                ];
                foreach ($nominals as $i => $n) {
                    Product::create([
                        'game_id' => $game->id,
                        'product_group_id' => $grp->id,
                        'pid' => $prefix . '_' . ($i + 1),
                        'name' => $n[0],
                        'icon' => $flameGif,
                        'price_member' => $n[1],
                        'price_silver' => $n[1] - 100,
                        'price_gold' => $n[1] - 200,
                        'price_pro' => $n[1] - 300,
                        'sort_order' => $i + 1,
                    ]);
                }
            } elseif (str_starts_with($slug, 'roblox')) {
                $grp = ProductGroup::create(['game_id' => $game->id, 'name' => 'Robux Instant', 'icon' => $robuxIcon, 'sort_order' => 1]);
                $nominals = [
                    ['80 Robux', 14500],
                    ['160 Robux', 28900],
                    ['240 Robux', 42800],
                    ['400 Robux', 68500],
                    ['800 Robux', 134000],
                    ['900 Robux', 149500],
                    ['1700 Robux', 278000],
                    ['4500 Robux', 689000],
                    ['10000 Robux', 1490000],
                ];
                foreach ($nominals as $i => $n) {
                    Product::create([
                        'game_id' => $game->id,
                        'product_group_id' => $grp->id,
                        'pid' => $prefix . '_RBX' . ($i + 1),
                        'name' => $n[0],
                        'icon' => $robuxIcon,
                        'price_member' => $n[1],
                        'price_silver' => (int) round($n[1] * 0.99),
                        'price_gold' => (int) round($n[1] * 0.985),
                        'price_pro' => (int) round($n[1] * 0.98),
                        'is_flash_sale' => ($slug === 'roblox-via-login' && $i === 3),
                        'original_price' => ($slug === 'roblox-via-login' && $i === 3) ? 75000 : null,
                        'flash_sale_stock' => ($slug === 'roblox-via-login' && $i === 3) ? 60 : null,
                        'flash_sale_sold' => ($slug === 'roblox-via-login' && $i === 3) ? 49 : 0,
                        'sort_order' => $i + 1,
                    ]);
                }
            } elseif (str_starts_with($slug, 'free-fire')) {
                $grpD = ProductGroup::create(['game_id' => $game->id, 'name' => 'Diamonds FF', 'icon' => $diamondIcon, 'sort_order' => 1]);
                $grpM = ProductGroup::create(['game_id' => $game->id, 'name' => 'Membership', 'icon' => $flameGif, 'sort_order' => 2]);
                $ffItems = [
                    ['5 Diamonds', 900], ['12 Diamonds', 1900], ['50 Diamonds', 7200],
                    ['70 Diamonds', 9500], ['140 Diamonds', 18800], ['355 Diamonds', 46900],
                    ['720 Diamonds', 93500], ['1450 Diamonds', 187000], ['3640 Diamonds', 465000],
                ];
                foreach ($ffItems as $i => $n) {
                    Product::create([
                        'game_id' => $game->id,
                        'product_group_id' => $grpD->id,
                        'pid' => $prefix . '_D' . ($i + 1),
                        'name' => $n[0],
                        'icon' => $diamondIcon,
                        'price_member' => $n[1],
                        'price_silver' => (int) round($n[1] * 0.99),
                        'price_gold' => (int) round($n[1] * 0.985),
                        'price_pro' => (int) round($n[1] * 0.98),
                        'is_flash_sale' => ($slug === 'free-fire' && $i === 4),
                        'original_price' => ($slug === 'free-fire' && $i === 4) ? 21500 : null,
                        'flash_sale_stock' => ($slug === 'free-fire' && $i === 4) ? 80 : null,
                        'flash_sale_sold' => ($slug === 'free-fire' && $i === 4) ? 64 : 0,
                        'sort_order' => $i + 1,
                    ]);
                }
                foreach ([['Membership Mingguan', 27500], ['Membership Bulanan', 81500], ['BP Card', 43200]] as $i => $m) {
                    Product::create([
                        'game_id' => $game->id,
                        'product_group_id' => $grpM->id,
                        'pid' => $prefix . '_M' . ($i + 1),
                        'name' => $m[0],
                        'icon' => $wdpIcon,
                        'price_member' => $m[1],
                        'price_silver' => (int) round($m[1] * 0.99),
                        'price_gold' => (int) round($m[1] * 0.985),
                        'price_pro' => (int) round($m[1] * 0.98),
                        'sort_order' => $i + 1,
                    ]);
                }
            } else {
                $itemIcon = match ($slug) {
                    'pubg-mobile', 'pubg-mobile-voucher' => $ucIcon,
                    'valorant' => $vpIcon,
                    'genshin-impact' => $cdnGi . '1793177765467_aa23fec4.webp',
                    'honkai-star-rail' => $cdnGi . '1793196646138_9f4b619e.webp',
                    'zenless-zone-zero' => $cdnGi . '1793200042019_6f25e2ec.webp',
                    'honor-of-kings' => $cdnGi . '1793047373573_d151a23f.webp',
                    default => $diamondIcon,
                };
                $grp = ProductGroup::create(['game_id' => $game->id, 'name' => $game->sub_name, 'icon' => $itemIcon, 'sort_order' => 1]);
                $tiers = [
                    ['60 ' . $game->sub_name, 14500],
                    ['120 ' . $game->sub_name, 28500],
                    ['300 + 25 ' . $game->sub_name, 72000],
                    ['600 + 60 ' . $game->sub_name, 142000],
                    ['980 + 110 ' . $game->sub_name, 229000],
                    ['1980 + 260 ' . $game->sub_name, 449000],
                    ['3280 + 600 ' . $game->sub_name, 729000],
                    ['6480 + 1600 ' . $game->sub_name, 1445000],
                ];
                if (str_starts_with($slug, 'mobile-legends-')) {
                    $tiers = [
                        ['22 Diamonds (20 + 2 Bonus)', 6200],
                        ['56 Diamonds (51 + 5 Bonus)', 15200],
                        ['112 Diamonds (102 + 10 Bonus)', 29900],
                        ['223 Diamonds (203 + 20 Bonus)', 59500],
                        ['336 Diamonds (305 + 31 Bonus)', 88900],
                        ['570 Diamonds (518 + 52 Bonus)', 149000],
                        ['1163 Diamonds (1057 + 106 Bonus)', 298000],
                        ['Weekly Diamond Pass', 29500],
                    ];
                }
                foreach ($tiers as $i => $n) {
                    Product::create([
                        'game_id' => $game->id,
                        'product_group_id' => $grp->id,
                        'pid' => $prefix . '_' . ($i + 1),
                        'name' => $n[0],
                        'icon' => $itemIcon,
                        'price_member' => $n[1],
                        'price_silver' => (int) round($n[1] * 0.99),
                        'price_gold' => (int) round($n[1] * 0.985),
                        'price_pro' => (int) round($n[1] * 0.98),
                        'sort_order' => $i + 1,
                    ]);
                }
            }
        }

        // 8. All 18 Payment Methods (exact from /v3/user/pembayaran + Saldo)
        $payments = [
            ['Saldo', 'SALDO', 'Saldo', 'https://is3.cloudhost.id/nextopupcdn/p/wallet.gif', 0, 0, 0, 'Saldo terpotong', false, true],
            ['QRIS & E-Wallet', 'QRIS', 'QRIS', $cdnArta . '1764489778_c19f38ac.webp', 1, 0, 100, 'Dicek Otomatis', false, false],
            ['QRIS & E-Wallet', 'OVO', 'OVO', $cdnArta . '1751614685OVO.webp', 1, 0, 1000, 'Dicek Otomatis', false, false],
            ['QRIS & E-Wallet', 'DANA', 'DANA', $cdnArta . '1752646841DANA.webp', 1, 0, 1000, 'Dicek Otomatis', false, false],
            ['QRIS & E-Wallet', 'SHOPEEPAY', 'ShopeePay', $cdnArta . '1751613526ShopeePay.webp', 1, 0, 1000, 'Dicek Otomatis', false, false],
            ['QRIS & E-Wallet', 'GOPAY', 'GoPay', $cdnArta . '1751615048GoPay.webp', 1, 0, 1000, 'Dicek Otomatis', false, false],
            ['Retail', 'ALFAMART', 'Alfamart', $cdnArta . '1751615722Alfamart.webp', 0, 5000, 10000, 'Dicek Otomatis', false, false],
            ['Retail', 'INDOMARET', 'Indomaret', $cdnArta . '1751615759Indomaret.webp', 0, 5000, 10000, 'Dicek Otomatis', false, false],
            ['Virtual Account', 'BCA_VA', 'BCA VA', $cdnArta . '1751612097BCA.webp', 0, 2000, 10000, 'Dicek Otomatis', true, false],
            ['Virtual Account', 'BRI_VA', 'BRI VA', $cdnArta . '1751612450BRI.webp', 0, 3000, 10000, 'Dicek Otomatis', false, false],
            ['Virtual Account', 'BNI_VA', 'BNI VA', $cdnArta . '1751612568BNI.webp', 0, 3000, 10000, 'Dicek Otomatis', false, false],
            ['Virtual Account', 'PERMATA_VA', 'Permata VA', $cdnArta . '1751611128Bank_Permata.webp', 0, 3000, 10000, 'Dicek Otomatis', false, false],
            ['Virtual Account', 'MANDIRI_VA', 'Mandiri VA', $cdnArta . '1751612674Mandiri.webp', 0, 3000, 10000, 'Dicek Otomatis', false, false],
            ['Virtual Account', 'DANAMON_VA', 'Danamon VA', $cdnArta . '1751611819Danamon.webp', 0, 3000, 10000, 'Dicek Otomatis', false, false],
            ['Virtual Account', 'BNC_VA', 'BNC VA', $cdnArta . '1751612235BNC.webp', 0, 2000, 10000, 'Dicek Otomatis', true, false],
            ['Virtual Account', 'BSI_VA', 'BSI VA', $cdnArta . '1751612703BSI.webp', 0, 3000, 10000, 'Dicek Otomatis', false, false],
            ['Virtual Account', 'CIMB_VA', 'CIMB VA', $cdnArta . '1751609954CIMB_Niaga.webp', 0, 3000, 10000, 'Dicek Otomatis', false, false],
            ['Virtual Account', 'SEABANK_VA', 'SeaBank VA', $cdnArta . '1751611354SeaBank.webp', 0, 3000, 10000, 'Dicek Otomatis', false, false],
        ];

        $qrisMethod = null;
        foreach ($payments as $idx => $pm) {
            $created = PaymentMethod::create([
                'group_name' => $pm[0],
                'code' => $pm[1],
                'name' => $pm[2],
                'logo' => $pm[3],
                'fee_percent' => $pm[4],
                'fee_flat' => $pm[5],
                'min_amount' => $pm[6],
                'info' => $pm[7],
                'is_maintenance' => $pm[8],
                'requires_login' => $pm[9],
                'sort_order' => $idx + 1,
            ]);
            if ($pm[1] === 'QRIS') {
                $qrisMethod = $created;
            }
        }

        // 9. Promo Codes (shown in "Pakai Promo Yang Tersedia" & manual input)
        PromoCode::create([
            'code' => 'ARTAHEMAT',
            'title' => 'Diskon Spesial Artatopup 5%',
            'description' => 'Potongan 5% hingga Rp 10.000 untuk semua game minimal belanja Rp 15.000',
            'discount_type' => 'percent',
            'discount_value' => 5,
            'max_discount' => 10000,
            'min_purchase' => 15000,
            'quota' => 500,
            'used_count' => 142,
            'is_public' => true,
            'expires_at' => now()->addMonths(3),
        ]);
        PromoCode::create([
            'code' => 'WDPDISKON',
            'title' => 'Potongan Rp 2.000 Weekly Pass',
            'description' => 'Diskon langsung Rp 2.000 minimal transaksi Rp 25.000',
            'discount_type' => 'flat',
            'discount_value' => 2000,
            'min_purchase' => 25000,
            'quota' => 300,
            'used_count' => 89,
            'is_public' => true,
            'expires_at' => now()->addMonths(2),
        ]);
        PromoCode::create([
            'code' => 'NEWGAMER',
            'title' => 'Promo Pengguna Baru Rp 1.000',
            'description' => 'Potongan Rp 1.000 untuk transaksi mulai Rp 3.000',
            'discount_type' => 'flat',
            'discount_value' => 1000,
            'min_purchase' => 3000,
            'quota' => 1000,
            'used_count' => 312,
            'is_public' => true,
            'expires_at' => now()->addMonths(6),
        ]);

        // 10. Exact Reviews (from /v3/user/metaProduk + cross-game reviews)
        $mlReviews = [
            ['628***38165****', '5 Diamonds', 5, 'bagus', '23 Dec 2026, 08:12:35'],
            ['628***25637****', '19 Diamonds (17 + 2 Bonus)', 5, '', '18 Dec 2026, 10:28:41'],
            ['628***71738****', 'WDP x1', 5, '', '26 Nov 2026, 05:06:38'],
            ['628***962094****', '150 + 150 Diamonds (First Top Up)', 5, '', '17 Nov 2026, 04:06:43'],
            ['628***10295****', '5 Diamonds', 5, 'sangat mantap dan cepat', '11 Nov 2026, 09:00:50'],
        ];
        foreach ($mlReviews as $r) {
            Review::create([
                'game_id' => $mlGame->id,
                'masked_phone' => $r[0],
                'product_name' => $r[1],
                'rating' => $r[2],
                'comment' => $r[3],
                'reviewed_label' => $r[4],
            ]);
        }

        $otherReviews = [
            ['free-fire', '628***44192****', '3640 Diamonds', 'proses masuk gak sampai 5 detik mantap!', '26 Dec 2026, 20:21:10'],
            ['free-fire', '628***89102****', 'Membership Mingguan', 'harga paling murah se-indonesia', '26 Dec 2026, 19:38:04'],
            ['roblox-via-login', '628***51209****', '800 Robux', 'amanah banget admin fast respon', '25 Dec 2026, 15:40:12'],
            ['valorant', '628***77412****', '600 + 60 Points', 'langsung masuk buat beli skin kuronami!', '24 Dec 2026, 21:15:30'],
            ['pubg-mobile', '628***33180****', '300 + 25 UC', 'mantap langsung kebeli royale pass', '24 Dec 2026, 18:02:19'],
            ['genshin-impact', '628***61029****', '300 + 25 Genesis Crystals', 'welkin & crystal termurah!', '23 Dec 2026, 11:45:00'],
            ['honor-of-kings', '628***90124****', '120 Tokens', 'cepat kilat recommended', '22 Dec 2026, 14:19:55'],
        ];
        foreach ($otherReviews as $or) {
            if (isset($gameModels[$or[0]])) {
                Review::create([
                    'game_id' => $gameModels[$or[0]]->id,
                    'masked_phone' => $or[1],
                    'product_name' => $or[2],
                    'rating' => 5,
                    'comment' => $or[3],
                    'reviewed_label' => $or[4],
                ]);
            }
        }

        // 11. Seed 10 Recent Transactions (matching /v3/user/pesananTerakhir!)
        $seedOrders = [
            ['ORDER20261264OZR4L', 'free-fire', '3640 Diamonds', 'paid', '2026-12-26 20:20:24'],
            ['ORDER20261213NFB2H', 'free-fire', 'Membership Mingguan', 'success', '2026-12-26 19:37:24'],
            ['ORDER20261262OKDYL', 'free-fire', 'Membership Bulanan', 'success', '2026-12-26 19:16:24'],
            ['ORDER20261237IBLMZ', 'free-fire', '3640 Diamonds', 'success', '2026-12-26 18:52:54'],
            ['ORDER2026158977FJY', 'free-fire', '50 Diamonds', 'success', '2026-12-26 18:48:01'],
            ['ORDER20261515PP2PD', 'free-fire', '50 Diamonds', 'success', '2026-12-26 18:48:01'],
            ['ORDER20261291K9Q7Z', 'free-fire', '50 Diamonds', 'success', '2026-12-26 18:11:24'],
            ['ORDER2026172655E7L', 'roblox-via-username', '900 Robux', 'pending', '2026-12-26 17:26:55'],
            ['ORDER20261200SQI23', 'mobile-legends', 'WDP x1', 'success', '2026-12-26 17:02:24'],
            ['ORDER20261103VKJ8M', 'mobile-legends-global', '22 Diamonds (20 + 2 Bonus)', 'success', '2026-12-26 16:52:33'],
        ];

        foreach ($seedOrders as $so) {
            $gModel = $gameModels[$so[1]];
            $pModel = Product::where('game_id', $gModel->id)->where('name', $so[2])->first()
                ?? Product::where('game_id', $gModel->id)->first();
            $fee = $qrisMethod->calculateFee($pModel->price_member);
            Order::create([
                'invoice_number' => $so[0],
                'game_id' => $gModel->id,
                'product_id' => $pModel->id,
                'payment_method_id' => $qrisMethod->id,
                'target_user_id' => '184920312',
                'target_zone_id' => '2941',
                'target_nickname' => 'ArtaPlayerID',
                'whatsapp' => '6281298765432',
                'price' => $pModel->price_member,
                'fee' => $fee,
                'total_amount' => $pModel->price_member + $fee,
                'payment_reference' => '00020101021226610014ID.CO.ARTATOPUP.WWW01189360091532948102930303UMI5204581553033605802ID5909ARTATOPUP6007JAKARTA',
                'sn' => $so[3] === 'success' ? 'SN-' . strtoupper(substr(md5($so[0]), 0, 12)) : null,
                'status' => $so[3],
                'paid_at' => in_array($so[3], ['paid', 'success']) ? $so[4] : null,
                'completed_at' => $so[3] === 'success' ? $so[4] : null,
                'expires_at' => now()->addHours(3),
                'created_at' => $so[4],
                'updated_at' => $so[4],
            ]);
        }
    }
}
