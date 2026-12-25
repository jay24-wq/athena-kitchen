<header class="sticky top-0 z-40 w-full bg-bg border-b border-border-soft backdrop-blur-md">
    <div class="max-w-[1200px] mx-auto px-lg h-[72px] flex items-center justify-between gap-md">
        <!-- Brand Logo -->
        <a href="{{ route('home') }}" class="inline-flex items-center gap-xs shrink-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary rounded-sm">
            <img src="{{ asset('image/Logo A Hijau dengan Pisau Terintegrasi.webp') }}" alt="AthenaKitchen Logo" class="w-[34px] h-[23px] object-contain"
                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
            <span class="hidden w-9 h-9 rounded-lg bg-[#026322] text-white items-center justify-center font-fraunces font-semibold text-lg">A</span>
            <span class="font-body text-title text-ink">
                AthenaKitchen
            </span>
        </a>

        <!-- Main Navigation -->
        <nav class="hidden lg:flex items-center gap-xl">
            <a href="{{ route('ecosystem') }}" class="font-body text-body flex h-8 flex-col justify-center border-b py-1 transition {{ request()->routeIs('ecosystem') ? 'border-primary text-primary' : 'border-transparent text-ink-soft hover:text-primary' }}">
                Ekosistem
            </a>
            <a href="{{ route('features') }}" class="font-body text-body flex h-8 flex-col justify-center border-b py-1 transition {{ request()->routeIs('features') ? 'border-primary text-primary' : 'border-transparent text-ink-soft hover:text-primary' }}">
                FItur
            </a>
            <a href="{{ route('hardware') }}#katalog-perangkat" class="font-body text-body flex h-8 flex-col justify-center border-b py-1 transition {{ request()->routeIs('hardware') ? 'border-primary text-primary' : 'border-transparent text-ink-soft hover:text-primary' }}">
                Perangkat
            </a>
            <a href="{{ route('pricing') }}#pilihan-paket" class="font-body text-body flex h-8 flex-col justify-center border-b py-1 transition {{ request()->routeIs('pricing') ? 'border-primary text-primary' : 'border-transparent text-ink-soft hover:text-primary' }}">
                Harga
            </a>
            <a href="{{ route('get-demo') }}" class="font-body text-body flex h-8 flex-col justify-center border-b py-1 transition {{ request()->routeIs('get-demo') ? 'border-primary text-primary' : 'border-transparent text-ink-soft hover:text-primary' }}">
                Jadwalkan Demo
            </a>
        </nav>

        <!-- Right Controls -->
        <div class="hidden lg:flex items-center gap-lg shrink-0">
            <div class="inline-flex items-center p-2xs rounded-sm border border-border-soft bg-bg" role="group" aria-label="Pilih bahasa">
                <button type="button" class="px-xs py-2xs rounded-sm font-caption text-caption text-text-muted hover:text-ink transition-colors duration-150">EN</button>
                <button type="button" aria-pressed="true" class="px-xs py-2xs rounded-sm font-caption text-caption bg-ink text-bg">ID</button>
            </div>
            <!-- Quote Cart Button -->
            <a href="{{ route('quote') }}" data-quote-drawer-trigger aria-controls="quote-drawer" aria-haspopup="dialog" class="inline-flex items-center gap-xs font-button text-button text-ink hover:text-primary transition-colors duration-150">
                <span>Penawaran</span>
                <span id="quote-count" aria-live="polite" class="w-[20px] h-[20px] rounded-full bg-primary text-bg font-data text-data inline-flex items-center justify-center tabular-nums">0</span>
            </a>

            <!-- Login -->
            <a href="https://wa.me/6283176959545" class="inline-flex items-center justify-center h-2xl px-lg rounded-md border border-border-soft bg-primary text-bg font-button text-button hover:bg-primary-dark-soft transition-colors duration-150">
                <span>Hubungi Kami</span>
            </a>
        </div>

        <details class="relative flex shrink-0 lg:hidden">
            <summary aria-label="Open navigation" class="flex h-10 w-10 cursor-pointer list-none flex-col items-center justify-center gap-[5px] rounded-[10px] border border-[#E8E3DA] [&::-webkit-details-marker]:hidden">
                <span class="h-[1.5px] w-5 bg-[#14120F]"></span>
                <span class="h-[1.5px] w-5 bg-[#14120F]"></span>
                <span class="h-[1.5px] w-5 bg-[#14120F]"></span>
            </summary>
            <nav class="absolute right-0 top-full z-50 mt-3 flex w-56 flex-col gap-1 rounded-xl border border-[#E8E3DA] bg-white p-2 text-[15px] text-[#3D3A35] shadow-lg">
                <a href="{{ route('ecosystem') }}" class="rounded-lg px-3 py-2 hover:bg-[#F6F7F4]">Ekosistem</a>
                <a href="{{ route('features') }}#fitur-pos" class="rounded-lg px-3 py-2 hover:bg-[#F6F7F4]">Fitur</a>
                <a href="{{ route('hardware') }}#katalog-perangkat" class="rounded-lg px-3 py-2 hover:bg-[#F6F7F4]">Perangkat</a>
                <a href="{{ route('pricing') }}#pilihan-paket" class="rounded-lg px-3 py-2 hover:bg-[#F6F7F4]">Harga</a>
                <a href="{{ route('get-demo') }}" class="rounded-lg px-3 py-2 hover:bg-[#F6F7F4]">Jadwalkan Demo</a>
                <a href="{{ route('quote') }}" data-quote-drawer-trigger aria-controls="quote-drawer" aria-haspopup="dialog" class="flex items-center justify-between rounded-lg px-3 py-2 hover:bg-[#F6F7F4]">
                    <span>Penawaran</span>
                    <span id="mobile-quote-badge" aria-live="polite" class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-primary px-1 font-data text-data text-bg tabular-nums">0</span>
                </a>
                <a href="https://wa.me/6283176959545" class="rounded-lg px-3 py-2 hover:bg-[#F6F7F4]">Hubungi Kami</a>
            </nav>
        </details>
    </div>
</header>

@include('partials.quote-drawer')
