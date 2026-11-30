{{-- Photo strip with place names ("Discover the Best of Scotland"). --}}
<section class="bg-white py-16 lg:py-24" aria-labelledby="gl-{{ $n }}">
    <div class="container-x">
        @include('partials.gst.heading', ['id' => "gl-$n", 'eyebrow' => $s['eyebrow'] ?? null, 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null, 'text' => $s['text'] ?? null])
    </div>
    <div data-carousel="all" class="mt-10 flex snap-x snap-mandatory gap-3 overflow-x-auto px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
        {{-- some source photos are broken on goscottishtours.com: fall back to the home page's photo of the same place --}}
        @php $fallback = ['Glencoe Valley' => 'dest-glencoe', 'Edinburgh Castle' => 'hl-edinburgh-castle', 'Isle of Skye' => 'dest-skye', 'Neist Point Lighthouse' => 'hl-neist-point', 'Loch Lomond' => 'hl-loch-lomond', 'Castle Stalker' => 'hl-castle-stalker']; @endphp
        @foreach($s['items'] ?? [] as [$img, $label])
            @php $img = $img ?: (isset($fallback[$label]) ? \App\Models\Media::byStem($fallback[$label])?->path : null); @endphp
            @continue(! $img)
            <figure class="relative h-60 w-[80%] shrink-0 snap-start overflow-hidden rounded-xl sm:w-[26rem] lg:h-72">
                <x-picture :path="$img" sizes="(min-width: 640px) 26rem, 80vw" class="h-full w-full object-cover"/>
                <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#021a29]/85 to-transparent px-4 pb-3 pt-10 font-semibold text-white">{{ $label }}</figcaption>
            </figure>
        @endforeach
    </div>
</section>
