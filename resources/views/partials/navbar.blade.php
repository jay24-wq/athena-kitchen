<header class="sticky top-0 z-40 w-full bg-bg border-b border-border-soft backdrop-blur-md">
    <div class="max-w-[1200px] mx-auto px-lg h-[72px] flex items-center justify-between gap-md">
        <!-- Brand Logo -->
        <a href="{{ route('home') }}" class="inline-flex items-center gap-xs shrink-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary rounded-sm">
            <img src="{{ asset('image/Logo A Hijau dengan Pisau Terintegrasi.webp') }}" alt="{{ __('messages.brand_logo') }}" class="w-[34px] h-[23px] object-contain"
                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
            <span class="hidden w-9 h-9 rounded-lg bg-[#026322] text-white items-center justify-center font-fraunces font-semibold text-lg">A</span>
            <span class="font-body text-title text-ink">
                AthenaKitchen
            </span>
        </a>

        <!-- Main Navigation -->
        <nav class="hidden lg:flex items-center gap-xl">
            <a href="{{ route('ecosystem') }}" class="font-body text-body flex h-8 flex-col justify-center border-b py-1 transition {{ request()->routeIs('ecosystem') ? 'border-primary text-primary' : 'border-transparent text-ink-soft hover:text-primary' }}">
                {{ __('messages.nav_ecosystem') }}
            </a>
            <a href="{{ route('features') }}" class="font-body text-body flex h-8 flex-col justify-center border-b py-1 transition {{ request()->routeIs('features') ? 'border-primary text-primary' : 'border-transparent text-ink-soft hover:text-primary' }}">
                {{ __('messages.nav_features') }}
            </a>
            <a href="{{ route('hardware') }}" class="font-body text-body flex h-8 flex-col justify-center border-b py-1 transition {{ request()->routeIs('hardware') ? 'border-primary text-primary' : 'border-transparent text-ink-soft hover:text-primary' }}">
                {{ __('messages.nav_hardware') }}
            </a>
            <a href="{{ route('pricing') }}" class="font-body text-body flex h-8 flex-col justify-center border-b py-1 transition {{ request()->routeIs('pricing') ? 'border-primary text-primary' : 'border-transparent text-ink-soft hover:text-primary' }}">
                {{ __('messages.nav_pricing') }}
            </a>
            <a href="{{ route('get-demo') }}" class="font-body text-body flex h-8 flex-col justify-center border-b py-1 transition {{ request()->routeIs('get-demo') ? 'border-primary text-primary' : 'border-transparent text-ink-soft hover:text-primary' }}">
                {{ __('messages.nav_demo') }}
            </a>
        </nav>

        <!-- Right Side Wrapper -->
        <div class="flex items-center gap-sm lg:gap-lg shrink-0">
            <!-- Language Switcher EN / ID (tampil di semua ukuran layar) -->
            <div class="inline-flex items-center p-2xs rounded-sm border border-border-soft bg-bg" role="group" aria-label="{{ __('messages.choose_language') }}">
                <a href="{{ route('lang.switch', ['locale' => 'en']) }}" aria-current="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}" @class(['px-xs py-2xs rounded-sm font-caption text-caption transition-colors duration-150', 'bg-ink text-bg' => app()->getLocale() === 'en', 'text-text-muted hover:text-ink' => app()->getLocale() !== 'en'])>EN</a>
                <a href="{{ route('lang.switch', ['locale' => 'id']) }}" aria-current="{{ app()->getLocale() === 'id' ? 'true' : 'false' }}" @class(['px-xs py-2xs rounded-sm font-caption text-caption transition-colors duration-150', 'bg-ink text-bg' => app()->getLocale() === 'id', 'text-text-muted hover:text-ink' => app()->getLocale() !== 'id'])>ID</a>
            </div>

            <!-- Right Controls (Desktop only) -->
            <div class="hidden lg:flex items-center gap-lg shrink-0">
                <!-- Quote Cart Button -->
                <a href="{{ route('quote') }}" data-quote-drawer-trigger aria-controls="quote-drawer" aria-haspopup="dialog" class="inline-flex items-center gap-xs font-button text-button text-ink hover:text-primary transition-colors duration-150">
                    <span>{{ __('messages.nav_quote') }}</span>
                    <span id="quote-count" aria-live="polite" class="w-[20px] h-[20px] rounded-full bg-primary text-bg font-data text-data inline-flex items-center justify-center tabular-nums">0</span>
                </a>

                <!-- Login -->
                <a href="https://wa.me/6283176959545" class="inline-flex items-center justify-center h-2xl px-lg rounded-md border border-border-soft bg-primary text-bg font-button text-button hover:bg-primary-dark-soft transition-colors duration-150">
                    <span>{{ __('messages.contact_us') }}</span>
                </a>
            </div>

            <!-- Mobile & Tablet Menu -->
            <details class="relative flex shrink-0 lg:hidden">
                <summary aria-label="{{ __('messages.open_navigation') }}" class="flex h-10 w-10 cursor-pointer list-none flex-col items-center justify-center gap-[5px] rounded-[10px] border border-[#E8E3DA] [&::-webkit-details-marker]:hidden">
                    <span class="h-[1.5px] w-5 bg-[#14120F]"></span>
                    <span class="h-[1.5px] w-5 bg-[#14120F]"></span>
                    <span class="h-[1.5px] w-5 bg-[#14120F]"></span>
                </summary>
                <nav class="absolute right-0 top-full z-50 mt-3 flex w-56 flex-col gap-1 rounded-xl border border-[#E8E3DA] bg-white p-2 text-[15px] text-[#3D3A35] shadow-lg">
                    <a href="{{ route('ecosystem') }}" class="rounded-lg px-3 py-2 hover:bg-[#F6F7F4]">{{ __('messages.nav_ecosystem') }}</a>
                    <a href="{{ route('features') }}" class="rounded-lg px-3 py-2 hover:bg-[#F6F7F4]">{{ __('messages.nav_features') }}</a>
                    <a href="{{ route('hardware') }}" class="rounded-lg px-3 py-2 hover:bg-[#F6F7F4]">{{ __('messages.nav_hardware') }}</a>
                    <a href="{{ route('pricing') }}" class="rounded-lg px-3 py-2 hover:bg-[#F6F7F4]">{{ __('messages.nav_pricing') }}</a>
                    <a href="{{ route('get-demo') }}" class="rounded-lg px-3 py-2 hover:bg-[#F6F7F4]">{{ __('messages.nav_demo') }}</a>
                    <a href="{{ route('quote') }}" data-quote-drawer-trigger aria-controls="quote-drawer" aria-haspopup="dialog" class="flex items-center justify-between rounded-lg px-3 py-2 hover:bg-[#F6F7F4]">
                        <span>{{ __('messages.nav_quote') }}</span>
                        <span id="mobile-quote-badge" aria-live="polite" class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-primary px-1 font-data text-data text-bg tabular-nums">0</span>
                    </a>
                    <a href="https://wa.me/6283176959545" class="rounded-lg px-3 py-2 bg-primary text-bg text-button hover:bg-primary-dark-soft transition-colors duration-150">{{ __('messages.contact_us') }}</a>
                </nav>
            </details>
        </div>
    </div>
</header>

@include('partials.quote-drawer')
