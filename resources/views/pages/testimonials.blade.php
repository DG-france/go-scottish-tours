{{-- Testimonials, laid out like goscottishtours.com/testimonial: survey hero, reviews on the left with the
     "More reasons to choose us" sidebar on the right, Contact Us Today. Cards: Admin > Testimonials.
     (The source's Google reviews widget was removed from this page at the owner's request.) --}}
@extends('layouts.inner', ['testimonialsOn' => false, 'contactBg' => 'bg-brand-sky-light'])

@section('main')
    @if($testimonials->isNotEmpty())
        <h1 class="mb-10 text-center text-2xl font-extrabold sm:text-3xl">Guest <span class="text-brand-blue">Testimonials</span></h1>
        <div data-carousel="sm" class="-mx-4 flex snap-x snap-mandatory gap-6 overflow-x-auto px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden sm:mx-0 sm:grid sm:grid-cols-2 sm:overflow-visible sm:px-0 xl:grid-cols-3">
            @foreach($testimonials as $r)
                @include('partials.gst.testimonial-card', ['class' => 'w-[85%] sm:w-auto'])
            @endforeach
        </div>
    @else
        <h1 class="sr-only">Testimonials</h1>
    @endif
@endsection
