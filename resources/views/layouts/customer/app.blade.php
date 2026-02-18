<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Customer Dashboard')</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">


    {{-- Custom CSS --}}
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Navbar height & padding */
        .navbar {
            padding-top: 12px;
            padding-bottom: 12px;
        }

        /* Logo */
        .brand-logo {
            height: 20px;
        }

        .brand-text {
            line-height: 1.1;
        }

        .brand-title {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
        }

        .brand-subtitle {
            font-size: 13px;
            color: #6b7280;
        }

        /* Center menu spacing */
        .navbar-nav {
            align-items: center;
        }

        .navbar-nav.main-menu {
            margin-left: 32px;
        }

        /* Menu links */
        .navbar-nav .nav-link {
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 14px;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Hover */
        .navbar-nav .nav-link:hover {
            background-color: #f1f5f9;
        }

        /* Active tab (Dashboard pill) */
        .navbar-nav .nav-link.active {
            background-color: #fff1e6;
            color: #ea580c !important;
            font-weight: 600;
        }

        /* Right icons */
        .navbar .icon-link {
            font-size: 18px;
            color: #475569;
        }

        /* User avatar */
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: #fed7aa;
            color: #ea580c;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Notification badge */
        .notify-dot {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #ef4444;
            color: #fff;
            font-size: 11px;
            padding: 2px 6px;
            border-radius: 50%;
        }
    </style>


    @stack('styles')
</head>

<body>

    {{-- Navbar --}}
    @include('layouts.customer.header')

    {{-- Main Content --}}
    <main class="container-fluid">
        @yield('content')
    </main>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>

</html>
