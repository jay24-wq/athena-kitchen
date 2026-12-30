<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Harga Paket · AthenaKitchen</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Fraunces:opsz,SOFT,WONK,wght@9..144,0,1,600&family=Google+Sans+Flex:opsz,wght@6..144,100..900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-bg text-ink font-body antialiased selection:bg-primary-tint selection:text-ink">
    @include('partials.navbar')

    <main id="top" class="flex-1">
      <svg aria-hidden="true" focusable="false" style="position:absolute;width:0;height:0;overflow:hidden" xmlns="http://www.w3.org/2000/svg">
        <symbol id="icon-piggy-bank" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 17h3v2a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1v-3a3.16 3.16 0 0 0 2-2h1a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1h-1a5 5 0 0 0-2-4V3a4 4 0 0 0-3.2 1.6l-.3.4H11a6 6 0 0 0-6 6v1a5 5 0 0 0 2 4v3a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1z"/><path d="M16 10h.01"/><path d="M2 8v1a2 2 0 0 0 2 2h1"/></symbol>
        <symbol id="icon-circle-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m16 9-5.5 5.5L8 12"/></symbol>
        <symbol id="icon-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></symbol>
        <symbol id="icon-x" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></symbol>
        <symbol id="icon-chevron-down" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></symbol>
      </svg>

      <!-- 1. Hero Section -->
      <section id="features" class="relative overflow-hidden pt-2xl pb-3xl" style="background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 80%);">
        <div aria-hidden="true" class="pointer-events-none absolute -top-2xl left-1/4 w-[320px] h-[320px] rounded-full" style="background: rgba(2,99,34,0.18); filter: blur(70px);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute top-xl right-1/4 w-[280px] h-[280px] rounded-full" style="background: rgba(11,138,62,0.16); filter: blur(70px);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute bottom-md left-1/2 -translate-x-1/2 w-[360px] h-[200px] rounded-full" style="background: rgba(2,99,34,0.12); filter: blur(70px);"></div>

        <div class="relative max-w-[1008px] mx-auto px-lg flex flex-col items-center text-center gap-lg">
          <span data-component-id="chip-action" data-component-type="chip" data-component-variant="action" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">
            <span data-design-text-token="eyebrow">HARGA PAKET</span>
          </span>

          <h1 data-design-text-token="display" class="font-display text-display-mobile lg:text-display text-ink text-balance max-w-4xl">
            Harga Sederhana untuk <span class="text-primary">Setiap Tahap Bisnis</span> Anda.
          </h1>

          <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty max-w-prose">
            Dari kafe kecil hingga jaringan restoran yang terus berkembang, temukan perangkat yang tepat untuk menjalankan bisnis dengan percaya diri.
          </p>

          <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty max-w-prose">
            Pilih paket yang sesuai dengan kebutuhan bisnis, mulai dari operasional kasir sederhana hingga pengelolaan banyak cabang.
          </p>

          <!-- Billing Toggle -->
          <div class="pt-sm flex flex-col items-center gap-sm">
            <div class="inline-flex items-center p-2xs rounded-full border border-border-soft bg-bg" role="group" aria-label="Pilih siklus tagihan" data-billing-toggle>
              <button type="button" id="billing-monthly" data-billing="monthly" aria-pressed="true" class="px-lg py-xs rounded-full bg-ink text-bg font-button text-button transition-colors duration-150">
                <span data-design-text-token="button">Bulanan</span>
              </button>
              <button type="button" id="billing-yearly" data-billing="yearly" aria-pressed="false" class="px-lg py-xs rounded-full bg-transparent text-ink font-button text-button hover:bg-primary-tint transition-colors duration-150">
                <span data-design-text-token="button">Tahunan</span>
              </button>
            </div>
            <span data-design-text-token="caption" class="inline-flex items-center gap-2xs px-sm py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">
              <svg class="lucide lucide-piggy-bank text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-piggy-bank"/></svg>
              <span>Hemat 20% dengan tagihan tahunan</span>
            </span>
          </div>
        </div>
      </section>

      <!-- 2. Pricing Plans -->
      <section id="pilihan-paket" class="pb-4xl bg-bg">
        <div class="max-w-[1008px] mx-auto px-lg">
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-lg items-stretch">

            <!-- 01. Starter -->
            <article class="bg-bg rounded-xl border border-border-soft p-xl flex flex-col gap-lg h-full">
              <div class="flex items-center justify-between gap-xs">
                <span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums">01 · Starter</span>
                <span data-design-text-token="caption" class="font-caption text-caption text-text-muted text-right">Untuk Usaha Kecil</span>
              </div>

              <div class="flex flex-col gap-xs">
                <h2 data-design-text-token="title" class="font-title text-title text-ink">Semua yang Anda Butuhkan untuk Memulai.</h2>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">Ideal untuk usaha kuliner kecil yang membutuhkan sistem kasir sederhana dan pencatatan transaksi yang terorganisir.</p>
              </div>

              <div class="py-sm border-y border-dashed border-border-dashed flex flex-col gap-2xs">
                <div class="flex items-baseline gap-2xs">
                  <span data-design-text-token="title-stat" data-plan-price="starter" data-monthly-price="199000" data-yearly-monthly-price="159200" data-yearly-total="1910400" class="font-headline text-title-stat text-ink tabular-nums">Rp199.000</span>
                  <span data-design-text-token="body-small" data-plan-interval="starter" class="font-body text-body-small text-text-muted">/ bulan</span>
                </div>
                <span data-design-text-token="caption" data-plan-note="starter" class="font-caption text-caption text-text-muted tabular-nums">Ditagih setiap bulan</span>
              </div>

              <div class="flex flex-col gap-xs">
                <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-text-muted">FITUR TERMASUK</span>
                <ul class="flex flex-col gap-xs">
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Point of Sale (POS)</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Manajemen Menu &amp; Kategori</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Manajemen Pesanan</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Pemrosesan Pembayaran Dasar</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Riwayat Transaksi</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Laporan Penjualan Dasar</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Satu Outlet</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Akses Staf Dasar</span></li>
                </ul>
              </div>

              <div class="mt-auto pt-sm">
                <a href="#cta-harga" class="w-full inline-flex items-center justify-center h-2xl px-lg rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">Mulai Sekarang</span></a>
              </div>
            </article>

            <!-- 02. Growth (Most Popular) -->
            <article class="bg-bg-paper rounded-xl border-2 border-primary p-xl flex flex-col gap-lg h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex items-center justify-between gap-xs">
                <span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums whitespace-nowrap">02 · Growth</span>
                <span data-design-text-token="caption" class="font-caption text-caption text-primary text-right min-w-0">Paling Populer</span>
              </div>

              <div class="flex flex-col gap-xs">
                <h2 data-design-text-token="title" class="font-title text-title text-ink">Kendali Lebih Baik Saat Bisnis Berkembang.</h2>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">Dirancang untuk restoran dan kafe yang membutuhkan koordinasi operasional yang lebih baik antara kasir, dapur, dan manajemen.</p>
              </div>

              <div class="py-sm border-y border-dashed border-border-dashed flex flex-col gap-2xs">
                <div class="flex items-baseline gap-2xs">
                  <span data-design-text-token="title-stat" data-plan-price="growth" data-monthly-price="349000" data-yearly-monthly-price="279200" data-yearly-total="3350400" class="font-headline text-title-stat text-primary tabular-nums">Rp349.000</span>
                  <span data-design-text-token="body-small" data-plan-interval="growth" class="font-body text-body-small text-text-muted">/ bulan</span>
                </div>
                <span data-design-text-token="caption" data-plan-note="growth" class="font-caption text-caption text-text-muted tabular-nums">Ditagih setiap bulan</span>
              </div>

              <div class="flex flex-col gap-xs">
                <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-primary">FITUR TERMASUK</span>
                <ul class="flex flex-col gap-xs">
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Semua fitur di paket Starter</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Kitchen Display System (KDS)</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Manajemen Pesanan Lanjutan</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Analitik Penjualan Lanjutan</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Manajemen Staf &amp; Peran</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Wawasan Performa Produk</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Dukungan Banyak Perangkat</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Dukungan Prioritas</span></li>
                </ul>
              </div>

              <div class="mt-auto pt-sm"><a href="#cta-harga" class="w-full inline-flex items-center justify-center h-2xl px-lg rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">Pilih Paket Growth</span></a></div>
            </article>

            <!-- 03. Enterprise -->
            <article class="bg-bg rounded-xl border border-border-soft p-xl flex flex-col gap-lg h-full">
              <div class="flex items-center justify-between gap-xs">
                <span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums">03 · Enterprise</span>
                <span data-design-text-token="caption" class="font-caption text-caption text-text-muted text-right">Untuk<br>Multi-Outlet</span>
              </div>

              <div class="flex flex-col gap-xs">
                <h2 data-design-text-token="title" class="font-title text-title text-ink">Dibangun untuk Bisnis yang Siap Berkembang.</h2>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">Solusi untuk bisnis F&amp;B dengan banyak cabang yang membutuhkan pengelolaan operasional secara terpusat.</p>
              </div>

              <div class="py-sm border-y border-dashed border-border-dashed flex flex-col gap-2xs">
                <div class="flex items-baseline gap-2xs"><span data-design-text-token="title-stat" class="font-headline text-title-stat text-ink">Harga Khusus</span></div>
                <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">Menyesuaikan jumlah cabang &amp; integrasi</span>
              </div>

              <div class="flex flex-col gap-xs">
                <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-text-muted">FITUR TERMASUK</span>
                <ul class="flex flex-col gap-xs">
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Semua fitur di paket Growth</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Manajemen Multi-Outlet</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Dasbor Terpusat</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Laporan Penjualan Terkonsolidasi</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Peran &amp; Hak Akses Lanjutan</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Integrasi Khusus</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Dukungan Khusus</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Onboarding Personal</span></li>
                </ul>
              </div>

              <div class="mt-auto pt-sm"><a href="#cta-harga" class="w-full inline-flex items-center justify-center h-2xl px-lg rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">Hubungi Sales</span></a></div>
            </article>
          </div>
        </div>
      </section>

      <!-- 3. Compare Plans -->
      <section id="perbandingan-paket" class="py-4xl bg-bg-subtle border-y border-border-soft">
        <div class="max-w-[1008px] mx-auto px-lg flex flex-col gap-2xl">
          <div class="flex flex-col items-center text-center gap-md max-w-2xl mx-auto">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">PERBANDINGAN PAKET</span>
            <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">Temukan Paket yang Tepat untuk Bisnis Anda.</h2>
            <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty">Bandingkan fitur dan pilih paket yang paling sesuai untuk operasional harian Anda.</p>
          </div>

          <div class="rounded-xl border border-border-soft bg-bg overflow-x-auto shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
            <table class="w-full text-left border-collapse min-w-[600px]">
              <thead><tr class="border-b border-border-soft bg-bg-paper"><th scope="col" class="py-md px-lg font-eyebrow text-eyebrow uppercase text-text-muted">Fitur</th><th scope="col" class="py-md px-lg font-title text-title text-ink text-center">Starter</th><th scope="col" class="py-md px-lg font-title text-title text-primary text-center">Growth</th><th scope="col" class="py-md px-lg font-title text-title text-ink text-center">Enterprise</th></tr></thead>
              <tbody class="divide-y divide-border-soft">
                <tr><td class="py-sm px-lg font-body text-body text-ink">Point of Sale</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">Manajemen Menu</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">Manajemen Pesanan</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">Pemrosesan Pembayaran</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">Laporan Dasar</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">Kitchen Display System</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tidak tersedia"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">Analitik Lanjutan</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tidak tersedia"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">Manajemen Staf</td><td class="py-sm px-lg text-center"><span data-design-text-token="caption" class="font-caption text-caption text-ink-soft">Dasar</span></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">Manajemen Multi-Outlet</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tidak tersedia"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tidak tersedia"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">Dasbor Terpusat</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tidak tersedia"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tidak tersedia"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">Integrasi Khusus</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tidak tersedia"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tidak tersedia"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">Dukungan Khusus</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tidak tersedia"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tidak tersedia"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="Tersedia"><use href="#icon-check"/></svg></td></tr>
              </tbody>
            </table>
          </div>

          <p data-design-text-token="caption" class="font-caption text-caption text-text-muted text-center">Catatan: Pembagian fitur ini merupakan rekomendasi rancangan paket, bukan informasi paket resmi.</p>
        </div>
      </section>

      <!-- 4. Frequently Asked Questions -->
      <section id="faq-harga" class="py-4xl bg-bg">
        <div class="max-w-[1008px] mx-auto px-lg flex flex-col gap-2xl">
          <div class="flex flex-col items-center text-center gap-md max-w-2xl mx-auto">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">PERTANYAAN UMUM</span>
            <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">Ada Pertanyaan? Kami Punya Jawabannya.</h2>
            <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty">Semua yang perlu Anda ketahui sebelum memulai.</p>
          </div>

          <div data-component-id="accordion-group" data-component-type="accordion" data-component-variant="default" class="max-w-3xl w-full mx-auto rounded-xl border border-border-soft bg-bg-paper p-lg md:p-xl">
            <div class="divide-y divide-border-soft">
              <details class="group py-md" open><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">Apakah tersedia versi percobaan sebelum berlangganan?</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">Ya, Anda dapat mencoba AthenaKitchen secara gratis selama 14 hari tanpa komitmen kartu kredit untuk menguji alur kasir, layar dapur, dan laporan penjualan di kedai Anda.</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">Apakah paket bisa ditingkatkan ketika bisnis berkembang?</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">Tentu. Anda bisa beralih dari paket Starter ke Growth atau Enterprise kapan saja melalui dasbor akun tanpa kehilangan data menu maupun riwayat transaksi yang sudah tercatat.</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">Apakah terdapat biaya tambahan untuk konfigurasi sistem?</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">Tidak ada biaya setup tersembunyi untuk paket Starter dan Growth. Tim kami menyediakan panduan pengaturan menu dan perangkat melalui WhatsApp, sedangkan kebutuhan integrasi ERP khusus di paket Enterprise disesuaikan dengan cakupan proyek.</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">Apa yang terjadi jika langganan dihentikan?</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">Akses kasir tetap aktif hingga akhir periode tagihan yang sudah dibayar. Setelah itu, Anda masih dapat mengekspor laporan penjualan dan riwayat transaksi sebelum akun dinonaktifkan.</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">Apakah Athena Kitchen POS mendukung banyak cabang?</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">Ya. Melalui paket Enterprise, Anda dapat mengelola banyak cabang sekaligus dari satu dasbor terpusat, memantau laporan terkonsolidasi, dan mengatur hak akses staf per lokasi.</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">Apakah diperlukan perangkat khusus untuk menggunakan sistem?</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">Tidak harus. AthenaKitchen berjalan di tablet Android, iPad, maupun komputer kasir yang sudah Anda miliki, dan kompatibel dengan printer thermal 58mm/80mm berstandar ESC/POS.</p></div></details>
            </div>
          </div>
        </div>
      </section>

      <!-- Bottom CTA Section -->
      <section id="cta-harga" class="py-4xl bg-bg-subtle border-t border-border-soft">
        <span id="demo" class="scroll-mt-20" aria-hidden="true"></span>
        <div class="max-w-[1008px] mx-auto px-lg">
          <div class="rounded-2xl border border-border-soft bg-bg-cream p-2xl md:p-3xl flex flex-col items-center text-center gap-lg shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-bg-paper border border-dashed border-border-dashed text-text-on-cream font-eyebrow text-eyebrow uppercase">KONSULTASI PAKET</span>
            <h2 data-design-text-token="headline-cta" class="font-headline text-headline-cta-mobile lg:text-headline-cta text-ink text-balance max-w-3xl">Masih bingung menentukan paket yang paling pas?</h2>
            <p data-design-text-token="body-lead" class="font-body text-body-lead text-text-on-cream max-w-prose text-pretty">Diskusikan jumlah meja, alur dapur, dan rencana cabang Anda bersama tim kami untuk mendapatkan rekomendasi paket terbaik.</p>
            <div class="flex flex-wrap items-center justify-center gap-md pt-xs">
              <a href="{{ route('get-demo') }}" class="inline-flex items-center justify-center h-2xl px-lg rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">Jadwalkan Demo</span></a>
              <a href="{{ route('features') }}" class="inline-flex items-center justify-center h-2xl px-lg rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">Lihat Semua Fitur</span></a>
            </div>
          </div>
        </div>
      </section>
    </main>

    @include('partials.footer')
</body>
</html>
