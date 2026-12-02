{{-- Testimonials, laid out like goscottishtours.com/testimonial: survey hero, then the testimonial cards (their
     "Guest Testimonials" heading is the page's h1). Cards: Admin > Testimonials. --}}
@extends('layouts.inner', ['sidebar' => false, 'testimonialsOn' => false])

@section('after')
    @if($testimonials->isNotEmpty())
        @include('partials.gst.testimonial-cards', ['testimonials' => $testimonials, 'limit' => 60, 'title' => 'Guest <span class="text-brand-blue">Testimonials</span>', 'titleTag' => 'h1'])
    @else
        <h1 class="sr-only">Testimonials</h1>
    @endif
@endsection
