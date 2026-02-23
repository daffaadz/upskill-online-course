@extends('layouts.app')

@section('title', 'Home')

@push('styles')
<style>
    .text-gradient-primary {
        background: linear-gradient(135deg, var(--bs-primary) 0%, #d32f2f 100%);
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }
</style>
@endpush

@section('content')
<!-- Hero -->
<section class="bg-white py-4">
    <div class="container pb-5">
        <div class="row align-items-center py-5">
            <div class="col-md-4 text-center">
                <img src="{{ asset('assets/images/hero-illustration.svg') }}" alt="Person learning with upSkill" class="img-fluid me-3">
            </div>
            <div class="col-md-8 order-md-first">
                <h1 class="display-5 fw-bold text-center text-md-start mb-3">
                    UPGRADE YOUR SKILL<br>WITH <span class="text-gradient-primary">{{ strtoupper(config('app.name')) }}</span>
                </h1>
                <p class="text-secondary mb-4 me-4 text-center text-md-start">
                    Discover a wide range of professional courses designed to help you advance your career. Our expert instructors provide high-quality content that will help you master new skills and stay ahead in today's competitive job market. Start your learning journey now!
                </p>
                <div class="text-center text-md-start">
                    <a href="{{ route('courses') }}" class="btn btn-primary px-4 py-2 rounded-3">Explore Courses</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Content selanjutnya ... -->

<!-- Featured Courses -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="display-6 fw-bold text-center mb-2">Featured Courses</h2>
        <p class="text-secondary text-center mb-4">Find the perfect course to help you grow your skills...</p>

        <div class="row g-4">
            @foreach($courses as $course)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-dark">
                    <img src="{{ !empty($course['image']) ? asset('uploads/course/' . !empty($course['image'])) : asset('assets/images/course-placeholder.jpg') }}"
                        alt="{{ $course['title'] }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h3 class="h5 fw-semibold mb-2">{{ html_entity_decode($course->title) }}</h3>
                        <p class="text-secondary small mb-3">{{ html_entity_decode(Str::limit($course->title, 100)) }}</p>
                        <a href="{{ route('course.show', $course['id']) }}" class="btn btn-primary d-block">View Course</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-5 text-center">
            <a href="{{ route('courses') }}" class="btn btn-outline-primary px-4 py-2">View All Courses</a>
        </div>
    </div>
</section>

<!-- About -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <h2 class="display-6 fw-bold text-center mb-5">Get to Know Us</h2>
        <div class="row justify-content-center g-4">
            <div class="col-md-5">
                <div class="bg-danger bg-opacity-75 p-4 p-md-5 rounded-3 border border-white border-opacity-75 h-100">
                    <h3 class="h4 fw-semibold mb-3">Our Profile</h3>
                    <p class="text-white text-opacity-90">{{ config('app.company.profile') }}</p>
                </div>
            </div>
            <div class="col-md-5">
                <div class="bg-danger bg-opacity-75 p-4 p-md-5 rounded-3 border border-white border-opacity-75 h-100">
                    <h3 class="h4 fw-semibold mb-3">Our Mission</h3>
                    <p class="text-white text-opacity-90">{{ config('app.company.mission') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="display-6 fw-bold text-center text-primary mb-5">What they say about us?</h2>
        <div class="swiper mySwiper pb-5">
            <div class="swiper-wrapper">
                @foreach($testimonials as $t)
                <div class="swiper-slide">
                    <div class="card shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-4">
                                <img src="{{ asset('assets/images/avatar-placeholder.jpg') }}" alt="Avatar" class="rounded-circle me-3" width="48" height="48">
                                <div>
                                    <h4 class="fw-semibold mb-0">{{ $t->user->name }}</h4>
                                    <p class="text-secondary small mb-2 ms-1">{{ html_entity_decode($t->course->title) }}</p>
                                    <div class="text-warning">
                                        @for($i = 0; $i < $t->rating; $i++)
                                            <i class="bi bi-star-fill"></i>
                                            @endfor
                                    </div>
                                </div>
                            </div>
                            <p class="text-secondary">{{ $t->comment }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </div>

            <div class="swiper-button-next">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const swiper = new Swiper(".mySwiper", {
        loop: true,
        spaceBetween: 30,
        centeredSlides: true,
        slidesPerView: 1,
        pagination: {
            el: ".swiper-pagination",
            clickable: true
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            768: {
                slidesPerView: 2
            },
            1024: {
                slidesPerView: 3
            },
        },
    });
</script>
@endpush