<footer class="w-full bg-footer-bg px-lg pt-16 pb-8 text-white sm:px-10">
    <div class="mx-auto flex w-full max-w-[1200px] flex-col gap-11 px-lg">
        <div class="grid grid-cols-1 items-start gap-8 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Brand Column -->
            <div class="flex flex-col items-start gap-[15px]">
                <a href="{{ route('home') }}" class="flex items-center gap-2 rounded-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            <img src="{{ asset('image/Logo A Hijau dengan Pisau Terintegrasi.webp') }}" alt="AthenaKitchen" class="h-[22px] w-8 object-contain"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <span class="hidden h-7 w-8 items-center justify-center rounded bg-primary text-sm font-semibold text-white">A</span>
                    <span class="font-body text-[21px] font-semibold leading-[23px] tracking-[-0.42px] text-white">AthenaKitchen</span>
                </a>
                <p class="max-w-[264px] font-body text-sm leading-[23px] text-footer-text">
                    {{ __('messages.footer_description') }}
                </p>
            </div>

            <!-- Product Column -->
            <div class="flex flex-col items-start gap-[11px]">
                <h2 class="font-mono-dm text-xs font-normal leading-4 uppercase text-accent-saffron">{{ __('messages.footer_product') }}</h2>
                <ul class="flex flex-col gap-[7px] font-body text-sm leading-6 text-footer-link">
                    <li><a href="{{ route('ecosystem') }}" class="transition-colors hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">{{ __('messages.nav_ecosystem') }}</a></li>
                    <li><a href="{{ route('features') }}" class="transition-colors hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">{{ __('messages.nav_features') }}</a></li>
                    <li><a href="{{ route('hardware') }}" class="transition-colors hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">{{ __('messages.nav_hardware') }}</a></li>
                    <li><a href="{{ route('pricing') }}" class="transition-colors hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">{{ __('messages.nav_pricing') }}</a></li>
                </ul>
            </div>

            <!-- Company Column -->
            <div class="flex flex-col items-start gap-[11px]">
                <h2 class="font-mono-dm text-xs font-normal leading-4 uppercase text-accent-saffron">{{ __('messages.footer_company') }}</h2>
                <ul class="flex flex-col gap-[7px] font-body text-sm leading-6 text-footer-link">
                    <li><a href="{{ route('ecosystem') }}" class="transition-colors hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">{{ __('messages.footer_about') }}</a></li>
                    <li><a href="{{ route('get-demo') }}" class="transition-colors hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">{{ __('messages.nav_demo') }}</a></li>
                    <li><a href="https://wa.me/6283176959545" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">{{ __('messages.footer_contact') }}</a></li>
                    <li><a href="mailto:codebasedigitalsolutions@gmail.com" class="transition-colors hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">{{ __('messages.footer_support') }}</a></li>
                </ul>
            </div>

            <!-- Legal Column -->
            <div class="flex flex-col items-start gap-[11px]">
                <h2 class="font-mono-dm text-xs font-normal leading-4 uppercase text-accent-saffron">{{ __('messages.footer_legal') }}</h2>
                <ul class="flex flex-col gap-[7px] font-body text-sm leading-6 text-footer-link">
                    <li><a href="#" class="transition-colors hover:text-white">{{ __('messages.footer_privacy') }}</a></li>
                    <li><a href="#" class="transition-colors hover:text-white">{{ __('messages.footer_terms') }}</a></li>
                    <li><a href="#" class="transition-colors hover:text-white">{{ __('messages.footer_security') }}</a></li>
                </ul>
            </div>
        </div>

        <div class="flex flex-col items-center justify-between gap-4 border-t border-footer-line pt-6 font-body text-xs leading-[15px] text-footer-muted sm:flex-row">
            <span>© {{ date('Y') }} {{ __('messages.copyright') }}</span>
        </div>
    </div>
</footer>
