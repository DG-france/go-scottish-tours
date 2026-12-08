{{-- Blog (/blogs), a copy of goscottishtours.com/blogs: survey hero, one large story with four listed beside it, then two
     feature columns, testimonials and Contact Us Today. The stories are chosen in BlogController::FEATURED. --}}
@extends('layouts.inner', ['sidebar' => false])

@section('main')
    <h1 class="sr-only">Scotland Travel Blog</h1>
    @php $frame = 'block overflow-hidden border-4 border-white bg-brand-sky shadow-[0_0_18px_rgb(230_92_0/0.18)]'; @endphp
    <div class="mx-auto max-w-6xl">
        @if($lead)
            <div class="grid items-start gap-12 lg:grid-cols-[1.25fr_1fr] lg:gap-20">
                <article class="group">
                    <a href="{{ $lead['url'] }}" class="{{ $frame }} aspect-[4/3] rounded-[2.5rem]" tabindex="-1" aria-hidden="true">
                        <img src="{{ $lead['image'] }}" alt="" width="900" height="675" fetchpriority="high" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                    </a>
                    <h2 class="mt-8 text-xl font-bold"><a href="{{ $lead['url'] }}" class="hover:text-brand-blue">{{ $lead['title'] }}</a></h2>
                    <p class="mt-4 text-lg text-ink-soft">{{ $lead['text'] }}</p>
                </article>
                <ul class="space-y-8 lg:pt-4">
                    @foreach($side as $s)
                        <li class="group grid grid-cols-[7rem_1fr] items-center gap-6 sm:grid-cols-[9rem_1fr] sm:gap-12">
                            <a href="{{ $s['url'] }}" class="{{ $frame }} aspect-square rounded-2xl" tabindex="-1" aria-hidden="true"><img src="{{ $s['image'] }}" alt="" loading="lazy" width="144" height="144" class="h-full w-full object-cover transition duration-700 group-hover:scale-105"></a>
                            <h2 class="max-w-52 text-xl font-bold leading-snug"><a href="{{ $s['url'] }}" class="hover:text-brand-blue">{{ $s['title'] }}</a></h2>
                        </li>
                    @endforeach
                </ul>
            </div>
        @else
            <p class="text-ink-soft">No posts yet.</p>
        @endif

        @if($columns)
            <div class="mt-20 grid gap-14 md:grid-cols-2 md:gap-16">
                @foreach($columns as $c)
                    <article class="group flex flex-col">
                        <h2 @class(['text-xl font-bold', 'text-brand-blue' => $loop->even])>{{ $c['title'] }}</h2>
                        <a href="{{ $c['url'] }}" class="{{ $frame }} mt-8 aspect-[10/7] rounded-[2.5rem]" tabindex="-1" aria-hidden="true"><img src="{{ $c['image'] }}" alt="" loading="lazy" width="900" height="630" class="h-full w-full object-cover transition duration-700 group-hover:scale-105"></a>
                        <p class="mt-8 flex-1 text-lg text-ink-soft">{{ $c['text'] }}</p>
                        <a href="{{ $c['url'] }}" class="mt-8 self-start rounded-full bg-brand-orange px-8 py-2.5 text-sm font-extrabold uppercase text-brand-navy">Read more <span class="sr-only">: {{ $c['title'] }}</span></a>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection
