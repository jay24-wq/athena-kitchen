<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ __('messages.pricing_title') }}</title>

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
            <span data-design-text-token="eyebrow">{{ __('messages.pricing_eyebrow') }}</span>
          </span>

          <h1 data-design-text-token="display" class="font-display text-display-mobile lg:text-display text-ink text-balance max-w-4xl">
            {{ __('messages.pricing_headline_before') }} <span class="text-primary">{{ __('messages.pricing_headline_highlight') }}</span>.
          </h1>

          <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty max-w-prose">
            {{ __('messages.pricing_intro') }}
          </p>

          <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty max-w-prose">
            {{ __('messages.pricing_description') }}
          </p>

          <!-- Billing Toggle -->
          <div class="pt-sm flex flex-col items-center gap-sm">
            <div class="inline-flex items-center p-2xs rounded-full border border-border-soft bg-bg" role="group" aria-label="{{ __('messages.billing_cycle') }}" data-billing-toggle>
              <button type="button" id="billing-monthly" data-billing="monthly" aria-pressed="true" class="px-lg py-xs rounded-full bg-ink text-bg font-button text-button transition-colors duration-150">
                <span data-design-text-token="button">{{ __('messages.monthly') }}</span>
              </button>
              <button type="button" id="billing-yearly" data-billing="yearly" aria-pressed="false" class="px-lg py-xs rounded-full bg-transparent text-ink font-button text-button hover:bg-primary-tint transition-colors duration-150">
                <span data-design-text-token="button">{{ __('messages.annual') }}</span>
              </button>
            </div>
            <span data-design-text-token="caption" class="inline-flex items-center gap-2xs px-sm py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">
              <svg class="lucide lucide-piggy-bank text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-piggy-bank"/></svg>
              <span>{{ __('messages.annual_savings') }}</span>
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
                <span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums">Starter</span>
                <span data-design-text-token="caption" class="font-caption text-caption text-text-muted text-right">{{ __('messages.price_starter_tag') }}</span>
              </div>

              <div class="flex flex-col gap-xs">
                <h2 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.price_starter_title') }}</h2>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">{{ __('messages.price_starter_desc') }}</p>
              </div>

              <div class="py-sm border-y border-dashed border-border-dashed flex flex-col gap-2xs">
                <div class="flex items-baseline gap-2xs">
                  <span data-design-text-token="title-stat" data-plan-price="starter" data-monthly-price="199000" data-yearly-monthly-price="159200" data-yearly-total="1910400" class="font-headline text-title-stat text-ink tabular-nums">Rp199.000</span>
                  <span data-design-text-token="body-small" data-plan-interval="starter" class="font-body text-body-small text-text-muted">{{ __('messages.price_interval_month') }}</span>
                </div>
                <span data-design-text-token="caption" data-plan-note="starter" class="font-caption text-caption text-text-muted tabular-nums">{{ __('messages.price_billed_monthly') }}</span>
              </div>

              <div class="flex flex-col gap-xs">
                <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-text-muted">{{ __('messages.price_features_included') }}</span>
                <ul class="flex flex-col gap-xs">
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_starter_feat_1') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_starter_feat_2') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_starter_feat_3') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_starter_feat_4') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_starter_feat_5') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_starter_feat_6') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_starter_feat_7') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_starter_feat_8') }}</span></li>
                </ul>
              </div>

              <div class="mt-auto pt-sm">
                <a href="#cta-harga" class="w-full inline-flex items-center justify-center h-2xl px-lg rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.price_starter_cta') }}</span></a>
              </div>
            </article>

            <!-- 02. Growth (Most Popular) -->
            <article class="bg-bg-paper rounded-xl border-2 border-primary p-xl flex flex-col gap-lg h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex items-center justify-between gap-xs">
                <span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums whitespace-nowrap">Growth</span>
                <span data-design-text-token="caption" class="font-caption text-caption text-primary text-right min-w-0">{{ __('messages.price_growth_tag') }}</span>
              </div>

              <div class="flex flex-col gap-xs">
                <h2 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.price_growth_title') }}</h2>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">{{ __('messages.price_growth_desc') }}</p>
              </div>

              <div class="py-sm border-y border-dashed border-border-dashed flex flex-col gap-2xs">
                <div class="flex items-baseline gap-2xs">
                  <span data-design-text-token="title-stat" data-plan-price="growth" data-monthly-price="349000" data-yearly-monthly-price="279200" data-yearly-total="3350400" class="font-headline text-title-stat text-primary tabular-nums">Rp349.000</span>
                  <span data-design-text-token="body-small" data-plan-interval="growth" class="font-body text-body-small text-text-muted">{{ __('messages.price_interval_month') }}</span>
                </div>
                <span data-design-text-token="caption" data-plan-note="growth" class="font-caption text-caption text-text-muted tabular-nums">{{ __('messages.price_billed_monthly') }}</span>
              </div>

              <div class="flex flex-col gap-xs">
                <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-primary">{{ __('messages.price_features_included') }}</span>
                <ul class="flex flex-col gap-xs">
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_growth_feat_1') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_growth_feat_2') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_growth_feat_3') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_growth_feat_4') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_growth_feat_5') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_growth_feat_6') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_growth_feat_7') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_growth_feat_8') }}</span></li>
                </ul>
              </div>

              <div class="mt-auto pt-sm"><a href="#cta-harga" class="w-full inline-flex items-center justify-center h-2xl px-lg rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.price_growth_cta') }}</span></a></div>
            </article>

            <!-- 03. Enterprise -->
            <article class="bg-bg rounded-xl border border-border-soft p-xl flex flex-col gap-lg h-full">
              <div class="flex items-center justify-between gap-xs">
                <span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums">Enterprise</span>
                <span data-design-text-token="caption" class="font-caption text-caption text-text-muted text-right">{!! __('messages.price_ent_tag') !!}</span>
              </div>

              <div class="flex flex-col gap-xs">
                <h2 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.price_ent_title') }}</h2>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">{{ __('messages.price_ent_desc') }}</p>
              </div>

              <div class="py-sm border-y border-dashed border-border-dashed flex flex-col gap-2xs">
                <div class="flex items-baseline gap-2xs"><span data-design-text-token="title-stat" class="font-headline text-title-stat text-ink">{{ __('messages.price_ent_price') }}</span></div>
                <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.price_ent_note') }}</span>
              </div>

              <div class="flex flex-col gap-xs">
                <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-text-muted">{{ __('messages.price_features_included') }}</span>
                <ul class="flex flex-col gap-xs">
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_ent_feat_1') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_ent_feat_2') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_ent_feat_3') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_ent_feat_4') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_ent_feat_5') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_ent_feat_6') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_ent_feat_7') }}</span></li>
                  <li class="flex items-center gap-xs"><svg class="lucide lucide-circle-check text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg><span data-design-text-token="body-small" class="font-body text-body-small text-ink">{{ __('messages.price_ent_feat_8') }}</span></li>
                </ul>
              </div>

              <div class="mt-auto pt-sm"><a href="#cta-harga" class="w-full inline-flex items-center justify-center h-2xl px-lg rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.price_ent_cta') }}</span></a></div>
            </article>
          </div>
        </div>
      </section>

      <!-- 3. Compare Plans -->
      <section id="perbandingan-paket" class="py-4xl bg-bg-subtle border-y border-border-soft">
        <div class="max-w-[1008px] mx-auto px-lg flex flex-col gap-2xl">
          <div class="flex flex-col items-center text-center gap-md max-w-2xl mx-auto">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">{{ __('messages.price_comp_eyebrow') }}</span>
            <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">{{ __('messages.price_comp_heading') }}</h2>
            <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty">{{ __('messages.price_comp_intro') }}</p>
          </div>

          <div class="rounded-xl border border-border-soft bg-bg overflow-x-auto shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
            <table class="w-full text-left border-collapse min-w-[600px]">
              <thead><tr class="border-b border-border-soft bg-bg-paper"><th scope="col" class="py-md px-lg font-eyebrow text-eyebrow uppercase text-text-muted">{{ __('messages.price_comp_col_feature') }}</th><th scope="col" class="py-md px-lg font-title text-title text-ink text-center">Starter</th><th scope="col" class="py-md px-lg font-title text-title text-primary text-center">Growth</th><th scope="col" class="py-md px-lg font-title text-title text-ink text-center">Enterprise</th></tr></thead>
              <tbody class="divide-y divide-border-soft">
                <tr><td class="py-sm px-lg font-body text-body text-ink">{{ __('messages.price_comp_row_pos') }}</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">{{ __('messages.price_comp_row_menu') }}</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">{{ __('messages.price_comp_row_orders') }}</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">{{ __('messages.price_comp_row_payments') }}</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">{{ __('messages.price_comp_row_reports') }}</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">{{ __('messages.price_comp_row_kds') }}</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_unavailable') }}"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">{{ __('messages.price_comp_row_analytics') }}</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_unavailable') }}"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">{{ __('messages.price_comp_row_staff') }}</td><td class="py-sm px-lg text-center"><span data-design-text-token="caption" class="font-caption text-caption text-ink-soft">{{ __('messages.price_comp_basic') }}</span></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">{{ __('messages.price_comp_row_multi') }}</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_unavailable') }}"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_unavailable') }}"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">{{ __('messages.price_comp_row_dashboard') }}</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_unavailable') }}"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_unavailable') }}"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">{{ __('messages.price_comp_row_integrations') }}</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_unavailable') }}"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_unavailable') }}"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td></tr>
                <tr><td class="py-sm px-lg font-body text-body text-ink">{{ __('messages.price_comp_row_support') }}</td><td class="py-sm px-lg text-center"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_unavailable') }}"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center bg-bg-paper"><svg class="lucide lucide-x text-text-muted text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_unavailable') }}"><use href="#icon-x"/></svg></td><td class="py-sm px-lg text-center"><svg class="lucide lucide-check text-primary text-title mx-auto" width="1em" height="1em" role="img" aria-label="{{ __('messages.price_comp_available') }}"><use href="#icon-check"/></svg></td></tr>
              </tbody>
            </table>
          </div>

          <p data-design-text-token="caption" class="font-caption text-caption text-text-muted text-center">{{ __('messages.price_comp_note') }}</p>
        </div>
      </section>

      <!-- 4. Frequently Asked Questions -->
      <section id="faq-harga" class="py-4xl bg-bg">
        <div class="max-w-[1008px] mx-auto px-lg flex flex-col gap-2xl">
          <div class="flex flex-col items-center text-center gap-md max-w-2xl mx-auto">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">{{ __('messages.price_faq_eyebrow') }}</span>
            <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">{{ __('messages.price_faq_heading') }}</h2>
            <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty">{{ __('messages.price_faq_intro') }}</p>
          </div>

          <div data-component-id="accordion-group" data-component-type="accordion" data-component-variant="default" class="max-w-3xl w-full mx-auto rounded-xl border border-border-soft bg-bg-paper p-lg md:p-xl">
            <div class="divide-y divide-border-soft">
              <details class="group py-md" open><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">{{ __('messages.price_faq_q_1') }}</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">{{ __('messages.price_faq_a_1') }}</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">{{ __('messages.price_faq_q_2') }}</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">{{ __('messages.price_faq_a_2') }}</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">{{ __('messages.price_faq_q_3') }}</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">{{ __('messages.price_faq_a_3') }}</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">{{ __('messages.price_faq_q_4') }}</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">{{ __('messages.price_faq_a_4') }}</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">{{ __('messages.price_faq_q_5') }}</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">{{ __('messages.price_faq_a_5') }}</p></div></details>
              <details class="group py-md"><summary class="flex items-center justify-between gap-md cursor-pointer list-none font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"><span data-design-text-token="body-lead">{{ __('messages.price_faq_q_6') }}</span><svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg></summary><div class="pt-sm pr-xl"><p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">{{ __('messages.price_faq_a_6') }}</p></div></details>
            </div>
          </div>
        </div>
      </section>

      <!-- Bottom CTA Section -->
      <section id="cta-harga" class="py-4xl bg-bg-subtle border-t border-border-soft">
        <span id="demo" class="scroll-mt-20" aria-hidden="true"></span>
        <div class="max-w-[1008px] mx-auto px-lg">
          <div class="rounded-2xl border border-border-soft bg-bg-cream p-2xl md:p-3xl flex flex-col items-center text-center gap-lg shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
            <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-bg-paper border border-dashed border-border-dashed text-text-on-cream font-eyebrow text-eyebrow uppercase">{{ __('messages.price_cta_eyebrow') }}</span>
            <h2 data-design-text-token="headline-cta" class="font-headline text-headline-cta-mobile lg:text-headline-cta text-ink text-balance max-w-3xl">{{ __('messages.price_cta_heading') }}</h2>
            <p data-design-text-token="body-lead" class="font-body text-body-lead text-text-on-cream max-w-prose text-pretty">{{ __('messages.price_cta_intro') }}</p>
            <div class="flex flex-wrap items-center justify-center gap-md pt-xs">
              <a href="{{ route('get-demo') }}" class="inline-flex items-center justify-center h-2xl px-lg rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.price_cta_btn_demo') }}</span></a>
              <a href="{{ route('features') }}" class="inline-flex items-center justify-center h-2xl px-lg rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150"><span data-design-text-token="button">{{ __('messages.price_cta_btn_features') }}</span></a>
            </div>
          </div>
        </div>
      </section>
    </main>

    @include('partials.footer')
</body>
</html>