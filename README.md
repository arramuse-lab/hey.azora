<div align="center">

<img src="assets/images/azora-logo-dark.png" alt="AZORA Official Store" height="44" />

### Fresh Breath, Anytime, Anywhere.

**WordPress.org-Compliant Liquid Glass WordPress Theme & Technical SEO Companion untuk Azora Mouth Spray (Peach Pop 10 mL).**

[![Live Preview](https://img.shields.io/badge/Live%20Preview-arramuse--lab.github.io-bd4014?style=for-the-badge)](https://arramuse-lab.github.io/hey.azora/)
[![Download Theme](https://img.shields.io/badge/Download-hey--azora.zip%20v1.0.2-3a1412?style=for-the-badge)](https://github.com/arramuse-lab/hey.azora/raw/downloads/hey-azora.zip)
[![SEO Companion](https://img.shields.io/badge/SEO%20Plugin-hey--azora--companion.zip-137552?style=for-the-badge)](https://github.com/arramuse-lab/hey.azora/raw/downloads/hey-azora-companion.zip)
[![Theme Check](https://img.shields.io/badge/WordPress%20Theme%20Check-0%20Required%20%7C%200%20Warn%20%7C%200%20Rec-137552?style=for-the-badge)](https://github.com/arramuse-lab/hey.azora/releases)
[![License](https://img.shields.io/badge/License-GPLv2%2B-6f423b?style=for-the-badge)](LICENSE)

---

[About](#-about-azora) • [Deskripsi Produk](#-deskripsi-produk) • [Lolos Seleksi SEO](#-lolos-seleksi-seo--wordpressorg-compliance) • [Live Demo](https://arramuse-lab.github.io/hey.azora/) • [Download & Instalasi](#-download--instalasi) • [Struktur Branch](#-arsitektur-branch-github) • [Issues](https://github.com/arramuse-lab/hey.azora/issues) • [Discussions](https://github.com/arramuse-lab/hey.azora/discussions) • [Security](SECURITY.md)

</div>

![Hey Azora Liquid Glass WordPress Theme Preview](screenshot.png)

---

## About Azora

**Hey Azora (`hey-azora`)** adalah tema WordPress klasik ultra-cepat yang dirancang khusus untuk **Azora Official Store — Azora Mouth Spray (Varian Peach Pop, 10 mL)**. Tema ini memadukan estetika **Liquid Glass** modern dengan arsitektur ketat standar **WordPress.org Theme Directory** dan pemisahan fitur SEO ke plugin pendamping (**Hey Azora Companion**) agar **100% lolos seleksi WordPress.org maupun audit Technical SEO**.

- **Brand:** Azora Official Store — *Fresh Breath On The Go.*
- **Varian Utama:** Peach Pop (`10 mL` Single Pack & Bundling `2 PCS`)
- **Sertifikasi Resmi:** BPOM `NA18261400145` · HALAL `MUI-LPPOM00150008750926`
- **Website Live Online:** [https://arramuse-lab.github.io/hey.azora/](https://arramuse-lab.github.io/hey.azora/)

---

## Deskripsi Produk

> *Kenalan sama Azora Mouth Spray, mouth spray 10 mL yang praktis dibawa ke mana-mana. Tinggal spray saat kamu butuh napas lebih fresh sebelum meeting, habis makan, ngopi, date, hangout, atau literally kapan aja kamu merasa, “okay I need a refresh.”*

| Atribut | Detail |
| --- | --- |
| **Produk** | Azora Mouth Spray |
| **Isi Bersih** | `10 mL` (Pocket size — mini, ringan & travel-friendly) |
| **Varian** | Peach Pop (*Fresh fruity flavors*) |
| **4 Bahan Aktif** | **Xylitol**, **Peppermint**, **Propolis**, & **Piper Betle Leaf Extract** |
| **Cara Pakai** | Shake well before use → Buka tutup → Spray 1–2x ke dalam mulut → Done! |
| **Cocok Untuk** | Daily use, kerja, kuliah, traveling, hangout & aktivitas on-the-go |
| **Nomor BPOM** | `NA18261400145` |
| **Sertifikat HALAL** | `MUI-LPPOM00150008750926` |
| **Signature Vibe** | *Because smelling fresh is cute, but feeling fresh? That's The Vibe.* |

---

## Lolos Seleksi SEO & WordPress.org Compliance

Tema dan plugin pendamping ini dibangun menggunakan **Strict Separation of Concerns** (Theme murni presentasional di `main`, Technical SEO & Schema.org di `companion-plugin`) agar lolos sekaligus:
1. **Seleksi WordPress.org Theme Directory** (`WordPress/theme-check`: **0 REQUIRED, 0 WARNING, 0 RECOMMENDED**).
2. **Audit Technical SEO, Structured Data, Core Web Vitals, & Agentic SEO (`/llms.txt`)**.

| Kriteria Seleksi SEO & Kualitas | Status | Implementasi Teknis |
| --- | --- | --- |
| **Official `WordPress/theme-check`** | **PASS (0 / 0 / 0)** | 9.600+ pengujian lulus tanpa REQUIRED, WARNING, maupun RECOMMENDED. |
| **Semantic HTML5 & Single `<h1>`** | **PASS** | Tepat 1 `<h1>` unik pada setiap halaman (Front Page, Single, Page, Archive, Search, 404) + landmark `<header>`, `<nav>`, `<main>`, `<article>`, `<aside>`, `<footer>`. |
| **Core Web Vitals (`0.000 CLS` & LCP)** | **PASS** | Font variable WOFF2 lokal (`Plus Jakarta Sans` & `Cormorant Garamond` SIL OFL 1.1), `<link rel="preload">` font & gambar LCP `fetchpriority="high"`, `width`/`height` & `aspect-ratio` eksplisit, zero jQuery front-end, zero external CDN. |
| **Meta Description & Canonical** | **PASS (`companion-plugin` & `gh-pages`)** | Meta description otomatis ~160 karakter word-boundary, canonical non-singular tanpa duplikasi core `rel_canonical()`, serta `noindex, follow` pada Search & 404. |
| **Open Graph & Twitter Cards** | **PASS (`companion-plugin` & `gh-pages`)** | Lengkap `og:title`, `og:description`, `og:image`, `og:url`, `og:locale`, `article:published_time`, dan `twitter:card` (`summary_large_image`). |
| **Connected Schema.org `@graph` JSON-LD** | **PASS (`companion-plugin` & `gh-pages`)** | Satu graph JSON-LD terhubung (`Organization`, `WebSite` + `SearchAction`, `WebPage`, `BreadcrumbList`, `Product` Azora Peach Pop 10 mL, `HowTo`, `BlogPosting`, `Person`, & WooCommerce `MerchantReturnPolicy`). |
| **5-Plugin SEO Auto-Yield** | **PASS (`companion-plugin`)** | Otomatis mengalah jika **Yoast SEO**, **Rank Math**, **AIOSEO**, **SEOPress**, atau **The SEO Framework** aktif — nol risiko tag duplikat. |
| **Agentic & Crawl Discovery** | **PASS (`companion-plugin` & `gh-pages`)** | Endpoint dinamis `/llms.txt` + `robots.txt` & `sitemap.xml` pada situs GitHub Pages + form pencarian beranotasi WebMCP. |
| **WCAG AA Accessibility & Mobile `375px`** | **PASS** | Rasio kontras `>= 4.5:1` di semua 5 preset, `:focus-within` dropdown level-3, focus-trapped mobile nav, tombol Play/Pause slideshow, `0 px` horizontal overflow di `375px`. |

---

## Fitur Tema & 5 Preset Desain

- **5 Preset 1-Klik (`Appearance → Azora Settings`)**: **Liquid Glass** *(Default)*, **Peach Glass**, **Cream Editorial**, **Mint Fresh**, dan **Velvet Night** (mode gelap dengan logo ivory otomatis).
- **Front-Page Hero Slideshow**: 3 slide interaktif (*Bundling 2 PCS*, *How To Use*, *Official Store Care*) dengan panah kiri/kanan, pagination dots, tombol **Pause/Play**, dukungan swipe sentuh, dan kontrol keyboard.
- **Logo Web HD + Logo Footer Resmi**: Terpasang logo transparan HD `AZORA | OFFICIAL STORE` (otomatis adaptif terang/gelap) serta emblem resmi **Badan POM & Halal Indonesia** di footer.
- **Galeri Produk Interaktif & WooCommerce Ready**: Galeri 3 foto produk, pemilih paket *Single Pack 10 mL* vs *Bundling 2 PCS*, kolom harga opsional, tombol order Shopee / TikTok Shop / Tokopedia / WhatsApp, dan dukungan penuh WooCommerce.

---

## Download & Instalasi

| Paket | Versi | Fungsi | Download Langsung |
| --- | --- | --- | --- |
| **`hey-azora.zip`** | `1.0.2` | Tema WordPress Utama (100% WordPress.org-compliant) | [Download hey-azora.zip](https://github.com/arramuse-lab/hey.azora/raw/downloads/hey-azora.zip) |
| **`hey-azora-companion.zip`** | `1.0.0` | Plugin Pendamping Technical SEO, Schema `@graph`, `/llms.txt` & CWV | [Download hey-azora-companion.zip](https://github.com/arramuse-lab/hey.azora/raw/downloads/hey-azora-companion.zip) |
| **`SHA256SUMS.txt`** | `1.0.2` | Verifikasi integritas checksum SHA-256 | [Lihat SHA256SUMS.txt](https://github.com/arramuse-lab/hey.azora/raw/downloads/SHA256SUMS.txt) |

### Langkah Instalasi di WordPress

1. Unduh [hey-azora.zip](https://github.com/arramuse-lab/hey.azora/raw/downloads/hey-azora.zip), buka **Appearance → Themes → Add New → Upload Theme**, unggah, lalu klik **Activate**.
2. *(Opsional — direkomendasikan bila belum memakai Yoast/Rank Math)* Unduh [hey-azora-companion.zip](https://github.com/arramuse-lab/hey.azora/raw/downloads/hey-azora-companion.zip), buka **Plugins → Add New → Upload Plugin**, unggah, lalu klik **Activate**.
3. Atur preset **Liquid Glass**, harga paket, foto produk, dan tautan Shopee/TikTok Shop/Tokopedia/WhatsApp di **Appearance → Azora Settings**.
4. Atur opsi SEO, Schema `@graph`, WooCommerce `MerchantReturnPolicy`, dan `/llms.txt` di **Settings → Hey Azora Companion**.

---

## Arsitektur Branch GitHub

| Branch | Deskripsi |
| --- | --- |
| [`main`](https://github.com/arramuse-lab/hey.azora/tree/main) | Kode sumber tema WordPress klasik **Hey Azora** (murni presentasional, lolos `theme-check` 0/0/0) |
| [`companion-plugin`](https://github.com/arramuse-lab/hey.azora/tree/companion-plugin) | Kode sumber plugin **Hey Azora Companion** (Technical SEO, Schema `@graph`, `/llms.txt`, 5-Plugin Auto-Yield) |
| [`gh-pages`](https://github.com/arramuse-lab/hey.azora/tree/gh-pages) | Versi online live interaktif di [arramuse-lab.github.io/hey.azora](https://arramuse-lab.github.io/hey.azora/) (`robots.txt`, `sitemap.xml`, `llms.txt`, JSON-LD) |
| [`downloads`](https://github.com/arramuse-lab/hey.azora/tree/downloads) | Paket distribusi resmi `hey-azora.zip`, `hey-azora-companion.zip`, dan `SHA256SUMS.txt` |

---

## License

GNU General Public License v2 or later — lihat [LICENSE](LICENSE).
