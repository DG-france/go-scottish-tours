{{-- Four feature cards with round icons ("Why self-drive beats every other option", "The standards we hold" ...). --}}
@php $known = ['car', 'pin', 'book', 'headset', 'user', 'clock', 'shield', 'bus', 'check', 'calendar', 'home', 'star', 'diamond', 'chauffeur', 'document']; @endphp
<section class="saltire bg-white py-16 lg:py-24" aria-labelledby="ft-{{ $n }}">
    <div class="container-x">
        @include('partials.gst.heading', ['id' => "ft-$n", 'eyebrow' => $s['eyebrow'] ?? null, 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null, 'text' => $s['text'] ?? null])
        <div class="mx-auto mt-12 grid max-w-6xl gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($s['items'] ?? [] as $i => [$ic, $t, $sub])
                <div class="rounded-md border border-gray-200 bg-white p-5 shadow-sm">
                    <span class="grid size-10 place-items-center rounded-full {{ $i % 2 ? 'bg-brand-red/10 text-brand-red' : 'bg-brand-sky text-brand-blue' }}"><x-icon :name="in_array($ic, $known, true) ? $ic : 'sparkle'" class="size-5"/></span>
                    <h3 class="mt-4 text-[0.98rem] font-bold text-ink">{{ $t }}</h3>
                    <p class="mt-3 text-[0.82rem] leading-relaxed text-ink-soft">{{ $sub }}</p>
                </div>
            @endforeach
        </div>
        @if(! empty($s['button']))<p class="mt-10 text-center"><button type="button" class="btn-pill" @click="$store.modal.show()">{{ $s['button'] }}</button></p>@endif
    </div>
</section>
