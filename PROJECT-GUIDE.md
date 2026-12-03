# Partasgen Contracting Website — Developer & Structure Guide

Complete architecture reference so you can edit content, swap images, change styles, or add pages yourself anytime without needing assistance.

---

## 1. Technology Stack
- **Backend Framework:** Laravel 12 (PHP)
- **Templating Engine:** Blade (`.blade.php` files in `resources/views/`)
- **Languages Supported:**
  - **English (LTR):** `/` and standard routes (`/about`, `/services`, `/contact`, etc.)
  - **Arabic (RTL):** `/ar` and `/ar/*` routes (`/ar/about-us`, `/ar/services`, `/ar/contact`, etc.)
- **How to run locally:**
  ```powershell
  php -S 127.0.0.1:8000 -t public
  ```
  After editing any `.blade.php` template, clear view cache if changes don't appear immediately:
  ```powershell
  php artisan view:clear
  ```

---

## 2. Top-Level Folder Map

```
Partasgen Website/
├── routes/
│   └── web.php                        # All website URLs (English, Arabic, Sitemap, API)
├── app/Http/Controllers/
│   └── SiteController.php             # Controls which Blade view or dynamic subpage loads for each URL
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php              # Standalone chrome layout (kept available for standalone custom templates)
│   │   └── inner.blade.php            # Active Master Layout: Official BEC stylesheets/fonts/scripts + Partasgen Header, Footer & WhatsApp
│   ├── partials/
│   │   ├── bec-header.blade.php       # Official Navbar (transparent-to-white sticky bar, bilingual EN/AR toggle, search, portals)
│   │   ├── bec-footer.blade.php       # Official Golden Footer, Riyadh National Address (REMA8647), WhatsApp (+966539108642) & Back-to-Top
│   │   └── seo-head.blade.php         # Favicons, OpenGraph social tags, Google Organization JSON-LD schema
│   └── pages/
│       ├── home.blade.php             # English Homepage (`/`) using official BEC Swiper/Splide sections + Partasgen gold theme & local images
│       ├── home-ar.blade.php          # Arabic Homepage (`/ar`) RTL mirror of official BEC sections + Partasgen gold theme & local images
│       ├── about.blade.php            # English About page (`/about`)
│       ├── services.blade.php         # English Services page (`/services`)
│       ├── divisions.blade.php        # English Divisions page (`/divisions`)
│       ├── projects.blade.php         # English Projects page (`/projects-main`)
│       ├── sustainability.blade.php   # English Sustainability page (`/sustainability`)
│       ├── news.blade.php             # English News/Awards page (`/news`)
│       ├── careers.blade.php          # English Careers page (`/careers`)
│       ├── contact.blade.php          # English Contact page (`/contact`)
│       └── dynamic.blade.php          # Wrapper template for all subpages & Arabic `/ar/*` inner pages
├── public/
│   ├── assets/
│   │   ├── css/
│   │   │   ├── pg-chrome.css          # Header, Footer, Mobile Drawer, Search, WhatsApp, Back-to-Top styling
│   │   │   └── bec-home.css           # Homepage Hero slider, Overview, Services, Projects, Media, Clients CSS
│   │   ├── bec/                       # Theme CSS/fonts/JS used by Inner Pages & official Lato/Frutiger font files
│   │   │   ├── css/fonts/lato.css
│   │   │   ├── css/fonts/frutiger.min.css
│   │   │   ├── css/global.min.css
│   │   │   ├── css/global_ar.css
│   │   │   └── fonts/                 # Self-hosted Lato & FrutigerLTArabic `.woff2` font files
│   │   └── images/
│   │       ├── home/                  # All 20 localized Hero, Overview, Service & Media homepage photos
│   │       ├── icons/                 # UI SVG icons (`arabic-lang.svg`, `sustainable-materials.svg`, etc.)
│   │       ├── icons/gold/            # 47 gold-themed SVG icons swapped automatically onto inner pages
│   │       ├── logo-original.png      # Full-color transparent Partasgen logo (used on scrolled header & footer)
│   │       ├── logo-white.png         # Pure white transparent Partasgen logo (used on dark hero header & mobile menu)
│   │       ├── hom-prjbg-gold.webp    # Gold background texture for Homepage Projects section
│   │       └── footer-bg-gold.webp    # Gold footer wave background
│   ├── site.webmanifest               # Web App manifest for favicons/SEO
│   ├── robots.txt                     # Search engine crawl rules + sitemap URL
│   └── favicon-*.png / favicon.ico    # Multi-size 48x48 / 96x96 / 144x144 / 192x192 / 512x512 icons for Google SEO
└── storage/app/bec_pages/             # Cached HTML JSON snapshots for dynamic subpages (delete to refresh)
```

---

## 3. How Requests & Pages Work (`routes/web.php` -> `SiteController.php`)

There are **two types of pages** in this codebase:

1. **Static Blade Pages (Full Manual Control)**
   - Routes in `routes/web.php`: `/`, `/ar`, `/about`, `/services`, `/divisions`, `/projects-main`, `/sustainability`, `/news`, `/careers`, `/contact`.
   - Each opens its exact `.blade.php` file in `resources/views/pages/`.
   - **To edit any text, image, or card on Home (`/`) or Arabic Home (`/ar`)**: open `resources/views/pages/home.blade.php` or `resources/views/pages/home-ar.blade.php`.

2. **Dynamic Subpages (`/service/*`, `/project/*`, `/division/*`, `/ar/*`)**
   - Handled by `SiteController::subpage`, `projectsSubpage`, and `arSubpage`.
   - `cleanBecHtml()` caches & sanitizes subpage markup into `storage/app/bec_pages/*.json`, strips external branding (`BEC Arabia` -> `Partasgen Contracting`), swaps gold SVG icons from `public/assets/images/icons/gold/`, updates phone/WhatsApp to `+966539108642` & address to Riyadh (`Al Malaz Dist., REMA8647`), and renders inside `resources/views/pages/dynamic.blade.php`.
   - **Important:** If you change `cleanBecHtml()` rules in `SiteController.php`, delete the `.json` cache files inside `storage/app/bec_pages/` so pages regenerate with your new logic!

---

## 4. Common Edits Cheat-Sheet

| What you want to change | Exact file(s) to edit |
|---|---|
| **Navbar links, Phone, Riyadh Address, WhatsApp, Footer** | `resources/views/partials/bec-header.blade.php` & `resources/views/partials/bec-footer.blade.php` (both handle EN + AR `$isAr`) |
| **Site Fonts (`Lato` / `Frutiger`), Root Scaling (`20px`) & Gold Palette** | `resources/views/layouts/inner.blade.php` + `public/assets/bec/css/style.min.css`, `global.min.css`, `global_ar.css`, `frutiger.min.css` |
| **Homepage Hero, Overview, Services, Projects, Media & Hover Overrides** | `resources/views/pages/home.blade.php` (EN) & `resources/views/pages/home-ar.blade.php` (AR) `@section('styles')` / `@section('scripts')` |
| **English Homepage Hero text, Services, Projects, Media lists** | `resources/views/pages/home.blade.php` (`servicesData`, `projectsData`, `newsData`, `blogsData` JS arrays at bottom of file) |
| **Arabic Homepage Hero text, Services, Projects, Media lists** | `resources/views/pages/home-ar.blade.php` |
| **Homepage Photos** | Replace `.jpg` / `.png` file directly inside `public/assets/images/home/` using the same filename, OR change its filename in `home.blade.php` + `home-ar.blade.php` |
| **SEO Titles, Meta Descriptions, Google Logo Schema** | `resources/views/partials/seo-head.blade.php` + `@section('title')` at top of each page `.blade.php` |
| **Add a brand-new standalone page** | 1) Create `resources/views/pages/newpage.blade.php` using `@extends('layouts.app')`<br>2) Add method in `app/Http/Controllers/SiteController.php`<br>3) Register `Route::get('/newpage', ...)` in `routes/web.php`<br>4) Add link in `layouts/app.blade.php` |

---

## 5. Official Company Data Configured Site-Wide
- **Company Name:** Partasgen General Contracting (`شركة بارتاسجن للمقاولات العامة`)
- **CR / National Number:** `7054384305`
- **Riyadh Chamber Membership:** `1286788`
- **National Address:** Building No. `8647`, Taibah Street, Al Malaz Dist., Riyadh `12641`, Secondary No. `2791`, Short Address: `REMA8647`, Kingdom of Saudi Arabia
- **WhatsApp / Contact Number:** `+966539108642`
