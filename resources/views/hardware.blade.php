<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ __('messages.hardware_title') }}</title>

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
            <span data-design-text-token="eyebrow">{{ __('messages.hardware_eyebrow') }}</span>
          </span>

          <h1 data-design-text-token="display" class="font-display text-display-mobile lg:text-display text-ink text-balance max-w-4xl">
            {{ __('messages.hardware_headline_before') }} <span class="text-primary">{{ __('messages.hardware_headline_highlight') }}</span>.
          </h1>

          <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty max-w-prose">
            {{ __('messages.hardware_intro') }}
          </p>

          <!-- Highlights -->
          <div class="flex flex-wrap items-center justify-center gap-sm pt-2xs">
            <span data-design-text-token="caption" class="inline-flex items-center gap-xs px-sm py-2xs rounded-full border border-dashed border-border-dashed bg-bg-paper text-ink font-caption text-caption">
              <svg class="lucide lucide-badge-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-badge-check"/></svg>
              <span>{{ __('messages.hw_highlight_1') }}</span>
            </span>
            <span data-design-text-token="caption" class="inline-flex items-center gap-xs px-sm py-2xs rounded-full border border-dashed border-border-dashed bg-bg-paper text-ink font-caption text-caption">
              <svg class="lucide lucide-sliders-horizontal text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-sliders-horizontal"/></svg>
              <span>{{ __('messages.hw_highlight_2') }}</span>
            </span>
            <span data-design-text-token="caption" class="inline-flex items-center gap-xs px-sm py-2xs rounded-full border border-dashed border-border-dashed bg-bg-paper text-ink font-caption text-caption">
              <svg class="lucide lucide-utensils text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-utensils"/></svg>
              <span>{{ __('messages.hw_highlight_3') }}</span>
            </span>
          </div>

          <div class="flex flex-wrap items-center justify-center gap-md pt-xs">
            <a href="#katalog-perangkat" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-xs h-2xl px-lg rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-150">
              <span data-design-text-token="button">{{ __('messages.hw_cta_primary') }}</span>
            </a>
            <a href="#rekomendasi-paket" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center gap-xs h-2xl px-lg rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-150">
              <span data-design-text-token="button">{{ __('messages.hw_cta_secondary') }}</span>
            </a>
          </div>

          <!-- Hero Hardware Visual -->
          <div class="w-full mt-xl rounded-xl border border-border-soft bg-bg-paper p-sm shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
            <img src="image/hw1.webp" alt="{{ __('messages.hw_hero_img_alt') }}" class="w-full h-[260px] sm:h-[420px] object-cover rounded-lg" data-stitch-original-src="733363b8e4760c9a===../../images/hero_hardware_pos.jpg">
          </div>
        </div>
      </section>

      <!-- 2. Hardware Catalog -->
      <section id="katalog-perangkat" class="py-4xl">
        <div class="max-w-[1008px] mx-auto px-lg flex flex-col gap-2xl">
          <div class="flex flex-col items-start gap-md max-w-2xl">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">{{ __('messages.hw_cat_eyebrow') }}</span>
            <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">{{ __('messages.hw_cat_heading') }}</h2>
            <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">
              {{ __('messages.hw_cat_intro') }}
            </p>
          </div>

          <!-- Search & Sort Bar -->
          <div class="flex flex-col gap-md">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-md items-center">
              <div class="md:col-span-8 relative">
                <label for="hardware-search" class="sr-only">{{ __('messages.search_hardware') }}</label>
                <svg class="lucide lucide-search text-text-muted text-title absolute left-md top-1/2 -translate-y-1/2 pointer-events-none" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-search"/></svg>
                <input id="hardware-search" type="search" placeholder="{{ __('messages.hardware_search_placeholder') }}" class="w-full h-2xl pl-[44px] pr-md rounded-md border border-border-soft bg-bg text-ink font-body text-body placeholder:text-text-muted focus:border-primary focus:ring-1 focus:ring-primary">
              </div>
              <div class="md:col-span-4">
                <label for="hardware-sort" class="sr-only">{{ __('messages.sort_hardware') }}</label>
                <select id="hardware-sort" class="w-full h-2xl px-md rounded-md border border-border-soft bg-bg text-ink font-body text-body focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value="default">{{ __('messages.sort_default') }}</option>
                  <option value="price-asc">{{ __('messages.sort_price_ascending') }}</option>
                  <option value="price-desc">{{ __('messages.sort_price_descending') }}</option>
                  <option value="name-asc">{{ __('messages.sort_name') }}</option>
                </select>
              </div>
            </div>

            <!-- Category Filter Pills -->
            <div id="hardware-filters" class="flex flex-wrap items-center gap-xs" role="group" aria-label="{{ __('messages.hardware_category_filter') }}">
              <button type="button" data-category="all" aria-pressed="true" class="filter-chip inline-flex items-center px-sm py-xs rounded-full border border-border-soft bg-primary text-bg font-button text-button transition-colors duration-150">{{ __('messages.all_hardware') }}</button>
              <button type="button" data-category="Terminal POS" aria-pressed="false" class="filter-chip inline-flex items-center px-sm py-xs rounded-full border border-border-soft bg-bg-paper text-ink hover:bg-primary-tint font-button text-button transition-colors duration-150">{{ __('messages.pos_terminal') }}</button>
              <button type="button" data-category="Printer Struk" aria-pressed="false" class="filter-chip inline-flex items-center px-sm py-xs rounded-full border border-border-soft bg-bg-paper text-ink hover:bg-primary-tint font-button text-button transition-colors duration-150">{{ __('messages.receipt_printer') }}</button>
              <button type="button" data-category="Laci Kasir" aria-pressed="false" class="filter-chip inline-flex items-center px-sm py-xs rounded-full border border-border-soft bg-bg-paper text-ink hover:bg-primary-tint font-button text-button transition-colors duration-150">{{ __('messages.cash_drawer') }}</button>
              <button type="button" data-category="Pemindai Barcode" aria-pressed="false" class="filter-chip inline-flex items-center px-sm py-xs rounded-full border border-border-soft bg-bg-paper text-ink hover:bg-primary-tint font-button text-button transition-colors duration-150">{{ __('messages.barcode_scanner') }}</button>
              <button type="button" data-category="Layar Dapur" aria-pressed="false" class="filter-chip inline-flex items-center px-sm py-xs rounded-full border border-border-soft bg-bg-paper text-ink hover:bg-primary-tint font-button text-button transition-colors duration-150">{{ __('messages.kitchen_display') }}</button>
              <button type="button" data-category="Aksesori" aria-pressed="false" class="filter-chip inline-flex items-center px-sm py-xs rounded-full border border-border-soft bg-bg-paper text-ink hover:bg-primary-tint font-button text-button transition-colors duration-150">{{ __('messages.accessories') }}</button>
            </div>
          </div>

          <!-- Product Grid -->
          <div id="hardware-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg items-stretch">
            <!-- 1. Touchscreen POS Terminal -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-category="Terminal POS" data-name="Touchscreen POS Terminal Athena Pro T2" data-price="8900000" class="hardware-card bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="rounded-lg bg-bg border border-border-soft overflow-hidden aspect-[4/3]"><img src="image/hw2.webp" alt="Touchscreen POS Terminal Athena Pro T2" class="w-full h-full object-cover" data-stitch-original-src="9c1dace3b5cf3a07===../../images/hardware_terminal.jpg"></div>
              <div class="flex items-center justify-between gap-xs"><span data-design-text-token="caption" class="inline-flex items-center px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">{{ __('messages.pos_terminal') }}</span><span data-design-text-token="data" class="font-data text-data text-primary">{{ __('messages.hw_stock_available') }}</span></div>
              <header class="flex flex-col gap-2xs">
                <h3 data-design-text-token="title" class="font-title text-title text-ink">Touchscreen POS Terminal</h3>
                <p data-design-text-token="data" class="font-data text-data text-text-muted">Athena Pro Terminal T2</p>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted pt-2xs">{{ __('messages.hw_prod_1_desc') }}</p>
              </header>
              <div class="mt-auto pt-sm border-t border-dashed border-border-dashed flex flex-col gap-sm">
                <p data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">Rp8.900.000</p>
                <div class="flex flex-wrap items-center gap-xs">
                  <button type="button" data-add-quote class="flex-1 inline-flex items-center justify-center h-2xl px-md rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.add_to_quote') }}</span></button>
                  <a href="{{ route('hardware.detail', ['slug' => 'touchscreen-pos-terminal']) }}" class="inline-flex items-center justify-center h-2xl px-md rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.details') }}</span></a>
                </div>
              </div>
            </article>

            <!-- 2. Tablet POS -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-category="Terminal POS" data-name="Tablet POS Athena Tab S10" data-price="3250000" class="hardware-card bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="rounded-lg bg-bg border border-border-soft overflow-hidden aspect-[4/3]"><img src="image/hw3.webp" alt="Tablet POS Athena Tab S10" class="w-full h-full object-cover" data-stitch-original-src="bbf2c6609aaadbf9===../../images/hardware_tablet_pos.jpg"></div>
              <div class="flex items-center justify-between gap-xs"><span data-design-text-token="caption" class="inline-flex items-center px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">{{ __('messages.pos_terminal') }}</span><span data-design-text-token="data" class="font-data text-data text-primary">{{ __('messages.hw_stock_available') }}</span></div>
              <header class="flex flex-col gap-2xs">
                <h3 data-design-text-token="title" class="font-title text-title text-ink">Tablet POS</h3>
                <p data-design-text-token="data" class="font-data text-data text-text-muted">Athena Tab S10</p>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted pt-2xs">{{ __('messages.hw_prod_2_desc') }}</p>
              </header>
              <div class="mt-auto pt-sm border-t border-dashed border-border-dashed flex flex-col gap-sm">
                <p data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">Rp3.250.000</p>
                <div class="flex flex-wrap items-center gap-xs"><button type="button" data-add-quote class="flex-1 inline-flex items-center justify-center h-2xl px-md rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.add_to_quote') }}</span></button><a href="{{ route('hardware.detail', ['slug' => 'tablet-pos']) }}" class="inline-flex items-center justify-center h-2xl px-md rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.details') }}</span></a></div>
              </div>
            </article>

            <!-- 3. Thermal Receipt Printer -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-category="Printer Struk" data-name="Thermal Receipt Printer Athena Print T80" data-price="1450000" class="hardware-card bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="rounded-lg bg-bg border border-border-soft overflow-hidden aspect-[4/3]"><img src="image/hw4.webp" alt="Thermal Receipt Printer Athena Print T80" class="w-full h-full object-cover" data-stitch-original-src="177e1959875c04c6===../../images/hardware_printer.jpg"></div>
              <div class="flex items-center justify-between gap-xs"><span data-design-text-token="caption" class="inline-flex items-center px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">{{ __('messages.receipt_printer') }}</span><span data-design-text-token="data" class="font-data text-data text-primary">{{ __('messages.hw_stock_available') }}</span></div>
              <header class="flex flex-col gap-2xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">Thermal Receipt Printer</h3><p data-design-text-token="data" class="font-data text-data text-text-muted">Athena Print T80</p><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted pt-2xs">{{ __('messages.hw_prod_3_desc') }}</p></header>
              <div class="mt-auto pt-sm border-t border-dashed border-border-dashed flex flex-col gap-sm"><p data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">Rp1.450.000</p><div class="flex flex-wrap items-center gap-xs"><button type="button" data-add-quote class="flex-1 inline-flex items-center justify-center h-2xl px-md rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.add_to_quote') }}</span></button><a href="{{ route('hardware.detail', ['slug' => 'thermal-receipt-printer']) }}" class="inline-flex items-center justify-center h-2xl px-md rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.details') }}</span></a></div></div>
            </article>

            <!-- 4. Kitchen Printer -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-category="Printer Struk" data-name="Kitchen Printer Athena Impact K76" data-price="2350000" class="hardware-card bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="rounded-lg bg-bg border border-border-soft overflow-hidden aspect-[4/3]"><img src="image/hw5.webp" alt="Kitchen Printer Athena Impact K76" class="w-full h-full object-cover" data-stitch-original-src="66b432a06352e6bc===../../images/hardware_kitchen_printer.jpg"></div>
              <div class="flex items-center justify-between gap-xs"><span data-design-text-token="caption" class="inline-flex items-center px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">{{ __('messages.receipt_printer') }}</span><span data-design-text-token="data" class="font-data text-data text-primary">{{ __('messages.hw_stock_available') }}</span></div>
              <header class="flex flex-col gap-2xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">Kitchen Printer</h3><p data-design-text-token="data" class="font-data text-data text-text-muted">Athena Impact K76</p><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted pt-2xs">{{ __('messages.hw_prod_4_desc') }}</p></header>
              <div class="mt-auto pt-sm border-t border-dashed border-border-dashed flex flex-col gap-sm"><p data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">Rp2.350.000</p><div class="flex flex-wrap items-center gap-xs"><button type="button" data-add-quote class="flex-1 inline-flex items-center justify-center h-2xl px-md rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.add_to_quote') }}</span></button><a href="{{ route('hardware.detail', ['slug' => 'kitchen-printer']) }}" class="inline-flex items-center justify-center h-2xl px-md rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.details') }}</span></a></div></div>
            </article>

            <!-- 5. Cash Drawer -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-category="Laci Kasir" data-name="Cash Drawer Athena CD-410" data-price="490000" class="hardware-card bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="rounded-lg bg-bg border border-border-soft overflow-hidden aspect-[4/3]"><img src="image/hw6.webp" alt="Cash Drawer Athena CD-410" class="w-full h-full object-cover" data-stitch-original-src="a056fb0ad4f3509a===../../images/hardware_cash_drawer.jpg"></div>
              <div class="flex items-center justify-between gap-xs"><span data-design-text-token="caption" class="inline-flex items-center px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">{{ __('messages.cash_drawer') }}</span><span data-design-text-token="data" class="font-data text-data text-primary">{{ __('messages.hw_stock_available') }}</span></div>
              <header class="flex flex-col gap-2xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">Cash Drawer</h3><p data-design-text-token="data" class="font-data text-data text-text-muted">Athena Drawer CD-410</p><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted pt-2xs">{{ __('messages.hw_prod_5_desc') }}</p></header>
              <div class="mt-auto pt-sm border-t border-dashed border-border-dashed flex flex-col gap-sm"><p data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">Rp490.000</p><div class="flex flex-wrap items-center gap-xs"><button type="button" data-add-quote class="flex-1 inline-flex items-center justify-center h-2xl px-md rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.add_to_quote') }}</span></button><a href="{{ route('hardware.detail', ['slug' => 'cash-drawer']) }}" class="inline-flex items-center justify-center h-2xl px-md rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.details') }}</span></a></div></div>
            </article>

            <!-- 6. Barcode Scanner -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-category="Pemindai Barcode" data-name="Barcode Scanner Athena Scan 2D" data-price="750000" class="hardware-card bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="rounded-lg bg-bg border border-border-soft overflow-hidden aspect-[4/3]"><img src="image/hw7.webp" alt="Barcode Scanner Athena Scan 2D Wireless" class="w-full h-full object-cover" data-stitch-original-src="444bbd7273f7043f===../../images/hardware_barcode_scanner.jpg"></div>
              <div class="flex items-center justify-between gap-xs"><span data-design-text-token="caption" class="inline-flex items-center px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">{{ __('messages.barcode_scanner') }}</span><span data-design-text-token="data" class="font-data text-data text-primary">{{ __('messages.hw_stock_available') }}</span></div>
              <header class="flex flex-col gap-2xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">Barcode Scanner</h3><p data-design-text-token="data" class="font-data text-data text-text-muted">Athena Scan 2D Wireless</p><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted pt-2xs">{{ __('messages.hw_prod_6_desc') }}</p></header>
              <div class="mt-auto pt-sm border-t border-dashed border-border-dashed flex flex-col gap-sm"><p data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">Rp750.000</p><div class="flex flex-wrap items-center gap-xs"><button type="button" data-add-quote class="flex-1 inline-flex items-center justify-center h-2xl px-md rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.add_to_quote') }}</span></button><a href="{{ route('hardware.detail', ['slug' => 'barcode-scanner']) }}" class="inline-flex items-center justify-center h-2xl px-md rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.details') }}</span></a></div></div>
            </article>

            <!-- 7. Kitchen Display Monitor -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-category="Layar Dapur" data-name="Kitchen Display Monitor Athena KDS 15" data-price="4200000" class="hardware-card bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="rounded-lg bg-bg border border-border-soft overflow-hidden aspect-[4/3]"><img src="image/hw8.webp" alt="Kitchen Display Monitor Athena KDS 15" class="w-full h-full object-cover" data-stitch-original-src="e5bfb8b73c03d715===../../images/hardware_kds_monitor.jpg"></div>
              <div class="flex items-center justify-between gap-xs"><span data-design-text-token="caption" class="inline-flex items-center px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">{{ __('messages.kitchen_display') }}</span><span data-design-text-token="data" class="font-data text-data text-accent-time">{{ __('messages.hw_stock_limited') }}</span></div>
              <header class="flex flex-col gap-2xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">Kitchen Display Monitor</h3><p data-design-text-token="data" class="font-data text-data text-text-muted">Athena KDS Display 15</p><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted pt-2xs">{{ __('messages.hw_prod_7_desc') }}</p></header>
              <div class="mt-auto pt-sm border-t border-dashed border-border-dashed flex flex-col gap-sm"><p data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">Rp4.200.000</p><div class="flex flex-wrap items-center gap-xs"><button type="button" data-add-quote class="flex-1 inline-flex items-center justify-center h-2xl px-md rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.add_to_quote') }}</span></button><a href="{{ route('hardware.detail', ['slug' => 'kitchen-display-monitor']) }}" class="inline-flex items-center justify-center h-2xl px-md rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.details') }}</span></a></div></div>
            </article>

            <!-- 8. Tablet Stand -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-category="Aksesori" data-name="Tablet Stand Athena Swivel 360" data-price="275000" class="hardware-card bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="rounded-lg bg-bg border border-border-soft overflow-hidden aspect-[4/3]"><img src="image/hw9.webp" alt="Tablet Stand Athena Swivel 360" class="w-full h-full object-cover" data-stitch-original-src="3f57e2de072a7b46===../../images/hardware_tablet_stand.jpg"></div>
              <div class="flex items-center justify-between gap-xs"><span data-design-text-token="caption" class="inline-flex items-center px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">{{ __('messages.accessories') }}</span><span data-design-text-token="data" class="font-data text-data text-primary">{{ __('messages.hw_stock_available') }}</span></div>
              <header class="flex flex-col gap-2xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">Tablet Stand</h3><p data-design-text-token="data" class="font-data text-data text-text-muted">Athena Swivel Stand 360</p><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted pt-2xs">{{ __('messages.hw_prod_8_desc') }}</p></header>
              <div class="mt-auto pt-sm border-t border-dashed border-border-dashed flex flex-col gap-sm"><p data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">Rp275.000</p><div class="flex flex-wrap items-center gap-xs"><button type="button" data-add-quote class="flex-1 inline-flex items-center justify-center h-2xl px-md rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.add_to_quote') }}</span></button><a href="{{ route('hardware.detail', ['slug' => 'tablet-stand']) }}" class="inline-flex items-center justify-center h-2xl px-md rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.details') }}</span></a></div></div>
            </article>
          </div>
          <p id="hardware-empty" class="hidden rounded-lg border border-dashed border-border-dashed bg-bg-paper p-lg text-center font-body text-body text-text-muted" role="status">{{ __('messages.hardware_no_results') }}</p>
        </div>
      </section>

      <!-- 3. Hardware Bundles -->
      <section id="rekomendasi-paket" class="py-4xl bg-bg-subtle border-y border-border-soft">
        <div class="max-w-[1008px] mx-auto px-lg flex flex-col gap-2xl">
          <div class="flex flex-col items-center text-center gap-md max-w-2xl mx-auto">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">{{ __('messages.hw_bundle_eyebrow') }}</span>
            <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">{{ __('messages.hw_bundle_heading') }}</h2>
            <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">{{ __('messages.hw_bundle_intro') }}</p>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-3 gap-lg items-stretch">
            <article class="bg-bg rounded-xl border border-border-soft p-xl flex flex-col gap-md h-full">
              <div class="flex items-center justify-between"><span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums">01</span><span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.hw_bundle_1_tag') }}</span></div>
              <div class="flex flex-col gap-xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.hw_bundle_1_title') }}</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">{{ __('messages.hw_bundle_1_desc') }}</p></div>
              <div class="pt-sm border-t border-dashed border-border-dashed flex flex-col gap-xs">
                <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-text-muted">{{ __('messages.hw_bundle_recommended') }}</span>
                <ul class="flex flex-col gap-xs">
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.hw_bundle_1_item_1') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.hw_bundle_1_item_2') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.hw_bundle_1_item_3') }}</span></li>
                </ul>
              </div>
              <div class="mt-auto pt-md"><a href="https://wa.me/6283176959545" class="w-full inline-flex items-center justify-center gap-xs h-2xl px-lg rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.contact_us') }}</span></a></div>
            </article>

            <article class="bg-bg-paper rounded-xl border-2 border-primary p-xl flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex items-center justify-between gap-xs"><span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums whitespace-nowrap">{{ __('messages.hw_bundle_2_badge') }}</span><span data-design-text-token="caption" class="font-caption text-caption text-primary text-right min-w-0">{{ __('messages.hw_bundle_2_tag') }}</span></div>
              <div class="flex flex-col gap-xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.hw_bundle_2_title') }}</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">{{ __('messages.hw_bundle_2_desc') }}</p></div>
              <div class="pt-sm border-t border-dashed border-border-dashed flex flex-col gap-xs">
                <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-primary">{{ __('messages.hw_bundle_recommended') }}</span>
                <ul class="flex flex-col gap-xs">
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.hw_bundle_2_item_1') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.hw_bundle_2_item_2') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.hw_bundle_2_item_3') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.hw_bundle_2_item_4') }}</span></li>
                </ul>
              </div>
              <div class="mt-auto pt-md"><a href="https://wa.me/6283176959545" class="w-full inline-flex items-center justify-center gap-xs h-2xl px-lg rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.contact_us') }}</span></a></div>
            </article>

            <article class="bg-bg rounded-xl border border-border-soft p-xl flex flex-col gap-md h-full">
              <div class="flex items-center justify-between"><span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums">03</span><span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.hw_bundle_3_tag') }}</span></div>
              <div class="flex flex-col gap-xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.hw_bundle_3_title') }}</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-balance">{{ __('messages.hw_bundle_3_desc') }}</p></div>
              <div class="pt-sm border-t border-dashed border-border-dashed flex flex-col gap-xs">
                <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-text-muted">{{ __('messages.hw_bundle_recommended') }}</span>
                <ul class="flex flex-col gap-xs">
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.hw_bundle_3_item_1') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.hw_bundle_3_item_2') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.hw_bundle_3_item_3') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.hw_bundle_3_item_4') }}</span></li>
                </ul>
              </div>
              <div class="mt-auto pt-md"><a href="https://wa.me/6283176959545" class="w-full inline-flex items-center justify-center gap-xs h-2xl px-lg rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.contact_us') }}</span></a></div>
            </article>
          </div>
          <p data-design-text-token="caption" class="font-caption text-caption text-text-muted text-center">{{ __('messages.hw_bundle_note') }}</p>
        </div>
      </section>

      <!-- 4. Hardware Compatibility -->
      <section id="kompatibilitas" class="py-4xl">
        <div class="max-w-[1008px] mx-auto px-lg flex flex-col gap-2xl">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-2xl items-center">
            <div class="lg:col-span-6 flex flex-col items-start gap-md">
              <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">{{ __('messages.hw_compat_eyebrow') }}</span>
              <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">{{ __('messages.hw_compat_heading') }}</h2>
              <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">{{ __('messages.hw_compat_intro') }}</p>
              <a href="#faq-perangkat" class="inline-flex items-center justify-center gap-xs h-2xl px-lg rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.hw_compat_cta') }}</span></a>
            </div>

            <div class="lg:col-span-6 rounded-xl bg-bg-paper border border-border-soft p-xl flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex items-center justify-between pb-sm border-b border-dashed border-border-dashed"><span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-primary">{{ __('messages.hw_compat_summary_title') }}</span><span data-design-text-token="data" class="font-data text-data text-ink">{{ __('messages.hw_compat_summary_tags') }}</span></div>
              <div class="grid grid-cols-2 gap-sm">
                <div class="rounded-lg bg-bg border border-border-soft p-sm flex items-center gap-xs"><svg class="lucide lucide-tablet-smartphone text-primary text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-tablet-smartphone"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.hw_compat_pill_1') }}</span></div>
                <div class="rounded-lg bg-bg border border-border-soft p-sm flex items-center gap-xs"><svg class="lucide lucide-monitor text-primary text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-monitor"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.hw_compat_pill_2') }}</span></div>
                <div class="rounded-lg bg-bg border border-border-soft p-sm flex items-center gap-xs"><svg class="lucide lucide-bluetooth text-primary text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-bluetooth"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.hw_compat_pill_3') }}</span></div>
                <div class="rounded-lg bg-bg border border-border-soft p-sm flex items-center gap-xs"><svg class="lucide lucide-printer text-primary text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-printer"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.hw_compat_pill_4') }}</span></div>
              </div>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-lg items-stretch">
            <article class="bg-bg-subtle rounded-xl border border-border-soft p-lg flex flex-col gap-xs shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]"><span data-design-text-token="data" class="font-data text-data text-primary tabular-nums">01</span><h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.hw_compat_card_1_title') }}</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">{{ __('messages.hw_compat_card_1_desc') }}</p></article>
            <article class="bg-bg-subtle rounded-xl border border-border-soft p-lg flex flex-col gap-xs shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]"><span data-design-text-token="data" class="font-data text-data text-primary tabular-nums">02</span><h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.hw_compat_card_2_title') }}</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">{{ __('messages.hw_compat_card_2_desc') }}</p></article>
            <article class="bg-bg-subtle rounded-xl border border-border-soft p-lg flex flex-col gap-xs shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]"><span data-design-text-token="data" class="font-data text-data text-primary tabular-nums">03</span><h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.hw_compat_card_3_title') }}</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">{{ __('messages.hw_compat_card_3_desc') }}</p></article>
            <article class="bg-bg-subtle rounded-xl border border-border-soft p-lg flex flex-col gap-xs shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]"><span data-design-text-token="data" class="font-data text-data text-primary tabular-nums">04</span><h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.hw_compat_card_4_title') }}</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">{{ __('messages.hw_compat_card_4_desc') }}</p></article>
          </div>
        </div>
      </section>

      <!-- 5. Frequently Asked Questions -->
      <section id="faq-perangkat" class="py-4xl bg-bg-subtle border-t border-border-soft">
        <div class="max-w-[1008px] mx-auto px-lg flex flex-col gap-2xl">
          <div class="flex flex-col items-center text-center gap-md max-w-2xl mx-auto">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">{{ __('messages.hw_faq_eyebrow') }}</span>
            <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">{{ __('messages.hw_faq_heading') }}</h2>
            <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">{{ __('messages.hw_faq_intro') }}</p>
          </div>

          <div class="w-full max-w-3xl mx-auto bg-bg rounded-xl border border-border-soft p-lg sm:p-xl">
            <div data-component-id="accordion-group" data-component-type="accordion" data-component-variant="group" class="divide-y divide-border-soft">
              <details class="group py-md" open><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">{{ __('messages.hw_faq_q_1') }}</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted">{{ __('messages.hw_faq_a_1') }}</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">{{ __('messages.hw_faq_q_2') }}</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted">{{ __('messages.hw_faq_a_2') }}</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">{{ __('messages.hw_faq_q_3') }}</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted text-balance">{{ __('messages.hw_faq_a_3') }}</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">{{ __('messages.hw_faq_q_4') }}</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted">{{ __('messages.hw_faq_a_4') }}</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">{{ __('messages.hw_faq_q_5') }}</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted">{{ __('messages.hw_faq_a_5') }}</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">{{ __('messages.hw_faq_q_6') }}</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted">{{ __('messages.hw_faq_a_6') }}</p></div></details>
            </div>
          </div>
        </div>
      </section>

      <!-- Closing CTA Box -->
      <section id="cta-perangkat" class="py-4xl">
        <span id="demo" class="scroll-mt-20" aria-hidden="true"></span>
        <div class="max-w-[1008px] mx-auto px-lg">
          <div class="rounded-2xl bg-bg-cream border border-border-soft p-xl sm:p-3xl flex flex-col items-center text-center gap-lg shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">{{ __('messages.hw_cta_eyebrow') }}</span>
            <h2 data-design-text-token="headline-cta" class="font-headline text-headline-cta-mobile lg:text-headline-cta text-ink text-balance max-w-2xl">{{ __('messages.hw_cta_heading') }}</h2>
            <p data-design-text-token="body-lead" class="font-body text-body-lead text-text-on-cream max-w-prose text-pretty">{{ __('messages.hw_cta_intro') }}</p>
            <div class="flex flex-wrap items-center justify-center gap-md pt-xs">
              <a href="{{ route('get-demo') }}" class="inline-flex items-center justify-center h-2xl px-lg rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.hw_cta_btn_demo') }}</span></a>
              <a href="{{ route('home') }}" class="inline-flex items-center justify-center h-2xl px-lg rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.hw_cta_btn_home') }}</span></a>
            </div>
          </div>
        </div>
      </section>
    </main>

    @include('partials.footer')
</body>
</html>