{{-- Country page laid out like goscottishtours.com/wales (pages.data.layout = "country"): "Trip to ..." survey hero,
     intro text beside the package card, the package descriptions full width, closing text beside the photo, then
     Contact Us Today. No sidebar or testimonials, as on the source. The text is one field in Admin > Pages; it is split
     at the paragraphs that open with a bold "Tour name (N Nights)", and the last photo goes to the right of the closing text. --}}
@extends('layouts.inner', ['sidebar' => false, 'testimonialsOn' => false, 'heroEyebrow' => '', 'heroText' => '',
    'heroTitle' => $hero[0] ?? 'Find the best value vacation', 'heroAccent' => $hero[1] ?? null, 'heroAfter' => 'Search 100s of deals now',
    'contactParagraphs' => $page->data['contact'] ?? null, 'contactBg' => 'bg-brand-sky-light'])

@php
    $photo = '';
    $body = preg_replace_callback('~<figure>(?:(?!</figure>).)*</figure>\s*$~s', function ($m) use (&$photo) { $photo = $m[0]; return ''; }, trim($content));
    $feature = '~<p>\s*<strong>[^<]*\(\d+ Nights?\)\s*</strong>(?:(?!</p>).)*</p>~s';
    $parts = preg_split($feature, $body);
    preg_match_all($feature, $body, $f);
    [$intro, $closing] = count($parts) > 1 ? [$parts[0], end($parts)] : [$body, ''];
@endphp

@section('main')
    <div class="mx-auto max-w-6xl">
        <div class="grid items-start gap-10 lg:grid-cols-[minmax(0,1fr)_21rem] lg:gap-14">
            <div>
                <h1 class="text-3xl font-extrabold leading-tight text-ink sm:text-4xl">{!! str_replace('Round-The-Clock', '<span class="text-brand-blue">Round-The-Clock</span>', e($h1)) !!}</h1>
                <div class="gst-prose mt-5">{!! $intro !!}</div>
            </div>
            @if($packages->isNotEmpty())
                <div class="mx-auto grid w-full max-w-sm gap-6">@foreach($packages as $p)<x-gst-trip-card :package="$p"/>@endforeach</div>
            @endif
        </div>
        @if($f[0])<div class="gst-prose mt-10">{!! implode('', $f[0]) !!}</div>@endif
        @if(trim($closing) !== '' || $photo)
            <div class="mt-12 grid items-center gap-10 lg:grid-cols-[minmax(0,1fr)_21rem] lg:gap-14">
                <div class="gst-prose">{!! $closing !!}</div>
                <div class="gst-prose mx-auto w-full max-w-sm">{!! $photo !!}</div>
            </div>
        @endif
    </div>
@endsection
