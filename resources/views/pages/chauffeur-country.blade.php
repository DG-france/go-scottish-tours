{{-- Chauffeur driven country page laid out like goscottishtours.com/wales-chauffeur-driven (pages.data.layout = "chauffeur"):
     intro text with the first photo to its right (white), the tour cards (light blue), closing text beside the last photo
     (white), Contact Us Today (light blue). No sidebar or testimonials, as on the source, which also shows no page heading
     (the h1 is for screen readers and search). The text is one field in Admin > Pages; the closing part starts at the
     paragraph beginning "GoScottishTours is one of". --}}
@extends('layouts.inner', ['sidebar' => false, 'testimonialsOn' => false, 'contactBg' => 'bg-brand-sky-light',
    'contactParagraphs' => $page->data['contact'] ?? null])

@php
    // $h1 is the page's first heading if the text has one, else the page title
    preg_match_all('~<figure>(?:(?!</figure>).)*</figure>~s', $content, $figures);
    $first = $figures[0][0] ?? '';
    $last = count($figures[0]) > 1 ? end($figures[0]) : '';
    $body = trim(str_replace($figures[0], '', $content));
    $at = strrpos($body, '<p>GoScottishTours is one of');
    [$intro, $closing] = $at ? [substr($body, 0, $at), substr($body, $at)] : [$body, ''];
@endphp

@section('after')
    <section class="bg-white py-14 lg:py-20">
        <div class="container-x max-w-6xl">
            <h1 class="sr-only">{{ $page->data['h1'] ?? $h1 }}</h1>
            @if($first)<div class="gst-prose mx-auto mb-8 max-w-md lg:float-right lg:ml-10 lg:w-[45%]">{!! $first !!}</div>@endif
            <div class="gst-prose">{!! $intro !!}</div>
            <div class="clear-both"></div>
        </div>
    </section>
    @if($packages->isNotEmpty())
        <section class="bg-brand-sky-light py-16" aria-label="Tours">
            <div class="container-x flex flex-wrap justify-center gap-6">
                @foreach($packages as $p)<div class="grid w-full max-w-sm"><x-gst-trip-card :package="$p"/></div>@endforeach
            </div>
        </section>
    @endif
    @if($closing || $last)
        <section class="bg-white py-14 lg:py-20">
            <div class="container-x grid max-w-6xl items-center gap-10 lg:grid-cols-2">
                <div class="gst-prose">{!! $closing !!}</div>
                <div class="gst-prose">{!! $last !!}</div>
            </div>
        </section>
    @endif
@endsection
