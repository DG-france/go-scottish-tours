{{-- Testimonials, laid out like goscottishtours.com/testimonial: survey hero, a carousel of reviews on the left with the
     "More reasons to choose us" sidebar on the right, Contact Us Today. Cards: Admin > Testimonials.
     (The source's Google reviews widget was removed from this page at the owner's request.) --}}
@extends('layouts.inner', ['testimonialsOn' => false, 'contactBg' => 'bg-brand-sky-light'])

@section('main')
    @if($testimonials->isNotEmpty())
        <h1 class="mb-10 text-center text-2xl font-extrabold sm:text-3xl">Guest <span class="text-brand-blue">Testimonials</span></h1>
        <div data-carousel="all" data-drag-scroll class="-mx-4 flex snap-x snap-mandatory items-start gap-6 overflow-x-auto scroll-px-4 px-4 pb-5 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden sm:mx-0 sm:scroll-px-0 sm:px-0">
            @foreach($testimonials as $r)
                @include('partials.gst.testimonial-card', ['class' => 'min-h-[24rem] w-[85%] snap-start sm:w-[calc((100%-1.5rem)/2)] xl:w-[calc((100%-3rem)/3)]', 'readMore' => true])
            @endforeach
        </div>
    @else
        <h1 class="sr-only">Testimonials</h1>
    @endif
@endsection
