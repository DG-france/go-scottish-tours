{{-- Testimonials, laid out like goscottishtours.com/testimonial: survey hero, Google reviews (white, its heading is the h1),
     testimonial cards. Cards: Admin > Testimonials; Google reviews: database/seeders/data/source/google-reviews.php. --}}
@extends('layouts.inner', ['sidebar' => false, 'testimonialsOn' => false])

@section('after')
    @include('landing.sections.google_reviews', ['s' => ['eyebrow' => 'Google Reviews', 'title' => 'Real Travelers. Real Stories.', 'accent' => 'Real Results.'], 'n' => 'g', 'light' => true, 'level' => 'h1'])
    @if($testimonials->isNotEmpty())
        @include('partials.gst.testimonial-cards', ['testimonials' => $testimonials, 'limit' => 60, 'title' => 'Guest <span class="text-brand-blue">Testimonials</span>'])
    @endif
@endsection
