<footer class="bg-dark text-white py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h3 class="h5 fw-bold mb-3">{{ config('app.name') }}</h3>
                <p class="text-white-50 mb-4">{{ config('app.company.profile') }}</p>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white-50 hover-white"><i class="bi bi-facebook fs-5"></i></a>
                    <a href="#" class="text-white-50 hover-white"><i class="bi bi-twitter fs-5"></i></a>
                    <a href="#" class="text-white-50 hover-white"><i class="bi bi-instagram fs-5"></i></a>
                    <a href="#" class="text-white-50 hover-white"><i class="bi bi-linkedin fs-5"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-4">
                <h4 class="h6 fw-bold mb-3">Quick Links</h4>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ url('/') }}" class="text-white-50 text-decoration-none hover-white">Home</a></li>
                    <li class="mb-2"><a href="{{ route('courses') }}" class="text-white-50 text-decoration-none hover-white">Courses</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-white">About Us</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-white">Contact</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-4">
                <h4 class="h6 fw-bold mb-3">Categories</h4>
                <ul class="list-unstyled">
                    @foreach($categories->take(5) as $category) 
                        <li class="mb-2">
                            <a href="{{ route('courses', ['category' => $category['name']]) }}" class="text-white-50 text-decoration-none hover-white">
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="col-lg-4 col-md-4">
                <h4 class="h6 fw-bold mb-3">Contact Us</h4>
                <ul class="list-unstyled">
                    <li class="mb-2 d-flex">
                        <i class="bi bi-geo-alt text-primary me-2"></i>
                        <span class="text-white-50">{{ config('app.company.address') }}</span>
                    </li>
                    <li class="mb-2 d-flex">
                        <i class="bi bi-envelope text-primary me-2"></i>
                        <a href="mailto:{{ config('app.company.email') }}" class="text-white-50 text-decoration-none hover-white">{{ config('app.company.email') }}</a>
                    </li>
                    <li class="mb-2 d-flex">
                        <i class="bi bi-telephone text-primary me-2"></i>
                        <a href="tel:{{ config('app.company.phone') }}" class="text-white-50 text-decoration-none hover-white">{{ config('app.company.phone') }}</a>
                    </li>
                </ul>
            </div>
        </div>

        <hr class="my-4 border-secondary">

        <div class="text-center text-white-50 small">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </div>
    </div>
</footer>