{{-- Footer copied from goscottishtours.com (2026-11-30): white with pale saltire shapes (dark navy via .is-dark when the section above it is light, initFooterTone in app.js); Call Now / Email / Address, Quick Links, Pages,
     logo + blurb; dark bottom bar with red social buttons. --}}
@php
    $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? '');
    $logoSrc = asset('images/site/logo.png').'?v='.@filemtime(public_path('images/site/logo.png'));
@endphp
<footer data-site-footer class="site-footer saltire bg-white text-brand-navy {{ trim(View::yieldContent('flush_footer')) ? '' : 'mt-16' }}">
    <div class="container-x grid gap-10 py-16 sm:grid-cols-2 lg:grid-cols-[1.2fr_0.9fr_0.9fr_1.4fr] lg:py-20">
        <ul class="space-y-6">
            @if($tel)
                <li class="flex gap-3"><x-icon name="phone" class="mt-1 size-5 shrink-0 text-brand-blue footer-icon"/>
                    <span><span class="block text-lg font-bold">Call Now</span><a class="text-sm hover:text-brand-red" href="tel:{{ $tel }}">{{ $site['phone_display'] ?: $site['phone'] }}</a></span></li>
            @endif
            @if(!empty($site['email']))
                <li class="flex gap-3"><x-icon name="mail" class="mt-1 size-5 shrink-0 text-brand-blue footer-icon"/>
                    <span><span class="block text-lg font-bold">Email</span><a class="text-sm hover:text-brand-red" href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></span></li>
            @endif
            @if(!empty($site['address']))
                <li class="flex gap-3"><x-icon name="mail" class="mt-1 size-5 shrink-0 text-brand-blue footer-icon"/>
                    <span><span class="block text-lg font-bold">Address</span><span class="block max-w-[15rem] text-sm">{{ $site['address'] }}</span></span></li>
            @endif
        </ul>
        <nav aria-label="Quick links">
            <p class="text-lg font-bold">Quick Links</p>
            <ul class="mt-4 space-y-2.5 text-sm">
                @foreach(\App\Models\TourType::active()->get(['name', 'slug']) as $t)
                    <li><a class="hover:text-brand-red" href="{{ route('tours.show', $t->slug) }}">{{ $t->name }}</a></li>
                @endforeach
                <li><a class="hover:text-brand-red" href="{{ route('blog.index') }}">Blog</a></li>
            </ul>
        </nav>
        <nav aria-label="Pages">
            <p class="text-lg font-bold">Pages</p>
            <ul class="mt-4 space-y-2.5 text-sm">
                <li><a class="hover:text-brand-red" href="{{ route('about') }}">About Us</a></li>
                <li><a class="hover:text-brand-red" href="{{ route('contact') }}">Contact Us</a></li>
                <li><a class="hover:text-brand-red" href="{{ route('privacy') }}">Privacy Policy</a></li>
                <li><a class="hover:text-brand-red" href="{{ route('terms') }}">Terms and Conditions</a></li>
                <li><a class="hover:text-brand-red" href="{{ route('team') }}">Travel Agents</a></li>
                <li><a class="hover:text-brand-red" href="{{ route('credits') }}">Photo Credits</a></li>
            </ul>
        </nav>
        <div>
            <img src="{{ $logoSrc }}" alt="{{ $site['brand_name'] }}" width="260" height="68" class="h-14 w-auto" loading="lazy">
            <p class="mt-4 max-w-sm text-sm">Enjoy personalized support from Scotland travel experts who help you plan a seamless, unforgettable journey tailored to your interests.</p>
        </div>
    </div>
    <div class="bg-[#1e2231] text-white">
        <div class="container-x flex flex-wrap items-center justify-between gap-4 py-4">
            <p class="text-sm font-semibold">&copy; {{ date('Y') }} {{ $site['brand_name'] }}. All rights reserved</p>
            <ul class="flex gap-2">
                @if(!empty($site['facebook_url']))<li><a class="grid size-9 place-items-center rounded bg-brand-red hover:bg-brand-red-dark" href="{{ $site['facebook_url'] }}" target="_blank" rel="noopener" aria-label="Facebook"><x-icon name="facebook" class="size-5"/></a></li>@endif
                @if(!empty($site['email']))<li><a class="grid size-9 place-items-center rounded bg-brand-red hover:bg-brand-red-dark" href="mailto:{{ $site['email'] }}" aria-label="Email us"><x-icon name="mail" class="size-5"/></a></li>@endif
                @if($tel)<li><a class="grid size-9 place-items-center rounded bg-brand-red hover:bg-brand-red-dark" href="tel:{{ $tel }}" aria-label="Call us"><x-icon name="phone" class="size-5"/></a></li>@endif
            </ul>
        </div>
    </div>
</footer>
