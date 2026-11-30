{{-- Google reviews as shown on goscottishtours.com (Trustindex widget there; the copied list is in
     database/seeders/data/source/google-reviews.php). --}}
@php $reviews = require base_path('database/seeders/data/source/google-reviews.php'); @endphp
<section class="bg-[radial-gradient(at_12%_8%,rgb(4_108_172/0.35),transparent_55%),linear-gradient(#0b2438,#061a29)] py-16 text-white lg:py-24" aria-labelledby="gr-{{ $n }}">
    <div class="container-x">
        <div class="flex flex-wrap items-end justify-between gap-8">
            @include('partials.gst.heading', ['id' => "gr-$n", 'eyebrow' => $s['eyebrow'] ?? null, 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null, 'center' => false, 'dark' => true])
            @if(($site['google_rating_enabled'] ?? '0') === '1' && ($site['google_rating'] ?? ''))
                <p class="flex items-center gap-3 rounded-lg border border-white/15 bg-white/5 px-5 py-3"><span class="font-serif text-4xl text-white/80">{{ $site['google_rating'] }}</span><span class="text-[0.7rem] leading-tight"><span class="block text-brand-gold">★★★★★</span><span class="block font-bold">Excellent Rated</span>@if($site['google_reviews_count'] ?? '')<span class="block text-white/60">{{ $site['google_reviews_count'] }}+ verified reviews</span>@endif</span></p>
            @endif
        </div>
        <div class="mt-12 columns-1 gap-5 sm:columns-2 lg:columns-3">
            @foreach($reviews as [$name, $text])
                <figure class="mb-5 break-inside-avoid rounded-lg bg-white p-5 text-ink">
                    <figcaption class="flex items-center justify-between gap-3"><span class="font-bold">{{ $name }}</span><span class="text-[0.65rem] text-ink-soft">Posted on Google</span></figcaption>
                    <p class="mt-1 text-brand-gold" aria-label="5 stars">★★★★★</p>
                    <blockquote class="mt-2 text-[0.85rem] leading-relaxed text-ink-soft">{{ $text }}</blockquote>
                </figure>
            @endforeach
        </div>
    </div>
</section>
