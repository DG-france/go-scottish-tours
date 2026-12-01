{{-- Organizer / honeymoon discount band. --}}
<section class="saltire saltire-top bg-gradient-to-b from-white via-[#e6f0f8] to-white py-14" aria-labelledby="dc-{{ $n }}">
    <div class="container-x grid max-w-5xl items-center gap-8 md:grid-cols-[1fr_auto]">
        <div class="mobile-center-md">
            <p class="gst-eyebrow"><span class="dot"></span>{{ $s['eyebrow'] ?? 'Organizer Discount' }}</p>
            <h2 id="dc-{{ $n }}" class="mt-3 text-2xl font-bold sm:text-3xl">{{ $s['title'] ?? '' }}@if(! empty($s['accent']))<span class="block"><span class="gst-accent">{{ $s['accent'] }}</span></span>@endif</h2>
            @if(! empty($s['text']))<p class="mt-4 max-w-2xl text-[0.9rem] leading-relaxed text-ink-soft">{{ $s['text'] }}</p>@endif
            <ul class="mt-5 flex flex-wrap gap-x-5 gap-y-1 text-[0.75rem] text-ink-soft">
                @foreach(['25% deposit secures your dates', 'Free consultation', 'Fully protected'] as $x)<li class="inline-flex items-center gap-1.5"><x-icon name="check" class="size-3.5 text-brand-blue"/>{{ $x }}</li>@endforeach
            </ul>
        </div>
        <button type="button" class="btn-pill" data-title="{{ $s['eyebrow'] ?? 'Claim your discount' }}" data-prefill="I'd like to claim the {{ strtolower($s['eyebrow'] ?? 'organizer discount') }}." @click="$store.modal.show({form:'package_quote', ...$el.dataset})">{{ $s['button'] ?? 'Claim Your Discount' }}</button>
    </div>
</section>
