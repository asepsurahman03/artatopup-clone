---
name: perfect-web-clone
description: Deterministic 1:1 live website cloning workflow adapted from open-source GitHub Agent Skills (ericshang98/perfect-web-clone-skill, braxtonROSE4/clone-any-website, and firecrawl-website-design-clone). Extracts real DOM structure, computed CSS custom properties, typography, API payloads, and CDN media URLs from a live site, compiles DESIGN.md, builds full-stack interactive replicas, and verifies visual parity in a real browser.
---

# Perfect Web Clone Skill (1:1 Evidence-First Pipeline)

Never eyeball or guess a target website from memory. Treat the live website as a queryable ground-truth database and execute these 6 deterministic phases:

## Phase 1 — Runtime Extraction (`extract`)
1. **Live Browser Audit**: Open the target URL in Chromium / Chrome DevTools at desktop (`1440x900`) and mobile (`390x844`) viewports. Respect all anti-bot / CAPTCHA boundaries (never bypass or solve challenges).
2. **Computed Token Harvesting**: Query `:root` and `<html>` / `<body>` computed styles for exact CSS variables (`--primary`, `--bg-primary`, `--bg-secondary`, `--card-primary`, `--border-primary`, `--radius`), `@font-face` declarations, and exact pixel metrics (header rows, card aspect ratios, grid column counts).
3. **API & Asset Harvesting**: Record XHR/Fetch response schemas (settings, sliders, categories, product matrices, pricing tiers, payment gateways, reviews) and real CDN `src` URLs for logos, banners, thumbnails, currency badges, and decorative illustrations.
4. **Interactive State Capture**: Open and screenshot stateful overlays (language switcher, live search modal, app drawer, popovers, notice modals, payment selector dialogs, sticky checkout bars).

## Phase 2 — Design Contract (`DESIGN.md`)
Compile all harvested tokens, route maps, component anatomy, state machines, and asset URLs into `DESIGN.md` at the repository root as the single source of truth before writing UI code.

## Phase 3 — Full-Stack Schema & Real Data Seeding (`seed`)
1. Mirror the target API data structures in relational tables (`categories`, `games`, `product_groups`, `products` with multi-tier pricing, `payment_methods` with percentage/flat fees and maintenance flags, `promo_codes`, `orders`, `reviews`, `sliders`, `site_settings`).
2. Seed 100% real catalog titles, slugs, pricing tiers, descriptions, and real CDN media URLs with graceful fallbacks.

## Phase 4 — Section-by-Section Component Assembly (`assemble`)
1. Bind the exact CSS custom properties on `:root` / `<html>` and load matching geometric typography (`Geometria` / geometric sans fallback).
2. Build shared shell components (two-row sticky header, modals, popovers, footer payment marquee, mascot illustration).
3. Build every primary and secondary route with complete interactive logic (no dead links, no static dummy forms):
   - Homepage (`/{locale}`): Hero 3:1 Swiper/carousel + 28% Auth CTA card, Flash Sale countdown, Trending (`Paling Banyak Dicari!`), New Releases (`Baru Dirilis!`), `Top Up Langsung` filter pills + live search + `3:4` hover-animated game grids, Value Prop banner.
   - Game Order Page (`/{locale}/beli/{slug}`): Regional notice modal, 3-column desktop layout (Reviews sidebar | Cover header + ID validation + 3-col patterned nominal cards + Payment fee calculator modal + Promo modal + Phone checkout + Sticky bottom bar | Recommendations sidebar) + collapsible SEO article.
   - Live Invoice Page (`/{locale}/invoice/{invoice}`): Real-time countdown, QRIS / Virtual Account / Retail payment code, copy buttons, status badge, and payment simulation / review submission.
   - Utility & Account Pages: `check-transaction`, `services` (4-tier price list), `check-region-ml`, MLBB Calculators (`win-rate`, `magic-wheel`, `zodiac`), `reviews`, split-screen `auth/login` & `auth/register`, Member Saldo dashboard, and Admin management panel.

## Phase 5 — Browser Visual Diff & Functional QA (`verify`)
1. Boot the local server and inspect every route in a real browser.
2. Compare live rendered screenshots against the captured reference screenshots from Phase 1 (colors, spacing, aspect ratios, borders, hover states, modals).
3. Execute an end-to-end transaction flow (search -> select game -> enter ID -> pick nominal -> pick payment -> apply promo -> checkout -> view invoice -> check transaction).

## Phase 6 — Iterative Repair (`repair`)
Fix any layout shift, missing image, broken route, console error, or responsive overflow before marking ready for user review.
