{{-- Link cards (Coach Tours hub). With one card it becomes a wide feature plus the App\Support\CoachTrips packages. --}}
<section class="bg-white py-16 lg:py-24" aria-labelledby="cd-{{ $n }}">
    <div class="container-x">
        @include('partials.gst.heading', ['id' => "cd-$n", 'eyebrow' => $s['eyebrow'] ?? null, 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null, 'text' => $s['text'] ?? null])
        @if(count($s['items'] ?? []) === 1)
            {{-- One destination: wide feature, then the featured coach trips --}}
            @php($it = $s['items'][0])
            <article class="mt-12 grid overflow-hidden rounded-2xl bg-brand-sky-light shadow-lg lg:grid-cols-[1.15fr_1fr]">
                <a href="{{ $it['url'] }}" class="group relative block min-h-64 overflow-hidden lg:min-h-[26rem]" tabindex="-1" aria-hidden="true">@if(! empty($it['image']))<x-picture :path="$it['image']" sizes="(min-width: 1024px) 42rem, 100vw" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105"/>@endif</a>
                <div class="mobile-center flex flex-col justify-center p-7 lg:p-12">
                    <h3 class="text-2xl font-bold text-ink lg:text-3xl"><a href="{{ $it['url'] }}" class="hover:text-brand-blue">{{ $it['title'] }}</a></h3>
                    <p class="mt-4 leading-relaxed text-ink-soft">{{ $it['text'] }}</p>
                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <button type="button" class="btn btn-primary" data-title="Get a quote: {{ $it['title'] }}" data-prefill="Interested in: {{ $it['title'] }}." @click="$store.modal.show({form:'package_quote', ...$el.dataset})">Get a Quote</button>
                        <a href="{{ $it['url'] }}" class="btn btn-outline-blue">More info <span class="sr-only">about {{ $it['title'] }}</span></a>
                    </div>
                </div>
            </article>
            <ul class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach(\App\Support\CoachTrips::all() as $trip)
                    <li>
                        <a href="{{ $trip->url }}" class="group flex h-full flex-col overflow-hidden rounded-xl bg-white shadow-md ring-1 ring-brand-sky transition hover:-translate-y-1 hover:shadow-xl">
                            <span class="grid aspect-[4/3] place-items-center overflow-hidden bg-brand-sky-light">@if($trip->photo)<x-picture :path="$trip->photo" alt="" sizes="(min-width: 1024px) 18rem, (min-width: 640px) 50vw, 100vw" class="h-full w-full object-cover transition duration-700 group-hover:scale-105"/>@else<x-icon name="castle" class="size-8 text-brand-red"/>@endif</span>
                            <span class="flex flex-1 flex-col p-5">
                                @if($trip->nights)<span class="text-[0.72rem] font-bold uppercase tracking-wider text-brand-blue">{{ $trip->nights + 1 }} days &middot; {{ $trip->nights }} nights</span>@endif
                                <span class="mt-2 block text-lg font-bold leading-snug text-ink group-hover:text-brand-red">{{ $trip->title }}</span>
                                <span class="mt-auto inline-flex items-center gap-1.5 pt-4 text-[0.8rem] font-semibold text-brand-blue">View trip <x-icon name="arrow-right" class="size-3.5"/></span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="mx-auto mt-12 grid max-w-4xl gap-6 md:grid-cols-2">
                @foreach($s['items'] ?? [] as $it)
                    <article class="flex flex-col overflow-hidden bg-[#f4f4f4] shadow-md">
                        <a href="{{ $it['url'] }}" class="block aspect-[16/10] overflow-hidden" tabindex="-1" aria-hidden="true">@if(! empty($it['image']))<x-picture :path="$it['image']" sizes="(min-width: 768px) 28rem, 100vw" class="h-full w-full object-cover"/>@endif</a>
                        <div class="flex flex-1 flex-col p-6">
                            <h3 class="text-xl font-bold text-ink"><a href="{{ $it['url'] }}" class="hover:text-brand-blue">{{ $it['title'] }}</a></h3>
                            <p class="mt-3 text-[0.9rem] leading-relaxed text-ink-soft">{{ $it['text'] }}</p>
                            <div class="mt-auto flex items-center justify-between gap-3 pt-6">
                                <button type="button" class="btn btn-primary btn-sm" data-title="Get a quote: {{ $it['title'] }}" data-prefill="Interested in: {{ $it['title'] }}." @click="$store.modal.show({form:'package_quote', ...$el.dataset})">Get a Quote</button>
                                <a href="{{ $it['url'] }}" class="inline-flex items-center gap-1 text-[0.8rem] font-semibold text-brand-blue">More info <span class="sr-only">about {{ $it['title'] }}</span><x-icon name="arrow-right" class="size-3.5"/></a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
