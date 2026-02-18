@php
    $customer = Auth::guard('customer')->user();
@endphp

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4">
    <div class="container-fluid">

        {{-- LOGO --}}
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('customer.dashboard') }}">
            <img src="{{ asset('images/app-logo.png') }}" class="brand-logo" alt="logo">
            <div class="d-flex flex-column lh-sm">
                <span>VConquer</span>
                <small class="text-muted fw-normal">Corporate Portal</small>
            </div>
        </a>

        {{-- MOBILE TOGGLE --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#customerNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- NAV CONTENT --}}
        <div class="collapse navbar-collapse" id="customerNavbar">

            {{-- CENTER MENU --}}
            <ul class="navbar-nav ms-5">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}"
                        href="{{ route('customer.dashboard') }}">
                        <i class="bi bi-grid"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('customer.allocated-stock') ? 'active' : '' }}"
                        href="{{ route('customer.allocated-stock') }}">
                        <i class="bi bi-box-seam"></i> Allocated Stock
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('customer.orders') ? 'active' : '' }}"
                        href="{{ route('customer.orders') }}">
                        <i class="bi bi-receipt"></i> Orders
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('customer.warranty') ? 'active' : '' }}"
                        href="{{ route('customer.warranty') }}">
                        <i class="bi bi-shield-check"></i> Warranty
                    </a>
                </li>

            </ul>

            {{-- RIGHT MENU --}}
            <ul class="navbar-nav ms-auto align-items-center gap-3">

                {{-- HELP ICON --}}
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-question-circle fs-5"></i>
                    </a>
                </li>

                {{-- NOTIFICATIONS --}}
                <li class="nav-item position-relative">
                    <a href="#" class="nav-link">
                        <i class="bi bi-bell fs-5"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            1
                        </span>
                    </a>
                </li>

                {{-- CART --}}
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-cart fs-5"></i>
                    </a>
                </li>

                {{-- USER --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button"
                        data-bs-toggle="dropdown">

                        <div class="user-avatar">
                            {{ strtoupper(substr($customer->card_name, 0, 1)) }}
                        </div>

                        <div class="d-none d-md-block text-start">
                            <div class="fw-semibold">{{ $customer->card_name }}</div>
                            <small class="text-muted">{{ $customer->card_code }}</small>
                        </div>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">Profile</a></li>
                        <li><a class="dropdown-item" href="#">Settings</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>

            </ul>

        </div>
    </div>
</nav>
