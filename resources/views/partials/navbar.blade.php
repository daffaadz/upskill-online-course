<header class="bg-white shadow-sm sticky-top">
    <div class="container py-3">
        <div class="d-flex align-items-center justify-content-between">
            <div class="col-md-6 d-flex align-items-center gap-4">
                <a href="{{ url('/') }}" class="fs-4 fw-bold text-primary text-decoration-none">{{ config('app.name') }}</a>
                <form action="{{ route('courses') }}" method="GET" class="ms-4 position-relative d-none d-md-block">
                    <input type="text" name="search" placeholder="Search courses..." class="form-control form-control-sm ps-3 pe-4" value="{{ request('search') }}">
                    <button type="submit" class="position-absolute end-0 top-50 translate-middle-y me-2 bg-transparent border-0">
                        <i class="bi bi-search text-secondary"></i>
                    </button>
                </form>
            </div>

            <div class="d-none d-md-flex align-items-center gap-4">
                <nav class="d-flex justify-content-center gap-4">
                    <a href="{{ url('/') }}" class="nav-link text-decoration-none small fw-medium text-secondary hover-primary">Home</a>
                    <a href="{{ route('courses') }}" class="nav-link text-decoration-none small fw-medium text-secondary hover-primary">Courses</a>
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="nav-link text-decoration-none small fw-medium text-secondary mx-3 hover-primary">Dashboard</a>
                        @endif
                    @endauth
                </nav>

                <div class="d-flex align-items-center gap-4">
                    @auth
                        <a href="{{ route('profile') }}" class="text-decoration-none small fw-medium text-secondary">Profile</a>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-primary btn-sm">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-decoration-none small fw-medium text-primary">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Sign Up</a>
                    @endauth
                </div>
            </div>

            <button class="btn p-1 d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#mobileNav">
                <i class="bi bi-list fs-4"></i>
            </button>
        </div>
    </div>

    <div class="collapse bg-white shadow-sm py-2 px-4 d-md-none" id="mobileNav">
        <a href="{{ url('/') }}" class="d-block py-2 text-decoration-none small fw-medium text-secondary">Home</a>
        <a href="{{ route('courses') }}" class="d-block py-2 text-decoration-none small fw-medium text-secondary">Courses</a>
        @auth
            <a href="{{ route('profile') }}" class="d-block py-2 text-decoration-none small fw-medium text-secondary">Profile</a>
            <form action="{{ route('logout') }}" method="POST" class="d-block py-2">
                @csrf
                <button class="btn btn-link text-decoration-none small fw-medium text-secondary p-0">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="d-block py-2 text-decoration-none small fw-medium text-secondary">Login</a>
            <a href="{{ route('register') }}" class="d-block py-2 text-decoration-none small fw-medium text-secondary">Sign Up</a>
        @endauth
    </div>
</header>