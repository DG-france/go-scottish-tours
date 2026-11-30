{{-- Testimonials, laid out like goscottishtours.com/testimonial: survey hero, Google reviews, testimonial cards.
     Cards: Admin > Testimonials; Google reviews: database/seeders/data/source/google-reviews.php. --}}
@extends('layouts.inner', ['sidebar' => false, 'testimonialsOn' => false])

@section('main')
    <h1 class="text-center text-3xl font-extrabold sm:text-4xl">What our <span class="text-brand-blue">travelers say</span></h1>
    <p class="mx-auto mt-3 max-w-2xl text-center text-ink-soft">Real words from the people we plan Scotland vacations for.</p>
@endsection

@section('after')
    @include('landing.sections.google_reviews', ['s' => ['eyebrow' => 'Google Reviews', 'title' => 'Real Travelers. Real Stories.', 'accent' => 'Real Results.'], 'n' => 'g'])
    @if($testimonials->isNotEmpty())
        @include('partials.gst.testimonial-cards', ['testimonials' => $testimonials, 'limit' => 60, 'title' => 'Guest <span class="text-brand-blue">Testimonials</span>'])
    @endif
@endsection
