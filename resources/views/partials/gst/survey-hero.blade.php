{{-- Full-width photo hero with the red-framed survey, as on every goscottishtours.com page (home, landing and inner pages).
     Vars: $image (media path), $eyebrow, $title, $accent, $titleAfter, $text, $trust (array), $h1 (bool, default true) --}}
@php
    $heroMedia = \App\Models\Media::forPath($image ?? null) ?? \App\Models\Media::byStem('gst-hero');
    $trust = $trust ?? ['5.0 · 1,200+ Reviews', 'Fully Protected', 'Local Scottish Experts'];
    $tag = ($h1 ?? true) ? 'h1' : 'h2';
@endphp
@if($heroMedia)
    @push('head')
        <link rel="preload" as="image" href="{{ $heroMedia->url(1280) }}" imagesrcset="{{ $heroMedia->srcset() }}" imagesizes="100vw" fetchpriority="high">
    @endpush
@endif
<section class="relative isolate flex min-h-[44rem] items-center overflow-hidden pb-14 pt-36 text-center text-white lg:pt-40" aria-labelledby="hero-title">
    @if($heroMedia)<x-picture :path="$heroMedia->path" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-[#0b2438]/60" aria-hidden="true"></div>
    <div class="container-x max-w-6xl">
        @if(! empty($eyebrow))<p class="gst-eyebrow on-dark justify-center"><span class="dot"></span>{{ $eyebrow }}</p>@endif
        <{{ $tag }} id="hero-title" class="mt-5 text-[2.1rem] font-extrabold leading-[1.08] tracking-tight sm:text-5xl lg:text-[3.4rem]">
            {{ $title }}
            @if(! empty($accent))<span class="mt-1 block font-normal italic"><span class="underline decoration-brand-red decoration-2 underline-offset-[0.2em]">{{ $accent }}</span></span>@endif
            @if(! empty($titleAfter))<span class="mt-1 block">{{ $titleAfter }}</span>@endif
        </{{ $tag }}>
        @if(! empty($text))<p class="mx-auto mt-6 max-w-2xl text-base leading-relaxed text-white/95 sm:text-lg">{!! $text !!}</p>@endif
        <p class="mt-6 text-lg font-extrabold italic sm:text-xl">Complete The Survey Below For Exclusive Access To Our Top Package Deals</p>
        <div class="mx-auto mt-5 max-w-2xl text-left"><x-hero-survey/></div>
        @if($trust)
            <ul class="mt-8 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-[0.72rem] font-bold uppercase tracking-wide">
                @foreach($trust as $n => $t)
                    <li class="inline-flex items-center gap-1.5 {{ $n ? 'sm:border-l sm:border-white/30 sm:pl-6' : '' }}"><x-icon :name="['star', 'shield', 'pin'][$n % 3]" class="size-4 {{ $n ? 'text-brand-red' : 'text-brand-gold' }}"/> {{ $t }}</li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
