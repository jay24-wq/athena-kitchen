<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Perangkat Keras POS · AthenaKitchen</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Fraunces:opsz,SOFT,WONK,wght@9..144,0,1,600&family=Google+Sans+Flex:opsz,wght@6..144,100..900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-bg text-ink font-body antialiased selection:bg-primary-tint selection:text-ink">
    @include('partials.navbar')

    <main id="top" class="flex-1">
      <svg aria-hidden="true" focusable="false" style="position:absolute;width:0;height:0;overflow:hidden" xmlns="http://www.w3.org/2000/svg">
        <symbol id="icon-badge-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76"/><path d="m16 9-5.5 5.5L8 12"/></symbol>
        <symbol id="icon-sliders-horizontal" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 5H3"/><path d="M12 19H3"/><path d="M14 3v4"/><path d="M16 17v4"/><path d="M21 12h-9"/><path d="M21 19h-5"/><path d="M21 5h-7"/><path d="M8 10v4"/><path d="M8 12H3"/></symbol>
        <symbol id="icon-utensils" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2zm0 0v7"/></symbol>
        <symbol id="icon-search" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/></symbol>
        <symbol id="icon-circle-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m16 9-5.5 5.5L8 12"/></symbol>
        <symbol id="icon-chevron-down" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></symbol>
        <symbol id="icon-tablet-smartphone" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2h-4.4"/><path d="M7 18h.01"/><rect x="3" y="8" width="8" height="14" rx="2"/></symbol>
        <symbol id="icon-monitor" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="3" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/></symbol>
        <symbol id="icon-bluetooth" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7 7 10 10-5 5V2l5 5L7 17"/></symbol>
        <symbol id="icon-printer" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/><rect x="6" y="14" width="12" height="8" rx="1"/></symbol>
      </svg>

      <!-- 1. Hero Section -->
      <section id="features" class="relative overflow-hidden pt-2xl pb-4xl" style="background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 70%);">
        <div aria-hidden="true" class="pointer-events-none absolute -top-2xl left-1/4 w-[320px] h-[320px] rounded-full" style="background: rgba(2,99,34,0.18); filter: blur(70px);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute top-xl right-1/4 w-[280px] h-[280px] rounded-full" style="background: rgba(11,138,62,0.16); filter: blur(70px);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute bottom-xl left-1/2 -translate-x-1/2 w-[360px] h-[240px] rounded-full" style="background: rgba(2,99,34,0.14); filter: blur(70px);"></div>

        <div class="relative max-w-[1008px] mx-auto px-lg flex flex-col items-center text-center gap-lg">
          <span data-component-id="chip-action" data-component-type="chip" data-component-variant="action" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">
            <span data-design-text-token="eyebrow">PERANGKAT KERAS POS</span>
          </span>

          <h1 data-design-text-token="display" class="font-display text-display-mobile lg:text-display text-ink text-balance max-w-4xl">
            Perangkat Keras Tepat untuk <span class="text-primary">Restoran Lebih Cerdas</span>.
          </h1>

          <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty max-w-prose">
            Semua yang Anda butuhkan untuk menggerakkan operasional restoran, dari meja kasir depan hingga ke dapur. Temukan perangkat kasir yang tepat untuk mendukung operasional restoran, kafe, dan bisnis F&amp;B.
          </p>

          <!-- Highlights -->
          <div class="flex flex-wrap items-center justify-center gap-sm pt-2xs">
            <span data-design-text-token="caption" class="inline-flex items-center gap-xs px-sm py-2xs rounded-full border border-dashed border-border-dashed bg-bg-paper text-ink font-caption text-caption">
              <svg class="lucide lucide-badge-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-badge-check"/></svg>
              <span>Siap Pakai dengan POS</span>
            </span>
            <span data-design-text-token="caption" class="inline-flex items-center gap-xs px-sm py-2xs rounded-full border border-dashed border-border-dashed bg-bg-paper text-ink font-caption text-caption">
              <svg class="lucide lucide-sliders-horizontal text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-sliders-horizontal"/></svg>
              <span>Konfigurasi Fleksibel</span>
            </span>
            <span data-design-text-token="caption" class="inline-flex items-center gap-xs px-sm py-2xs rounded-full border border-dashed border-border-dashed bg-bg-paper text-ink font-caption text-caption">
              <svg class="lucide lucide-utensils text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-utensils"/></svg>
              <span>Dirancang untuk Bisnis F&B</span>
            </span>
          </div>

          <div class="flex flex-wrap items-center justify-center gap-md pt-xs">
            <a href="#katalog-perangkat" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-xs h-2xl px-lg rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-150">
              <span data-design-text-token="button">Lihat Katalog Perangkat</span>
            </a>
            <a href="#rekomendasi-paket" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center gap-xs h-2xl px-lg rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-150">
              <span data-design-text-token="button">Rekomendasi Paket</span>
            </a>
          </div>

          <!-- Hero Hardware Visual -->
          <div class="w-full mt-xl rounded-xl border border-border-soft bg-bg-paper p-sm shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
            <img src="image/hw1.webp" alt="Perangkat POS modern di meja kasir kafe: terminal layar sentuh, printer struk thermal, dan laci kasir" class="w-full h-[260px] sm:h-[420px] object-cover rounded-lg" data-stitch-original-src="733363b8e4760c9a===../../images/hero_hardware_pos.jpg">
          </div>
        </div>
      </section>

      <!-- 2. Hardware Catalog -->
      <section id="katalog-perangkat" class="py-4xl">
        <div class="max-w-[1008px] mx-auto px-lg flex flex-col gap-2xl">
          <div class="flex flex-col items-start gap-md max-w-2xl">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">JELAJAHI PERANGKAT</span>
            <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">Semua yang Anda Butuhkan untuk Memulai.</h2>
            <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">
              Jelajahi perangkat keras esensial yang dirancang untuk mempermudah operasional harian kedai, kafe, dan restoran Anda.
            </p>
          </div>

          <!-- Search & Sort Bar -->
          <div class="flex flex-col gap-md">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-md items-center">
              <div class="md:col-span-8 relative">
                <label for="hardware-search" class="sr-only">Cari perangkat</label>
                <svg class="lucide lucide-search text-text-muted text-title absolute left-md top-1/2 -translate-y-1/2 pointer-events-none" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-search"/></svg>
                <input id="hardware-search" type="search" placeholder="Cari perangkat berdasarkan nama atau model..." class="w-full h-2xl pl-[44px] pr-md rounded-md border border-border-soft bg-bg text-ink font-body text-body placeholder:text-text-muted focus:border-primary focus:ring-1 focus:ring-primary">
              </div>
              <div class="md:col-span-4">
                <label for="hardware-sort" class="sr-only">Urutkan perangkat</label>
                <select id="hardware-sort" class="w-full h-2xl px-md rounded-md border border-border-soft bg-bg text-ink font-body text-body focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value="default">Urutkan: Default</option>
                  <option value="price-asc">Harga: Terendah ke Tertinggi</option>
                  <option value="price-desc">Harga: Tertinggi ke Terendah</option>
                  <option value="name-asc">Nama: A ke Z</option>
                </select>
              </div>
            </div>

            <!-- Category Filter Pills -->
            <div id="hardware-filters" class="flex flex-wrap items-center gap-xs" role="group" aria-label="Filter kategori perangkat">
              <button type="button" data-category="all" aria-pressed="true" class="filter-chip inline-flex items-center px-sm py-xs rounded-full border border-border-soft bg-primary text-bg font-button text-button transition-colors duration-150">Semua Perangkat</button>
              <button type="button" data-category="Terminal POS" aria-pressed="false" class="filter-chip inline-flex items-center px-sm py-xs rounded-full border border-border-soft bg-bg-paper text-ink hover:bg-primary-tint font-button text-button transition-colors duration-150">Terminal POS</button>
              <button type="button" data-category="Printer Struk" aria-pressed="false" class="filter-chip inline-flex items-center px-sm py-xs rounded-full border border-border-soft bg-bg-paper text-ink hover:bg-primary-tint font-button text-button transition-colors duration-150">Printer Struk</button>
              <button type="button" data-category="Laci Kasir" aria-pressed="false" class="filter-chip inline-flex items-center px-sm py-xs rounded-full border border-border-soft bg-bg-paper text-ink hover:bg-primary-tint font-button text-button transition-colors duration-150">Laci Kasir</button>
              <button type="button" data-category="Pemindai Barcode" aria-pressed="false" class="filter-chip inline-flex items-center px-sm py-xs rounded-full border border-border-soft bg-bg-paper text-ink hover:bg-primary-tint font-button text-button transition-colors duration-150">Pemindai Barcode</button>
              <button type="button" data-category="Layar Dapur" aria-pressed="false" class="filter-chip inline-flex items-center px-sm py-xs rounded-full border border-border-soft bg-bg-paper text-ink hover:bg-primary-tint font-button text-button transition-colors duration-150">Layar Dapur</button>
              <button type="button" data-category="Aksesori" aria-pressed="false" class="filter-chip inline-flex items-center px-sm py-xs rounded-full border border-border-soft bg-bg-paper text-ink hover:bg-primary-tint font-button text-button transition-colors duration-150">Aksesori</button>
            </div>
          </div>

          <!-- Product Grid -->
          <div id="hardware-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg items-stretch">
            <!-- 1. Touchscreen POS Terminal -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-category="Terminal POS" data-name="Touchscreen POS Terminal Athena Pro T2" data-price="8900000" class="hardware-card bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="rounded-lg bg-bg border border-border-soft overflow-hidden aspect-[4/3]"><img src="image/hw2.webp" alt="Touchscreen POS Terminal Athena Pro T2" class="w-full h-full object-cover" data-stitch-original-src="9c1dace3b5cf3a07===../../images/hardware_terminal.jpg"></div>
              <div class="flex items-center justify-between gap-xs"><span data-design-text-token="caption" class="inline-flex items-center px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">Terminal POS</span><span data-design-text-token="data" class="font-data text-data text-primary">Stok Tersedia</span></div>
              <header class="flex flex-col gap-2xs">
                <h3 data-design-text-token="title" class="font-title text-title text-ink">Touchscreen POS Terminal</h3>
                <p data-design-text-token="data" class="font-data text-data text-text-muted">Athena Pro Terminal T2</p>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted pt-2xs">Layar sentuh 15,6 inci IPS, RAM 4 GB, port LAN, WiFi, dan USB lengkap untuk meja kasir utama.</p>
              </header>
              <div class="mt-auto pt-sm border-t border-dashed border-border-dashed flex flex-col gap-sm">
                <p data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">Rp8.900.000</p>
                <div class="flex flex-wrap items-center gap-xs">
                  <button type="button" data-add-quote class="flex-1 inline-flex items-center justify-center h-2xl px-md rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">Tambah ke Penawaran</span></button>
                  <a href="{{ route('hardware.detail', ['slug' => 'touchscreen-pos-terminal']) }}" class="inline-flex items-center justify-center h-2xl px-md rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">Detail</span></a>
                </div>
              </div>
            </article>

            <!-- 2. Tablet POS -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-category="Terminal POS" data-name="Tablet POS Athena Tab S10" data-price="3250000" class="hardware-card bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="rounded-lg bg-bg border border-border-soft overflow-hidden aspect-[4/3]"><img src="image/hw3.webp" alt="Tablet POS Athena Tab S10" class="w-full h-full object-cover" data-stitch-original-src="bbf2c6609aaadbf9===../../images/hardware_tablet_pos.jpg"></div>
              <div class="flex items-center justify-between gap-xs"><span data-design-text-token="caption" class="inline-flex items-center px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">Terminal POS</span><span data-design-text-token="data" class="font-data text-data text-primary">Stok Tersedia</span></div>
              <header class="flex flex-col gap-2xs">
                <h3 data-design-text-token="title" class="font-title text-title text-ink">Tablet POS</h3>
                <p data-design-text-token="data" class="font-data text-data text-text-muted">Athena Tab S10</p>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted pt-2xs">Kasir portabel dengan layar 10,4 inci, baterai tahan hingga 12 jam, dan konektivitas WiFi dual-band.</p>
              </header>
              <div class="mt-auto pt-sm border-t border-dashed border-border-dashed flex flex-col gap-sm">
                <p data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">Rp3.250.000</p>
                <div class="flex flex-wrap items-center gap-xs"><button type="button" data-add-quote class="flex-1 inline-flex items-center justify-center h-2xl px-md rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">Tambah ke Penawaran</span></button><a href="{{ route('hardware.detail', ['slug' => 'tablet-pos']) }}" class="inline-flex items-center justify-center h-2xl px-md rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">Detail</span></a></div>
              </div>
            </article>

            <!-- 3. Thermal Receipt Printer -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-category="Printer Struk" data-name="Thermal Receipt Printer Athena Print T80" data-price="1450000" class="hardware-card bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="rounded-lg bg-bg border border-border-soft overflow-hidden aspect-[4/3]"><img src="image/hw4.webp" alt="Thermal Receipt Printer Athena Print T80" class="w-full h-full object-cover" data-stitch-original-src="177e1959875c04c6===../../images/hardware_printer.jpg"></div>
              <div class="flex items-center justify-between gap-xs"><span data-design-text-token="caption" class="inline-flex items-center px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">Printer Struk</span><span data-design-text-token="data" class="font-data text-data text-primary">Stok Tersedia</span></div>
              <header class="flex flex-col gap-2xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">Thermal Receipt Printer</h3><p data-design-text-token="data" class="font-data text-data text-text-muted">Athena Print T80</p><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted pt-2xs">Cetak struk pelanggan 80mm berkecepatan 250 mm/detik dengan pemotong otomatis, USB, LAN, dan Bluetooth.</p></header>
              <div class="mt-auto pt-sm border-t border-dashed border-border-dashed flex flex-col gap-sm"><p data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">Rp1.450.000</p><div class="flex flex-wrap items-center gap-xs"><button type="button" data-add-quote class="flex-1 inline-flex items-center justify-center h-2xl px-md rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">Tambah ke Penawaran</span></button><a href="{{ route('hardware.detail', ['slug' => 'thermal-receipt-printer']) }}" class="inline-flex items-center justify-center h-2xl px-md rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">Detail</span></a></div></div>
            </article>

            <!-- 4. Kitchen Printer -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-category="Printer Struk" data-name="Kitchen Printer Athena Impact K76" data-price="2350000" class="hardware-card bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="rounded-lg bg-bg border border-border-soft overflow-hidden aspect-[4/3]"><img src="image/hw5.webp" alt="Kitchen Printer Athena Impact K76" class="w-full h-full object-cover" data-stitch-original-src="66b432a06352e6bc===../../images/hardware_kitchen_printer.jpg"></div>
              <div class="flex items-center justify-between gap-xs"><span data-design-text-token="caption" class="inline-flex items-center px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">Printer Struk</span><span data-design-text-token="data" class="font-data text-data text-primary">Stok Tersedia</span></div>
              <header class="flex flex-col gap-2xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">Kitchen Printer</h3><p data-design-text-token="data" class="font-data text-data text-text-muted">Athena Impact K76</p><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted pt-2xs">Printer khusus area dapur yang tahan suhu panas dan uap, dilengkapi bel penanda pesanan baru.</p></header>
              <div class="mt-auto pt-sm border-t border-dashed border-border-dashed flex flex-col gap-sm"><p data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">Rp2.350.000</p><div class="flex flex-wrap items-center gap-xs"><button type="button" data-add-quote class="flex-1 inline-flex items-center justify-center h-2xl px-md rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">Tambah ke Penawaran</span></button><a href="{{ route('hardware.detail', ['slug' => 'kitchen-printer']) }}" class="inline-flex items-center justify-center h-2xl px-md rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">Detail</span></a></div></div>
            </article>

            <!-- 5. Cash Drawer -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-category="Laci Kasir" data-name="Cash Drawer Athena CD-410" data-price="490000" class="hardware-card bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="rounded-lg bg-bg border border-border-soft overflow-hidden aspect-[4/3]"><img src="image/hw6.webp" alt="Cash Drawer Athena CD-410" class="w-full h-full object-cover" data-stitch-original-src="a056fb0ad4f3509a===../../images/hardware_cash_drawer.jpg"></div>
              <div class="flex items-center justify-between gap-xs"><span data-design-text-token="caption" class="inline-flex items-center px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">Laci Kasir</span><span data-design-text-token="data" class="font-data text-data text-primary">Stok Tersedia</span></div>
              <header class="flex flex-col gap-2xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">Cash Drawer</h3><p data-design-text-token="data" class="font-data text-data text-text-muted">Athena Drawer CD-410</p><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted pt-2xs">Penyimpanan uang tunai berbahan baja dengan 5 slot uang kertas, 8 slot koin, dan koneksi RJ11 ke printer.</p></header>
              <div class="mt-auto pt-sm border-t border-dashed border-border-dashed flex flex-col gap-sm"><p data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">Rp490.000</p><div class="flex flex-wrap items-center gap-xs"><button type="button" data-add-quote class="flex-1 inline-flex items-center justify-center h-2xl px-md rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">Tambah ke Penawaran</span></button><a href="{{ route('hardware.detail', ['slug' => 'cash-drawer']) }}" class="inline-flex items-center justify-center h-2xl px-md rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">Detail</span></a></div></div>
            </article>

            <!-- 6. Barcode Scanner -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-category="Pemindai Barcode" data-name="Barcode Scanner Athena Scan 2D" data-price="750000" class="hardware-card bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="rounded-lg bg-bg border border-border-soft overflow-hidden aspect-[4/3]"><img src="image/hw7.webp" alt="Barcode Scanner Athena Scan 2D Wireless" class="w-full h-full object-cover" data-stitch-original-src="444bbd7273f7043f===../../images/hardware_barcode_scanner.jpg"></div>
              <div class="flex items-center justify-between gap-xs"><span data-design-text-token="caption" class="inline-flex items-center px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">Pemindai Barcode</span><span data-design-text-token="data" class="font-data text-data text-primary">Stok Tersedia</span></div>
              <header class="flex flex-col gap-2xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">Barcode Scanner</h3><p data-design-text-token="data" class="font-data text-data text-text-muted">Athena Scan 2D Wireless</p><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted pt-2xs">Pindai barcode 1D, 2D, dan QR voucher cepat dengan koneksi nirkabel 2,4 GHz serta dudukan pengisi daya.</p></header>
              <div class="mt-auto pt-sm border-t border-dashed border-border-dashed flex flex-col gap-sm"><p data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">Rp750.000</p><div class="flex flex-wrap items-center gap-xs"><button type="button" data-add-quote class="flex-1 inline-flex items-center justify-center h-2xl px-md rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">Tambah ke Penawaran</span></button><a href="{{ route('hardware.detail', ['slug' => 'barcode-scanner']) }}" class="inline-flex items-center justify-center h-2xl px-md rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">Detail</span></a></div></div>
            </article>

            <!-- 7. Kitchen Display Monitor -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-category="Layar Dapur" data-name="Kitchen Display Monitor Athena KDS 15" data-price="4200000" class="hardware-card bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="rounded-lg bg-bg border border-border-soft overflow-hidden aspect-[4/3]"><img src="image/hw8.webp" alt="Kitchen Display Monitor Athena KDS 15" class="w-full h-full object-cover" data-stitch-original-src="e5bfb8b73c03d715===../../images/hardware_kds_monitor.jpg"></div>
              <div class="flex items-center justify-between gap-xs"><span data-design-text-token="caption" class="inline-flex items-center px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">Layar Dapur</span><span data-design-text-token="data" class="font-data text-data text-accent-time">Stok Terbatas</span></div>
              <header class="flex flex-col gap-2xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">Kitchen Display Monitor</h3><p data-design-text-token="data" class="font-data text-data text-text-muted">Athena KDS Display 15</p><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted pt-2xs">Monitor 15,6 inci tahan percikan minyak untuk menampilkan antrean pesanan dapur lengkap dengan timer masak.</p></header>
              <div class="mt-auto pt-sm border-t border-dashed border-border-dashed flex flex-col gap-sm"><p data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">Rp4.200.000</p><div class="flex flex-wrap items-center gap-xs"><button type="button" data-add-quote class="flex-1 inline-flex items-center justify-center h-2xl px-md rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">Tambah ke Penawaran</span></button><a href="{{ route('hardware.detail', ['slug' => 'kitchen-display-monitor']) }}" class="inline-flex items-center justify-center h-2xl px-md rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">Detail</span></a></div></div>
            </article>

            <!-- 8. Tablet Stand -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-category="Aksesori" data-name="Tablet Stand Athena Swivel 360" data-price="275000" class="hardware-card bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="rounded-lg bg-bg border border-border-soft overflow-hidden aspect-[4/3]"><img src="image/hw9.webp" alt="Tablet Stand Athena Swivel 360" class="w-full h-full object-cover" data-stitch-original-src="3f57e2de072a7b46===../../images/hardware_tablet_stand.jpg"></div>
              <div class="flex items-center justify-between gap-xs"><span data-design-text-token="caption" class="inline-flex items-center px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">Aksesori</span><span data-design-text-token="data" class="font-data text-data text-primary">Stok Tersedia</span></div>
              <header class="flex flex-col gap-2xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">Tablet Stand</h3><p data-design-text-token="data" class="font-data text-data text-text-muted">Athena Swivel Stand 360</p><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted pt-2xs">Dudukan tablet aluminium yang dapat diputar 360 derajat dengan jalur kabel tersembunyi untuk kasir berbasis tablet.</p></header>
              <div class="mt-auto pt-sm border-t border-dashed border-border-dashed flex flex-col gap-sm"><p data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">Rp275.000</p><div class="flex flex-wrap items-center gap-xs"><button type="button" data-add-quote class="flex-1 inline-flex items-center justify-center h-2xl px-md rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">Tambah ke Penawaran</span></button><a href="{{ route('hardware.detail', ['slug' => 'tablet-stand']) }}" class="inline-flex items-center justify-center h-2xl px-md rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">Detail</span></a></div></div>
            </article>
          </div>
          <p id="hardware-empty" class="hidden rounded-lg border border-dashed border-border-dashed bg-bg-paper p-lg text-center font-body text-body text-text-muted" role="status">Tidak ada perangkat yang cocok dengan pencarian Anda.</p>
        </div>
      </section>

      <!-- 3. Hardware Bundles -->
      <section id="rekomendasi-paket" class="py-4xl bg-bg-subtle border-y border-border-soft">
        <div class="max-w-[1008px] mx-auto px-lg flex flex-col gap-2xl">
          <div class="flex flex-col items-center text-center gap-md max-w-2xl mx-auto">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">REKOMENDASI KONFIGURASI</span>
            <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">Konfigurasi Tepat untuk Bisnis Anda.</h2>
            <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">Pilih kombinasi perangkat keras yang paling sesuai untuk operasional restoran, kafe, atau bisnis kuliner yang sedang berkembang.</p>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-3 gap-lg items-stretch">
            <article class="bg-bg rounded-xl border border-border-soft p-xl flex flex-col gap-md h-full">
              <div class="flex items-center justify-between"><span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums">01</span><span data-design-text-token="caption" class="font-caption text-caption text-text-muted">Kafe Kecil &amp; Gerai</span></div>
              <div class="flex flex-col gap-xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">Konfigurasi Pemula</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Semua yang dibutuhkan untuk mulai mencatat pesanan dan memproses pembayaran dengan rapi.</p></div>
              <div class="pt-sm border-t border-dashed border-border-dashed flex flex-col gap-xs">
                <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-text-muted">PERANGKAT YANG DISARANKAN</span>
                <ul class="flex flex-col gap-xs">
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">1 Tablet POS</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">1 Printer Struk Thermal</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">1 Laci Kasir</span></li>
                </ul>
              </div>
              <div class="mt-auto pt-md"><a href="https://wa.me/6283176959545" class="w-full inline-flex items-center justify-center gap-xs h-2xl px-lg rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">Hubungi Kami</span></a></div>
            </article>

            <article class="bg-bg-paper rounded-xl border-2 border-primary p-xl flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex items-center justify-between gap-xs"><span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums whitespace-nowrap">02 · Populer</span><span data-design-text-token="caption" class="font-caption text-caption text-primary text-right min-w-0">Restoran &amp; Kafe Ramai</span></div>
              <div class="flex flex-col gap-xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">Konfigurasi Restoran</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Lengkapi meja kasir dan area dapur dengan perangkat esensial agar alur pelayanan tetap lancar di jam sibuk.</p></div>
              <div class="pt-sm border-t border-dashed border-border-dashed flex flex-col gap-xs">
                <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-primary">PERANGKAT YANG DISARANKAN</span>
                <ul class="flex flex-col gap-xs">
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">1 Touchscreen POS Terminal</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">1 Printer Struk Thermal</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">1 Layar Dapur (Kitchen Display)</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">1 Laci Kasir</span></li>
                </ul>
              </div>
              <div class="mt-auto pt-md"><a href="https://wa.me/6283176959545" class="w-full inline-flex items-center justify-center gap-xs h-2xl px-lg rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">Hubungi Kami</span></a></div>
            </article>

            <article class="bg-bg rounded-xl border border-border-soft p-xl flex flex-col gap-md h-full">
              <div class="flex items-center justify-between"><span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums">03</span><span data-design-text-token="caption" class="font-caption text-caption text-text-muted">Jaringan Restoran</span></div>
              <div class="flex flex-col gap-xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">Konfigurasi Multi-Outlet</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-balance">Bangun standar perangkat keras yang seragam di berbagai lokasi cabang restoran Anda.</p></div>
              <div class="pt-sm border-t border-dashed border-border-dashed flex flex-col gap-xs">
                <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-text-muted">PERANGKAT YANG DISARANKAN</span>
                <ul class="flex flex-col gap-xs">
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Beberapa Terminal POS</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Printer Struk & Printer Dapur</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Layar Dapur (Kitchen Display)</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Laci Kasir per Stasiun</span></li>
                </ul>
              </div>
              <div class="mt-auto pt-md"><a href="https://wa.me/6283176959545" class="w-full inline-flex items-center justify-center gap-xs h-2xl px-lg rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">Hubungi Kami</span></a></div>
            </article>
          </div>
          <p data-design-text-token="caption" class="font-caption text-caption text-text-muted text-center">Catatan: Paket di atas merupakan rekomendasi konfigurasi perangkat keras, bukan bundel resmi yang sudah tersedia.</p>
        </div>
      </section>

      <!-- 4. Hardware Compatibility -->
      <section id="kompatibilitas" class="py-4xl">
        <div class="max-w-[1008px] mx-auto px-lg flex flex-col gap-2xl">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-2xl items-center">
            <div class="lg:col-span-6 flex flex-col items-start gap-md">
              <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">KOMPATIBILITAS PERANGKAT</span>
              <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">Perangkat yang Menyesuaikan Alur Kerja Anda.</h2>
              <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">Temukan perangkat yang kompatibel dan bangun konfigurasi terbaik untuk Athena Kitchen POS di kedai atau restoran Anda.</p>
              <a href="#faq-perangkat" class="inline-flex items-center justify-center gap-xs h-2xl px-lg rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">Cek Kompatibilitas</span></a>
            </div>

            <div class="lg:col-span-6 rounded-xl bg-bg-paper border border-border-soft p-xl flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex items-center justify-between pb-sm border-b border-dashed border-border-dashed"><span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-primary">RINGKASAN DUKUNGAN</span><span data-design-text-token="data" class="font-data text-data text-ink">POS · PRINTER · JARINGAN</span></div>
              <div class="grid grid-cols-2 gap-sm">
                <div class="rounded-lg bg-bg border border-border-soft p-sm flex items-center gap-xs"><svg class="lucide lucide-tablet-smartphone text-primary text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-tablet-smartphone"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Android 10+ &amp; iPadOS</span></div>
                <div class="rounded-lg bg-bg border border-border-soft p-sm flex items-center gap-xs"><svg class="lucide lucide-monitor text-primary text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-monitor"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">Browser Desktop</span></div>
                <div class="rounded-lg bg-bg border border-border-soft p-sm flex items-center gap-xs"><svg class="lucide lucide-bluetooth text-primary text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-bluetooth"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">USB, LAN, Bluetooth</span></div>
                <div class="rounded-lg bg-bg border border-border-soft p-sm flex items-center gap-xs"><svg class="lucide lucide-printer text-primary text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-printer"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">ESC/POS 58 &amp; 80mm</span></div>
              </div>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-lg items-stretch">
            <article class="bg-bg-subtle rounded-xl border border-border-soft p-lg flex flex-col gap-xs shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]"><span data-design-text-token="data" class="font-data text-data text-primary tabular-nums">01</span><h3 data-design-text-token="title" class="font-title text-title text-ink">Perangkat yang Didukung</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Berjalan lancar di tablet Android, iPad, terminal kasir layar sentuh, serta browser modern di komputer kasir atau laptop.</p></article>
            <article class="bg-bg-subtle rounded-xl border border-border-soft p-lg flex flex-col gap-xs shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]"><span data-design-text-token="data" class="font-data text-data text-primary tabular-nums">02</span><h3 data-design-text-token="title" class="font-title text-title text-ink">Konektivitas</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Mendukung koneksi kabel USB, Ethernet (LAN) untuk kestabilan stasiun dapur, serta Bluetooth dan WiFi sesuai dukungan perangkat.</p></article>
            <article class="bg-bg-subtle rounded-xl border border-border-soft p-lg flex flex-col gap-xs shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]"><span data-design-text-token="data" class="font-data text-data text-primary tabular-nums">03</span><h3 data-design-text-token="title" class="font-title text-title text-ink">Kompatibilitas Printer</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Kompatibel dengan printer thermal 58mm/80mm dan printer dapur berstandar ESC/POS dari Epson, Star Micronics, serta seri Athena Print.</p></article>
            <article class="bg-bg-subtle rounded-xl border border-border-soft p-lg flex flex-col gap-xs shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]"><span data-design-text-token="data" class="font-data text-data text-primary tabular-nums">04</span><h3 data-design-text-token="title" class="font-title text-title text-ink">Persyaratan Konfigurasi</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Membutuhkan jaringan WiFi atau LAN lokal yang stabil agar kasir dan printer dapur terhubung, disertai panduan instalasi langkah demi langkah.</p></article>
          </div>
        </div>
      </section>

      <!-- 5. Frequently Asked Questions -->
      <section id="faq-perangkat" class="py-4xl bg-bg-subtle border-t border-border-soft">
        <div class="max-w-[1008px] mx-auto px-lg flex flex-col gap-2xl">
          <div class="flex flex-col items-center text-center gap-md max-w-2xl mx-auto">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">PERTANYAAN UMUM</span>
            <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">Ada Pertanyaan Seputar Perangkat? Kami Siap Membantu.</h2>
            <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">Semua yang perlu Anda ketahui tentang memilih dan menyiapkan perangkat keras POS untuk bisnis kuliner Anda.</p>
          </div>

          <div class="w-full max-w-3xl mx-auto bg-bg rounded-xl border border-border-soft p-lg sm:p-xl">
            <div data-component-id="accordion-group" data-component-type="accordion" data-component-variant="group" class="divide-y divide-border-soft">
              <details class="group py-md" open><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">Apakah saya memerlukan perangkat khusus untuk menggunakan Athena Kitchen POS?</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted">Tidak harus. Anda bisa memulai dengan tablet Android, iPad, atau komputer kasir yang sudah ada, lalu menambahkan printer struk atau layar dapur sesuai kebutuhan operasional.</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">Bisakah saya menggunakan perangkat POS yang sudah saya miliki?</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted">Bisa, selama perangkat memenuhi versi sistem operasi minimum dan printer menggunakan standar perintah ESC/POS melalui koneksi USB, LAN, atau Bluetooth.</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">Printer struk apa saja yang kompatibel?</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted text-balance">Athena Kitchen POS mendukung printer thermal 58mm dan 80mm serta printer dapur berstandar ESC/POS seperti Epson TM series, Star Micronics, dan jajaran printer Athena Print.</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">Apakah saya bisa membeli perangkat secara terpisah?</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted">Ya, setiap perangkat di katalog dapat diajukan penawarannya secara satuan—misalnya hanya printer dapur atau laci kasir tambahan tanpa harus membeli satu paket penuh.</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">Apakah tersedia dukungan instalasi perangkat?</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted">Tersedia. Tim teknis kami menyediakan panduan pemasangan jarak jauh untuk konfigurasi jaringan printer dan kasir, serta opsi kunjungan instalasi untuk area tertentu.</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">Apakah ada garansi untuk perangkat yang dibeli?</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted">Setiap perangkat keras resmi dilengkapi garansi distributor 1 tahun untuk cacat produksi, serta bantuan pengecekan apabila terjadi kendala koneksi selama pemakaian.</p></div></details>
            </div>
          </div>
        </div>
      </section>

      <!-- Closing CTA Box -->
      <section id="cta-perangkat" class="py-4xl">
        <span id="demo" class="scroll-mt-20" aria-hidden="true"></span>
        <div class="max-w-[1008px] mx-auto px-lg">
          <div class="rounded-2xl bg-bg-cream border border-border-soft p-xl sm:p-3xl flex flex-col items-center text-center gap-lg shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">KONSULTASI PERANGKAT</span>
            <h2 data-design-text-token="headline-cta" class="font-headline text-headline-cta-mobile lg:text-headline-cta text-ink text-balance max-w-2xl">Butuh bantuan memilih perangkat untuk kedai Anda?</h2>
            <p data-design-text-token="body-lead" class="font-body text-body-lead text-text-on-cream max-w-prose text-pretty">Diskusikan denah meja kasir dan stasiun dapur Anda bersama tim kami untuk mendapatkan rekomendasi perangkat yang pas.</p>
            <div class="flex flex-wrap items-center justify-center gap-md pt-xs">
              <a href="{{ route('get-demo') }}" class="inline-flex items-center justify-center h-2xl px-lg rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">Jadwalkan Demo</span></a>
              <a href="{{ route('home') }}" class="inline-flex items-center justify-center h-2xl px-lg rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">Kembali ke Beranda</span></a>
            </div>
          </div>
        </div>
      </section>
    </main>

    @include('partials.footer')
</body>
</html>
