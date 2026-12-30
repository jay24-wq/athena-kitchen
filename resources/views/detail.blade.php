<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>AthenaKitchen — {{ $device['name'] }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Fraunces:opsz,SOFT,WONK,wght@9..144,0,1,600&family=Google+Sans+Flex:opsz,wght@6..144,100..900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-bg text-ink font-body antialiased selection:bg-primary-tint selection:text-ink">
    @include('partials.navbar')

    <main id="top" class="flex-1">
        <svg aria-hidden="true" focusable="false" style="position:absolute;width:0;height:0;overflow:hidden" xmlns="http://www.w3.org/2000/svg">
            <symbol id="icon-arrow-left" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></symbol>
            <symbol id="icon-chevron-right" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></symbol>
            <symbol id="icon-badge-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76"/><path d="m16 9-5.5 5.5L8 12"/></symbol>
            <symbol id="icon-zap" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.9 6.02A1 1 0 0 0 13 10h6a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.9-6.02A1 1 0 0 0 10 14z"/></symbol>
            <symbol id="icon-headset" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/></symbol>
            <symbol id="icon-circle-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m16 9-5.5 5.5L8 12"/></symbol>
            <symbol id="icon-shopping-cart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57L22 8H5.12"/></symbol>
            <symbol id="icon-receipt-text" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 16H8"/><path d="M14 8H8"/><path d="M16 12H8"/><path d="M4 3a1 1 0 0 1 1-1 1.3 1.3 0 0 1 .7.2l.933.6a1.3 1.3 0 0 0 1.4 0l.934-.6a1.3 1.3 0 0 1 1.4 0l.933.6a1.3 1.3 0 0 0 1.4 0l.933-.6a1.3 1.3 0 0 1 1.4 0l.934.6a1.3 1.3 0 0 0 1.4 0l.933-.6A1.3 1.3 0 0 1 19 2a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1 1.3 1.3 0 0 1-.7-.2l-.933-.6a1.3 1.3 0 0 0-1.4 0l-.934.6a1.3 1.3 0 0 1-1.4 0l-.933-.6a1.3 1.3 0 0 0-1.4 0l-.933.6a1.3 1.3 0 0 1-1.4 0l-.934-.6a1.3 1.3 0 0 0-1.4 0l-.933.6a1.3 1.3 0 0 1-.7.2 1 1 0 0 1-1-1z"/></symbol>
            <symbol id="icon-printer" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/><rect x="6" y="14" width="12" height="8" rx="1"/></symbol>
            <symbol id="icon-chef-hat" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 11v5"/><path d="M14 11v5"/><path d="M6 12.65c0-.457-.316-.844-.727-1.041A4 4 0 0 1 7.52 4.034a1.53 1.53 0 0 0 1.367-.547 4 4 0 0 1 6.225 0 1.53 1.53 0 0 0 1.367.547 4 4 0 0 1 2.248 7.575c-.411.197-.727.584-.727 1.04V19a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2z"/><path d="M6 16h12"/></symbol>
            <symbol id="icon-package" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11.73 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 22 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 4 8v8a2 2 0 0 0 1.73 1.73z"/><path d="M12 22V12"/><path d="m3.29 7 8.71 5 8.71-5"/><path d="m7.5 4.27 9 5.15"/></symbol>
            <symbol id="icon-arrow-right" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></symbol>
        </svg>

        <!-- Breadcrumb & Back Navigation -->
        <section class="pt-xl pb-md">
            <div class="max-w-[1008px] mx-auto px-lg flex flex-wrap items-center justify-between gap-md">
                <a href="{{ route('hardware') }}#katalog-perangkat" class="inline-flex items-center gap-xs font-button text-button text-ink hover:text-primary transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <svg class="lucide lucide-arrow-left text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-arrow-left"/></svg>
                    <span data-design-text-token="button">{{ __('messages.back_to_hardware_catalog') }}</span>
                </a>

                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-xs font-caption text-caption text-text-muted">
                    <a href="{{ route('hardware') }}#katalog-perangkat" class="hover:text-primary">{{ __('messages.nav_hardware') }}</a>
                    <svg class="lucide lucide-chevron-right" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-right"/></svg>
                    <span>{{ isset($device['category_key']) ? __('messages.' . $device['category_key']) : $device['category'] }}</span>
                    <svg class="lucide lucide-chevron-right" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-right"/></svg>
                    <span class="text-ink" aria-current="page">{{ $device['name'] }}</span>
                </nav>
            </div>
        </section>

        <!-- Product Hero Split -->
        <section class="pt-md pb-3xl">
            <div class="max-w-[1008px] mx-auto px-lg grid grid-cols-1 lg:grid-cols-12 gap-2xl items-start">
                <div class="lg:col-span-6 flex flex-col gap-md">
                    <div class="rounded-xl border border-border-soft bg-bg-paper p-sm shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                        <div class="rounded-lg bg-bg border border-border-soft overflow-hidden aspect-[4/3]">
                            <img src="{{ asset($device['image']) }}" alt="{{ $device['name'] }} {{ $device['model'] }}" class="w-full h-full object-cover" fetchpriority="high">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-sm">
                        <div class="rounded-lg border border-border-soft bg-bg-paper p-sm flex flex-col items-center text-center gap-2xs">
                            <svg class="lucide lucide-badge-check text-primary text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-badge-check"/></svg>
                            <span data-design-text-token="caption" class="font-caption text-caption text-ink">{{ __('messages.one_year_warranty') }}</span>
                        </div>
                        <div class="rounded-lg border border-border-soft bg-bg-paper p-sm flex flex-col items-center text-center gap-2xs">
                            <svg class="lucide lucide-zap text-primary text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-zap"/></svg>
                            <span data-design-text-token="caption" class="font-caption text-caption text-ink">{{ __('messages.pos_ready') }}</span>
                        </div>
                        <div class="rounded-lg border border-border-soft bg-bg-paper p-sm flex flex-col items-center text-center gap-2xs">
                            <svg class="lucide lucide-headset text-primary text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-headset"/></svg>
                            <span data-design-text-token="caption" class="font-caption text-caption text-ink">{{ __('messages.technical_support') }}</span>
                        </div>
                    </div>
                </div>

                <div data-device-detail data-name="{{ $device['name'] }}" data-model="{{ $device['model'] }}" data-price="{{ $device['price'] }}" data-image="{{ asset($device['image']) }}" class="lg:col-span-6 flex flex-col gap-lg">
                    <div class="flex flex-col gap-xs">
                        <div class="flex items-center justify-between gap-sm">
                            <span data-design-text-token="caption" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">
                                {{ isset($device['category_key']) ? __('messages.' . $device['category_key']) : $device['category'] }}
                            </span>
                            @php
                                $isLimited = ($device['stock_key'] ?? '') === 'stock_limited' || ($device['stock'] ?? '') === 'Stok Terbatas';
                                $stockLabel = isset($device['stock_key']) ? __('messages.' . $device['stock_key']) : $device['stock'];
                            @endphp
                            <span data-design-text-token="data" class="font-data text-data {{ $isLimited ? 'text-accent-time' : 'text-primary' }}">
                                {{ $stockLabel }}
                            </span>
                        </div>

                        <h1 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance pt-2xs">{{ $device['name'] }}</h1>
                        <p data-design-text-token="data" class="font-data text-data text-text-muted">{{ __('messages.model') }}: {{ $device['model'] }} • SKU: {{ $device['sku'] }}</p>
                    </div>

                    <div class="flex flex-col gap-2xs pb-md border-b border-dashed border-border-dashed">
                        <p data-design-text-token="title-pill" class="font-headline text-title-pill text-ink tabular-nums">Rp{{ number_format($device['price'], 0, ',', '.') }}</p>
                        <p data-design-text-token="caption" class="font-caption text-caption text-text-muted">{{ __('messages.estimated_unit_price') }}</p>
                    </div>

                    <p class="font-body text-body text-ink-soft text-pretty">
                        {{ __("messages.devices.{$slug}.description") }}
                    </p>

                    <ul class="flex flex-col gap-xs">
                        @foreach (__("messages.devices.{$slug}.highlights") as $highlight)
                            <li class="flex items-start gap-xs font-body text-body-small text-ink">
                                <svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg>
                                <span>{{ $highlight }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="rounded-xl border border-border-soft bg-bg-subtle p-lg flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                        <div class="flex flex-wrap sm:flex-nowrap items-center justify-between gap-sm">
                            <div class="flex items-center gap-xs shrink-0">
                                <span data-design-text-token="body-small" class="font-body text-body-small text-ink whitespace-nowrap">{{ __('messages.quantity') }}:</span>
                                <div class="inline-flex items-center rounded-full border border-ink bg-bg">
                                    <button type="button" data-device-qty-dec aria-label="{{ __('messages.decrease_quantity') }}" class="px-sm py-xs font-data text-data text-ink hover:bg-primary-tint rounded-l-full focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">−</button>
                                    <span id="pd-qty-val" data-device-qty-value class="px-xs font-data text-data text-ink tabular-nums" aria-live="polite">1</span>
                                    <button type="button" data-device-qty-inc aria-label="{{ __('messages.increase_quantity') }}" class="px-sm py-xs font-data text-data text-ink hover:bg-primary-tint rounded-r-full focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">+</button>
                                </div>
                            </div>
                            <div class="flex items-center gap-xs shrink-0">
                                <span data-design-text-token="caption" class="font-caption text-caption text-text-muted whitespace-nowrap">{{ __('messages.subtotal') }}:</span>
                                <span id="pd-subtotal" data-device-subtotal data-design-text-token="title-stat" class="font-headline text-title-stat text-primary tabular-nums whitespace-nowrap">Rp{{ number_format($device['price'], 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-sm">
                            <button type="button" data-device-quote-add class="flex-1 min-w-[200px] inline-flex items-center justify-center gap-xs h-2xl px-lg rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-150">
                                <svg class="lucide lucide-shopping-cart text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-shopping-cart"/></svg>
                                <span data-design-text-token="button">{{ __('messages.add_to_quote') }}</span>
                            </button>
                            <a href="{{ route('get-demo') }}" class="inline-flex items-center justify-center h-2xl px-lg rounded-full bg-bg text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150">{{ __('messages.nav_demo') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Spesifikasi Teknis & Kompatibilitas -->
        <section class="py-3xl bg-bg-subtle border-y border-border-soft">
            <div class="max-w-[1008px] mx-auto px-lg grid grid-cols-1 lg:grid-cols-12 gap-xl items-start">
                <div class="lg:col-span-7 rounded-xl border border-border-soft bg-bg-paper p-lg sm:p-xl flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                    <div class="flex items-center justify-between gap-sm pb-sm border-b border-border-soft">
                        <div class="flex flex-col gap-2xs">
                            <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-primary">{{ __('messages.technical_specifications') }}</span>
                            <h2 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.hardware_details') }}</h2>
                        </div>
                        <svg class="lucide lucide-receipt-text text-primary text-headline-mobile" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-receipt-text"/></svg>
                    </div>

                    <dl class="divide-y divide-dashed divide-border-dashed">
                        @foreach (__("messages.devices.{$slug}.specs") as [$label, $value])
                            <div class="py-sm flex flex-col sm:flex-row sm:items-baseline justify-between gap-xs sm:gap-md">
                                <dt class="font-data text-data text-text-muted">{{ $label }}</dt>
                                <dd class="font-body text-body-small text-ink sm:text-right">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <div class="lg:col-span-5 flex flex-col gap-lg">
                    <div id="kompatibilitas" class="rounded-xl border border-border-soft bg-bg p-lg sm:p-xl flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                        <div class="flex flex-col gap-2xs">
                            <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-primary">{{ __('messages.compatibility') }}</span>
                            <h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.athena_compatibility_title') }}</h3>
                        </div>
                        <ul class="flex flex-col gap-xs">
                            @foreach (__("messages.devices.{$slug}.compatibility") as $item)
                                <li class="flex items-center gap-xs font-body text-body-small text-ink">
                                    <svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="rounded-xl border border-border-soft bg-bg-cream p-lg sm:p-xl flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                        <div class="flex flex-col gap-2xs">
                            <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-primary">{{ __('messages.box_contents') }}</span>
                            <h3 data-design-text-token="title" class="font-title text-title text-ink">{{ __('messages.purchase_package') }}</h3>
                        </div>
                        <ul class="flex flex-col gap-xs font-body text-body-small text-text-on-cream">
                            @foreach (__("messages.devices.{$slug}.inbox") as $item)
                                <li class="flex items-start gap-xs">
                                    <svg class="lucide lucide-package text-primary text-body shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-package"/></svg>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Perangkat Terkait -->
        <section class="py-4xl">
            <div class="max-w-[1008px] mx-auto px-lg flex flex-col gap-xl">
                <div class="flex flex-wrap items-end justify-between gap-md">
                    <div class="flex flex-col gap-xs">
                        <span data-design-text-token="eyebrow" class="inline-flex items-center self-start px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">{{ __('messages.complete_your_setup') }}</span>
                        <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink">{{ __('messages.related_hardware') }}</h2>
                    </div>
                    <a href="{{ route('hardware') }}#katalog-perangkat" class="inline-flex items-center gap-xs font-button text-button text-primary hover:underline">
                        <span>{{ __('messages.view_all_hardware') }}</span>
                        <svg class="lucide lucide-arrow-right text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-arrow-right"/></svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-lg items-stretch">
                    @foreach ($relatedDevices as $relatedSlug => $relatedDevice)
                        @php
                            $relLimited = ($relatedDevice['stock_key'] ?? '') === 'stock_limited' || ($relatedDevice['stock'] ?? '') === 'Stok Terbatas';
                            $relStockLabel = isset($relatedDevice['stock_key']) ? __('messages.' . $relatedDevice['stock_key']) : $relatedDevice['stock'];
                        @endphp
                        <article class="bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                            <div class="rounded-lg bg-bg border border-border-soft overflow-hidden aspect-[4/3]">
                                <img src="{{ asset($relatedDevice['image']) }}" alt="{{ $relatedDevice['name'] }} {{ $relatedDevice['model'] }}" class="w-full h-full object-cover" loading="lazy">
                            </div>
                            <div class="flex items-center justify-between gap-xs">
                                <span class="inline-flex items-center px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">
                                    {{ isset($relatedDevice['category_key']) ? __('messages.' . $relatedDevice['category_key']) : $relatedDevice['category'] }}
                                </span>
                                <span class="font-data text-data {{ $relLimited ? 'text-accent-time' : 'text-primary' }}">
                                    {{ $relStockLabel }}
                                </span>
                            </div>
                            <header class="flex flex-col gap-2xs">
                                <h3 class="font-title text-title text-ink">{{ $relatedDevice['name'] }}</h3>
                                <p class="font-data text-data text-text-muted">{{ $relatedDevice['model'] }}</p>
                            </header>
                            <div class="mt-auto pt-sm border-t border-dashed border-border-dashed flex items-center justify-between gap-sm">
                                <p class="font-headline text-title-stat text-ink tabular-nums">Rp{{ number_format($relatedDevice['price'], 0, ',', '.') }}</p>
                                <a href="{{ route('hardware.detail', ['slug' => $relatedSlug]) }}" class="inline-flex items-center justify-center h-2xl px-md rounded-full bg-transparent text-ink border border-ink font-button text-button whitespace-nowrap shrink-0 hover:bg-primary-tint transition-colors duration-150">{{ __('messages.details') }}</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    @include('partials.footer')
</body>
</html>