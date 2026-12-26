# DESIGN.md — Artatopup (`https://artatopup.id/id`) 1:1 Specification

Generated via the **Perfect Web Clone** evidence-first pipeline from live DOM, CSS cascade, and API payload inspection.

## 1. Color System & CSS Variables
```css
:root {
  --primary: #2979FF;
  --secondary: #2979FF;
  --third: #1d2026;
  --bg-primary: #13161c;
  --bg-secondary: #1a222c;
  --bg-opacity: #1a222cbb;
  --text-primary: #ffffff;
  --text-secondary: #94a3b8;
  --card-primary: #393e47;
  --card-secondary: #313c4c;
  --border-primary: rgba(49, 60, 76, 0.42); /* #313c4c6b */
  --radius: 0.625rem; /* 10px */
}
```

## 2. Typography
- Primary Font: `'Geometria', 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif`
- Base body text: `#ffffff` on `#13161c`, line-height `1.5`.

## 3. Route Architecture
- `/id` (and `/` redirect) — Beranda (Hero 3:1 Slider + Auth CTA, Flash Sale, Paling Banyak Dicari, Baru Dirilis, Top Up Langsung category tabs & search, Value Props)
- `/id/beli/{slug}` — 3-Column Game Top-Up Order Page + `MOHON DIBACA !!` notice modal + Sticky Checkout Bar
- `/id/invoice/{invoice}` — Invoice & QRIS / VA / Retail Payment Instructions + Auto/Simulated Verification + Review Form
- `/id/check-transaction` — Cek Transaksi + 10 Transaksi Terbaru Live Table
- `/id/services` — Daftar Layanan (8-column 4-Tier Price List: PID, Kategori, Layanan, Harga, Harga Silver, Harga Gold, Harga Pro, Status)
- `/id/check-region-ml` — Cek Region Akun Mobile Legends
- `/id/calculator/win-rate` — Kalkulator Win Rate MLBB
- `/id/calculator/magic-wheel` — Kalkulator Magic Wheel MLBB (Slider 0..199)
- `/id/calculator/zodiac` — Kalkulator Zodiac MLBB (Slider 0..99)
- `/id/reviews` — Semua Ulasan (Filterable by Game)
- `/id/auth/login` & `/id/auth/register` — Full-bleed cosmic split-card frosted glass Auth (Navbar hidden, Footer shown)
- `/id/dashboard` — Member Area (Saldo Artatopup, Top Up Saldo, Upgrade Level Reseller, Riwayat Pesanan)
- `/id/admin` — Admin Panel (Kelola Flash Sale, Game, Produk & Harga, Kode Promo, Pesanan)
- `/id/about`, `/id/privacy-policy`, `/id/terms-and-conditions`, `/id/support`, `/id/support/faq`, `/id/news`, `/id/minigames`, `/id/products`
