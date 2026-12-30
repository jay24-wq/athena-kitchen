<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ __('messages.ecosystem_title') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Fraunces:opsz,SOFT,WONK,wght@9..144,0,1,600&family=Google+Sans+Flex:opsz,wght@6..144,100..900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans-ui text-[#14201A] antialiased selection:bg-[#026322] selection:text-white">
    @include('partials.navbar')

    <main id="top" class="flex-1">
      <svg aria-hidden="true" focusable="false" style="position:absolute;width:0;height:0;overflow:hidden" xmlns="http://www.w3.org/2000/svg">
        <symbol id="icon-wifi" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 8.82a15 15 0 0 1 20 0"/><path d="M5 12.859a10 10 0 0 1 14 0"/><path d="M8.5 16.429a5 5 0 0 1 7 0"/><path d="M12 20h.01"/></symbol>
        <symbol id="icon-receipt-text" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 16H8"/><path d="M14 8H8"/><path d="M16 12H8"/><path d="M4 3a1 1 0 0 1 1-1 1.3 1.3 0 0 1 .7.2l.933.6a1.3 1.3 0 0 0 1.4 0l.934-.6a1.3 1.3 0 0 1 1.4 0l.933.6a1.3 1.3 0 0 0 1.4 0l.933-.6a1.3 1.3 0 0 1 1.4 0l.934.6a1.3 1.3 0 0 0 1.4 0l.933-.6A1.3 1.3 0 0 1 19 2a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1 1.3 1.3 0 0 1-.7-.2l-.933-.6a1.3 1.3 0 0 0-1.4 0l-.934.6a1.3 1.3 0 0 1-1.4 0l-.933-.6a1.3 1.3 0 0 0-1.4 0l-.933.6a1.3 1.3 0 0 1-1.4 0l-.934-.6a1.3 1.3 0 0 0-1.4 0l-.933.6a1.3 1.3 0 0 1-.7.2 1 1 0 0 1-1-1z"/></symbol>
        <symbol id="icon-chef-hat" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 11v5"/><path d="M14 11v5"/><path d="M6 12.65c0-.457-.316-.844-.727-1.041A4 4 0 0 1 7.52 4.034a1.53 1.53 0 0 0 1.367-.547 4 4 0 0 1 6.225 0 1.53 1.53 0 0 0 1.367.547 4 4 0 0 1 2.248 7.575c-.411.197-.727.584-.727 1.04V19a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2z"/><path d="M6 16h12"/></symbol>
        <symbol id="icon-chart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 21v-6"/><path d="M12 21V9"/><path d="M19 21V3"/></symbol>
        <symbol id="icon-search" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/></symbol>
        <symbol id="icon-arrow-right" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></symbol>
        <symbol id="icon-qr-code" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/></symbol>
        <symbol id="icon-package" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11.73 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 22 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 4 8v8a2 2 0 0 0 1 1.73z"/><path d="M12 22V12"/><path d="m3.29 7 8.71 5 8.71-5"/><path d="m7.5 4.27 9 5.15"/></symbol>
        <symbol id="icon-store" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10h18l-1.5-6h-15z"/><path d="M5 10v10h14V10"/><path d="M9 20v-6h6v6"/><path d="M3 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/></symbol>
        <symbol id="icon-bar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h14l-2 7H7z"/><path d="m7 10 2 11h6l2-11"/><path d="M9 15h6"/></symbol>
        <symbol id="icon-circle-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m16 9-5.5 5.5L8 12"/></symbol>
        <symbol id="icon-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
        <symbol id="icon-wallet" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="15" rx="2"/><path d="M3 10h18"/><path d="M16 15h.01"/><path d="M5 6V4a2 2 0 0 1 2-2h10"/></symbol>
        <symbol id="icon-search-x" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m13.5 8.5-5 5"/><path d="m8.5 8.5 5 5"/><path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/></symbol>
        <symbol id="icon-sliders" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 5H3"/><path d="M12 19H3"/><path d="M14 3v4"/><path d="M16 17v4"/><path d="M21 12h-9"/><path d="M21 19h-5"/><path d="M21 5h-7"/><path d="M8 10v4"/><path d="M8 12H3"/></symbol>
        <symbol id="icon-layout-grid-plus" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18h6"/><path d="M18 15v6"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="3" y="3" width="7" height="7" rx="1"/></symbol>
        <symbol id="icon-trending-up" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 7h6v6"/><path d="m22 7-8.5 8.5-5-5L2 17"/></symbol>
      </svg>

      <section class="relative overflow-hidden pt-3xl pb-3xl" style="background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 82%);">
        <div aria-hidden="true" class="pointer-events-none absolute -top-2xl left-1/3 w-[340px] h-[340px] rounded-full" style="background: rgba(2,99,34,0.14); filter: blur(70px);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute top-xl right-1/4 w-[260px] h-[260px] rounded-full" style="background: rgba(11,138,62,0.12); filter: blur(70px);"></div>

        <div class="relative max-w-[1200px] mx-auto px-lg flex flex-col gap-2xl">
          <div class="max-w-3xl mx-auto text-center flex flex-col items-center gap-lg">
            <span data-component-id="chip-action" data-component-type="chip" data-component-variant="action" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">
              <span data-design-text-token="eyebrow">{{ __('messages.nav_ecosystem') }}</span>
            </span>

            <h1 data-design-text-token="display" class="font-display text-display-mobile lg:text-display text-ink text-balance">
              {{ __('messages.ecosystem_headline_before') }} <span class="text-primary">{{ __('messages.ecosystem_headline_highlight') }}</span> {{ __('messages.ecosystem_headline_after') }}
            </h1>

            <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty max-w-2xl">
              {{ __('messages.ecosystem_intro') }}
            </p>

            <div class="flex flex-wrap items-center justify-center gap-md pt-xs">
              <a href="#our-ecosystem" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="h-2xl px-lg rounded-full bg-primary text-bg font-button text-button inline-flex items-center justify-center gap-xs hover:bg-primary-surface transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <span data-design-text-token="button">{{ __('messages.eco_cta_primary') }}</span>
                <svg class="lucide lucide-arrow-down text-body-lead rotate-90" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-arrow-right"/></svg>
              </a>
              <a href="{{ route('get-demo') }}" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="h-2xl px-lg rounded-full bg-bg text-ink border border-ink font-button text-button inline-flex items-center justify-center hover:bg-primary-tint transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <span data-design-text-token="button">{{ __('messages.eco_cta_secondary') }}</span>
              </a>
            </div>
          </div>

          <div class="rounded-2xl border border-border-soft bg-bg-paper p-lg sm:p-2xl flex flex-col gap-xl shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
            <div class="flex flex-wrap items-center justify-between gap-md pb-md border-b border-dashed border-border-dashed">
              <div class="flex items-center gap-sm">
                <span class="w-2xl h-2xl rounded-md bg-primary text-bg inline-flex items-center justify-center shrink-0">
                  <svg class="lucide lucide-hub text-title-stat" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-package"/></svg>
                </span>
                <div>
                  <span data-design-text-token="data" class="font-data text-data uppercase text-primary tabular-nums">{{ __('messages.ecosystem_map_eyebrow') }}</span>
                  <p data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.ecosystem_map_title') }}</p>
                </div>
              </div>
              <div class="flex flex-wrap items-center gap-xs">
                <span data-design-text-token="caption" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption tabular-nums">{{ __('messages.ecosystem_map_available') }}</span>
                <span data-design-text-token="caption" class="px-sm py-2xs rounded-full bg-bg-cream border border-border-soft text-text-on-cream font-caption text-caption tabular-nums">{{ __('messages.ecosystem_map_coming_soon') }}</span>
              </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-lg">
              <div class="rounded-xl border border-border-soft bg-bg p-lg flex flex-col gap-md">
                <div class="flex items-center justify-between gap-sm">
                  <span data-design-text-token="data" class="font-data text-data uppercase text-primary tabular-nums">{{ __('messages.ecosystem_group_1') }}</span>
                  <svg class="lucide lucide-restaurant text-title text-primary" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chef-hat"/></svg>
                </div>
                <div class="flex flex-col gap-xs">
                  <div class="rounded-lg border border-ink bg-bg-paper px-md py-sm flex items-center justify-between gap-sm">
                    <div class="flex items-center gap-xs min-w-0">
                      <svg class="lucide lucide-point-of-sale text-body-lead text-primary shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-receipt-text"/></svg>
                      <span data-design-text-token="body-small" class="font-body text-body-small text-ink">AthenaKitchen</span>
                    </div>
                    <span data-design-text-token="caption" class="px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption shrink-0">{{ __('messages.status_available') }}</span>
                  </div>
                  <div class="rounded-lg border border-border-soft bg-bg px-md py-sm flex items-center justify-between gap-sm">
                    <div class="flex items-center gap-xs min-w-0">
                      <svg class="lucide lucide-storefront text-body-lead text-primary shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-store"/></svg>
                      <span data-design-text-token="body-small" class="font-body text-body-small text-ink">Athena Kasir</span>
                    </div>
                    <span data-design-text-token="caption" class="px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption shrink-0">{{ __('messages.status_available') }}</span>
                  </div>
                  <div class="rounded-lg border border-border-soft bg-bg-subtle px-md py-sm flex items-center justify-between gap-sm">
                    <div class="flex items-center gap-xs min-w-0">
                      <svg class="lucide lucide-local-bar text-body-lead text-text-muted shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-bar"/></svg>
                      <span data-design-text-token="body-small" class="font-body text-body-small text-ink-soft">Athena Bar</span>
                    </div>
                    <span data-design-text-token="caption" class="px-xs py-2xs rounded-full bg-bg-cream text-text-on-cream font-caption text-caption shrink-0">{{ __('messages.status_coming_soon') }}</span>
                  </div>
                </div>
              </div>

              <div class="rounded-xl border border-border-soft bg-bg p-lg flex flex-col gap-md">
                <div class="flex items-center justify-between gap-sm">
                  <span data-design-text-token="data" class="font-data text-data uppercase text-primary tabular-nums">{{ __('messages.ecosystem_group_2') }}</span>
                  <svg class="lucide lucide-wifi text-title text-primary" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-wifi"/></svg>
                </div>
                <div class="flex flex-col gap-xs">
                  <div class="rounded-lg border border-ink bg-bg-cream px-md py-sm flex items-center justify-between gap-sm">
                    <div class="flex items-center gap-xs min-w-0">
                      <svg class="lucide lucide-wifi text-body-lead text-primary shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-wifi"/></svg>
                      <span data-design-text-token="body-small" class="font-body text-body-small text-ink">AthenaLabs</span>
                    </div>
                    <span data-design-text-token="caption" class="px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption shrink-0">{{ __('messages.status_available') }}</span>
                  </div>
                  <div class="rounded-lg border border-border-soft bg-bg-subtle px-md py-sm flex items-center justify-between gap-sm">
                    <div class="flex items-center gap-xs min-w-0">
                      <svg class="lucide lucide-widgets text-body-lead text-text-muted shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-package"/></svg>
                      <span data-design-text-token="body-small" class="font-body text-body-small text-ink-soft">Athena Apps</span>
                    </div>
                    <span data-design-text-token="caption" class="px-xs py-2xs rounded-full bg-bg-cream text-text-on-cream font-caption text-caption shrink-0">{{ __('messages.status_coming_soon') }}</span>
                  </div>
                </div>
              </div>

              <div class="rounded-xl border border-border-soft bg-bg p-lg flex flex-col gap-md">
                <div class="flex items-center justify-between gap-sm">
                  <span data-design-text-token="data" class="font-data text-data uppercase text-primary tabular-nums">{{ __('messages.ecosystem_group_3') }}</span>
                  <svg class="lucide lucide-inventory text-title text-primary" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-package"/></svg>
                </div>
                <div class="flex flex-col gap-xs">
                  <div class="rounded-lg border border-border-soft bg-bg-subtle px-md py-sm flex items-center justify-between gap-sm">
                    <div class="flex items-center gap-xs min-w-0">
                      <svg class="lucide lucide-inventory text-body-lead text-text-muted shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-package"/></svg>
                      <span data-design-text-token="body-small" class="font-body text-body-small text-ink-soft">Athena Inventory</span>
                    </div>
                    <span data-design-text-token="caption" class="px-xs py-2xs rounded-full bg-bg-cream text-text-on-cream font-caption text-caption shrink-0">{{ __('messages.status_coming_soon') }}</span>
                  </div>
                  <div class="rounded-lg border border-border-soft bg-bg-subtle px-md py-sm flex items-center justify-between gap-sm">
                    <div class="flex items-center gap-xs min-w-0">
                      <svg class="lucide lucide-wallet text-body-lead text-text-muted shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-wallet"/></svg>
                      <span data-design-text-token="body-small" class="font-body text-body-small text-ink-soft">Athena Finance</span>
                    </div>
                    <span data-design-text-token="caption" class="px-xs py-2xs rounded-full bg-bg-cream text-text-on-cream font-caption text-caption shrink-0">{{ __('messages.status_coming_soon') }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="our-ecosystem" aria-labelledby="our-ecosystem-heading" class="py-3xl border-t border-border-soft bg-bg">
        <div class="max-w-[1200px] mx-auto px-lg flex flex-col gap-2xl">
          <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-lg">
            <div class="max-w-2xl flex flex-col gap-sm">
              <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-primary">{{ __('messages.solutions_eyebrow') }}</span>
              <h2 id="our-ecosystem-heading" data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">
                {{ __('messages.solutions_heading') }}
              </h2>
              <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty">
                {{ __('messages.solutions_intro') }}
              </p>
            </div>

            <div id="ecosystem-filters" class="inline-flex flex-wrap items-center gap-xs p-2xs rounded-full border border-border-soft bg-bg-subtle self-start" role="group" aria-label="Filter status produk">
              <button type="button" data-filter="all" aria-pressed="true" class="filter-tab h-xl px-md rounded-full bg-primary text-bg font-button text-button transition-colors duration-150 tabular-nums focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">{{ __('messages.solutions_filter_all') }}</button>
              <button type="button" data-filter="available" aria-pressed="false" class="filter-tab h-xl px-md rounded-full bg-transparent text-ink-soft font-button text-button transition-colors duration-150 tabular-nums focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">{{ __('messages.solutions_filter_available') }}</button>
              <button type="button" data-filter="coming-soon" aria-pressed="false" class="filter-tab h-xl px-md rounded-full bg-transparent text-ink-soft font-button text-button transition-colors duration-150 tabular-nums focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">{{ __('messages.solutions_filter_coming_soon') }}</button>
            </div>
          </div>

          <div id="ecosystem-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-lg items-stretch">
            <article data-status="available" class="solution-card rounded-xl border border-border-soft bg-bg-paper p-xl flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex flex-wrap items-start justify-between gap-sm">
                <span class="w-2xl h-2xl rounded-md bg-primary text-bg inline-flex items-center justify-center shrink-0"><svg class="lucide lucide-point-of-sale text-title-stat" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-receipt-text"/></svg></span>
                <span data-design-text-token="caption" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption shrink-0">{{ __('messages.status_available') }}</span>
              </div>
              <div class="flex flex-col gap-2xs">
                <span data-design-text-token="data" class="font-data text-data uppercase text-primary">{{ __('messages.sol_kitchen_cat') }}</span>
                <h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.sol_kitchen_title') }}</h3>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">{{ __('messages.sol_kitchen_desc') }}</p>
              </div>
              <ul class="flex flex-col gap-xs pt-xs border-t border-dashed border-border-dashed font-body text-body-small text-ink-soft">
                <li class="flex items-start gap-xs"><svg class="lucide lucide-check-circle text-body-lead text-primary shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span>{{ __('messages.sol_kitchen_feat_1') }}</span></li>
                <li class="flex items-start gap-xs"><svg class="lucide lucide-check-circle text-body-lead text-primary shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span>{{ __('messages.sol_kitchen_feat_2') }}</span></li>
                <li class="flex items-start gap-xs"><svg class="lucide lucide-check-circle text-body-lead text-primary shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span>{{ __('messages.sol_kitchen_feat_3') }}</span></li>
              </ul>
              <div class="mt-auto pt-sm">
                <a href="{{ route('features') }}#fitur-pos" class="w-full h-2xl px-md rounded-full bg-primary text-bg font-button text-button inline-flex items-center justify-center gap-xs hover:bg-primary-surface transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="button">{{ __('messages.solutions_btn_explore') }}</span><svg class="lucide lucide-arrow-right text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-arrow-right"/></svg></a>
              </div>
            </article>

            <article data-status="available" class="solution-card rounded-xl border border-border-soft bg-bg-cream p-xl flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex flex-wrap items-start justify-between gap-sm">
                <span class="w-2xl h-2xl rounded-md bg-bg border border-ink text-primary inline-flex items-center justify-center shrink-0"><svg class="lucide lucide-wifi text-title-stat" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-wifi"/></svg></span>
                <span data-design-text-token="caption" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption shrink-0">{{ __('messages.status_available') }}</span>
              </div>
              <div class="flex flex-col gap-2xs">
                <span data-design-text-token="data" class="font-data text-data uppercase text-text-on-cream">{{ __('messages.sol_labs_cat') }}</span>
                <h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.sol_labs_title') }}</h3>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-on-cream text-pretty">{{ __('messages.sol_labs_desc') }}</p>
              </div>
              <ul class="flex flex-col gap-xs pt-xs border-t border-dashed border-border-dashed font-body text-body-small text-ink-soft">
                <li class="flex items-start gap-xs"><svg class="lucide lucide-check-circle text-body-lead text-primary shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span>{{ __('messages.sol_labs_feat_1') }}</span></li>
                <li class="flex items-start gap-xs"><svg class="lucide lucide-check-circle text-body-lead text-primary shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span>{{ __('messages.sol_labs_feat_2') }}</span></li>
                <li class="flex items-start gap-xs"><svg class="lucide lucide-check-circle text-body-lead text-primary shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span>{{ __('messages.sol_labs_feat_3') }}</span></li>
              </ul>
              <div class="mt-auto pt-sm">
                <a href="https://athenalabs.id/" target="_blank" rel="noopener noreferrer" class="w-full h-2xl px-md rounded-full bg-bg border border-ink text-ink font-button text-button inline-flex items-center justify-center gap-xs hover:bg-primary-tint transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="button">{{ __('messages.solutions_btn_explore') }}</span><svg class="lucide lucide-arrow-right text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-arrow-right"/></svg></a>
              </div>
            </article>

            <article data-status="available" class="solution-card rounded-xl border border-border-soft bg-bg p-xl flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex flex-wrap items-start justify-between gap-sm">
                <span class="w-2xl h-2xl rounded-md bg-primary-tint text-primary inline-flex items-center justify-center shrink-0"><svg class="lucide lucide-storefront text-title-stat" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-store"/></svg></span>
                <span data-design-text-token="caption" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption shrink-0">{{ __('messages.status_available') }}</span>
              </div>
              <div class="flex flex-col gap-2xs">
                <span data-design-text-token="data" class="font-data text-data uppercase text-primary">{{ __('messages.sol_kasir_cat') }}</span>
                <h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.sol_kasir_title') }}</h3>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">{{ __('messages.sol_kasir_desc') }}</p>
              </div>
              <ul class="flex flex-col gap-xs pt-xs border-t border-dashed border-border-dashed font-body text-body-small text-ink-soft">
                <li class="flex items-start gap-xs"><svg class="lucide lucide-check-circle text-body-lead text-primary shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span>{{ __('messages.sol_kasir_feat_1') }}</span></li>
                <li class="flex items-start gap-xs"><svg class="lucide lucide-check-circle text-body-lead text-primary shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span>{{ __('messages.sol_kasir_feat_2') }}</span></li>
                <li class="flex items-start gap-xs"><svg class="lucide lucide-check-circle text-body-lead text-primary shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span>{{ __('messages.sol_kasir_feat_3') }}</span></li>
              </ul>
              <div class="mt-auto pt-sm">
                <a href="{{ route('features') }}#fitur-pos" class="w-full h-2xl px-md rounded-full bg-bg border border-ink text-ink font-button text-button inline-flex items-center justify-center gap-xs hover:bg-primary-tint transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="button">{{ __('messages.solutions_btn_explore') }}</span><svg class="lucide lucide-arrow-right text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-arrow-right"/></svg></a>
              </div>
            </article>

            <article data-status="coming-soon" class="solution-card rounded-xl border border-border-soft bg-bg-subtle p-xl flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex flex-wrap items-start justify-between gap-sm">
                <span class="w-2xl h-2xl rounded-md bg-bg border border-border-soft text-ink-soft inline-flex items-center justify-center shrink-0"><svg class="lucide lucide-local-bar text-title-stat" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-bar"/></svg></span>
                <span data-design-text-token="caption" class="px-sm py-2xs rounded-full bg-bg-cream border border-border-soft text-text-on-cream font-caption text-caption shrink-0">{{ __('messages.status_coming_soon') }}</span>
              </div>
              <div class="flex flex-col gap-2xs">
                <span data-design-text-token="data" class="font-data text-data uppercase text-text-muted">{{ __('messages.sol_bar_cat') }}</span>
                <h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.sol_bar_title') }}</h3>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">{{ __('messages.sol_bar_desc') }}</p>
              </div>
              <ul class="flex flex-col gap-xs pt-xs border-t border-dashed border-border-dashed font-body text-body-small text-text-muted">
                <li class="flex items-start gap-xs"><svg class="lucide lucide-clock text-body-lead text-text-muted shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-clock"/></svg><span>{{ __('messages.sol_bar_feat_1') }}</span></li>
                <li class="flex items-start gap-xs"><svg class="lucide lucide-clock text-body-lead text-text-muted shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-clock"/></svg><span>{{ __('messages.sol_bar_feat_2') }}</span></li>
                <li class="flex items-start gap-xs"><svg class="lucide lucide-clock text-body-lead text-text-muted shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-clock"/></svg><span>{{ __('messages.sol_bar_feat_3') }}</span></li>
              </ul>
              <div class="mt-auto pt-sm"><span data-design-text-token="caption" class="w-full h-2xl px-md rounded-full bg-bg border border-border-soft text-text-muted font-caption text-caption inline-flex items-center justify-center">{{ __('messages.solutions_btn_dev') }}</span></div>
            </article>

            <article data-status="coming-soon" class="solution-card rounded-xl border border-border-soft bg-bg-subtle p-xl flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex flex-wrap items-start justify-between gap-sm">
                <span class="w-2xl h-2xl rounded-md bg-bg border border-border-soft text-ink-soft inline-flex items-center justify-center shrink-0"><svg class="lucide lucide-inventory text-title-stat" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-package"/></svg></span>
                <span data-design-text-token="caption" class="px-sm py-2xs rounded-full bg-bg-cream border border-border-soft text-text-on-cream font-caption text-caption shrink-0">{{ __('messages.status_coming_soon') }}</span>
              </div>
              <div class="flex flex-col gap-2xs">
                <span data-design-text-token="data" class="font-data text-data uppercase text-text-muted">{{ __('messages.sol_inventory_cat') }}</span>
                <h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.sol_inventory_title') }}</h3>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">{{ __('messages.sol_inventory_desc') }}</p>
              </div>
              <ul class="flex flex-col gap-xs pt-xs border-t border-dashed border-border-dashed font-body text-body-small text-text-muted">
                <li class="flex items-start gap-xs"><svg class="lucide lucide-clock text-body-lead text-text-muted shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-clock"/></svg><span>{{ __('messages.sol_bar_feat_1') }}</span></li>
                <li class="flex items-start gap-xs"><svg class="lucide lucide-clock text-body-lead text-text-muted shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-clock"/></svg><span>{{ __('messages.sol_bar_feat_2') }}</span></li>
                <li class="flex items-start gap-xs"><svg class="lucide lucide-clock text-body-lead text-text-muted shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-clock"/></svg><span>{{ __('messages.sol_bar_feat_3') }}</span></li>
              </ul>
              <div class="mt-auto pt-sm"><span data-design-text-token="caption" class="w-full h-2xl px-md rounded-full bg-bg border border-border-soft text-text-muted font-caption text-caption inline-flex items-center justify-center">{{ __('messages.solutions_btn_dev') }}</span></div>
            </article>

            <article data-status="coming-soon" class="solution-card rounded-xl border border-border-soft bg-bg-subtle p-xl flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex flex-wrap items-start justify-between gap-sm">
                <span class="w-2xl h-2xl rounded-md bg-bg border border-border-soft text-ink-soft inline-flex items-center justify-center shrink-0"><svg class="lucide lucide-wallet text-title-stat" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-wallet"/></svg></span>
                <span data-design-text-token="caption" class="px-sm py-2xs rounded-full bg-bg-cream border border-border-soft text-text-on-cream font-caption text-caption shrink-0">{{ __('messages.status_coming_soon') }}</span>
              </div>
              <div class="flex flex-col gap-2xs">
                <span data-design-text-token="data" class="font-data text-data uppercase text-text-muted">{{ __('messages.sol_finance_cat') }}</span>
                <h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.sol_finance_title') }}</h3>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">{{ __('messages.sol_finance_desc') }}</p>
              </div>
              <ul class="flex flex-col gap-xs pt-xs border-t border-dashed border-border-dashed font-body text-body-small text-text-muted">
                <li class="flex items-start gap-xs"><svg class="lucide lucide-clock text-body-lead text-text-muted shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-clock"/></svg><span>{{ __('messages.sol_finance_feat_1') }}</span></li>
                <li class="flex items-start gap-xs"><svg class="lucide lucide-clock text-body-lead text-text-muted shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-clock"/></svg><span>{{ __('messages.sol_finance_feat_2') }}</span></li>
                <li class="flex items-start gap-xs"><svg class="lucide lucide-clock text-body-lead text-text-muted shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-clock"/></svg><span>{{ __('messages.sol_finance_feat_3') }}</span></li>
              </ul>
              <div class="mt-auto pt-sm"><span data-design-text-token="caption" class="w-full h-2xl px-md rounded-full bg-bg border border-border-soft text-text-muted font-caption text-caption inline-flex items-center justify-center">{{ __('messages.solutions_btn_dev') }}</span></div>
            </article>

            <article data-status="coming-soon" class="solution-card rounded-xl border border-border-soft bg-bg-subtle p-xl flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex flex-wrap items-start justify-between gap-sm">
                <span class="w-2xl h-2xl rounded-md bg-bg border border-border-soft text-ink-soft inline-flex items-center justify-center shrink-0"><svg class="lucide lucide-widgets text-title-stat" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-package"/></svg></span>
                <span data-design-text-token="caption" class="px-sm py-2xs rounded-full bg-bg-cream border border-border-soft text-text-on-cream font-caption text-caption shrink-0">{{ __('messages.status_coming_soon') }}</span>
              </div>
              <div class="flex flex-col gap-2xs">
                <span data-design-text-token="data" class="font-data text-data uppercase text-text-muted">{{ __('messages.sol_apps_cat') }}</span>
                <h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.sol_apps_title') }}</h3>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">{{ __('messages.sol_apps_desc') }}</p>
              </div>
              <ul class="flex flex-col gap-xs pt-xs border-t border-dashed border-border-dashed font-body text-body-small text-text-muted">
                <li class="flex items-start gap-xs"><svg class="lucide lucide-clock text-body-lead text-text-muted shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-clock"/></svg><span>{{ __('messages.sol_apps_feat_1') }}</span></li>
                <li class="flex items-start gap-xs"><svg class="lucide lucide-clock text-body-lead text-text-muted shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-clock"/></svg><span>{{ __('messages.sol_apps_feat_2') }}</span></li>
                <li class="flex items-start gap-xs"><svg class="lucide lucide-clock text-body-lead text-text-muted shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-clock"/></svg><span>{{ __('messages.sol_apps_feat_3') }}</span></li>
              </ul>
              <div class="mt-auto pt-sm"><span data-design-text-token="caption" class="w-full h-2xl px-md rounded-full bg-bg border border-border-soft text-text-muted font-caption text-caption inline-flex items-center justify-center">{{ __('messages.solutions_btn_dev') }}</span></div>
            </article>
          </div>
        </div>
      </section>

      <section aria-labelledby="why-athena-heading" class="py-3xl border-t border-border-soft bg-bg">
        <div class="max-w-[1200px] mx-auto px-lg grid grid-cols-1 lg:grid-cols-12 gap-2xl items-start">
          <div class="lg:col-span-5 flex flex-col gap-sm">
            <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-primary">{{ __('messages.why_athena_eyebrow') }}</span>
            <h2 id="why-athena-heading" data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">{{ __('messages.why_athena_heading') }}</h2>
            <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty">{{ __('messages.why_athena_intro') }}</p>
          </div>

          <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-lg items-stretch">
            <article class="rounded-xl border border-border-soft bg-bg-subtle p-lg flex flex-col gap-sm shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex items-center justify-between"><span data-design-text-token="data" class="font-data text-data text-primary tabular-nums">01</span><svg class="lucide lucide-tune text-title text-primary" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-sliders"/></svg></div>
              <h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.why_athena_1_title') }}</h3>
              <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">{{ __('messages.why_athena_1_desc') }}</p>
            </article>
            <article class="rounded-xl border border-border-soft bg-bg-subtle p-lg flex flex-col gap-sm shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex items-center justify-between"><span data-design-text-token="data" class="font-data text-data text-primary tabular-nums">02</span><svg class="lucide lucide-fact-check text-title text-primary" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg></div>
              <h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.why_athena_2_title') }}</h3>
              <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">{{ __('messages.why_athena_2_desc') }}</p>
            </article>
            <article class="rounded-xl border border-border-soft bg-bg-subtle p-lg flex flex-col gap-sm shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex items-center justify-between"><span data-design-text-token="data" class="font-data text-data text-primary tabular-nums">03</span><svg class="lucide lucide-dashboard-customize text-title text-primary" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-layout-grid-plus"/></svg></div>
              <h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.why_athena_3_title') }}</h3>
              <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">{{ __('messages.why_athena_3_desc') }}</p>
            </article>
            <article class="rounded-xl border border-border-soft bg-bg-subtle p-lg flex flex-col gap-sm shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex items-center justify-between"><span data-design-text-token="data" class="font-data text-data text-primary tabular-nums">04</span><svg class="lucide lucide-trending-up text-title text-primary" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-trending-up"/></svg></div>
              <h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.why_athena_4_title') }}</h3>
              <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">{{ __('messages.why_athena_4_desc') }}</p>
            </article>
          </div>
        </div>
      </section>

      <section aria-labelledby="discover-more-heading" class="py-3xl border-t border-border-soft bg-bg-subtle">
        <div class="max-w-[1200px] mx-auto px-lg flex flex-col gap-2xl">
          <div class="max-w-2xl flex flex-col gap-sm">
            <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-primary">{{ __('messages.discover_eyebrow') }}</span>
            <h2 id="discover-more-heading" data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">{{ __('messages.discover_heading') }}</h2>
            <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty">{{ __('messages.discover_intro') }}</p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-lg items-stretch">
            <article class="rounded-xl border border-border-soft bg-bg p-lg flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex items-center justify-between gap-sm"><span class="w-xl h-xl rounded-md bg-bg-subtle text-ink-soft inline-flex items-center justify-center shrink-0"><svg class="lucide lucide-local-bar text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-bar"/></svg></span><span data-design-text-token="caption" class="px-sm py-2xs rounded-full bg-bg-cream border border-border-soft text-text-on-cream font-caption text-caption">Coming Soon</span></div>
              <div class="flex flex-col gap-2xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.sol_bar_title') }}</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-balance">{{ __('messages.sol_bar_desc') }}</p></div>
            </article>
            <article class="rounded-xl border border-border-soft bg-bg p-lg flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex items-center justify-between gap-sm"><span class="w-xl h-xl rounded-md bg-bg-subtle text-ink-soft inline-flex items-center justify-center shrink-0"><svg class="lucide lucide-inventory text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-package"/></svg></span><span data-design-text-token="caption" class="px-sm py-2xs rounded-full bg-bg-cream border border-border-soft text-text-on-cream font-caption text-caption">Coming Soon</span></div>
              <div class="flex flex-col gap-2xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.sol_inventory_title') }}</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-balance">{{ __('messages.sol_inventory_desc') }}</p></div>
            </article>
            <article class="rounded-xl border border-border-soft bg-bg p-lg flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex items-center justify-between gap-sm"><span class="w-xl h-xl rounded-md bg-bg-subtle text-ink-soft inline-flex items-center justify-center shrink-0"><svg class="lucide lucide-wallet text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-wallet"/></svg></span><span data-design-text-token="caption" class="px-sm py-2xs rounded-full bg-bg-cream border border-border-soft text-text-on-cream font-caption text-caption">Coming Soon</span></div>
              <div class="flex flex-col gap-2xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.sol_finance_title') }}</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-balance">{{ __('messages.sol_finance_desc') }}</p></div>
            </article>
            <article class="rounded-xl border border-border-soft bg-bg p-lg flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex items-center justify-between gap-sm"><span class="w-xl h-xl rounded-md bg-bg-subtle text-ink-soft inline-flex items-center justify-center shrink-0"><svg class="lucide lucide-widgets text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-package"/></svg></span><span data-design-text-token="caption" class="px-sm py-2xs rounded-full bg-bg-cream border border-border-soft text-text-on-cream font-caption text-caption">Coming Soon</span></div>
              <div class="flex flex-col gap-2xs"><h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.sol_apps_title') }}</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-balance">{{ __('messages.sol_apps_desc') }}</p></div>
            </article>
          </div>
        </div>
      </section>

      <section aria-label="Mulai bersama Athena Ecosystem" class="py-3xl bg-bg">
        <div class="max-w-[1008px] mx-auto px-lg">
          <div class="rounded-2xl bg-bg-cream border border-border-soft p-xl sm:p-3xl flex flex-col items-center text-center gap-lg shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">{{ __('messages.eco_cta_eyebrow') }}</span>
            <h2 data-design-text-token="headline-cta" class="font-headline text-headline-cta-mobile lg:text-headline-cta text-ink text-balance max-w-2xl">{{ __('messages.eco_cta_heading') }}</h2>
            <p data-design-text-token="body-lead" class="font-body text-body-lead text-text-on-cream max-w-prose text-pretty">{{ __('messages.eco_cta_intro') }}.</p>
            <div class="flex flex-wrap items-center justify-center gap-md pt-xs">
              <a href="#our-ecosystem" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="h-2xl px-lg rounded-full bg-primary text-bg font-button text-button inline-flex items-center justify-center gap-xs hover:bg-primary-surface transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <span data-design-text-token="button">{{ __('messages.eco_cta_primary') }}</span>
                <svg class="lucide lucide-arrow-up text-body-lead -rotate-90" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-arrow-right"/></svg>
              </a>
              <a href="https://wa.me/6283176959545" target="_blank" rel="noopener noreferrer" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="h-2xl px-lg rounded-full bg-transparent text-ink border border-ink font-button text-button inline-flex items-center justify-center hover:bg-primary-tint transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <span data-design-text-token="button">{{ __('messages.eco_cta_secondary') }}</span>
              </a>
            </div>
          </div>
        </div>
      </section>
    </main>

    @include('partials.footer')
</body>
</html>
