@extends('layouts.customer.app')

@section('title', 'Warranty Management')

@section('content')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8fafc;
            font-family: Inter, sans-serif;
        }

        .page-wrapper {
            padding: 30px;
        }

        .page-title {
            font-size: 36px;
            font-weight: 700;
            color: #111827;
        }

        .page-subtitle {
            color: #6b7280;
            font-size: 16px;
            margin-top: 5px;
        }

        .top-action-btn {
            border: 1px solid #e5e7eb;
            background: #fff;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            color: #111827;
        }

        .search-box,
        .filter-select {
            height: 52px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            background: #fff;
            font-size: 15px;
        }

        .search-box:focus,
        .filter-select:focus {
            box-shadow: none;
            border-color: #d1d5db;
        }

        .status-card {
            border-radius: 18px;
            padding: 28px;
            border: 1px solid;
            height: 140px;
            transition: 0.3s;
        }

        .status-card h6 {
            font-size: 18px;
            margin-bottom: 12px;
            font-weight: 500;
        }

        .status-card h2 {
            font-size: 48px;
            font-weight: 700;
        }

        .card-red {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .card-yellow {
            background: #fffbeb;
            border-color: #fde68a;
            color: #92400e;
        }

        .card-blue {
            background: #eff6ff;
            border-color: #bfdbfe;
            color: #1d4ed8;
        }

        .table-card {
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
        }

        .table thead {
            background: #f9fafb;
        }

        .table th {
            font-size: 15px;
            font-weight: 600;
            color: #374151;
            padding: 18px;
        }

        .table td {
            vertical-align: middle;
            padding: 18px;
            color: #111827;
        }

        .product-img {
            width: 58px;
            height: 58px;
            border-radius: 12px;
            object-fit: cover;
        }

        .product-title {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
        }

        .product-subtitle {
            color: #6b7280;
            font-size: 14px;
        }

        .serial-badge {
            background: #f3f4f6;
            border-radius: 8px;
            padding: 6px 10px;
            font-size: 13px;
            font-weight: 600;
        }

        .days-badge {
            border-radius: 50px;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 600;
        }

        .badge-blue {
            background: #dbeafe;
            color: #2563eb;
        }

        .badge-yellow {
            background: #fef3c7;
            color: #b45309;
        }

        .badge-orange {
            background: #fde68a;
            color: #92400e;
        }

        .action-btn {
            border: 1px solid #e5e7eb;
            background: #fff;
            border-radius: 10px;
            padding: 8px 14px;
            font-size: 14px;
            font-weight: 500;
            color: #111827;
            text-decoration: none;
        }

        .action-btn:hover {
            background: #f9fafb;
        }

        .info-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 20px;
            padding: 35px;
        }

        .info-title {
            color: #1d4ed8;
            font-size: 24px;
            font-weight: 700;
        }

        .info-text {
            color: #4b5563;
            margin-top: 10px;
            font-size: 15px;
        }

        .contact-btn {
            border: 1px solid #93c5fd;
            color: #2563eb;
            background: #fff;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            margin-top: 15px;
        }

        .custom-dropdown-menu {
            border: none;
            border-radius: 18px;
            padding: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
            margin-top: 8px !important;
        }

        .custom-dropdown-menu .dropdown-item {
            font-size: 16px;
            font-weight: 500;
            color: #111827;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 4px;
            position: relative;
        }

        .custom-dropdown-menu .dropdown-item:hover {
            background: #f3f4f6;
        }

        .active-filter {
            background: #e7b184 !important;
            color: #111827 !important;
        }

        .tick-mark {
            position: absolute;
            right: 18px;
            font-size: 20px;
            color: #6b7280;
        }

        @media(max-width:768px) {
            .page-title {
                font-size: 28px;
            }

            .status-card {
                margin-bottom: 15px;
            }

            .table-responsive {
                overflow-x: auto;
            }
        }
    </style>

    <div class="container-fluid page-wrapper">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h1 class="page-title">
                    🛡️ Warranty Management
                </h1>
                <p class="page-subtitle">
                    Track and manage warranty expiration dates for your purchased devices
                </p>
            </div>

            <button class="top-action-btn">
                ⬇ Export
            </button>
        </div>

        <!-- Search & Filter -->
        <!-- Search & Filter -->
        <div class="row mb-4">
            <div class="col-md-8 mb-3">
                <input type="text" class="form-control search-box" placeholder="Search by product or serial number...">
            </div>

            <div class="col-md-4">
                <div class="dropdown">
                    <button class="form-select filter-select text-start" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false" id="selectedFilter">

                        Expiring in 90 days
                    </button>

                    <ul class="dropdown-menu custom-dropdown-menu w-100">
                        <li>
                            <a class="dropdown-item filter-option" href="#" data-value="All Warranties">
                                All Warranties
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item filter-option active-filter" href="#"
                                data-value="Expiring in 30 days">
                                Expiring in 30 days
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item filter-option" href="#" data-value="Expiring in 60 days">
                                Expiring in 60 days
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item filter-option selected-filter" href="#"
                                data-value="Expiring in 90 days">
                                Expiring in 90 days
                                <span class="tick-mark">✓</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Cards -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="status-card card-red">
                    <h6>Expiring in 30 days</h6>
                    <h2>0</h2>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="status-card card-yellow">
                    <h6>Expiring in 60 days</h6>
                    <h2>2</h2>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="status-card card-blue">
                    <h6>Expiring in 90 days</h6>
                    <h2>3</h2>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="table-card mb-4">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product</th>
                            <th>Serial Number</th>
                            <th>Purchase Date</th>
                            <th>Warranty End</th>
                            <th>Days Remaining</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>
                                <img src="https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=200"
                                    class="product-img">
                            </td>

                            <td>
                                <div class="product-title">iPhone 15 Pro Max</div>
                                <div class="product-subtitle">iPhone</div>
                            </td>

                            <td>
                                <span class="serial-badge">
                                    F2DG8K9PLM3W
                                </span>
                            </td>

                            <td>2024-01-30</td>
                            <td>2025-04-15</td>

                            <td>
                                <span class="days-badge badge-blue">
                                    70 days
                                </span>
                            </td>

                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="action-btn">📄 Invoice</a>
                                    <a href="#" class="action-btn">🛠 Support</a>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <img src="https://images.unsplash.com/photo-1517336714739-489689fd1ca8?w=200"
                                    class="product-img">
                            </td>

                            <td>
                                <div class="product-title">
                                    MacBook Pro 16" M3 Max
                                </div>
                                <div class="product-subtitle">
                                    Mac
                                </div>
                            </td>

                            <td>
                                <span class="serial-badge">
                                    C02DG8K9PLM3V
                                </span>
                            </td>

                            <td>2023-03-15</td>
                            <td>2025-03-30</td>

                            <td>
                                <span class="days-badge badge-yellow">
                                    54 days
                                </span>
                            </td>

                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="action-btn">📄 Invoice</a>
                                    <a href="#" class="action-btn">🛠 Support</a>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <img src="https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=200"
                                    class="product-img">
                            </td>

                            <td>
                                <div class="product-title">
                                    iPad Pro 13" M4
                                </div>
                                <div class="product-subtitle">
                                    iPad
                                </div>
                            </td>

                            <td>
                                <span class="serial-badge">
                                    DMPDG8K9PLM40
                                </span>
                            </td>

                            <td>2023-05-20</td>
                            <td>2025-03-10</td>

                            <td>
                                <span class="days-badge badge-orange">
                                    34 days
                                </span>
                            </td>

                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="action-btn">📄 Invoice</a>
                                    <a href="#" class="action-btn">🛠 Support</a>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bottom Info Box -->
        <div class="info-box">
            <h4 class="info-title">
                🛡 AppleCare+ Upgrade Available
            </h4>

            <p class="info-text">
                Extend your warranty coverage with AppleCare+.
                Contact your account manager to upgrade devices before warranty expiration.
            </p>

            <button class="contact-btn">
                Contact Sales
            </button>
        </div>

    </div>

@endsection
@push('scripts')
    <script>
        $(document).ready(function() {

            $(document).on('click', '.filter-option', function(e) {
                e.preventDefault();

                let selectedValue = $(this).data('value');

                // Change dropdown button text
                $('#selectedFilter').text(selectedValue);

                // Remove old selected styles
                $('.filter-option').removeClass('active-filter');
                $('.tick-mark').remove();

                // Add active style
                $(this).addClass('active-filter');
                $(this).append('<span class="tick-mark">✓</span>');

                // Table filter logic
                $('tbody tr').each(function() {

                    let daysText = $(this)
                        .find('.days-badge')
                        .text()
                        .trim();

                    let days = parseInt(daysText);

                    if (selectedValue === 'All Warranties') {
                        $(this).show();
                    } else if (selectedValue === 'Expiring in 30 days') {
                        $(this).toggle(days <= 30);
                    } else if (selectedValue === 'Expiring in 60 days') {
                        $(this).toggle(days <= 60);
                    } else if (selectedValue === 'Expiring in 90 days') {
                        $(this).toggle(days <= 90);
                    }
                });
            });

        });
    </script>
@endpush
