<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>AthenaKitchen</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Fraunces:opsz,SOFT,WONK,wght@9..144,0,1,600&family=Google+Sans+Flex:opsz,wght@6..144,100..900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-bg text-ink font-body antialiased selection:bg-primary-tint selection:text-ink">
    @include('partials.navbar')

    <main class="flex-1">
        <svg aria-hidden="true" focusable="false" style="position:absolute;width:0;height:0;overflow:hidden" xmlns="http://www.w3.org/2000/svg">
            <symbol id="icon-chevron-down" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></symbol>
            <symbol id="icon-layout-grid" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></symbol>            <symbol id="icon-package" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11.73 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 22 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 4 8v8a2 2 0 0 0 1.73 1.73z"/><path d="M12 22V12"/><path d="m3.29 7 8.71 5 8.71-5"/><path d="m7.5 4.27 9 5.15"/></symbol>
            <symbol id="icon-receipt-text" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 16H8"/><path d="M14 8H8"/><path d="M16 12H8"/><path d="M4 3a1 1 0 0 1 1-1 1.3 1.3 0 0 1 .7.2l.933.6a1.3 1.3 0 0 0 1.4 0l.934-.6a1.3 1.3 0 0 1 1.4 0l.933.6a1.3 1.3 0 0 0 1.4 0l.933-.6a1.3 1.3 0 0 1 1.4 0l.934.6a1.3 1.3 0 0 0 1.4 0l.933-.6A1.3 1.3 0 0 1 19 2a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1 1.3 1.3 0 0 1-.7-.2l-.933-.6a1.3 1.3 0 0 0-1.4 0l-.934.6a1.3 1.3 0 0 1-1.4 0l-.933-.6a1.3 1.3 0 0 0-1.4 0l-.933.6a1.3 1.3 0 0 1-1.4 0l-.934-.6a1.3 1.3 0 0 0-1.4 0l-.933.6a1.3 1.3 0 0 1-.7.2 1 1 0 0 1-1-1z"/></symbol>
            <symbol id="icon-users-round" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 21a8 8 0 0 0-16 0"/><circle cx="10" cy="8" r="5"/><path d="M22 20c0-3.37-2-6.5-4-8a5 5 0 0 0-.45-8.3"/></symbol>
            <symbol id="icon-store" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10h18l-1.5-6h-15z"/><path d="M5 10v10h14V10"/><path d="M9 20v-6h6v6"/><path d="M3 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/></symbol>
            <symbol id="icon-chart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 21v-6"/><path d="M12 21V9"/><path d="M19 21V3"/></symbol>
            <symbol id="icon-trending-up" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 7 13.5 15.5 8.5 10.5 2 17"/><path d="M16 7h6v6"/></symbol>
            <symbol id="icon-circle-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m16 9-5.5 5.5L8 12"/></symbol>
            <symbol id="icon-circle-minus" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/></symbol>
            <symbol id="icon-coffee" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2v2"/><path d="M14 2v2"/><path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1"/><path d="M6 2v2"/></symbol>
            <symbol id="icon-qr-code" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/></symbol>
            <symbol id="icon-banknote" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></symbol>
            <symbol id="icon-credit-card" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><path d="M2 10h20"/><path d="M6 14h2"/></symbol>
        </svg>

        <!-- Hero Section (Only place with subtle hero glow) -->
        <section class="relative overflow-hidden pt-2xl pb-4xl" style="background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 70%);">
            <!-- Hero Glow Orbs -->
            <div aria-hidden="true" class="pointer-events-none absolute -top-2xl left-1/4 w-[320px] h-[320px] rounded-full" style="background: rgba(2,99,34,0.18); filter: blur(70px);"></div>
            <div aria-hidden="true" class="pointer-events-none absolute top-xl right-1/4 w-[280px] h-[280px] rounded-full" style="background: rgba(11,138,62,0.16); filter: blur(70px);"></div>
            <div aria-hidden="true" class="pointer-events-none absolute bottom-xl left-1/2 -translate-x-1/2 w-[360px] h-[240px] rounded-full" style="background: rgba(2,99,34,0.14); filter: blur(70px);"></div>

            <div class="relative max-w-[1008px] mx-auto px-lg flex flex-col items-center text-center gap-lg">
            <!-- COMPONENT: chip-action -->
            <span data-component-id="chip-action" data-component-type="chip" data-component-variant="action" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">
                <span data-design-text-token="eyebrow">SISTEM KASIR F&B TERPADU</span>
            </span>

            <h1 data-design-text-token="display" class="font-display text-display-mobile lg:text-display text-ink text-balance max-w-4xl">
                Satu kasir yang rapi <span class="text-primary">dari meja hingga dapur</span>.
            </h1>

            <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty max-w-prose">
                AthenaKitchen menyatukan pencatatan pesanan meja, pemisahan tiket dapur dan bar, hingga laporan margin harian dalam satu meja kasir yang hangat dan tertata.
            </p>

            <div class="flex flex-wrap items-center justify-center gap-md pt-xs">
                <!-- COMPONENT: button-primary -->
                <a href="get-demo" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-xs h-2xl px-lg rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-150">
                <span data-design-text-token="button">Coba Gratis 14 Hari</span>
                </a>

                <!-- COMPONENT: button-secondary -->
                <a href="https://wa.me/6283176959545" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center gap-xs h-2xl px-lg rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-150">
                <span data-design-text-token="button">Hubungi Kami</span>
                </a>
            </div>

            <!-- Hero Visual Stage: Photo + Signature Struk & Tiket Dapur -->
            <div class="relative w-full mt-xl">
                <div class="rounded-xl border border-border-soft overflow-hidden bg-bg-subtle shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <img src="image/hero-section.webp" alt="Barista kedai kopi melayani pesanan menggunakan tablet kasir AthenaKitchen dan printer struk" class="w-full h-[280px] sm:h-[380px] lg:h-[460px] object-cover" data-stitch-original-src="66661f19361e700f===../../images/hero_cafe_pos.jpg">
                </div>

                <!-- Signature 1: Struk Kedai (Paper Lift + -3deg tilt) -->
                <aside aria-label="Contoh struk kasir AthenaKitchen" class="hidden md:flex flex-col gap-xs w-[236px] p-md bg-bg-paper text-ink border border-ink rounded-sm text-left absolute -bottom-lg left-lg -rotate-3" style="filter: drop-shadow(0 18px 36px rgba(20,32,26,0.16));">
                <div class="flex items-center justify-between border-b border-dashed border-border-dashed pb-xs">
                    <span data-design-text-token="data" class="font-data text-data text-ink font-medium">KEDAI SENJA</span>
                    <span data-design-text-token="data" class="font-data text-data text-text-muted tabular-nums">#AK-2048</span>
                </div>
                <div class="flex items-center justify-between">
                    <span data-design-text-token="data" class="font-data text-data text-text-muted">Meja 08 · Dine-in</span>
                    <span data-design-text-token="data" class="font-data text-data text-accent-time tabular-nums">10:42</span>
                </div>
                <div class="flex flex-col gap-2xs py-xs border-y border-dashed border-border-dashed font-data text-data">
                    <div class="flex justify-between">
                    <span data-design-text-token="data">2x Kopi Susu Aren</span>
                    <span data-design-text-token="data" class="tabular-nums">56.000</span>
                    </div>
                    <div class="flex justify-between">
                    <span data-design-text-token="data">1x Croissant Almond</span>
                    <span data-design-text-token="data" class="tabular-nums">38.000</span>
                    </div>
                    <div class="flex justify-between">
                    <span data-design-text-token="data">1x Nasi Kecombrang</span>
                    <span data-design-text-token="data" class="tabular-nums">90.000</span>
                    </div>
                </div>
                <div class="flex items-center justify-between pt-2xs">
                    <span data-design-text-token="data" class="font-data text-data font-medium text-ink">TOTAL QRIS</span>
                    <span data-design-text-token="data" class="font-data text-data font-medium text-primary tabular-nums">Rp184.000</span>
                </div>
                </aside>

                <!-- Signature 2: Tiket Dapur (Sticker Shadow + 3deg tilt + Saffron top bar) -->
                <aside aria-label="Contoh tiket dapur AthenaKitchen" class="hidden md:flex flex-col w-[224px] bg-bg-paper text-ink border border-ink rounded-sm overflow-hidden text-left absolute -top-md right-lg rotate-3" style="box-shadow: 6px 6px 0 #14201A;">
                <div class="h-xs bg-accent-saffron border-b border-ink"></div>
                <div class="p-md flex flex-col gap-xs">
                    <div class="flex items-center justify-between">
                    <span data-design-text-token="data" class="font-data text-data font-medium text-ink">TIKET DAPUR</span>
                    <span data-design-text-token="data" class="font-data text-data text-accent-time tabular-nums">10:42 WIB</span>
                    </div>
                    <div class="flex items-center justify-between border-b border-dashed border-border-dashed pb-xs">
                    <span data-design-text-token="title" class="font-title text-title text-ink">Meja 08</span>
                    <span data-design-text-token="data" class="font-data text-data text-text-muted tabular-nums">#AK-2048</span>
                    </div>
                    <ul class="flex flex-col gap-2xs font-data text-data text-ink-soft">
                    <li>1x Nasi Kecombrang (Sedang)</li>
                    <li>1x Croissant Almond (Hangat)</li>
                    </ul>
                    <div class="pt-2xs">
                    <span data-design-text-token="caption" class="inline-flex items-center px-xs py-2xs rounded-full bg-primary-tint text-primary font-caption text-caption">Stasiun: Dapur Utama</span>
                    </div>
                </div>
                </aside>
            </div>
            </div>
        </section>

        <!-- Business Pills & Partner Trust Strip -->
        <section class="py-2xl border-y border-border-soft bg-bg-subtle">
            <div class="max-w-[1008px] mx-auto px-lg flex flex-col items-center gap-lg">
                <p data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-text-muted text-center">
                    DIPERCAYA OLEH BERBAGAI SKALA BISNIS F&B DI INDONESIA
                </p>

                <div class="flex flex-wrap items-center justify-center gap-md">
                    <span class="inline-flex items-center gap-sm px-lg py-sm rounded-full bg-bg-paper text-ink border border-border-soft -rotate-1 shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-coffee preview-icon"><path d="M10 2v2"/><path d="M14 2v2"/><path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1"/><path d="M6 2v2"/></svg>
                        <span data-design-text-token="title" class="font-title text-title">Kedai Kopi</span>
                    </span>
                    <span class="inline-flex items-center gap-sm px-lg py-sm rounded-full bg-bg-paper text-ink border border-border-soft rotate-1 shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-utensils preview-icon"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2zm0 0v7"/></svg>
                        <span data-design-text-token="title" class="font-title text-title">Restoran & Bistro</span>
                    </span>
                    <span class="inline-flex items-center gap-sm px-lg py-sm rounded-full bg-bg-paper text-ink border border-border-soft -rotate-1 shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-croissant preview-icon"><path d="M10.2 18H4.774a1.5 1.5 0 0 1-1.352-.97 11 11 0 0 1 .132-6.487"/><path d="M18 10.2V4.774a1.5 1.5 0 0 0-.97-1.352 11 11 0 0 0-6.486.132"/><path d="M18 5a4 3 0 0 1 4 3 2 2 0 0 1-2 2 10 10 0 0 0-5.139 1.42"/><path d="M5 18a3 4 0 0 0 3 4 2 2 0 0 0 2-2 10 10 0 0 1 1.42-5.14"/><path d="M8.709 2.554a10 10 0 0 0-6.155 6.155 1.5 1.5 0 0 0 .676 1.626l9.807 5.42a2 2 0 0 0 2.718-2.718l-5.42-9.807a1.5 1.5 0 0 0-1.626-.676"/></svg>
                        <span data-design-text-token="title" class="font-title text-title">Bakery & Pastry</span>
                    </span>
                    <span class="inline-flex items-center gap-sm px-lg py-sm rounded-full bg-bg-paper text-ink border border-border-soft rotate-1 shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-wine preview-icon"><path d="M8 22h8"/><path d="M7 10h10"/><path d="M12 15v7"/><path d="M12 15a5 5 0 0 0 5-5c0-2-.5-4-2-8H9c-1.5 4-2 6-2 8a5 5 0 0 0 5 5"/></svg>
                        <span data-design-text-token="title" class="font-title text-title">Bar & Lounge</span>
                    </span>
                </div>
            </div>
        </section>

        <!-- Operational Features Grid -->
        <section id="fitur" class="py-4xl">
            <div class="max-w-[1008px] mx-auto px-lg flex flex-col gap-2xl">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-lg">
                <div class="flex flex-col items-start gap-md max-w-xl">
                    <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">FITUR OPERASIONAL</span>
                    <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">
                        Kelola seluruh operasional dari satu perangkat
                    </h2>
                </div>
                <p data-design-text-token="body" class="font-body text-body text-text-muted max-w-xs text-pretty">
                    Catat pesanan, terima pembayaran, dan pantau dapur dalam satu sistem kasir yang tenang.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg items-stretch">
                <!-- Feature 1 -->
                <article data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                    <div class="w-2xl h-2xl rounded-md bg-primary-tint text-primary inline-flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-receipt-text preview-icon"><path d="M13 16H8"/><path d="M14 8H8"/><path d="M16 12H8"/><path d="M4 3a1 1 0 0 1 1-1 1.3 1.3 0 0 1 .7.2l.933.6a1.3 1.3 0 0 0 1.4 0l.934-.6a1.3 1.3 0 0 1 1.4 0l.933.6a1.3 1.3 0 0 0 1.4 0l.933-.6a1.3 1.3 0 0 1 1.4 0l.934.6a1.3 1.3 0 0 0 1.4 0l.933-.6A1.3 1.3 0 0 1 19 2a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1 1.3 1.3 0 0 1-.7-.2l-.933-.6a1.3 1.3 0 0 0-1.4 0l-.934.6a1.3 1.3 0 0 1-1.4 0l-.933-.6a1.3 1.3 0 0 0-1.4 0l-.933.6a1.3 1.3 0 0 1-1.4 0l-.934-.6a1.3 1.3 0 0 0-1.4 0l-.933.6a1.3 1.3 0 0 1-.7.2 1 1 0 0 1-1-1z"/></svg>
                    </div>
                    <header class="flex flex-col gap-xs">
                        <h3 data-design-text-token="title" class="font-title text-title text-ink">Catat Pesanan Cepat</h3>
                        <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">
                            Terima pesanan makan di tempat, bungkus, atau kurir online tanpa antrean menumpuk di kasir.
                        </p>
                    </header>
                </article>

                <!-- Feature 2 -->
                <article data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <div class="w-2xl h-2xl rounded-md bg-primary-tint text-primary inline-flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-qr-code preview-icon"><rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/></svg>
                </div>
                <header class="flex flex-col gap-xs">
                    <h3 data-design-text-token="title" class="font-title text-title text-ink">QRIS & Multi-Pembayaran</h3>
                    <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">
                        QRIS dinamis, kartu debit, tunai, hingga pisah tagihan per tamu tercatat otomatis di satu struk.
                    </p>
                </header>
                </article>

                <!-- Feature 3 -->
                <article data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                    <div class="w-2xl h-2xl rounded-md bg-primary-tint text-primary inline-flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-printer preview-icon"><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/><rect x="6" y="14" width="12" height="8" rx="1"/></svg>
                    </div>
                    <header class="flex flex-col gap-xs">
                        <h3 data-design-text-token="title" class="font-title text-title text-ink">Tiket Dapur & Bar</h3>
                        <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">
                            Pesanan makanan otomatis tercetak di dapur, sedangkan minuman langsung menuju printer bar.
                        </p>
                    </header>
                </article>

                <!-- Feature 4 -->
                <article data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                    <div class="w-2xl h-2xl rounded-md bg-primary-tint text-primary inline-flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-grid preview-icon"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
                    </div>
                    <header class="flex flex-col gap-xs">
                        <h3 data-design-text-token="title" class="font-title text-title text-ink">Denah Meja Interaktif</h3>
                        <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">
                            Pantau status meja kosong, terisi, atau menunggu pembayaran, termasuk gabung dan pindah meja.
                        </p>
                    </header>
                </article>

                <!-- Feature 5 -->
                <article data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                    <div class="w-2xl h-2xl rounded-md bg-primary-tint text-primary inline-flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1rem" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package preview-icon"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"/><path d="M12 22V12"/><polyline points="3.29 7 12 12 20.71 7"/><path d="m7.5 4.27 9 5.15"/></svg>
                    </div>
                    <header class="flex flex-col gap-xs">
                        <h3 data-design-text-token="title" class="font-title text-title text-ink">Stok Bahan & Resep</h3>
                        <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">
                            Potong stok gramasi kopi, susu, dan bahan baku otomatis setiap kali satu porsi terjual.
                        </p>
                    </header>
                </article>

                <!-- Feature 6 -->
                <article data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="bg-bg-subtle text-ink rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                    <div class="w-2xl h-2xl rounded-md bg-primary-tint text-primary inline-flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-wifi-off preview-icon"><path d="M12 20h.01"/><path d="M8.5 16.429a5 5 0 0 1 7 0"/><path d="M5 12.859a10 10 0 0 1 5.17-2.69"/><path d="M19 12.859a10 10 0 0 0-2.007-1.523"/><path d="M2 8.82a15 15 0 0 1 4.177-2.643"/><path d="M22 8.82a15 15 0 0 0-11.288-3.764"/><path d="m2 2 20 20"/></svg>
                    </div>
                    <header class="flex flex-col gap-xs">
                        <h3 data-design-text-token="title" class="font-title text-title text-ink">Mode Offline Andal</h3>
                        <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">
                            Koneksi internet terputus tidak menghentikan transaksi atau pencetakan tiket di dapur.
                        </p>
                    </header>
                </article>
            </div>
            </div>
        </section>

        <!-- Split Section: Menu & Sales Analytics + Signature Panel Ringkasan -->
        <section id="ringkasan" class="py-4xl bg-bg-subtle border-y border-border-soft">
            <div class="max-w-[1008px] mx-auto px-lg grid grid-cols-1 lg:grid-cols-12 gap-2xl items-center">
                <!-- Left Column -->
                <div class="lg:col-span-5 flex flex-col items-start gap-lg">
                    <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">MENU &amp; PENJUALAN</span>
                    <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">
                        Kelola menu dan pantau penjualan
                    </h2>
                    <div id="ringkasan-accordion" class="w-full divide-y divide-border-soft border-y border-border-soft">
                        <details class="group py-md" data-ringkasan-item="0" open>
                            <summary class="flex items-center justify-between gap-md cursor-pointer list-none [&::-webkit-details-marker]:hidden font-title text-title text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                <span data-design-text-token="title">Ringkasan penjualan</span>
                                <svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg>
                            </summary>
                            <p data-design-text-token="body-small" class="pt-xs font-body text-body-small text-text-muted">
                                Pantau omzet, laba kotor, dan rata-rata transaksi berdasarkan rentang waktu atau per shift kasir.
                            </p>
                        </details>
                        <details class="group py-md" data-ringkasan-item="1">
                            <summary class="flex items-center justify-between gap-md cursor-pointer list-none [&::-webkit-details-marker]:hidden font-title text-title text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                <span data-design-text-token="title">Pengelolaan produk & modifier</span>
                                <svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg>
                            </summary>
                            <p data-design-text-token="body-small" class="pt-xs font-body text-body-small text-text-muted">
                                Atur varian ukuran, level pedas, dan topping tambahan dengan harga berbeda di tiap cabang.
                            </p>
                        </details>
                        <details class="group py-md" data-ringkasan-item="2">
                            <summary class="flex items-center justify-between gap-md cursor-pointer list-none [&::-webkit-details-marker]:hidden font-title text-title text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                <span data-design-text-token="title">Laporan transaksi harian</span>
                                <svg class="lucide lucide-chevron-down text-text-muted transition-transform duration-150 group-open:rotate-180" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chevron-down"/></svg>
                            </summary>
                            <p data-design-text-token="body-small" class="pt-xs font-body text-body-small text-text-muted">
                                Rekap penutupan kasir (tutup buku) otomatis tanpa hitung manual di akhir jam operasional.
                            </p>
                        </details>
                    </div>
                </div>

                <!-- Right Column: Interactive Dashboard Preview Stage -->
                <div class="lg:col-span-7">
                    <div class="rounded-xl bg-primary-tint border border-border-soft p-md sm:p-lg shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                        <div id="ringkasan-preview" class="rounded-lg bg-bg-paper border border-border-soft overflow-hidden flex min-h-[420px]">
                            <!-- Mini Sidebar Rail -->
                            <aside aria-label="Navigasi pratinjau panel" class="w-[56px] shrink-0 bg-bg border-r border-border-soft py-md flex flex-col items-center gap-sm">
                                <span class="w-xl h-xl rounded-md bg-primary text-bg inline-flex items-center justify-center mb-xs">
                                    <svg class="lucide lucide-receipt-text text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-receipt-text"/></svg>
                                </span>
                                <button type="button" data-ringkasan-nav="0" aria-label="Lihat Ringkasan penjualan" aria-controls="ringkasan-preview" aria-pressed="true" class="ringkasan-nav-btn w-xl h-xl rounded-md bg-primary-tint text-primary inline-flex items-center justify-center transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                    <svg class="lucide lucide-layout-grid text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-layout-grid"/></svg>
                                </button>
                                <button type="button" data-ringkasan-nav="1" aria-label="Lihat Pengelolaan produk" aria-controls="ringkasan-preview" aria-pressed="false" class="ringkasan-nav-btn w-xl h-xl rounded-md text-text-muted hover:text-ink hover:bg-bg-subtle inline-flex items-center justify-center transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                    <svg class="lucide lucide-package text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-package"/></svg>
                                </button>
                                <button type="button" data-ringkasan-nav="2" aria-label="Lihat Laporan transaksi" aria-controls="ringkasan-preview" aria-pressed="false" class="ringkasan-nav-btn w-xl h-xl rounded-md text-text-muted hover:text-ink hover:bg-bg-subtle inline-flex items-center justify-center transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                    <svg class="lucide lucide-receipt-text text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-receipt-text"/></svg>
                                </button>
                                <span aria-hidden="true" class="w-xl h-xl rounded-md text-text-muted/60 inline-flex items-center justify-center">
                                    <svg class="lucide lucide-users-round text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-users-round"/></svg>
                                </span>
                                <span aria-hidden="true" class="w-xl h-xl rounded-md text-text-muted/60 inline-flex items-center justify-center">
                                    <svg class="lucide lucide-storefront text-title" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-store"/></svg>
                                </span>
                            </aside>

                            <!-- Preview Canvas Area -->
                            <div class="flex-1 min-w-0 p-md sm:p-lg flex flex-col justify-between gap-lg bg-bg-subtle/60">
                                <!-- Panel 0: Ringkasan Penjualan -->
                                <div id="ringkasan-panel-0" data-ringkasan-panel="0" role="group" aria-label="Pratinjau ringkasan penjualan" class="flex-1 flex flex-col justify-between gap-lg">
                                    <div class="flex flex-col gap-md">
                                        <div class="flex flex-wrap items-center gap-sm">
                                            <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-bg border border-border-soft font-body text-body-small text-ink">
                                                <svg class="lucide lucide-chart-no-axes-column-increasing text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-chart"/></svg>
                                                <span>Omzet <strong class="font-medium tabular-nums">Rp47,4 jt</strong></span>
                                            </span>
                                            <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-bg border border-border-soft font-body text-body-small text-ink">
                                                <svg class="lucide lucide-receipt-text text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-receipt-text"/></svg>
                                                <span class="tabular-nums">332 transaksi</span>
                                            </span>
                                            <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-bg border border-border-soft font-body text-body-small text-ink">
                                                <svg class="lucide lucide-trending-up text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-trending-up"/></svg>
                                                <span>Laba kotor naik</span>
                                            </span>
                                        </div>

                                        <!-- Bar Chart Preview -->
                                        <div class="relative pt-md px-xs" role="img" aria-label="Grafik omzet enam periode">
                                            <div class="grid grid-cols-6 gap-sm items-end h-[132px]">
                                                <div class="bg-primary-tint border border-primary/30 rounded-t-md h-[48%]"></div>
                                                <div class="bg-primary-tint border border-primary/30 rounded-t-md h-[62%]"></div>
                                                <div class="bg-primary-tint border border-primary/30 rounded-t-md h-[54%]"></div>
                                                <div class="bg-primary-tint border border-primary/30 rounded-t-md h-[76%]"></div>
                                                <div class="relative bg-primary border border-ink rounded-t-md h-[92%]">
                                                    <span class="absolute -top-md -left-sm px-sm py-2xs rounded-full bg-ink text-bg font-caption text-caption whitespace-nowrap">Pemilik</span>
                                                </div>
                                                <div class="bg-primary-tint border border-primary/30 rounded-t-md h-[68%]"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Bottom Summary Card -->
                                    <div class="rounded-lg bg-bg border border-border-soft p-md flex flex-wrap items-center justify-between gap-md">
                                        <div class="flex items-center gap-md">
                                            <span class="w-3xl h-3xl rounded-lg bg-primary text-bg inline-flex items-center justify-center shrink-0">
                                                <svg class="lucide lucide-storefront text-title-stat" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-store"/></svg>
                                            </span>
                                            <div class="flex flex-col gap-2xs">
                                                <span class="inline-flex self-start items-center px-xs py-2xs rounded-sm bg-primary-tint text-primary font-caption text-caption">Hari ini</span>
                                                <p class="font-title text-title text-ink">Kedai Senja — Kemang</p>
                                                <p class="font-data text-data text-primary tabular-nums">Rp4.200.000 · 38 nota</p>
                                            </div>
                                        </div>
                                        <span class="inline-flex items-center justify-center px-md py-xs rounded-md bg-primary-tint text-primary font-button text-button">Laporan</span>
                                    </div>
                                </div>

                                <!-- Panel 1: Pengelolaan Produk & Modifier -->
                                <div id="ringkasan-panel-1" data-ringkasan-panel="1" role="group" aria-label="Pratinjau pengelolaan produk" hidden class="flex-1 flex flex-col justify-between gap-lg">
                                    <div class="flex flex-wrap items-center gap-sm pt-xs">
                                        <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-bg border border-border-soft font-body text-body-small text-ink">
                                            <svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg>
                                            <span>Es kopi susu <span class="text-text-muted tabular-nums">28rb</span></span>
                                        </span>
                                        <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-bg border border-border-soft font-body text-body-small text-ink">
                                            <svg class="lucide lucide-circle-minus text-accent-time text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-minus"/></svg>
                                            <span>Croissant <span class="text-text-muted tabular-nums">32rb</span></span>
                                        </span>
                                        <span class="relative inline-flex items-center gap-xs px-md py-xs rounded-full bg-bg border border-border-soft font-body text-body-small text-ink">
                                            <svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg>
                                            <span>Matcha latte <span class="text-text-muted tabular-nums">35rb</span></span>
                                            <span class="ml-xs px-xs py-2xs rounded-full bg-ink text-bg font-caption text-caption">Manajer</span>
                                        </span>
                                        <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-bg border border-border-soft font-body text-body-small text-ink">
                                            <svg class="lucide lucide-circle-minus text-accent-time text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-minus"/></svg>
                                            <span>Pisang goreng <span class="text-text-muted tabular-nums">22rb</span></span>
                                        </span>
                                        <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-bg border border-border-soft font-body text-body-small text-ink">
                                            <svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg>
                                            <span>Nasi campur <span class="text-text-muted tabular-nums">45rb</span></span>
                                        </span>
                                        <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-bg border border-border-soft font-body text-body-small text-ink">
                                            <svg class="lucide lucide-circle-check text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg>
                                            <span>Americano <span class="text-text-muted tabular-nums">25rb</span></span>
                                        </span>
                                    </div>

                                    <!-- Bottom Active Menu Card -->
                                    <div class="rounded-lg bg-bg border border-border-soft p-md flex flex-wrap items-center justify-between gap-md">
                                        <div class="flex items-center gap-md">
                                            <span class="w-3xl h-3xl rounded-lg bg-primary text-bg inline-flex items-center justify-center shrink-0">
                                                <svg class="lucide lucide-coffee text-title-stat" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-coffee"/></svg>
                                            </span>
                                            <div class="flex flex-col gap-2xs">
                                                <span class="inline-flex self-start items-center px-xs py-2xs rounded-sm bg-primary-tint text-primary font-caption text-caption">Aktif di kasir</span>
                                                <p class="font-title text-title text-ink">Es kopi susu gula aren</p>
                                                <p class="font-data text-data text-primary tabular-nums">Rp28.000 · Minuman</p>
                                            </div>
                                        </div>
                                        <span class="inline-flex items-center justify-center px-md py-xs rounded-md bg-primary-tint text-primary font-button text-button">Simpan</span>
                                    </div>
                                </div>

                                <!-- Panel 2: Laporan Transaksi Harian -->
                                <div id="ringkasan-panel-2" data-ringkasan-panel="2" role="group" aria-label="Pratinjau laporan transaksi" hidden class="flex-1 flex flex-col justify-between gap-lg">
                                    <div class="flex flex-col gap-md">
                                        <!-- Payment Filter Tabs -->
                                        <div class="flex flex-wrap items-center gap-xs">
                                            <span class="inline-flex items-center px-md py-2xs rounded-full bg-primary text-bg font-button text-button">QRIS</span>
                                            <span class="inline-flex items-center px-md py-2xs rounded-full bg-bg border border-border-soft text-ink font-button text-button">Tunai</span>
                                            <span class="inline-flex items-center px-md py-2xs rounded-full bg-bg border border-border-soft text-ink font-button text-button">Kartu</span>
                                        </div>

                                        <!-- Transaction Pills -->
                                        <div class="flex flex-wrap items-center gap-sm">
                                            <span class="relative inline-flex items-center gap-xs px-md py-xs rounded-full bg-bg border border-border-soft font-data text-data text-ink tabular-nums">
                                                <svg class="lucide lucide-qr-code text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-qr-code"/></svg>
                                                <span>#0332 Rp84.000</span>
                                                <span class="ml-xs px-xs py-2xs rounded-full bg-ink text-bg font-caption text-caption">Kasir</span>
                                            </span>
                                            <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-bg border border-border-soft font-data text-data text-ink tabular-nums">
                                                <svg class="lucide lucide-banknote text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-banknote"/></svg>
                                                <span>#0331 Rp56.000</span>
                                            </span>
                                            <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-bg border border-border-soft font-data text-data text-ink tabular-nums">
                                                <svg class="lucide lucide-credit-card text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-credit-card"/></svg>
                                                <span>#0329 Rp120.000</span>
                                            </span>
                                            <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-bg border border-border-soft font-data text-data text-ink tabular-nums">
                                                <svg class="lucide lucide-qr-code text-primary text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-qr-code"/></svg>
                                                <span>#0327 Rp42.000</span>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Bottom Transaction Detail Card -->
                                    <div class="rounded-lg bg-bg border border-border-soft p-md flex flex-wrap items-center justify-between gap-md">
                                        <div class="flex items-center gap-md">
                                            <span class="w-3xl h-3xl rounded-lg bg-primary text-bg inline-flex items-center justify-center shrink-0">
                                                <svg class="lucide lucide-qr-code text-title-stat" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-qr-code"/></svg>
                                            </span>
                                            <div class="flex flex-col gap-2xs">
                                                <span class="inline-flex self-start items-center px-xs py-2xs rounded-sm bg-primary-tint text-primary font-caption text-caption">Selesai</span>
                                                <p class="font-title text-title text-ink">Nota #0332 · Meja 4</p>
                                                <p class="font-data text-data text-primary tabular-nums">Rp84.000 · QRIS</p>
                                            </div>
                                        </div>
                                        <span class="inline-flex items-center justify-center px-md py-xs rounded-md bg-primary-tint text-primary font-button text-button">Ekspor</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Kitchen & Bar Ticket Routing Section -->
        <section id="alur-dapur" class="py-4xl">
            <div class="max-w-[1008px] mx-auto px-lg flex flex-col gap-2xl">
            <!-- Two-up Feature Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-lg items-stretch">
                <article class="bg-bg-subtle rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <span data-design-text-token="eyebrow" class="inline-flex self-start items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">CATAT DI KASIR</span>
                <h3 data-design-text-token="title" class="font-title text-title text-ink">Catat pesanan dari tablet tanpa salah ketik</h3>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">
                    Tampilan kategori menu visual memudahkan staf baru mencatat varian es, tingkat gula, dan catatan khusus tamu.
                </p>
                <div class="mt-auto pt-sm flex flex-wrap gap-xs">
                    <span data-design-text-token="caption" class="inline-flex items-center px-sm py-2xs rounded-full border border-dashed border-border-dashed text-text-muted font-caption text-caption">Pilih Meja</span>
                    <span data-design-text-token="caption" class="inline-flex items-center px-sm py-2xs rounded-full border border-dashed border-border-dashed text-text-muted font-caption text-caption">Catatan Dapur</span>
                    <span data-design-text-token="caption" class="inline-flex items-center px-sm py-2xs rounded-full border border-dashed border-border-dashed text-text-muted font-caption text-caption">Pisah Tagihan</span>
                </div>
                </article>

                <article class="bg-bg-subtle rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <span data-design-text-token="eyebrow" class="inline-flex self-start items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">PANTAU PESANAN</span>
                <h3 data-design-text-token="title" class="font-title text-title text-ink">Pantau setiap pesanan dari meja sampai dapur</h3>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">
                    Status antrean terlihat jelas dengan penanda waktu agar hidangan keluar serempak dan tidak ada yang terlewat.
                </p>
                <div class="mt-auto pt-sm flex flex-wrap gap-xs">
                    <span data-design-text-token="caption" class="inline-flex items-center px-sm py-2xs rounded-full border border-dashed border-border-dashed text-text-muted font-caption text-caption">Antrean Real-time</span>
                    <span data-design-text-token="caption" class="inline-flex items-center px-sm py-2xs rounded-full border border-dashed border-border-dashed text-text-muted font-caption text-caption">Penanda Durasi</span>
                    <span data-design-text-token="caption" class="inline-flex items-center px-sm py-2xs rounded-full border border-dashed border-border-dashed text-text-muted font-caption text-caption">Riwayat Void</span>
                </div>
                </article>
            </div>

            <!-- 3-Station Printer Routing Visual -->
            <div class="rounded-xl bg-bg-cream border border-border-soft p-xl flex flex-col items-center text-center gap-xl shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <div class="flex flex-col items-center gap-md max-w-2xl">
                <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">OTOMATISASI CETAK TIKET</span>
                <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">
                    Kirim tiket pesanan ke dapur atau bar sesuai pengaturan
                </h2>
                </div>

                <div class="w-full grid grid-cols-1 md:grid-cols-3 gap-lg text-left">
                <!-- Station 1: Kasir -->
                <div class="bg-bg-paper border border-border-soft rounded-lg p-lg flex flex-col gap-sm">
                    <div class="flex items-center justify-between">
                    <span data-design-text-token="data" class="px-xs py-2xs rounded-sm bg-ink text-bg font-data text-data">KASIR</span>
                    <span data-design-text-token="data" class="font-data text-data text-text-muted tabular-nums">#AK-2048</span>
                    </div>
                    <p data-design-text-token="body-small" class="font-body text-body-small text-ink font-medium">Struk Pembayaran Tamu</p>
                    <p data-design-text-token="data" class="font-data text-data text-text-muted">Total Rp184.000 · Lunas QRIS</p>
                </div>

                <!-- Station 2: Dapur -->
                <div class="bg-bg-paper border border-border-soft rounded-lg p-lg flex flex-col gap-sm">
                    <div class="flex items-center justify-between">
                    <span data-design-text-token="data" class="px-xs py-2xs rounded-sm bg-primary-tint text-primary border border-primary font-data text-data">DAPUR</span>
                    <span data-design-text-token="data" class="font-data text-data text-accent-time tabular-nums">Meja 08 · 10:42</span>
                    </div>
                    <p data-design-text-token="body-small" class="font-body text-body-small text-ink font-medium">1x Nasi Kecombrang, 1x Croissant</p>
                    <p data-design-text-token="data" class="font-data text-data text-text-muted">Catatan: Sedang, hangat</p>
                </div>

                <!-- Station 3: Bar -->
                <div class="bg-bg-paper border border-border-soft rounded-lg p-lg flex flex-col gap-sm">
                    <div class="flex items-center justify-between">
                    <span data-design-text-token="data" class="px-xs py-2xs rounded-sm bg-ink text-bg font-data text-data">BAR</span>
                    <span data-design-text-token="data" class="font-data text-data text-accent-time tabular-nums">Meja 08 · 10:42</span>
                    </div>
                    <p data-design-text-token="body-small" class="font-body text-body-small text-ink font-medium">2x Kopi Susu Aren</p>
                    <p data-design-text-token="data" class="font-data text-data text-text-muted">Catatan: Less ice, gula normal</p>
                </div>
                </div>
            </div>
            </div>
        </section>

        <!-- Comparison Table Section (from Component Kit: table-standard) -->
        <section id="perbandingan" class="py-4xl bg-bg-subtle border-y border-border-soft">
            <div class="max-w-[1008px] mx-auto px-lg flex flex-col gap-2xl">
            <div class="flex flex-col items-center text-center gap-md max-w-2xl mx-auto">
                <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">PERBANDINGAN</span>
                <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">
                Kasir konvensional vs AthenaKitchen POS
                </h2>
            </div>

            <div class="w-full overflow-x-auto shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <!-- COMPONENT: table-standard -->
                <div data-component-id="table-standard" data-component-type="table" data-component-variant="standard" class="rounded-xl border border-border-soft bg-bg overflow-hidden min-w-[640px] shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                    <table class="w-full text-left border-collapse">
                        <thead>
                        <tr class="border-b border-border-soft">
                            <th scope="col" class="p-lg bg-bg-subtle w-1/3">
                            <span data-design-text-token="title" class="font-title text-title text-ink">Fitur & Manfaat</span>
                            </th>
                            <th scope="col" class="p-lg bg-bg-paper border-l border-border-soft w-1/3">
                            <span data-design-text-token="body" class="font-body text-body text-text-muted font-medium">Kasir Konvensional</span>
                            </th>
                            <th scope="col" class="p-lg bg-primary text-bg border-l border-border-soft w-1/3">
                            <span data-design-text-token="title" class="font-title text-title text-bg">AthenaKitchen POS</span>
                            </th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-border-soft">
                        <tr>
                            <td class="p-md px-lg"><span data-design-text-token="body" class="font-body text-body text-ink font-medium">Pemisahan Tiket Dapur &amp; Bar</span></td>
                            <td class="p-md px-lg bg-bg-paper border-l border-border-soft"><span data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Tercampur di satu struk atau tulis manual</span></td>
                            <td class="p-md px-lg bg-primary-tint border-l border-border-soft"><span data-design-text-token="body-small" class="font-body text-body-small text-ink font-medium">Otomatis terpisah ke Kasir, Dapur, dan Bar</span></td>
                        </tr>
                        <tr>
                            <td class="p-md px-lg"><span data-design-text-token="body" class="font-body text-body text-ink font-medium">Stok Bahan &amp; Gramasi Resep</span></td>
                            <td class="p-md px-lg bg-bg-paper border-l border-border-soft"><span data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Hitung manual di akhir minggu</span></td>
                            <td class="p-md px-lg bg-primary-tint border-l border-border-soft"><span data-design-text-token="body-small" class="font-body text-body-small text-ink font-medium">Potong stok otomatis per porsi terjual</span></td>
                        </tr>
                        <tr>
                            <td class="p-md px-lg"><span data-design-text-token="body" class="font-body text-body text-ink font-medium">Transaksi Saat Internet Mati</span></td>
                            <td class="p-md px-lg bg-bg-paper border-l border-border-soft"><span data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Kasir berhenti atau tidak tersinkron</span></td>
                            <td class="p-md px-lg bg-primary-tint border-l border-border-soft"><span data-design-text-token="body-small" class="font-body text-body-small text-ink font-medium">Tetap cetak struk &amp; sinkron otomatis</span></td>
                        </tr>
                        <tr>
                            <td class="p-md px-lg"><span data-design-text-token="body" class="font-body text-body text-ink font-medium">Laporan Laba Kotor Multi-Cabang</span></td>
                            <td class="p-md px-lg bg-bg-paper border-l border-border-soft"><span data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Rekap spreadsheet terpisah tiap outlet</span></td>
                            <td class="p-md px-lg bg-primary-tint border-l border-border-soft"><span data-design-text-token="body-small" class="font-body text-body-small text-ink font-medium">Pantau semua cabang dalam satu dasbor</span></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            </div>
        </section>

        <!-- 3-Step Onboarding Section -->
        <section id="cara-kerja" class="py-4xl">
            <div class="max-w-[1008px] mx-auto px-lg flex flex-col gap-2xl">
            <div class="flex flex-col items-start gap-md max-w-xl">
                <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">CARA MULAI</span>
                <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">
                Mulai dalam tiga langkah
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-lg items-stretch">
                <article class="bg-bg-subtle rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <div class="w-2xl h-2xl rounded-md bg-primary-tint text-primary inline-flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-book-open-text preview-icon"><path d="M12 5v16"/><path d="M16 13h2"/><path d="M16 9h2"/><path d="M20.001 19A2 2 0 0 0 22 17V5a2 2 0 0 0-1.999-2L16 3.002A5 5 0 0 0 12 5a5 5 0 0 0-4-2H4a2 2 0 0 0-2 2v12a2 2 0 0 0 1.999 2H8a5 5 0 0 1 4 2 5 5 0 0 1 4-2z"/><path d="M6 13h2"/><path d="M6 9h2"/></svg>
                </div>
                <h3 data-design-text-token="title" class="font-title text-title text-ink">Siapkan daftar menu</h3>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">
                    Unggah daftar menu, harga, modifier, dan tentukan printer tujuan untuk dapur atau bar.
                </p>
                </article>

                <article class="bg-bg-subtle rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <div class="w-2xl h-2xl rounded-md bg-primary-tint text-primary inline-flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-tablet preview-icon"><rect width="16" height="20" x="4" y="2" rx="2" ry="2"/><line x1="12" x2="12.01" y1="18" y2="18"/></svg>
                </div>
                <h3 data-design-text-token="title" class="font-title text-title text-ink">Hubungkan perangkat</h3>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">
                    Masuk dari tablet Android atau iPad Anda dan sambungkan printer thermal dalam hitungan menit.
                </p>
                </article>

                <article class="bg-bg-subtle rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <div class="w-2xl h-2xl rounded-md bg-primary-tint text-primary inline-flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-store preview-icon"><path d="M15 21v-5a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v5"/><path d="M17.774 10.31a1.12 1.12 0 0 0-1.549 0 2.5 2.5 0 0 1-3.451 0 1.12 1.12 0 0 0-1.548 0 2.5 2.5 0 0 1-3.452 0 1.12 1.12 0 0 0-1.549 0 2.5 2.5 0 0 1-3.77-3.248l2.889-4.184A2 2 0 0 1 7 2h10a2 2 0 0 1 1.653.873l2.895 4.192a2.5 2.5 0 0 1-3.774 3.244"/><path d="M4 10.95V19a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8.05"/></svg>
                </div>
                <h3 data-design-text-token="title" class="font-title text-title text-ink">Mulai terima pesanan</h3>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">
                    Kedai langsung siap menerima transaksi, mencetak tiket dapur, dan merekap laporan harian.
                </p>
                </article>
            </div>
            </div>
        </section>

        <!-- Daily Operations Photo Showcase -->
        <section class="py-4xl bg-bg-subtle border-y border-border-soft">
            <div class="max-w-[1008px] mx-auto px-lg flex flex-col gap-2xl">
            <div class="flex flex-col items-center text-center gap-md max-w-2xl mx-auto">
                <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">OPERASIONAL SEHARI-HARI</span>
                <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">
                AthenaKitchen di jam sibuk kedai Anda
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-lg items-stretch">
                <article class="bg-bg rounded-xl border border-border-soft overflow-hidden flex flex-col h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <img src="image/daily1.webp" alt="Pramsaji mencatat pesanan di samping meja tamu" class="w-full h-[200px] object-cover border-b border-ink" data-stitch-original-src="798dab6a694abdf5===../../images/daily_ops_table.jpg">
                <div class="p-lg flex flex-col gap-xs">
                    <h3 data-design-text-token="title" class="font-title text-title text-ink">Di Meja Tamu</h3>
                    <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Catat pesanan langsung dari samping meja dan kirim ke dapur dalam satu ketukan.</p>
                </div>
                </article>

                <article class="bg-bg rounded-xl border border-border-soft overflow-hidden flex flex-col h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <img src="image/daily2.webp" alt="Meja saji dapur bersih dengan tiket pesanan terpasang rapi" class="w-full h-[200px] object-cover border-b border-ink" data-stitch-original-src="2fb499b3886aafbe===../../images/daily_ops_kitchen.jpg">
                <div class="p-lg flex flex-col gap-xs">
                    <h3 data-design-text-token="title" class="font-title text-title text-ink">Di Stasiun Dapur</h3>
                    <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Tiket dapur tercetak jelas dengan nomor meja dan catatan alergi tamu.</p>
                </div>
                </article>

                <article class="bg-bg rounded-xl border border-border-soft overflow-hidden flex flex-col h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <img src="image/daily3.webp" alt="Barista meracik kopi di meja bar dengan printer tiket" class="w-full h-[200px] object-cover border-b border-ink" data-stitch-original-src="1f5e1b5e44c4cc26===../../images/daily_ops_bar.jpg">
                <div class="p-lg flex flex-col gap-xs">
                    <h3 data-design-text-token="title" class="font-title text-title text-ink">Di Meja Bar</h3>
                    <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Antrean minuman terpisah rapi sehingga barista fokus meracik pesanan.</p>
                </div>
                </article>
            </div>
            </div>
        </section>
        
        <!-- Testimonials & Metrics -->
        <section class="py-4xl">
            <div class="max-w-[1008px] mx-auto px-lg flex flex-col gap-2xl">
            <div class="flex flex-col items-center text-center gap-md max-w-2xl mx-auto">
                <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">CERITA PENGGUNA</span>
                <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">
                Kedai nyata, operasional lebih tenang
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-lg items-stretch">
                <article class="bg-bg-subtle rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink text-pretty">
                    “Sejak memakai AthenaKitchen, pesanan kopi dan makanan berat otomatis terpisah ke printer masing-masing. Jam makan siang jauh lebih tenang.”
                </p>
                <div class="mt-auto pt-sm flex items-center gap-sm">
                    <div aria-label="Raka Pratama, Pendiri Bistro Menteng" class="w-2xl h-2xl rounded-full border border-ink bg-ink text-bg-subtle flex items-center justify-center font-body font-medium text-body shrink-0 select-none">
                        NK
                    </div>
                    <div>
                    <p data-design-text-token="body" class="font-body text-body text-ink font-medium">Nadia Kusuma</p>
                    <p data-design-text-token="caption" class="font-caption text-caption text-text-muted">Pemilik Kopi Senja — 3 Cabang</p>
                    </div>
                </div>
                </article>

                <article class="bg-bg-subtle rounded-xl border border-border-soft p-lg flex flex-col gap-md h-full shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink text-pretty">
                    “Tutup buku kasir sekarang selesai kurang dari sepuluh menit karena laporan margin per menu dan stok bahan sudah rapi setiap malam.”
                </p>
                <div class="mt-auto pt-sm flex items-center gap-sm">
                    <div aria-label="Raka Pratama, Pendiri Bistro Menteng" class="w-2xl h-2xl rounded-full border border-ink bg-ink text-bg-subtle flex items-center justify-center font-body font-medium text-body shrink-0 select-none">
                        RP
                    </div>                    
                    <div>
                    <p data-design-text-token="body" class="font-body text-body text-ink font-medium">Raka Pratama</p>
                    <p data-design-text-token="caption" class="font-caption text-caption text-text-muted">Pendiri Bistro Menteng</p>
                    </div>
                </div>
                </article>
            </div>

            <!-- 4-column Stats Strip -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-md">
                <div class="bg-bg-paper border border-border-soft rounded-lg p-lg flex flex-col gap-2xs shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <span data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">450+</span>
                <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">Outlet F&amp;B aktif</span>
                </div>
                <div class="bg-bg-paper border border-border-soft rounded-lg p-lg flex flex-col gap-2xs shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <span data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">1,8 jt</span>
                <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">Struk tercetak per bulan</span>
                </div>
                <div class="bg-bg-paper border border-border-soft rounded-lg p-lg flex flex-col gap-2xs shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <span data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">99,9%</span>
                <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">Keandalan mode offline</span>
                </div>
                <div class="bg-bg-paper border border-border-soft rounded-lg p-lg flex flex-col gap-2xs shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <span data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">&lt; 1 hari</span>
                <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">Waktu setup kedai baru</span>
                </div>
            </div>
            </div>
        </section>

        <!-- FAQ Section (from Component Kit: accordion-group) -->
        <section class="py-4xl bg-bg-subtle border-t border-border-soft">
            <div class="max-w-[1008px] mx-auto px-lg grid grid-cols-1 lg:grid-cols-12 gap-2xl items-start">
            <div class="lg:col-span-4 min-w-0 flex flex-col items-start gap-md">
                <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">TANYA JAWAB</span>
                <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">
                Pertanyaan umum
                </h2>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">
                Belum menemukan jawaban Anda? Tim kami siap membantu lewat WhatsApp.
                </p>
            </div>

            <div class="lg:col-span-8">
                <!-- COMPONENT: accordion-group -->
                <div data-component-id="accordion-group" data-component-type="accordion" data-component-variant="group" class="divide-y divide-border-soft border-y border-border-soft">
                <details class="group py-md" open="">
                    <summary class="flex items-center justify-between gap-md cursor-pointer list-none [&::-webkit-details-marker]:hidden font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <span data-design-text-token="body-lead">Perangkat apa saja yang bisa digunakan?</span>
                    <svg aria-hidden="true" focusable="false" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down preview-icon transition-transform duration-150 group-open:rotate-180"><path d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <div class="pt-sm pr-xl">
                    <p data-design-text-token="body" class="font-body text-body text-text-muted">
                        AthenaKitchen dapat berjalan di tablet Android, iPad, maupun browser laptop, serta kompatibel dengan printer thermal 58mm dan 80mm via Bluetooth atau LAN.
                    </p>
                    </div>
                </details>

                <details class="group py-md">
                    <summary class="flex items-center justify-between gap-md cursor-pointer list-none [&::-webkit-details-marker]:hidden font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <span data-design-text-token="body-lead">Bagaimana cara mengajukan uji coba gratis?</span>
                    <svg aria-hidden="true" focusable="false" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down preview-icon transition-transform duration-150 group-open:rotate-180"><path d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <div class="pt-sm pr-xl">
                    <p data-design-text-token="body" class="font-body text-body text-text-muted">
                        Klik tombol Coba Gratis 14 Hari, isi nama kedai Anda, dan tim kami akan membantu memasukkan contoh menu agar bisa langsung diuji di meja kasir.
                    </p>
                    </div>
                </details>

                <details class="group py-md">
                    <summary class="flex items-center justify-between gap-md cursor-pointer list-none [&::-webkit-details-marker]:hidden font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <span data-design-text-token="body-lead">Apakah instalasi dan pelatihan staf tersedia?</span>
                    <svg aria-hidden="true" focusable="false" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down preview-icon transition-transform duration-150 group-open:rotate-180"><path d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <div class="pt-sm pr-xl">
                    <p data-design-text-token="body" class="font-body text-body text-text-muted">
                        Ya, setiap paket sudah termasuk sesi orientasi daring untuk kasir dan tim dapur, serta panduan cetak singkat di meja kasir.
                    </p>
                    </div>
                </details>

                <details class="group py-md">
                    <summary class="flex items-center justify-between gap-md cursor-pointer list-none [&::-webkit-details-marker]:hidden font-body text-body-lead text-ink hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <span data-design-text-token="body-lead">Apakah AthenaKitchen bisa dipakai untuk beberapa cabang?</span>
                    <svg aria-hidden="true" focusable="false" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down preview-icon transition-transform duration-150 group-open:rotate-180"><path d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <div class="pt-sm pr-xl">
                    <p data-design-text-token="body" class="font-body text-body text-text-muted">
                        Bisa. Anda dapat memantau omzet seluruh cabang dalam satu dasbor dan membedakan harga atau ketersediaan menu per lokasi.
                    </p>
                    </div>
                </details>
                </div>
            </div>
            </div>
        </section>

        <!-- Closing CTA Box -->
        <section id="cta-demo" class="py-4xl">
            <div class="max-w-[1008px] mx-auto px-lg">
            <div class="rounded-2xl bg-bg-cream border border-border-soft p-xl sm:p-3xl flex flex-col items-center text-center gap-lg shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">MULAI SEKARANG</span>
                <h2 data-design-text-token="headline-cta" class="font-headline text-headline-cta-mobile lg:text-headline-cta text-ink text-balance max-w-2xl">
                Siap mencoba AthenaKitchen di kedai Anda?
                </h2>
                <p data-design-text-token="body-lead" class="font-body text-body-lead text-text-on-cream max-w-prose text-pretty">
                Uji coba penuh selama 14 hari. Tim kami bantu siapkan menu dan koneksi printer dapur Anda.
                </p>
                <div class="flex flex-wrap items-center justify-center gap-md pt-xs">
                <a href="get-demo" class="inline-flex items-center justify-center h-2xl px-lg rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface transition-colors duration-150">
                    <span data-design-text-token="button">Coba Gratis 14 Hari</span>
                </a>
                <a href="#perangkat" class="inline-flex items-center justify-center h-2xl px-lg rounded-full bg-transparent text-ink border border-ink font-button text-button hover:bg-primary-tint transition-colors duration-150">
                    <span data-design-text-token="button">Hubungi Tim Kami</span>
                </a>
                </div>
            </div>
            </div>
        </section>
    </main>

    @include('partials.footer')
</body>
</html>
