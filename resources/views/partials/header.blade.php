@php
    // Header copied from goscottishtours.com (2026-11-30): transparent top bar (email, phone, "Get $1,000 off", Start Your Adventure)
    // + logo and menu (Home, Self Drive, Chauffeur Driven, Coach Tours, About) with pale-blue mega menus of photo cards.
    $m = fn (string $stem) => \App\Models\Media::byStem($stem)?->path;
    $menus = [
        'self' => ['Self Drive', route('tours.show', 'self-drive'), [
            ['Scotland Tours', route('tours.show', 'self-drive'), 'gst-mega-scotland', 'Experience the best of Scotland with expertly curated tours showcasing its castles, lochs, Highlands, and vibrant cities — all designed for effortless, memorable travel.'],
            ['England Tours', url('/england'), 'gst-mega-england', 'Discover England’s timeless charm with curated tours through historic cities, royal landmarks, and picturesque countryside — crafted for comfort, culture, and unforgettable experiences.'],
            ['Wales Tours', url('/wales'), 'gst-mega-wales', 'Explore Wales with immersive tours through its rugged coastlines, ancient castles, and charming villages — blending breathtaking scenery with rich Celtic heritage.'],
        ]],
        'chauffeur' => ['Chauffeur Driven', route('tours.show', 'chauffeur-driven'), [
            ['Scotland Tours', route('tours.show', 'chauffeur-driven'), 'gst-mega-ch-scotland', 'Experience the best of Scotland with expertly curated tours showcasing its castles, lochs, Highlands, and vibrant cities — all designed for effortless, memorable travel.'],
            ['England Tours', url('/england-chauffeur-driven'), 'gst-mega-ch-england', 'Discover England’s timeless charm with curated tours through historic cities, royal landmarks, and picturesque countryside — crafted for comfort, culture, and unforgettable experiences.'],
            ['Wales Tours', url('/wales-chauffeur-driven'), 'gst-mega-ch-wales', 'Explore Wales with immersive tours through its rugged coastlines, ancient castles, and charming villages — blending breathtaking scenery with rich Celtic heritage.'],
            ['Private Escorted Tours', url('/private-escorted'), 'gst-mega-terms', 'Travel with your own private guide and driver, with every day planned around your group.'],
        ]],
        'coach' => ['Coach Tours', route('tours.show', 'coach-tours'), [
            ['Scotland and Ireland Tours', url('/scotland-and-ireland-tours'), 'gst-mega-edinburgh', 'Combine the highlights of Scotland and Ireland on one guided coach journey.'],
            ['Scotland Tours', url('/scotland-coach-tours'), 'gst-mega-inveraray', 'Coach tours in Scotland: guided small-group journeys through the Highlands, islands and cities.'],
        ]],
        'about' => ['About', route('about'), [
            ['About Us', route('about'), 'gst-mega-edinburgh', 'Welcome to GoScottishTours, your gateway to exploring Scotland’s majestic landscapes and rich heritage.'],
            ['Meet The Team', route('team'), 'gst-mega-team', 'Meet the Scottish travel experts who’ll plan your trip.'],
            ['Testimonial', route('testimonials'), 'gst-mega-testimonial', 'Hear from travellers who’ve experienced the magic of our tours and discovered why exploring with us is the journey of a lifetime.'],
            ['Terms and Conditions', route('terms'), 'gst-mega-terms', 'Read our Terms and Conditions to understand the guidelines, policies, and important information for booking and travelling with us.'],
        ]],
    ];
    $logo = \App\Models\Media::forPath($site['logo'] ?? null);
    // Phones/tablets: the header is always dark (see-through over a dark hero, navy after scrolling or on light pages), so the white logo
    // (Saltire shield kept, wordmark white). An uploaded logo (Site settings) is shown as uploaded.
    $logoSrc = $logo ? $logo->url(min(480, max($logo->widths))) : asset('images/site/logo-white.png').'?v='.@filemtime(public_path('images/site/logo-white.png'));
    $logoDesktop = $logo ? null : asset('images/site/logo.png').'?v='.@filemtime(public_path('images/site/logo.png')); // desktop keeps the original colours
    $solid = \Illuminate\Support\Facades\View::hasSection('solid_header');
    $email = $site['email'] ?? '';
    $phone = $site['phone'] ?? '';
    $phoneDisplay = $site['phone_display'] ?: $phone;
@endphp
<header class="{{ $solid ? 'sticky' : 'fixed inset-x-0' }} top-0 z-40 transition-colors duration-300"
        x-data="{ mobile: false, menu: null, scrolled: {{ $solid ? 'true' : 'false' }},
                  hover(name) { if (window.matchMedia('(hover: hover)').matches) this.menu = name } }"
        @keydown.escape="mobile = false; menu = null" @click.outside="menu = null"
        @if(! $solid) x-init="scrolled = window.scrollY > 24" @scroll.window.passive="scrolled = window.scrollY > 24" @endif
        :class="scrolled || mobile ? 'bg-brand-navy-dark/95 backdrop-blur shadow-lg' : 'bg-transparent'">
    {{-- Top bar --}}
    <div class="hidden border-b border-white/15 text-[0.78rem] text-white lg:block" x-show="!scrolled" x-transition.opacity>
        <div class="container-x grid grid-cols-3 items-center py-2">
            <div class="flex items-center gap-5">
                @if($email)<a href="mailto:{{ $email }}" class="inline-flex items-center gap-2 hover:text-brand-gold"><x-icon name="mail" class="size-4"/>{{ $email }}</a>@endif
                @if($phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="inline-flex items-center gap-2 border-l border-white/30 pl-5 hover:text-brand-gold"><x-icon name="phone" class="size-4"/>{{ $phoneDisplay }} USA/Canada</a>@endif
            </div>
            <div class="text-center">
                <button type="button" class="inline-flex items-center gap-2 border-b border-white/70 pb-0.5 font-extrabold uppercase tracking-wide hover:text-brand-gold"
                        data-title="Get $1,000 off your Scotland trip" @click="$store.modal.show({form:'header_modal', ...$el.dataset})">
                    <x-icon name="sparkle" class="size-4"/> Get $1,000 Off
                </button>
            </div>
            <div class="text-right">
                <button type="button" class="btn btn-white btn-sm" @click="$store.modal.show()">Start Your Adventure</button>
            </div>
        </div>
    </div>

    {{-- Logo + menu --}}
    <div class="container-x flex items-center justify-between gap-4 text-white transition-[padding] duration-300" :class="scrolled ? 'py-2.5' : 'py-4'">
        <a href="{{ route('home') }}" class="shrink-0" aria-label="{{ $site['brand_name'] }}">
            <picture>@if($logoDesktop)<source media="(min-width: 1024px)" srcset="{{ $logoDesktop }}">@endif<img src="{{ $logoSrc }}" alt="{{ $site['brand_name'] }}" width="260" height="68" class="h-11 w-auto lg:h-12"></picture>
        </a>

        <nav class="hidden lg:flex items-center gap-1 whitespace-nowrap text-[1.02rem]" aria-label="Main">
            <a href="{{ route('home') }}" class="px-4 py-2 hover:text-brand-gold" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
            @foreach($menus as $key => [$label, $href, $cards])
                <div @mouseenter="hover('{{ $key }}')" @mouseleave="menu === '{{ $key }}' && (menu = null)">
                    <span class="inline-flex items-center" :class="menu === '{{ $key }}' && 'text-brand-gold'">
                        <a href="{{ $href }}" class="py-2 pl-4 pr-1 hover:text-brand-gold">{{ $label }}</a>
                        <button type="button" class="py-2 pr-4" :aria-expanded="menu === '{{ $key }}'" aria-controls="mega-{{ $key }}" aria-label="Show the {{ $label }} menu"
                                @click="menu = menu === '{{ $key }}' ? null : '{{ $key }}'">
                            <span class="inline-flex transition" :class="menu === '{{ $key }}' && 'rotate-180'"><x-icon name="chevron-down" class="size-4"/></span>
                        </button>
                    </span>
                    <div id="mega-{{ $key }}" x-show="menu === '{{ $key }}'" x-cloak x-transition.opacity.duration.200ms
                         class="absolute inset-x-0 top-full whitespace-normal before:absolute before:inset-x-0 before:-top-4 before:h-4">
                        <div class="container-x">
                            <div class="grid gap-6 bg-[#d3e6f4] p-6 text-brand-navy shadow-2xl" style="grid-template-columns: repeat({{ count($cards) === 2 ? 3 : count($cards) }}, minmax(0, 1fr))">
                                @foreach($cards as [$title, $url, $stem, $text])
                                    <a href="{{ $url }}" class="group block min-w-0" @click="menu = null">
                                        <span class="block aspect-[16/9] overflow-hidden bg-brand-sky">
                                            @if($p = $m($stem))<x-picture :path="$p" sizes="24rem" class="h-full w-full object-cover transition duration-700 group-hover:scale-105"/>@endif
                                        </span>
                                        <span class="mt-3 block text-lg font-semibold text-brand-blue group-hover:text-brand-red">{{ $title }}</span>
                                        <span class="mt-1 block text-[0.8rem] leading-snug text-ink-soft">{{ $text }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </nav>

        <button type="button" class="lg:hidden flex shrink-0 items-center gap-2 rounded-full border-2 border-white py-1.5 pl-4 pr-3 text-xs font-extrabold uppercase tracking-[0.14em]" :aria-expanded="mobile" aria-controls="mobile-menu" @click="mobile = !mobile">
            <span x-text="mobile ? 'Close' : 'Menu'">Menu</span>
            <x-icon name="menu" class="size-6" x-show="!mobile"/>
            <x-icon name="x" class="size-6" x-show="mobile" x-cloak/>
        </button>
    </div>

    {{-- Mobile menu: accordion --}}
    <nav id="mobile-menu" class="lg:hidden bg-white text-brand-navy" x-show="mobile" x-cloak aria-label="Mobile" x-data="{ sec: null }">
        <div class="container-x max-h-[calc(100svh-4.5rem)] overflow-y-auto py-3 font-semibold">
            <a class="block border-b border-brand-sky py-3.5" href="{{ route('home') }}">Home</a>
            @foreach($menus as $key => [$label, $href, $cards])
                <div class="border-b border-brand-sky">
                    <button type="button" class="flex w-full items-center justify-between py-3.5" :aria-expanded="sec === '{{ $key }}'" aria-controls="m-{{ $key }}" @click="sec = sec === '{{ $key }}' ? null : '{{ $key }}'">
                        {{ $label }} <span class="inline-flex transition" :class="sec === '{{ $key }}' && 'rotate-180'"><x-icon name="chevron-down" class="size-5"/></span>
                    </button>
                    <div id="m-{{ $key }}" x-show="sec === '{{ $key }}'" x-cloak class="space-y-2 pb-4">
                        @foreach($cards as [$title, $url, $stem, $text])
                            <a href="{{ $url }}" class="flex items-center gap-3 rounded-lg bg-brand-sky-light p-2" @click="mobile = false">
                                <span class="block h-14 w-20 shrink-0 overflow-hidden bg-brand-sky">@if($p = $m($stem))<x-picture :path="$p" sizes="6rem" class="h-full w-full object-cover"/>@endif</span>
                                <span class="text-brand-blue">{{ $title }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
            <a class="block border-b border-brand-sky py-3.5" href="{{ route('contact') }}">Contact Us</a>
            @if($phone)<a class="block py-3.5 text-brand-blue" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phoneDisplay }} USA/Canada</a>@endif
            <button type="button" class="btn-pill mt-2 w-full" @click="mobile = false; $store.modal.show()">Start Your Adventure</button>
        </div>
    </nav>
</header>
