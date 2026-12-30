<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ __('messages.features_title') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Fraunces:opsz,SOFT,WONK,wght@9..144,0,1,600&family=Google+Sans+Flex:opsz,wght@6..144,100..900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-bg text-ink font-body antialiased selection:bg-primary-tint selection:text-ink">
    @include('partials.navbar')

    <main id="top" class="flex-1">
      <svg aria-hidden="true" focusable="false" style="position:absolute;width:0;height:0;overflow:hidden" xmlns="http://www.w3.org/2000/svg">
        <symbol id="icon-receipt-text" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M13 16H8"/><path d="M14 8H8"/><path d="M16 12H8"/><path d="M4 3a1 1 0 0 1 1-1 1.3 1.3 0 0 1 .7.2l.933.6a1.3 1.3 0 0 0 1.4 0l.934-.6a1.3 1.3 0 0 1 1.4 0l.933.6a1.3 1.3 0 0 0 1.4 0l.933-.6a1.3 1.3 0 0 1 1.4 0l.934.6a1.3 1.3 0 0 0 1.4 0l.933-.6A1.3 1.3 0 0 1 19 2a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1 1.3 1.3 0 0 1-.7-.2l-.933-.6a1.3 1.3 0 0 0-1.4 0l-.934.6a1.3 1.3 0 0 1-1.4 0l-.933-.6a1.3 1.3 0 0 0-1.4 0l-.933.6a1.3 1.3 0 0 1-1.4 0l-.934-.6a1.3 1.3 0 0 0-1.4 0l-.933.6a1.3 1.3 0 0 1-.7.2 1 1 0 0 1-1-1z"/>
        </symbol>
        <symbol id="icon-chef-hat" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M10 11v5"/><path d="M14 11v5"/><path d="M6 12.65c0-.457-.316-.844-.727-1.041A4 4 0 0 1 7.52 4.034a1.53 1.53 0 0 0 1.367-.547 4 4 0 0 1 6.225 0 1.53 1.53 0 0 0 1.367.547 4 4 0 0 1 2.248 7.575c-.411.197-.727.584-.727 1.04V19a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2z"/><path d="M6 16h12"/>
        </symbol>
        <symbol id="icon-utensils" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2zm0 0v7"/>
        </symbol>
        <symbol id="icon-circle-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"/><path d="m16 9-5.5 5.5L8 12"/>
        </symbol>
        <symbol id="icon-qr-code" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/>
        </symbol>
        <symbol id="icon-wallet-cards" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 11h3.75a2 2 0 0 1 1.6.8l.45.6a4 4 0 0 0 6.4 0l.45-.6a2 2 0 0 1 1.6-.8H21"/><path d="M3 7h18"/><rect x="3" y="3" width="18" height="18" rx="2"/>
        </symbol>
        <symbol id="icon-banknote" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/>
        </symbol>
        <symbol id="icon-credit-card" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/><path d="M6 14h2"/>
        </symbol>
        <symbol id="icon-chart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M5 21v-6"/><path d="M12 21V9"/><path d="M19 21V3"/>
        </symbol>
        <symbol id="icon-users-round" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M18 21a8 8 0 0 0-16 0"/><circle cx="10" cy="8" r="5"/><path d="M22 20c0-3.37-2-6.5-4-8a5 5 0 0 0-.45-8.3"/>
        </symbol>
        <symbol id="icon-plus" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M5 12h14"/><path d="M12 5v14"/>
        </symbol>
      </svg>

      <!-- 1. Hero Section (Only place with subtle hero glow) -->
      <section id="features" class="relative overflow-hidden pt-2xl pb-3xl border-b border-border-soft" style="background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 75%);">
        <!-- Hero Glow Orbs (strictly restricted to Hero per DESIGN.md) -->
        <div aria-hidden="true" class="pointer-events-none absolute -top-2xl left-1/4 w-[320px] h-[320px] rounded-full" style="background: rgba(2,99,34,0.18); filter: blur(70px);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute top-xl right-1/4 w-[280px] h-[280px] rounded-full" style="background: rgba(11,138,62,0.16); filter: blur(70px);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute bottom-lg left-1/2 -translate-x-1/2 w-[360px] h-[220px] rounded-full" style="background: rgba(2,99,34,0.12); filter: blur(70px);"></div>

        <div class="relative max-w-[1008px] mx-auto px-lg flex flex-col items-center text-center gap-lg">
          <span data-component-id="chip-action" data-component-type="chip" data-component-variant="action" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">
            <span data-design-text-token="eyebrow">{{ __('messages.features_eyebrow') }}</span>
          </span>

          <h1 data-design-text-token="display" class="font-display text-display-mobile lg:text-display text-ink text-balance max-w-4xl">
            {{ __('messages.features_headline_before') }} <span class="text-primary">{{ __('messages.features_headline_highlight') }}</span>.
          </h1>

          <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty max-w-prose">
            {{ __('messages.features_intro') }}
          </p>

          <div class="flex flex-wrap items-center justify-center gap-md pt-xs">
            <a href="#cta-fitur" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-xs h-2xl px-lg rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-150">
              <span data-design-text-token="button">{{ __('messages.features_cta_primary') }}</span>
            </a>

            <a href="#fitur-pos" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center gap-xs h-2xl px-lg rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-150">
              <span data-design-text-token="button">{{ __('messages.features_cta_secondary') }}</span>
            </a>
          </div>

          <!-- Navigasi Kategori Fitur -->
          <nav aria-label="{{ __('messages.features_nav_aria') }}" class="w-full pt-xl">
            <div class="flex flex-wrap items-center justify-center gap-xs">
              <a href="#fitur-pos" class="inline-flex items-center gap-xs px-md py-xs rounded-full border border-border-soft bg-bg text-ink font-button text-button hover:bg-primary-tint hover:text-primary transition-colors duration-150">
                <svg class="lucide lucide-receipt-text text-body text-primary" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-receipt-text"/></svg>
                <span data-design-text-token="button">{{ __('messages.features_nav_pos') }}</span>
              </a>
              <a href="#fitur-kds" class="inline-flex items-center gap-xs px-md py-xs rounded-full border border-border-soft bg-bg text-ink-soft font-button text-button hover:border-ink hover:bg-primary-tint hover:text-primary transition-colors duration-150">
                <svg class="lucide lucide-chef-hat text-body text-primary" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chef-hat"/></svg>
                <span data-design-text-token="button">{{ __('messages.features_nav_kds') }}</span>
              </a>
              <a href="#fitur-menu" class="inline-flex items-center gap-xs px-md py-xs rounded-full border border-border-soft bg-bg text-ink-soft font-button text-button hover:border-ink hover:bg-primary-tint hover:text-primary transition-colors duration-150">
                <svg class="lucide lucide-utensils text-body text-primary" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-utensils"/></svg>
                <span data-design-text-token="button">{{ __('messages.features_nav_menu') }}</span>
              </a>
              <a href="#fitur-pesanan" class="inline-flex items-center gap-xs px-md py-xs rounded-full border border-border-soft bg-bg text-ink-soft font-button text-button hover:border-ink hover:bg-primary-tint hover:text-primary transition-colors duration-150">
                <svg class="lucide lucide-receipt-text text-body text-primary" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-receipt-text"/></svg>
                <span data-design-text-token="button">{{ __('messages.features_nav_orders') }}</span>
              </a>
              <a href="#fitur-pembayaran" class="inline-flex items-center gap-xs px-md py-xs rounded-full border border-border-soft bg-bg text-ink-soft font-button text-button hover:border-ink hover:bg-primary-tint hover:text-primary transition-colors duration-150">
                <svg class="lucide lucide-wallet-cards text-body text-primary" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-wallet-cards"/></svg>
                <span data-design-text-token="button">{{ __('messages.features_nav_payments') }}</span>
              </a>
              <a href="#fitur-laporan" class="inline-flex items-center gap-xs px-md py-xs rounded-full border border-border-soft bg-bg text-ink-soft font-button text-button hover:border-ink hover:bg-primary-tint hover:text-primary transition-colors duration-150">
                <svg class="lucide lucide-chart-no-axes-column-increasing text-body text-primary" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chart"/></svg>
                <span data-design-text-token="button">{{ __('messages.features_nav_reports') }}</span>
              </a>
              <a href="#fitur-tim" class="inline-flex items-center gap-xs px-md py-xs rounded-full border border-border-soft bg-bg text-ink-soft font-button text-button hover:border-ink hover:bg-primary-tint hover:text-primary transition-colors duration-150">
                <svg class="lucide lucide-users-round text-body text-primary" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-users-round"/></svg>
                <span data-design-text-token="button">{{ __('messages.features_nav_team') }}</span>
              </a>
            </div>
          </nav>
        </div>
      </section>

      <!-- 2. Point of Sale -->
      <section id="fitur-pos" class="py-4xl bg-bg">
        <div class="max-w-[1008px] mx-auto px-lg grid grid-cols-1 lg:grid-cols-12 gap-2xl items-center">
          <!-- Copy Column -->
          <div class="lg:col-span-5 flex flex-col items-start gap-md">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">{{ __('messages.feat_pos_eyebrow') }}</span>
            <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">
              {{ __('messages.feat_pos_heading') }}
            </h2>
            <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty">
              {{ __('messages.feat_pos_lead') }}
            </p>
            <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">
              {{ __('messages.feat_pos_desc') }}
            </p>

            <ul class="w-full pt-xs flex flex-col gap-sm">
              <li class="flex items-start gap-sm">
                <svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg>
                <span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_pos_bullet_1') }}</span>
              </li>
              <li class="flex items-start gap-sm">
                <svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg>
                <span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_pos_bullet_2') }}</span>
              </li>
              <li class="flex items-start gap-sm">
                <svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg>
                <span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_pos_bullet_3') }}</span>
              </li>
              <li class="flex items-start gap-sm">
                <svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg>
                <span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_pos_bullet_4') }}</span>
              </li>
            </ul>
          </div>

          <!-- Visual Column: POS Interface Mockup -->
          <div class="lg:col-span-7">
            <div class="rounded-xl border border-border-soft bg-bg-subtle p-md flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <!-- Mockup Top Bar -->
              <div class="flex items-center justify-between gap-sm pb-sm border-b border-border-soft">
                <div class="flex items-center gap-xs">
                  <svg class="lucide lucide-receipt-text text-primary text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-receipt-text"/></svg>
                  <span data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.feat_pos_mock_title') }}</span>
                </div>
                <span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums">{{ __('messages.feat_pos_mock_shift') }}</span>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-12 gap-md items-start">
                <!-- Menu Grid -->
                <div class="md:col-span-7 flex flex-col gap-sm">
                  <div class="flex flex-wrap gap-2xs" role="tablist" aria-label="{{ __('messages.feat_pos_mock_cat_aria') }}">
                    <button type="button" data-pos-cat="all" class="pos-cat-btn px-sm py-2xs rounded-full bg-ink text-bg font-caption text-caption">{{ __('messages.feat_pos_mock_cat_all') }}</button>
                    <button type="button" data-pos-cat="kopi" class="pos-cat-btn px-sm py-2xs rounded-full bg-bg border border-border-soft text-ink-soft font-caption text-caption hover:border-ink">{{ __('messages.feat_pos_mock_cat_coffee') }}</button>
                    <button type="button" data-pos-cat="makanan" class="pos-cat-btn px-sm py-2xs rounded-full bg-bg border border-border-soft text-ink-soft font-caption text-caption hover:border-ink">{{ __('messages.feat_pos_mock_cat_food') }}</button>
                  </div>

                  <div class="grid grid-cols-2 gap-sm">
                    <button type="button" data-pos-add="Kopi Susu Aren" data-pos-price="28000" data-cat="kopi" class="pos-menu-item text-left p-sm rounded-lg border border-border-soft bg-bg hover:border-ink hover:bg-primary-tint transition-colors duration-150 flex flex-col gap-2xs">
                      <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_pos_mock_cat_coffee') }}</span>
                      <span data-design-text-token="body" class="font-body text-body text-ink">Kopi Susu Aren</span>
                      <span data-design-text-token="data" class="font-data text-data text-primary tabular-nums pt-2xs">Rp28.000</span>
                    </button>

                    <button type="button" data-pos-add="Matcha Latte" data-pos-price="34000" data-cat="kopi" class="pos-menu-item text-left p-sm rounded-lg border border-border-soft bg-bg hover:border-ink hover:bg-primary-tint transition-colors duration-150 flex flex-col gap-2xs">
                      <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_pos_mock_cat_non_coffee') }}</span>
                      <span data-design-text-token="body" class="font-body text-body text-ink">Matcha Latte</span>
                      <span data-design-text-token="data" class="font-data text-data text-primary tabular-nums pt-2xs">Rp34.000</span>
                    </button>

                    <button type="button" data-pos-add="Nasi Goreng Kampung" data-pos-price="45000" data-cat="makanan" class="pos-menu-item text-left p-sm rounded-lg border border-border-soft bg-bg hover:border-ink hover:bg-primary-tint transition-colors duration-150 flex flex-col gap-2xs">
                      <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_pos_mock_cat_food') }}</span>
                      <span data-design-text-token="body" class="font-body text-body text-ink">Nasi Goreng Kampung</span>
                      <span data-design-text-token="data" class="font-data text-data text-primary tabular-nums pt-2xs">Rp45.000</span>
                    </button>

                    <button type="button" data-pos-add="Croissant Mentega" data-pos-price="26000" data-cat="makanan" class="pos-menu-item text-left p-sm rounded-lg border border-border-soft bg-bg hover:border-ink hover:bg-primary-tint transition-colors duration-150 flex flex-col gap-2xs">
                      <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_pos_mock_cat_bakery') }}</span>
                      <span data-design-text-token="body" class="font-body text-body text-ink">Croissant Mentega</span>
                      <span data-design-text-token="data" class="font-data text-data text-primary tabular-nums pt-2xs">Rp26.000</span>
                    </button>
                  </div>
                </div>

                <!-- Receipt / Order Cart -->
                <div class="md:col-span-5 rounded-lg border border-border-soft bg-bg-paper p-md flex flex-col gap-sm">
                  <div class="flex items-center justify-between border-b border-dashed border-border-dashed pb-xs">
                    <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-ink">{{ __('messages.feat_pos_mock_cart_title') }}</span>
                    <span data-design-text-token="data" class="font-data text-data text-text-muted tabular-nums">#AK-2048</span>
                  </div>

                  <div id="pos-cart-items" class="flex flex-col gap-xs">
                    <div class="flex items-start justify-between gap-xs">
                      <div class="flex flex-col">
                        <span data-design-text-token="body-small" class="font-body text-body-small text-ink">2× Kopi Susu Aren</span>
                        <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_pos_mock_note_1') }}</span>
                      </div>
                      <span data-design-text-token="data" class="font-data text-data text-ink tabular-nums">Rp56.000</span>
                    </div>
                    <div class="flex items-start justify-between gap-xs">
                      <div class="flex flex-col">
                        <span data-design-text-token="body-small" class="font-body text-body-small text-ink">1× Nasi Goreng Kampung</span>
                        <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_pos_mock_note_2') }}</span>
                      </div>
                      <span data-design-text-token="data" class="font-data text-data text-ink tabular-nums">Rp45.000</span>
                    </div>
                  </div>

                  <div class="border-t border-dashed border-border-dashed pt-xs flex flex-col gap-2xs">
                    <div class="flex items-center justify-between">
                      <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_pos_mock_subtotal') }}</span>
                      <span id="pos-subtotal" data-design-text-token="data" class="font-data text-data text-ink tabular-nums">Rp101.000</span>
                    </div>
                    <div class="flex items-center justify-between">
                      <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_pos_mock_tax') }}</span>
                      <span id="pos-tax" data-design-text-token="data" class="font-data text-data text-ink tabular-nums">Rp10.100</span>
                    </div>
                    <div class="flex flex-wrap items-baseline justify-between gap-xs pt-2xs">
                      <span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_pos_mock_total') }}</span>
                      <span id="pos-total" data-design-text-token="title" class="font-title text-title text-primary tabular-nums min-w-0">Rp111.100</span>
                    </div>
                  </div>

                  <button type="button" id="pos-reset-btn" class="w-full h-2xl px-md rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150">
                    <span data-design-text-token="button">{{ __('messages.feat_pos_mock_submit') }}</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 3. Kitchen Display System -->
      <section id="fitur-kds" class="py-4xl bg-bg-subtle border-y border-border-soft">
        <div class="max-w-[1008px] mx-auto px-lg grid grid-cols-1 lg:grid-cols-12 gap-2xl items-center">
          <!-- Visual Column: KDS Ticket Cards -->
          <div class="lg:col-span-7 order-2 lg:order-1">
            <div class="rounded-xl border border-border-soft bg-bg p-md flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex flex-wrap items-center justify-between gap-sm pb-sm border-b border-border-soft">
                <div class="flex items-center gap-xs">
                  <svg class="lucide lucide-chef-hat text-primary text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chef-hat"/></svg>
                  <span data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.feat_kds_mock_title') }}</span>
                </div>
                <div class="flex items-center gap-xs">
                  <span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums">{{ __('messages.feat_kds_mock_queue') }}</span>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                <!-- Ticket 1: In Progress -->
                <article class="rounded-lg border border-border-soft bg-bg-paper overflow-hidden flex flex-col">
                  <div class="h-xs w-full bg-accent-saffron"></div>
                  <div class="p-md flex flex-col gap-sm flex-1">
                    <div class="flex items-center justify-between gap-xs">
                      <span data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.feat_kds_mock_table_4') }}</span>
                      <span data-design-text-token="data" class="font-data text-data text-accent-time tabular-nums">{{ __('messages.feat_kds_mock_time_4') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                      <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_kds_mock_meta_dine_in') }}</span>
                    </div>
                    <ul class="border-t border-dashed border-border-dashed pt-xs flex flex-col gap-xs">
                      <li class="flex flex-col">
                        <span data-design-text-token="body-small" class="font-body text-body-small text-ink">1× Nasi Goreng Kampung</span>
                        <span data-design-text-token="caption" class="font-caption text-caption text-accent-time">{{ __('messages.feat_kds_mock_note_4_1') }}</span>
                      </li>
                      <li class="flex flex-col">
                        <span data-design-text-token="body-small" class="font-body text-body-small text-ink">2× Ayam Bakar Madu</span>
                        <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_kds_mock_note_4_2') }}</span>
                      </li>
                    </ul>
                    <div class="mt-auto pt-sm">
                      <button type="button" data-kds-toggle class="w-full h-2xl px-md rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150">
                        <span data-design-text-token="button">{{ __('messages.feat_kds_mock_btn_ready') }}</span>
                      </button>
                    </div>
                  </div>
                </article>

                <!-- Ticket 2: Ready / Next -->
                <article class="rounded-lg border border-border-soft bg-bg-paper overflow-hidden flex flex-col">
                  <div class="h-xs w-full bg-primary"></div>
                  <div class="p-md flex flex-col gap-sm flex-1">
                    <div class="flex items-center justify-between gap-xs">
                      <span data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.feat_kds_mock_takeaway') }}</span>
                      <span data-design-text-token="data" class="font-data text-data text-primary tabular-nums">{{ __('messages.feat_kds_mock_time_takeaway') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                      <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_kds_mock_meta_takeaway') }}</span>
                    </div>
                    <ul class="border-t border-dashed border-border-dashed pt-xs flex flex-col gap-xs">
                      <li class="flex flex-col">
                        <span data-design-text-token="body-small" class="font-body text-body-small text-ink">2× Mie Tektek Jawa</span>
                        <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_kds_mock_note_takeaway') }}</span>
                      </li>
                      <li class="flex flex-col">
                        <span data-design-text-token="body-small" class="font-body text-body-small text-ink">1× Tahu Lada Garam</span>
                      </li>
                    </ul>
                    <div class="mt-auto pt-sm">
                      <button type="button" data-kds-toggle class="w-full h-2xl px-md rounded-full border border-ink bg-transparent text-ink font-button text-button hover:bg-primary-tint transition-colors duration-150">
                        <span data-design-text-token="button">{{ __('messages.feat_kds_mock_btn_preparing') }}</span>
                      </button>
                    </div>
                  </div>
                </article>
              </div>
            </div>
          </div>

          <!-- Copy Column -->
          <div class="lg:col-span-5 order-1 lg:order-2 flex flex-col items-start gap-md">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">{{ __('messages.feat_kds_eyebrow') }}</span>
            <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">
              {{ __('messages.feat_kds_heading') }}
            </h2>
            <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty">
              {{ __('messages.feat_kds_lead') }}
            </p>
            <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">
              {{ __('messages.feat_kds_desc') }}
            </p>

            <ul class="w-full pt-xs flex flex-col gap-sm">
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_kds_bullet_1') }}</span></li>
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_kds_bullet_2') }}</span></li>
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_kds_bullet_3') }}</span></li>
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_kds_bullet_4') }}</span></li>
            </ul>
          </div>
        </div>
      </section>

      <!-- 4. Menu Management -->
      <section id="fitur-menu" class="py-4xl bg-bg">
        <div class="max-w-[1008px] mx-auto px-lg grid grid-cols-1 lg:grid-cols-12 gap-2xl items-center">
          <!-- Copy Column -->
          <div class="lg:col-span-5 flex flex-col items-start gap-md">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">{{ __('messages.feat_menu_eyebrow') }}</span>
            <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">
              {{ __('messages.feat_menu_heading') }}
            </h2>
            <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty">
              {{ __('messages.feat_menu_lead') }}
            </p>
            <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">
              {{ __('messages.feat_menu_desc') }}
            </p>

            <ul class="w-full pt-xs flex flex-col gap-sm">
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_menu_bullet_1') }}</span></li>
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_menu_bullet_2') }}</span></li>
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_menu_bullet_3') }}</span></li>
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_menu_bullet_4') }}</span></li>
            </ul>
          </div>

          <!-- Visual Column: Menu Management Dashboard -->
          <div class="lg:col-span-7">
            <div class="rounded-xl border border-border-soft bg-bg-subtle p-md flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex flex-wrap items-center justify-between gap-sm pb-sm border-b border-border-soft">
                <div class="flex items-center gap-xs">
                  <svg class="lucide lucide-utensils text-primary text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-utensils"/></svg>
                  <span data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.feat_menu_mock_title') }}</span>
                </div>
                <span data-design-text-token="button" class="inline-flex items-center gap-2xs px-md py-2xs rounded-full bg-primary-tint text-primary font-button text-button">
                  <svg class="lucide lucide-plus text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-plus"/></svg>
                  <span>{{ __('messages.feat_menu_mock_add') }}</span>
                </span>
              </div>

              <!-- Menu Table -->
              <div class="rounded-lg border border-border-soft bg-bg overflow-x-auto">
                <table class="w-full text-left border-collapse">
                  <thead>
                    <tr class="border-b border-border-soft bg-bg-paper">
                      <th scope="col" class="py-sm px-md font-eyebrow text-eyebrow uppercase text-text-muted">{{ __('messages.feat_menu_col_product') }}</th>
                      <th scope="col" class="py-sm px-md font-eyebrow text-eyebrow uppercase text-text-muted">{{ __('messages.feat_menu_col_category') }}</th>
                      <th scope="col" class="py-sm px-md font-eyebrow text-eyebrow uppercase text-text-muted text-right">{{ __('messages.feat_menu_col_price') }}</th>
                      <th scope="col" class="py-sm px-md font-eyebrow text-eyebrow uppercase text-text-muted text-right">{{ __('messages.feat_menu_col_availability') }}</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-border-soft">
                    <tr>
                      <td class="py-sm px-md font-body text-body-small text-ink">Kopi Susu Gula Aren</td>
                      <td class="py-sm px-md font-caption text-caption text-text-muted">{{ __('messages.feat_menu_cat_coffee_drinks') }}</td>
                      <td class="py-sm px-md font-data text-data text-ink text-right tabular-nums">Rp28.000</td>
                      <td class="py-sm px-md text-right"><span data-design-text-token="data" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data">{{ __('messages.feat_menu_status_available') }}</span></td>
                    </tr>
                    <tr>
                      <td class="py-sm px-md font-body text-body-small text-ink">Nasi Goreng Kampung</td>
                      <td class="py-sm px-md font-caption text-caption text-text-muted">{{ __('messages.feat_menu_cat_main') }}</td>
                      <td class="py-sm px-md font-data text-data text-ink text-right tabular-nums">Rp45.000</td>
                      <td class="py-sm px-md text-right"><span data-design-text-token="data" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data">{{ __('messages.feat_menu_status_available') }}</span></td>
                    </tr>
                    <tr>
                      <td class="py-sm px-md font-body text-body-small text-ink">Croissant Mentega</td>
                      <td class="py-sm px-md font-caption text-caption text-text-muted">{{ __('messages.feat_pos_mock_cat_bakery') }}</td>
                      <td class="py-sm px-md font-data text-data text-ink text-right tabular-nums">Rp26.000</td>
                      <td class="py-sm px-md text-right"><span data-design-text-token="data" class="inline-flex items-center px-sm py-2xs rounded-full bg-bg-cream text-text-on-cream font-data text-data">{{ __('messages.feat_menu_status_out_of_stock') }}</span></td>
                    </tr>
                    <tr>
                      <td class="py-sm px-md font-body text-body-small text-ink">Es Matcha Latte</td>
                      <td class="py-sm px-md font-caption text-caption text-text-muted">{{ __('messages.feat_pos_mock_cat_non_coffee') }}</td>
                      <td class="py-sm px-md font-data text-data text-ink text-right tabular-nums">Rp34.000</td>
                      <td class="py-sm px-md text-right"><span data-design-text-token="data" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data">{{ __('messages.feat_menu_status_available') }}</span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 5. Order Management -->
      <section id="fitur-pesanan" class="py-4xl bg-bg-subtle border-y border-border-soft">
        <div class="max-w-[1008px] mx-auto px-lg grid grid-cols-1 lg:grid-cols-12 gap-2xl items-center">
          <!-- Visual Column: Order Management List -->
          <div class="lg:col-span-7 order-2 lg:order-1">
            <div class="rounded-xl border border-border-soft bg-bg p-md flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex flex-wrap items-center justify-between gap-sm pb-sm border-b border-border-soft">
                <div class="flex items-center gap-xs">
                  <svg class="lucide lucide-receipt-text text-primary text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-receipt-text"/></svg>
                  <span data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.feat_orders_mock_title') }}</span>
                </div>
                <div class="flex items-center gap-2xs">
                  <span class="px-sm py-2xs rounded-full bg-ink text-bg font-caption text-caption">{{ __('messages.feat_orders_tab_active') }}</span>
                  <span class="px-sm py-2xs rounded-full bg-bg-subtle border border-border-soft text-ink-soft font-caption text-caption">{{ __('messages.feat_orders_tab_history') }}</span>
                </div>
              </div>

              <div class="flex flex-col gap-sm">
                <!-- Order Row 1 -->
                <div class="p-md rounded-lg border border-border-soft bg-bg-paper flex flex-wrap items-center justify-between gap-sm">
                  <div class="flex flex-col gap-2xs">
                    <div class="flex items-center gap-xs"><span data-design-text-token="data" class="font-data text-data text-ink tabular-nums">#AK-2048</span><span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_orders_meta_1') }}</span></div>
                    <span data-design-text-token="body-small" class="font-body text-body-small text-ink">2× Kopi Susu Aren, 1× Nasi Goreng Kampung</span>
                  </div>
                  <div class="flex items-center gap-sm"><span data-design-text-token="data" class="font-data text-data text-ink tabular-nums">Rp111.100</span><span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-bg-cream text-accent-time font-data text-data">{{ __('messages.feat_orders_status_preparing') }}</span></div>
                </div>

                <!-- Order Row 2 -->
                <div class="p-md rounded-lg border border-border-soft bg-bg flex flex-wrap items-center justify-between gap-sm">
                  <div class="flex flex-col gap-2xs">
                    <div class="flex items-center gap-xs"><span data-design-text-token="data" class="font-data text-data text-ink tabular-nums">#AK-2047</span><span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_orders_meta_2') }}</span></div>
                    <span data-design-text-token="body-small" class="font-body text-body-small text-ink">2× Mie Tektek Jawa, 1× Tahu Lada Garam</span>
                  </div>
                  <div class="flex items-center gap-sm"><span data-design-text-token="data" class="font-data text-data text-ink tabular-nums">Rp94.600</span><span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data">{{ __('messages.feat_orders_status_ready') }}</span></div>
                </div>

                <!-- Order Row 3 -->
                <div class="p-md rounded-lg border border-border-soft bg-bg flex flex-wrap items-center justify-between gap-sm">
                  <div class="flex flex-col gap-2xs">
                    <div class="flex items-center gap-xs"><span data-design-text-token="data" class="font-data text-data text-ink tabular-nums">#AK-2046</span><span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_orders_meta_3') }}</span></div>
                    <span data-design-text-token="body-small" class="font-body text-body-small text-ink">1× Matcha Latte, 1× Croissant Mentega</span>
                  </div>
                  <div class="flex items-center gap-sm"><span data-design-text-token="data" class="font-data text-data text-ink tabular-nums">Rp66.000</span><span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-bg-subtle border border-border-soft text-text-muted font-data text-data">{{ __('messages.feat_orders_status_done') }}</span></div>
                </div>
              </div>
            </div>
          </div>

          <!-- Copy Column -->
          <div class="lg:col-span-5 order-1 lg:order-2 flex flex-col items-start gap-md">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">{{ __('messages.feat_orders_eyebrow') }}</span>
            <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">{{ __('messages.feat_orders_heading') }}</h2>
            <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty">{{ __('messages.feat_orders_lead') }}</p>
            <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">{{ __('messages.feat_orders_desc') }}</p>

            <ul class="w-full pt-xs flex flex-col gap-sm">
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_orders_bullet_1') }}</span></li>
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_orders_bullet_2') }}</span></li>
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_orders_bullet_3') }}</span></li>
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_orders_bullet_4') }}</span></li>
            </ul>
          </div>
        </div>
      </section>

      <!-- 6. Payments -->
      <section id="fitur-pembayaran" class="py-4xl bg-bg">
        <div class="max-w-[1008px] mx-auto px-lg grid grid-cols-1 lg:grid-cols-12 gap-2xl items-center">
          <!-- Copy Column -->
          <div class="lg:col-span-5 flex flex-col items-start gap-md">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">{{ __('messages.feat_pay_eyebrow') }}</span>
            <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">{{ __('messages.feat_pay_heading') }}</h2>
            <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty">{{ __('messages.feat_pay_lead') }}</p>
            <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">{{ __('messages.feat_pay_desc') }}</p>

            <ul class="w-full pt-xs flex flex-col gap-sm">
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_pay_bullet_1') }}</span></li>
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_pay_bullet_2') }}</span></li>
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_pay_bullet_3') }}</span></li>
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_pay_bullet_4') }}</span></li>
            </ul>
          </div>

          <!-- Visual Column: POS Checkout Mockup -->
          <div class="lg:col-span-7">
            <div class="rounded-xl border border-border-soft bg-bg-subtle p-md grid grid-cols-1 md:grid-cols-12 gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <!-- Receipt Summary -->
              <div class="md:col-span-6 rounded-lg border border-border-soft bg-bg-paper p-md flex flex-col gap-sm">
                <div class="flex items-center justify-between border-b border-dashed border-border-dashed pb-xs">
                  <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-ink">{{ __('messages.feat_pay_mock_summary') }}</span>
                  <span data-design-text-token="data" class="font-data text-data text-text-muted tabular-nums">#AK-2048</span>
                </div>
                <div class="flex flex-col gap-xs py-xs">
                  <div class="flex justify-between font-body text-body-small text-ink"><span>{{ __('messages.feat_pay_mock_subtotal_items') }}</span><span class="font-data text-data tabular-nums">Rp101.000</span></div>
                  <div class="flex justify-between font-body text-body-small text-text-muted"><span>{{ __('messages.feat_pay_mock_tax') }}</span><span class="font-data text-data tabular-nums">Rp10.100</span></div>
                  <div class="flex justify-between font-body text-body-small text-text-muted"><span>{{ __('messages.feat_pay_mock_service') }}</span><span class="font-data text-data tabular-nums">Rp0</span></div>
                </div>
                <div class="border-t border-dashed border-border-dashed pt-sm flex items-baseline justify-between">
                  <span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_pay_mock_total') }}</span>
                  <span data-design-text-token="title-stat" class="font-title text-title-stat text-primary tabular-nums">Rp111.100</span>
                </div>
              </div>

              <!-- Payment Method Selector -->
              <div class="md:col-span-6 rounded-lg border border-border-soft bg-bg p-md flex flex-col gap-sm">
                <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-text-muted">{{ __('messages.feat_pay_mock_method_title') }}</span>

                <div class="grid grid-cols-1 gap-xs">
                  <div class="p-sm rounded-md border-2 border-primary bg-primary-tint flex items-center justify-between">
                    <div class="flex items-center gap-xs">
                      <svg class="lucide lucide-qr-code text-primary text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-qr-code"/></svg>
                      <span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.feat_pay_mock_qris') }}</span>
                    </div>
                    <span data-design-text-token="data" class="font-data text-data text-primary">{{ __('messages.feat_pay_mock_selected') }}</span>
                  </div>

                  <div class="p-sm rounded-md border border-border-soft bg-bg flex items-center justify-between">
                    <div class="flex items-center gap-xs">
                      <svg class="lucide lucide-banknote text-text-muted text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-banknote"/></svg>
                      <span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.feat_pay_mock_cash') }}</span>
                    </div>
                    <span data-design-text-token="data" class="font-data text-data text-text-muted tabular-nums">Rp111.100</span>
                  </div>

                  <div class="p-sm rounded-md border border-border-soft bg-bg flex items-center justify-between">
                    <div class="flex items-center gap-xs">
                      <svg class="lucide lucide-credit-card text-text-muted text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-credit-card"/></svg>
                      <span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.feat_pay_mock_card') }}</span>
                    </div>
                    <span data-design-text-token="data" class="font-data text-data text-text-muted">EDC</span>
                  </div>
                </div>

                <div class="mt-auto pt-xs">
                  <div class="w-full h-2xl px-md rounded-full bg-primary text-bg font-button text-button flex items-center justify-center">
                    <span data-design-text-token="button">{{ __('messages.feat_pay_mock_confirm') }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 7. Reports & Analytics -->
      <section id="fitur-laporan" class="py-4xl bg-bg-subtle border-y border-border-soft">
        <div class="max-w-[1008px] mx-auto px-lg grid grid-cols-1 lg:grid-cols-12 gap-2xl items-center">
          <!-- Visual Column: Analytics Dashboard -->
          <div class="lg:col-span-7 order-2 lg:order-1">
            <div class="rounded-xl border border-border-soft bg-bg p-md flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex flex-wrap items-center justify-between gap-sm pb-sm border-b border-border-soft">
                <div class="flex items-center gap-xs">
                  <svg class="lucide lucide-chart-no-axes-column-increasing text-primary text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chart"/></svg>
                  <span data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.feat_reports_mock_title') }}</span>
                </div>
                <span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums">{{ __('messages.feat_reports_mock_range') }}</span>
              </div>

              <!-- KPI Row -->
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-sm">
                <div class="p-md rounded-lg border border-border-soft bg-bg-paper flex flex-col gap-2xs">
                  <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_reports_kpi_sales') }}</span>
                  <span data-design-text-token="title-stat" class="font-title text-title-stat text-ink tabular-nums">Rp14,8 jt</span>
                  <span data-design-text-token="data" class="font-data text-data text-primary tabular-nums">{{ __('messages.feat_reports_kpi_sales_delta') }}</span>
                </div>
                <div class="p-md rounded-lg border border-border-soft bg-bg flex flex-col gap-2xs">
                  <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_reports_kpi_tx') }}</span>
                  <span data-design-text-token="title-stat" class="font-title text-title-stat text-ink tabular-nums">312</span>
                  <span data-design-text-token="data" class="font-data text-data text-text-muted tabular-nums">{{ __('messages.feat_reports_kpi_tx_avg') }}</span>
                </div>
                <div class="p-md rounded-lg border border-border-soft bg-bg flex flex-col gap-2xs">
                  <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_reports_kpi_top') }}</span>
                  <span data-design-text-token="title" class="font-title text-title text-ink">Kopi Susu Aren</span>
                  <span data-design-text-token="data" class="font-data text-data text-primary tabular-nums">{{ __('messages.feat_reports_kpi_top_qty') }}</span>
                </div>
              </div>

              <!-- Bar Chart & Top Products -->
              <div class="grid grid-cols-1 sm:grid-cols-12 gap-md items-end pt-xs">
                <div class="sm:col-span-7 p-md rounded-lg border border-border-soft bg-bg flex flex-col gap-sm">
                  <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-text-muted">{{ __('messages.feat_reports_chart_title') }}</span>
                  <div class="grid grid-cols-7 gap-xs items-end h-[112px] pt-sm">
                    <div class="flex flex-col items-center gap-2xs h-full justify-end"><div class="w-full rounded-t-sm bg-primary-tint h-[45%]"></div><span data-design-text-token="data" class="font-data text-data text-text-muted">{{ __('messages.feat_reports_day_mon') }}</span></div>
                    <div class="flex flex-col items-center gap-2xs h-full justify-end"><div class="w-full rounded-t-sm bg-primary-tint h-[58%]"></div><span data-design-text-token="data" class="font-data text-data text-text-muted">{{ __('messages.feat_reports_day_tue') }}</span></div>
                    <div class="flex flex-col items-center gap-2xs h-full justify-end"><div class="w-full rounded-t-sm bg-primary-tint h-[52%]"></div><span data-design-text-token="data" class="font-data text-data text-text-muted">{{ __('messages.feat_reports_day_wed') }}</span></div>
                    <div class="flex flex-col items-center gap-2xs h-full justify-end"><div class="w-full rounded-t-sm bg-primary-tint h-[68%]"></div><span data-design-text-token="data" class="font-data text-data text-text-muted">{{ __('messages.feat_reports_day_thu') }}</span></div>
                    <div class="flex flex-col items-center gap-2xs h-full justify-end"><div class="w-full rounded-t-sm bg-primary h-[84%]"></div><span data-design-text-token="data" class="font-data text-data text-ink">{{ __('messages.feat_reports_day_fri') }}</span></div>
                    <div class="flex flex-col items-center gap-2xs h-full justify-end"><div class="w-full rounded-t-sm bg-primary h-[96%]"></div><span data-design-text-token="data" class="font-data text-data text-ink">{{ __('messages.feat_reports_day_sat') }}</span></div>
                    <div class="flex flex-col items-center gap-2xs h-full justify-end"><div class="w-full rounded-t-sm bg-primary h-[88%]"></div><span data-design-text-token="data" class="font-data text-data text-ink">{{ __('messages.feat_reports_day_sun') }}</span></div>
                  </div>
                </div>

                <div class="sm:col-span-5 p-md rounded-lg border border-border-soft bg-bg-paper flex flex-col gap-xs">
                  <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-text-muted">{{ __('messages.feat_reports_top_list_title') }}</span>
                  <div class="flex items-center justify-between pt-2xs"><span data-design-text-token="body-small" class="font-body text-body-small text-ink">1. Kopi Susu Aren</span><span data-design-text-token="data" class="font-data text-data text-primary tabular-nums">148</span></div>
                  <div class="flex items-center justify-between"><span data-design-text-token="body-small" class="font-body text-body-small text-ink">2. Nasi Goreng</span><span data-design-text-token="data" class="font-data text-data text-ink tabular-nums">94</span></div>
                  <div class="flex items-center justify-between"><span data-design-text-token="body-small" class="font-body text-body-small text-ink">3. Matcha Latte</span><span data-design-text-token="data" class="font-data text-data text-ink tabular-nums">76</span></div>
                </div>
              </div>
            </div>
          </div>

          <!-- Copy Column -->
          <div class="lg:col-span-5 order-1 lg:order-2 flex flex-col items-start gap-md">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">{{ __('messages.feat_reports_eyebrow') }}</span>
            <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">{{ __('messages.feat_reports_heading') }}</h2>
            <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty">{{ __('messages.feat_reports_lead') }}</p>
            <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">{{ __('messages.feat_reports_desc') }}</p>

            <ul class="w-full pt-xs flex flex-col gap-sm">
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_reports_bullet_1') }}</span></li>
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_reports_bullet_2') }}</span></li>
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_reports_bullet_3') }}</span></li>
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_reports_bullet_4') }}</span></li>
            </ul>
          </div>
        </div>
      </section>

      <!-- 8. Team Management -->
      <section id="fitur-tim" class="py-4xl bg-bg">
        <div class="max-w-[1008px] mx-auto px-lg grid grid-cols-1 lg:grid-cols-12 gap-2xl items-center">
          <!-- Copy Column -->
          <div class="lg:col-span-5 flex flex-col items-start gap-md">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">{{ __('messages.feat_team_eyebrow') }}</span>
            <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">{{ __('messages.feat_team_heading') }}</h2>
            <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty">{{ __('messages.feat_team_lead') }}</p>
            <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">{{ __('messages.feat_team_desc') }}</p>

            <ul class="w-full pt-xs flex flex-col gap-sm">
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_team_bullet_1') }}</span></li>
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_team_bullet_2') }}</span></li>
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_team_bullet_3') }}</span></li>
              <li class="flex items-start gap-sm"><svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body" class="font-body text-body text-ink">{{ __('messages.feat_team_bullet_4') }}</span></li>
            </ul>
          </div>

          <!-- Visual Column: Staff Management Dashboard -->
          <div class="lg:col-span-7">
            <div class="rounded-xl border border-border-soft bg-bg-subtle p-md flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex flex-wrap items-center justify-between gap-sm pb-sm border-b border-border-soft">
                <div class="flex items-center gap-xs">
                  <svg class="lucide lucide-users-round text-primary text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-users-round"/></svg>
                  <span data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.feat_team_mock_title') }}</span>
                </div>
                <span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums">{{ __('messages.feat_team_mock_roles') }}</span>
              </div>

              <div class="flex flex-col gap-sm">
                <div class="p-md rounded-lg border border-border-soft bg-bg-paper flex flex-wrap items-center justify-between gap-sm">
                  <div class="flex items-center gap-sm">
                    <span class="w-xl h-xl rounded-full bg-primary-tint text-primary font-title text-body inline-flex items-center justify-center shrink-0">RN</span>
                    <div class="flex flex-col"><span data-design-text-token="body" class="font-body text-body text-ink">Raka Nugraha</span><span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_team_role_1_desc') }}</span></div>
                  </div>
                  <span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data">{{ __('messages.feat_team_role_1_badge') }}</span>
                </div>

                <div class="p-md rounded-lg border border-border-soft bg-bg flex flex-wrap items-center justify-between gap-sm">
                  <div class="flex items-center gap-sm">
                    <span class="w-xl h-xl rounded-full bg-bg-cream text-text-on-cream font-title text-body inline-flex items-center justify-center shrink-0">SP</span>
                    <div class="flex flex-col"><span data-design-text-token="body" class="font-body text-body text-ink">Siti Permata</span><span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_team_role_2_desc') }}</span></div>
                  </div>
                  <span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-bg-subtle border border-border-soft text-ink font-data text-data">{{ __('messages.feat_team_role_2_badge') }}</span>
                </div>

                <div class="p-md rounded-lg border border-border-soft bg-bg flex flex-wrap items-center justify-between gap-sm">
                  <div class="flex items-center gap-sm">
                    <span class="w-xl h-xl rounded-full bg-bg-cream text-text-on-cream font-title text-body inline-flex items-center justify-center shrink-0">DW</span>
                    <div class="flex flex-col"><span data-design-text-token="body" class="font-body text-body text-ink">Dimas Wijaya</span><span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.feat_team_role_3_desc') }}</span></div>
                  </div>
                  <span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-bg-subtle border border-border-soft text-ink font-data text-data">{{ __('messages.feat_team_role_3_badge') }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Bottom CTA Section -->
      <section id="cta-fitur" class="py-4xl bg-bg-subtle border-t border-border-soft">
        <div class="max-w-[1008px] mx-auto px-lg">
          <div class="rounded-2xl border border-border-soft bg-bg-cream p-2xl md:p-3xl flex flex-col items-center text-center gap-lg shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-bg-paper border border-dashed border-border-dashed text-text-on-cream font-eyebrow text-eyebrow uppercase">{{ __('messages.feat_cta_eyebrow') }}</span>
            <h2 data-design-text-token="headline-cta" class="font-headline text-headline-cta-mobile lg:text-headline-cta text-ink text-balance max-w-3xl">{{ __('messages.feat_cta_heading') }}</h2>
            <p data-design-text-token="body-lead" class="font-body text-body-lead text-text-on-cream max-w-prose text-pretty">
              {{ __('messages.feat_cta_desc') }}
            </p>
            <div class="flex flex-wrap items-center justify-center gap-md pt-xs">
              <a href="{{ route('get-demo') }}" class="inline-flex items-center justify-center h-2xl px-lg rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150">
                <span data-design-text-token="button">{{ __('messages.feat_cta_primary') }}</span>
              </a>
              <a href="{{ route('hardware') }}#katalog-perangkat" class="inline-flex items-center justify-center h-2xl px-lg rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150">
                <span data-design-text-token="button">{{ __('messages.feat_cta_secondary') }}</span>
              </a>
            </div>
          </div>
        </div>
      </section>
    </main>

    @include('partials.footer')
</body>
</html>