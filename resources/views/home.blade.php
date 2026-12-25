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
                <div class="rounded-xl border border-ink overflow-hidden bg-bg-subtle">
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
                    <span class="inline-flex items-center gap-sm px-lg py-sm rounded-full bg-bg-paper text-ink border border-ink -rotate-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-coffee preview-icon"><path d="M10 2v2"/><path d="M14 2v2"/><path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1"/><path d="M6 2v2"/></svg>
                        <span data-design-text-token="title" class="font-title text-title">Kedai Kopi</span>
                    </span>
                    <span class="inline-flex items-center gap-sm px-lg py-sm rounded-full bg-bg-paper text-ink border border-ink rotate-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-utensils preview-icon"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2zm0 0v7"/></svg>
                        <span data-design-text-token="title" class="font-title text-title">Restoran & Bistro</span>
                    </span>
                    <span class="inline-flex items-center gap-sm px-lg py-sm rounded-full bg-bg-paper text-ink border border-ink -rotate-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-croissant preview-icon"><path d="M10.2 18H4.774a1.5 1.5 0 0 1-1.352-.97 11 11 0 0 1 .132-6.487"/><path d="M18 10.2V4.774a1.5 1.5 0 0 0-.97-1.352 11 11 0 0 0-6.486.132"/><path d="M18 5a4 3 0 0 1 4 3 2 2 0 0 1-2 2 10 10 0 0 0-5.139 1.42"/><path d="M5 18a3 4 0 0 0 3 4 2 2 0 0 0 2-2 10 10 0 0 1 1.42-5.14"/><path d="M8.709 2.554a10 10 0 0 0-6.155 6.155 1.5 1.5 0 0 0 .676 1.626l9.807 5.42a2 2 0 0 0 2.718-2.718l-5.42-9.807a1.5 1.5 0 0 0-1.626-.676"/></svg>
                        <span data-design-text-token="title" class="font-title text-title">Bakery & Pastry</span>
                    </span>
                    <span class="inline-flex items-center gap-sm px-lg py-sm rounded-full bg-bg-paper text-ink border border-ink rotate-1">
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
                <article data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="bg-bg-subtle text-ink rounded-xl border border-ink p-lg flex flex-col gap-md h-full">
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
                <article data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="bg-bg-subtle text-ink rounded-xl border border-ink p-lg flex flex-col gap-md h-full">
                <div class="w-2xl h-2xl rounded-md bg-primary-tint text-primary inline-flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-qr-code preview-icon"><rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/></svg>
                </div>
                <header class="flex flex-col gap-xs">
                    <h3 data-design-text-token="title" class="font-title text-title text-ink">QRIS &amp; Multi-Pembayaran</h3>
                    <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">
                        QRIS dinamis, kartu debit, tunai, hingga pisah tagihan per tamu tercatat otomatis di satu struk.
                    </p>
                </header>
                </article>

                <!-- Feature 3 -->
                <article data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="bg-bg-subtle text-ink rounded-xl border border-ink p-lg flex flex-col gap-md h-full">
                    <div class="w-2xl h-2xl rounded-md bg-primary-tint text-primary inline-flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-printer preview-icon"><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/><rect x="6" y="14" width="12" height="8" rx="1"/></svg>
                    </div>
                    <header class="flex flex-col gap-xs">
                        <h3 data-design-text-token="title" class="font-title text-title text-ink">Tiket Dapur &amp; Bar</h3>
                        <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">
                            Pesanan makanan otomatis tercetak di dapur, sedangkan minuman langsung menuju printer bar.
                        </p>
                    </header>
                </article>

                <!-- Feature 4 -->
                <article data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="bg-bg-subtle text-ink rounded-xl border border-ink p-lg flex flex-col gap-md h-full">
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
                <article data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="bg-bg-subtle text-ink rounded-xl border border-ink p-lg flex flex-col gap-md h-full">
                    <div class="w-2xl h-2xl rounded-md bg-primary-tint text-primary inline-flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1rem" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package preview-icon"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"/><path d="M12 22V12"/><polyline points="3.29 7 12 12 20.71 7"/><path d="m7.5 4.27 9 5.15"/></svg>
                    </div>
                    <header class="flex flex-col gap-xs">
                        <h3 data-design-text-token="title" class="font-title text-title text-ink">Stok Bahan &amp; Resep</h3>
                        <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">
                            Potong stok gramasi kopi, susu, dan bahan baku otomatis setiap kali satu porsi terjual.
                        </p>
                    </header>
                </article>

                <!-- Feature 6 -->
                <article data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="bg-bg-subtle text-ink rounded-xl border border-ink p-lg flex flex-col gap-md h-full">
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
                    <div class="w-full divide-y divide-border-soft border-y border-border-soft">
                        <details class="group py-md" open="">
                            <summary class="flex items-center justify-between gap-md cursor-pointer list-none [&::-webkit-details-marker]:hidden font-title text-title text-ink hover:text-primary">
                                <span data-design-text-token="title">Ringkasan penjualan</span>
                                <svg aria-hidden="true" focusable="false" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down preview-icon transition-transform duration-150 group-open:rotate-180"><path d="m6 9 6 6 6-6"/></svg>
                            </summary>
                            <p data-design-text-token="body-small" class="pt-xs font-body text-body-small text-text-muted">
                                Pantau omzet, laba kotor, dan rata-rata transaksi berdasarkan rentang waktu atau per shift kasir.
                            </p>
                        </details>
                    <details class="group py-md">
                        <summary class="flex items-center justify-between gap-md cursor-pointer list-none [&::-webkit-details-marker]:hidden font-title text-title text-ink hover:text-primary">
                            <span data-design-text-token="title">Pengelolaan produk & modifier</span>
                            <svg aria-hidden="true" focusable="false" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down preview-icon transition-transform duration-150 group-open:rotate-180"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <p data-design-text-token="body-small" class="pt-xs font-body text-body-small text-text-muted">
                            Atur varian ukuran, level pedas, dan topping tambahan dengan harga berbeda di tiap cabang.
                        </p>
                    </details>
                    <details class="group py-md">
                        <summary class="flex items-center justify-between gap-md cursor-pointer list-none [&::-webkit-details-marker]:hidden font-title text-title text-ink hover:text-primary">
                            <span data-design-text-token="title">Laporan transaksi harian</span>
                            <svg aria-hidden="true" focusable="false" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down preview-icon transition-transform duration-150 group-open:rotate-180"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <p data-design-text-token="body-small" class="pt-xs font-body text-body-small text-text-muted">
                            Rekap penutupan kasir (tutup buku) otomatis tanpa hitung manual di akhir jam operasional.
                        </p>
                    </details>
                    </div>
                </div>

            <!-- Right Column: Signature 3 — Panel Ringkasan (Green Panel + Stat Tiles) -->
            <div class="lg:col-span-7">
                <div class="rounded-xl bg-primary text-bg p-lg sm:p-xl border border-ink flex flex-col gap-lg">
                <div class="flex items-center justify-between gap-md">
                    <div>
                    <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-primary-on-dark">RINGKASAN SHIFT</span>
                    <h3 data-design-text-token="title" class="font-title text-title text-bg mt-2xs">Kedai Senja</h3>
                    </div>
                    <span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-surface text-primary-on-dark-soft font-data text-data tabular-nums">10:42 WIB</span>
                </div>

                <!-- Stat Tiles Group (rounded-lg 16px) -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-md rounded-lg">
                    <div class="rounded-lg bg-primary-surface p-md flex flex-col gap-2xs">
                    <span data-design-text-token="caption" class="font-caption text-caption text-primary-on-dark-soft">Omzet Hari Ini</span>
                    <span data-design-text-token="title-stat" class="font-headline text-title-stat text-bg tabular-nums">Rp14.8Jt</span>
                    <span data-design-text-token="data" class="font-data text-data text-primary-on-dark tabular-nums">+18,4% vs kemarin</span>
                    </div>
                    <div class="rounded-lg bg-primary-surface p-md flex flex-col gap-2xs">
                    <span data-design-text-token="caption" class="font-caption text-caption text-primary-on-dark-soft">Total Transaksi</span>
                    <span data-design-text-token="title-stat" class="font-headline text-title-stat text-bg tabular-nums">342 Struk</span>
                    <span data-design-text-token="data" class="font-data text-data text-primary-on-dark tabular-nums">Rata-rata Rp43.421</span>
                    </div>
                    <div class="rounded-lg bg-primary-surface p-md flex flex-col gap-2xs">
                    <span data-design-text-token="caption" class="font-caption text-caption text-primary-on-dark-soft">Laba Kotor</span>
                    <span data-design-text-token="title-stat" class="font-headline text-title-stat text-bg tabular-nums">64,2%</span>
                    <span data-design-text-token="data" class="font-data text-data text-primary-on-dark tabular-nums">Menu terlaris: Kopi Susu</span>
                    </div>
                </div>

                <!-- Consistent Order Row matching Struk & Tiket -->
                <div class="rounded-lg bg-primary-surface p-md flex flex-wrap items-center justify-between gap-sm border border-footer-line">
                    <div class="flex items-center gap-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#B4EAC4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check preview-icon"><circle cx="12" cy="12" r="10"/><path d="m16 9-5.5 5.5L8 12"/></svg>
                    <div>
                        <p data-design-text-token="body-small" class="font-body text-body-small text-bg font-medium">Transaksi terbaru: Meja 08 · Kopi Susu Aren &amp; 2 menu</p>
                        <p data-design-text-token="data" class="font-data text-data text-primary-on-dark-soft tabular-nums">Struk #AK-2048 · Tiket Dapur &amp; Bar terkirim</p>
                    </div>
                    </div>
                    <span data-design-text-token="data" class="font-data text-data text-primary-on-dark font-medium tabular-nums">Rp184.000</span>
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
                <article class="bg-bg-subtle rounded-xl border border-ink p-lg flex flex-col gap-md h-full">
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

                <article class="bg-bg-subtle rounded-xl border border-ink p-lg flex flex-col gap-md h-full">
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
            <div class="rounded-xl bg-bg-cream border border-ink p-xl flex flex-col items-center text-center gap-xl">
                <div class="flex flex-col items-center gap-md max-w-2xl">
                <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">OTOMATISASI CETAK TIKET</span>
                <h2 data-design-text-token="headline" class="font-headline text-headline-mobile lg:text-headline text-ink text-balance">
                    Kirim tiket pesanan ke dapur atau bar sesuai pengaturan
                </h2>
                </div>

                <div class="w-full grid grid-cols-1 md:grid-cols-3 gap-lg text-left">
                <!-- Station 1: Kasir -->
                <div class="bg-bg-paper border border-ink rounded-lg p-lg flex flex-col gap-sm">
                    <div class="flex items-center justify-between">
                    <span data-design-text-token="data" class="px-xs py-2xs rounded-sm bg-ink text-bg font-data text-data">KASIR</span>
                    <span data-design-text-token="data" class="font-data text-data text-text-muted tabular-nums">#AK-2048</span>
                    </div>
                    <p data-design-text-token="body-small" class="font-body text-body-small text-ink font-medium">Struk Pembayaran Tamu</p>
                    <p data-design-text-token="data" class="font-data text-data text-text-muted">Total Rp184.000 · Lunas QRIS</p>
                </div>

                <!-- Station 2: Dapur -->
                <div class="bg-bg-paper border border-ink rounded-lg p-lg flex flex-col gap-sm">
                    <div class="flex items-center justify-between">
                    <span data-design-text-token="data" class="px-xs py-2xs rounded-sm bg-primary-tint text-primary border border-primary font-data text-data">DAPUR</span>
                    <span data-design-text-token="data" class="font-data text-data text-accent-time tabular-nums">Meja 08 · 10:42</span>
                    </div>
                    <p data-design-text-token="body-small" class="font-body text-body-small text-ink font-medium">1x Nasi Kecombrang, 1x Croissant</p>
                    <p data-design-text-token="data" class="font-data text-data text-text-muted">Catatan: Sedang, hangat</p>
                </div>

                <!-- Station 3: Bar -->
                <div class="bg-bg-paper border border-ink rounded-lg p-lg flex flex-col gap-sm">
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

            <div class="w-full overflow-x-auto">
                <!-- COMPONENT: table-standard -->
                <div data-component-id="table-standard" data-component-type="table" data-component-variant="standard" class="rounded-xl border border-ink bg-bg overflow-hidden min-w-[640px]">
                <table class="w-full text-left border-collapse">
                    <thead>
                    <tr class="border-b border-ink">
                        <th scope="col" class="p-lg bg-bg-subtle w-1/3">
                        <span data-design-text-token="title" class="font-title text-title text-ink">Fitur &amp; Manfaat</span>
                        </th>
                        <th scope="col" class="p-lg bg-bg-paper border-l border-border-soft w-1/3">
                        <span data-design-text-token="body" class="font-body text-body text-text-muted font-medium">Kasir Konvensional</span>
                        </th>
                        <th scope="col" class="p-lg bg-primary text-bg border-l border-ink w-1/3">
                        <span data-design-text-token="title" class="font-title text-title text-bg">AthenaKitchen POS</span>
                        </th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-border-soft">
                    <tr>
                        <td class="p-md px-lg"><span data-design-text-token="body" class="font-body text-body text-ink font-medium">Pemisahan Tiket Dapur &amp; Bar</span></td>
                        <td class="p-md px-lg bg-bg-paper border-l border-border-soft"><span data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Tercampur di satu struk atau tulis manual</span></td>
                        <td class="p-md px-lg bg-primary-tint border-l border-ink"><span data-design-text-token="body-small" class="font-body text-body-small text-ink font-medium">Otomatis terpisah ke Kasir, Dapur, dan Bar</span></td>
                    </tr>
                    <tr>
                        <td class="p-md px-lg"><span data-design-text-token="body" class="font-body text-body text-ink font-medium">Stok Bahan &amp; Gramasi Resep</span></td>
                        <td class="p-md px-lg bg-bg-paper border-l border-border-soft"><span data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Hitung manual di akhir minggu</span></td>
                        <td class="p-md px-lg bg-primary-tint border-l border-ink"><span data-design-text-token="body-small" class="font-body text-body-small text-ink font-medium">Potong stok otomatis per porsi terjual</span></td>
                    </tr>
                    <tr>
                        <td class="p-md px-lg"><span data-design-text-token="body" class="font-body text-body text-ink font-medium">Transaksi Saat Internet Mati</span></td>
                        <td class="p-md px-lg bg-bg-paper border-l border-border-soft"><span data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Kasir berhenti atau tidak tersinkron</span></td>
                        <td class="p-md px-lg bg-primary-tint border-l border-ink"><span data-design-text-token="body-small" class="font-body text-body-small text-ink font-medium">Tetap cetak struk &amp; sinkron otomatis</span></td>
                    </tr>
                    <tr>
                        <td class="p-md px-lg"><span data-design-text-token="body" class="font-body text-body text-ink font-medium">Laporan Laba Kotor Multi-Cabang</span></td>
                        <td class="p-md px-lg bg-bg-paper border-l border-border-soft"><span data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Rekap spreadsheet terpisah tiap outlet</span></td>
                        <td class="p-md px-lg bg-primary-tint border-l border-ink"><span data-design-text-token="body-small" class="font-body text-body-small text-ink font-medium">Pantau semua cabang dalam satu dasbor</span></td>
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
                <article class="bg-bg-subtle rounded-xl border border-ink p-lg flex flex-col gap-md h-full">
                <div class="w-2xl h-2xl rounded-md bg-primary-tint text-primary inline-flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-book-open-text preview-icon"><path d="M12 5v16"/><path d="M16 13h2"/><path d="M16 9h2"/><path d="M20.001 19A2 2 0 0 0 22 17V5a2 2 0 0 0-1.999-2L16 3.002A5 5 0 0 0 12 5a5 5 0 0 0-4-2H4a2 2 0 0 0-2 2v12a2 2 0 0 0 1.999 2H8a5 5 0 0 1 4 2 5 5 0 0 1 4-2z"/><path d="M6 13h2"/><path d="M6 9h2"/></svg>
                </div>
                <h3 data-design-text-token="title" class="font-title text-title text-ink">Siapkan daftar menu</h3>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">
                    Unggah daftar menu, harga, modifier, dan tentukan printer tujuan untuk dapur atau bar.
                </p>
                </article>

                <article class="bg-bg-subtle rounded-xl border border-ink p-lg flex flex-col gap-md h-full">
                <div class="w-2xl h-2xl rounded-md bg-primary-tint text-primary inline-flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="#026322" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-tablet preview-icon"><rect width="16" height="20" x="4" y="2" rx="2" ry="2"/><line x1="12" x2="12.01" y1="18" y2="18"/></svg>
                </div>
                <h3 data-design-text-token="title" class="font-title text-title text-ink">Hubungkan perangkat</h3>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">
                    Masuk dari tablet Android atau iPad Anda dan sambungkan printer thermal dalam hitungan menit.
                </p>
                </article>

                <article class="bg-bg-subtle rounded-xl border border-ink p-lg flex flex-col gap-md h-full">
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
                <article class="bg-bg rounded-xl border border-ink overflow-hidden flex flex-col h-full">
                <img src="image/daily1.webp" alt="Pramsaji mencatat pesanan di samping meja tamu" class="w-full h-[200px] object-cover border-b border-ink" data-stitch-original-src="798dab6a694abdf5===../../images/daily_ops_table.jpg">
                <div class="p-lg flex flex-col gap-xs">
                    <h3 data-design-text-token="title" class="font-title text-title text-ink">Di Meja Tamu</h3>
                    <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Catat pesanan langsung dari samping meja dan kirim ke dapur dalam satu ketukan.</p>
                </div>
                </article>

                <article class="bg-bg rounded-xl border border-ink overflow-hidden flex flex-col h-full">
                <img src="image/daily2.webp" alt="Meja saji dapur bersih dengan tiket pesanan terpasang rapi" class="w-full h-[200px] object-cover border-b border-ink" data-stitch-original-src="2fb499b3886aafbe===../../images/daily_ops_kitchen.jpg">
                <div class="p-lg flex flex-col gap-xs">
                    <h3 data-design-text-token="title" class="font-title text-title text-ink">Di Stasiun Dapur</h3>
                    <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Tiket dapur tercetak jelas dengan nomor meja dan catatan alergi tamu.</p>
                </div>
                </article>

                <article class="bg-bg rounded-xl border border-ink overflow-hidden flex flex-col h-full">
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
                <article class="bg-bg-subtle rounded-xl border border-ink p-lg flex flex-col gap-md h-full">
                <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink text-pretty">
                    “Sejak memakai AthenaKitchen, pesanan kopi dan makanan berat otomatis terpisah ke printer masing-masing. Jam makan siang jauh lebih tenang.”
                </p>
                <div class="mt-auto pt-sm flex items-center gap-sm">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrAuWk1kePLeINL0enZrQrt-NMnBHz45nWbBTe96vAC7GZdZsR-ZKewhFBEEU5dAXGjQ-rSmYdFszgopYv7pWCAjM_zu_yfutcL-I_FruwCNsIBAEems4zjFcnWyKOjJmTPGl8EyWZHvOcKN51MtSJpW-tbQ6kBbiYOmvkoYnjTNaEagqLcw8lic_eVE61D5l_cGEuVtDzxdMTCYkOc_hHk51tNjW6F1a3DwJxKzCCQxZ2PA69ELT2wm" alt="Nadia Kusuma, Pemilik Kopi Senja" class="w-2xl h-2xl rounded-full object-cover border border-ink" data-stitch-original-src="7565ca59e79eee07===../../images/avatar_owner_1.jpg">
                    <div>
                    <p data-design-text-token="body" class="font-body text-body text-ink font-medium">Nadia Kusuma</p>
                    <p data-design-text-token="caption" class="font-caption text-caption text-text-muted">Pemilik Kopi Senja — 3 Cabang</p>
                    </div>
                </div>
                </article>

                <article class="bg-bg-subtle rounded-xl border border-ink p-lg flex flex-col gap-md h-full">
                <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink text-pretty">
                    “Tutup buku kasir sekarang selesai kurang dari sepuluh menit karena laporan margin per menu dan stok bahan sudah rapi setiap malam.”
                </p>
                <div class="mt-auto pt-sm flex items-center gap-sm">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrAbNxje6wKVoc1qqg2DSdjX4n20nkcvD0baNQ45Hx9fYeTe6PD4yDolr9kVI_D6MPYxu1pSRQkUvN55e2gMqFSo_eE7k7axUdvD47zZJoEVuHkgCDVxAeoRNtRFThDlWlF4uH1t5I3WSGIISbuvAZDmaaMV8-9yt8uSfZlsDhA7zYKxk8ElkahAJI5Y6gkQbUHvorKNKHVm0TwkHTvyL5eJjG6gzu_x0oVaT4gTQP0ZaU2E8KMKp4IG1A" alt="Raka Pratama, Pendiri Bistro Menteng" class="w-2xl h-2xl rounded-full object-cover border border-ink" data-stitch-original-src="227bacc9d39ebfd2===../../images/avatar_owner_2.jpg">
                    <div>
                    <p data-design-text-token="body" class="font-body text-body text-ink font-medium">Raka Pratama</p>
                    <p data-design-text-token="caption" class="font-caption text-caption text-text-muted">Pendiri Bistro Menteng</p>
                    </div>
                </div>
                </article>
            </div>

            <!-- 4-column Stats Strip -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-md">
                <div class="bg-bg-paper border border-ink rounded-lg p-lg flex flex-col gap-2xs">
                <span data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">450+</span>
                <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">Outlet F&amp;B aktif</span>
                </div>
                <div class="bg-bg-paper border border-ink rounded-lg p-lg flex flex-col gap-2xs">
                <span data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">1,8 jt</span>
                <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">Struk tercetak per bulan</span>
                </div>
                <div class="bg-bg-paper border border-ink rounded-lg p-lg flex flex-col gap-2xs">
                <span data-design-text-token="title-stat" class="font-headline text-title-stat text-ink tabular-nums">99,9%</span>
                <span data-design-text-token="caption" class="font-caption text-caption text-text-muted">Keandalan mode offline</span>
                </div>
                <div class="bg-bg-paper border border-ink rounded-lg p-lg flex flex-col gap-2xs">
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
            <div class="rounded-2xl bg-bg-cream border border-ink p-xl sm:p-3xl flex flex-col items-center text-center gap-lg">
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
