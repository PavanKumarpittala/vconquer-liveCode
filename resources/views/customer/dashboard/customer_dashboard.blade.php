@extends('layouts.customer.app')

@section('title', 'Dashboard')

@section('content')
    {{-- ========== SOFT UI CSS STYLES ========== --}}
    <style>
        /* Main Content Background */
        .content-area {
            background-color: #fbfbfb;
            min-height: 100vh;
        }

        /* Soft UI Base Card Style */
        .soft-ui-card {
            border-radius: 16px;
            border: 1px solid #f1f1f1;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            background: #fff;
            transition: all 0.3s ease;
        }

        .soft-ui-card:hover {
            box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        /* Clickable Stat Card Link */
        .stat-card-link {
            text-decoration: none;
            color: inherit;
            display: block;
            height: 100%;
        }

        .stat-card-link:hover .stat-card {
            box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.15);
            transform: translateY(-3px);
        }

        .stat-card-link:active .stat-card {
            transform: translateY(-1px);
        }

        /* Terracotta Button Class */
        .btn-terracotta {
            background-color: #d27d54;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-terracotta:hover {
            background-color: #c07248;
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(210, 125, 84, 0.3);
        }

        /* ========== STATS CARDS ========== */
        .stat-card {
            border-radius: 16px;
            border: 1px solid #f1f1f1;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            background: #fff;
            padding: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
            height: 100%;
        }

        .stat-card:hover {
            box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .stat-content {
            flex: 1;
        }

        .stat-title {
            font-size: 13px;
            color: #6b7280;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
            line-height: 1;
        }

        .stat-icon-container {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 16px;
        }

        .stat-icon-orange {
            background-color: #ffedd5;
            color: #ea580c;
        }

        .stat-icon-green {
            background-color: #dcfce7;
            color: #16a34a;
        }

        .stat-icon-yellow {
            background-color: #fef9c3;
            color: #ca8a04;
        }

        .stat-icon-purple {
            background-color: #f3e8ff;
            color: #9333ea;
        }

        /* ========== QUICK ACTIONS ========== */
        .action-card {
            border-radius: 16px;
            padding: 24px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: center;
            height: 100%;
            min-height: 120px;
        }

        .action-card-primary {
            background-color: #d27d54;
            color: white;
            border: 1px solid #d27d54;
        }

        .action-card-primary:hover {
            background-color: #c07248;
            border-color: #c07248;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(210, 125, 84, 0.3);
        }

        .action-card-light {
            background-color: #fff;
            border: 1px solid #e5e7eb;
        }

        .action-card-light:hover {
            border-color: #d27d54;
            background-color: #fff5f0;
            transform: translateX(-2px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08);
        }

        .action-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }

        .action-card-primary .action-icon {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .action-card-light .action-icon {
            background-color: #f3f4f6;
            color: #6b7280;
        }

        .action-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .action-card-primary .action-title {
            color: white;
        }

        .action-card-light .action-title {
            color: #1f2937;
        }

        .action-subtitle {
            font-size: 13px;
            opacity: 0.8;
        }

        .action-card-light .action-subtitle {
            color: #9ca3af;
        }

        /* ========== SECTION HEADERS ========== */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid #f3f4f6;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        .view-all-link {
            font-size: 14px;
            font-weight: 500;
            color: #d27d54;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: all 0.2s ease;
        }

        .view-all-link:hover {
            color: #c07248;
            gap: 8px;
        }

        /* ========== RECENT ORDERS ========== */
        .recent-orders-card {
            border-radius: 16px;
            border: 1px solid #f1f1f1;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            background: #fff;
            padding: 24px;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0;
            border-bottom: 1px solid #f3f4f6;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-item:hover {
            background-color: #fafafa;
            margin: 0 -24px;
            padding: 16px 24px;
        }

        .order-info {
            flex: 1;
        }

        .order-id {
            font-size: 15px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 4px;
        }

        .order-details {
            font-size: 13px;
            color: #9ca3af;
        }

        .order-status {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-success {
            background-color: #dcfce7;
            color: #16a34a;
        }

        .status-primary {
            background-color: #dbeafe;
            color: #2563eb;
        }

        .status-warning {
            background-color: #fef3c7;
            color: #d97706;
        }

        .chevron-icon {
            color: #9ca3af;
            font-size: 14px;
            margin-left: 8px;
            transition: all 0.2s ease;
        }

        .order-item:hover .chevron-icon {
            color: #d27d54;
            transform: translateX(4px);
        }

        /* ========== WARRANTY ALERTS ========== */
        .warranty-card {
            border-radius: 16px;
            border: 1px solid #f1f1f1;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            background: #fff;
            padding: 24px;
        }

        .warranty-item {
            display: flex;
            align-items: center;
            padding: 14px 0;
            border-bottom: 1px solid #f3f4f6;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .warranty-item:last-child {
            border-bottom: none;
        }

        .warranty-item:hover {
            background-color: #fafafa;
            margin: 0 -24px;
            padding: 14px 24px;
        }

        .warranty-image {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background-color: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 14px;
            flex-shrink: 0;
            overflow: hidden;
        }

        .warranty-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .warranty-image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f3f4f6;
            color: #9ca3af;
        }

        .warranty-info {
            flex: 1;
            min-width: 0;
        }

        .warranty-title {
            font-size: 15px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .warranty-serial {
            font-size: 12px;
            color: #9ca3af;
            margin-bottom: 4px;
        }

        .warranty-countdown {
            font-size: 13px;
            font-weight: 600;
            color: #ea580c;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .warranty-countdown::before {
            content: '⏰';
            font-size: 12px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #9ca3af;
        }

        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        /* Responsive Adjustments */
        @media (max-width: 991px) {
            .stat-card {
                margin-bottom: 8px;
            }
        }

        @media (max-width: 767px) {
            .order-item {
                flex-wrap: wrap;
                gap: 12px;
            }

            .order-status {
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>

    {{-- ========== MAIN DASHBOARD CONTENT ========== --}}
    <div class="container-fluid content-area" style="padding-top: 32px; padding-bottom: 40px;">
        
        {{-- Page Header --}}
        <div class="mb-4">
            <h1 class="fw-bold" style="font-size: 28px; color: #1f2937; margin-bottom: 8px;">Dashboard</h1>
            <p class="text-muted mb-0" style="font-size: 15px;">Welcome back! Here's your procurement overview.</p>
        </div>

        {{-- ========== STATS ROW (4-Column Grid) ========== --}}
        <div class="row g-4 mb-4">
            {{-- Stats Card 1: Light Orange - Allocated SKUs --}}
            <div class="col-md-3">
                <a href="{{ route('customer.allocated-stock') }}" class="stat-card-link">
                    <div class="stat-card soft-ui-card">
                        <div class="stat-content">
                            <div class="stat-title">Allocated SKUs</div>
                            <div class="stat-value">{{ $stats['allocated_skus'] ?? '8' }}</div>
                        </div>
                        <div class="stat-icon-container stat-icon-orange">
                            <i class="bi bi-box" style="font-size: 20px;"></i>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Stats Card 2: Green - Available Units --}}
            <div class="col-md-3">
                <a href="{{ route('customer.allocated-stock') }}" class="stat-card-link">
                    <div class="stat-card soft-ui-card">
                        <div class="stat-content">
                            <div class="stat-title">Available Units</div>
                            <div class="stat-value">{{ $stats['available_units'] ?? '316' }}</div>
                        </div>
                        <div class="stat-icon-container stat-icon-green">
                            <i class="bi bi-graph-up" style="font-size: 20px;"></i>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Stats Card 3: Yellow - Pending Approval --}}
            <div class="col-md-3">
                <a href="{{ route('customer.orders') }}" class="stat-card-link">
                    <div class="stat-card soft-ui-card">
                        <div class="stat-content">
                            <div class="stat-title">Pending Approval</div>
                            <div class="stat-value">{{ $stats['pending_approval'] ?? '1' }}</div>
                        </div>
                        <div class="stat-icon-container stat-icon-yellow">
                            <i class="bi bi-clock" style="font-size: 20px;"></i>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Stats Card 4: Purple - In Transit --}}
            <div class="col-md-3">
                <a href="{{ route('customer.orders') }}" class="stat-card-link">
                    <div class="stat-card soft-ui-card">
                        <div class="stat-content">
                            <div class="stat-title">In Transit</div>
                            <div class="stat-value">{{ $stats['in_transit'] ?? '1' }}</div>
                        </div>
                        <div class="stat-icon-container stat-icon-purple">
                            <i class="bi bi-inbox" style="font-size: 20px;"></i>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        {{-- ========== QUICK ACTIONS ROW (3-Column Grid) ========== --}}
        <div class="row g-4 mb-4">
            {{-- Action Card 1: Terracotta Primary --}}
            <div class="col-md-4">
                <a href="#" class="action-card action-card-primary soft-ui-card">
                    <div class="action-icon">
                        <i class="bi bi-plus-lg" style="font-size: 20px;"></i>
                    </div>
                    <div class="action-title">Place New Order</div>
                    <div class="action-subtitle">Browse allocated inventory</div>
                </a>
            </div>

            {{-- Action Card 2: White with Border --}}
            <div class="col-md-4">
                <a href="#" class="action-card action-card-light soft-ui-card">
                    <div class="action-icon">
                        <i class="bi bi-shield-check" style="font-size: 20px;"></i>
                    </div>
                    <div class="action-title">View Expiring Warranties</div>
                    <div class="action-subtitle">4 expiring in 90 days</div>
                </a>
            </div>

            {{-- Action Card 3: White with Border --}}
            <div class="col-md-4">
                <a href="#" class="action-card action-card-light soft-ui-card">
                    <div class="action-icon">
                        <i class="bi bi-truck" style="font-size: 20px;"></i>
                    </div>
                    <div class="action-title">Track Orders</div>
                    <div class="action-subtitle">1 in transit</div>
                </a>
            </div>
        </div>

        {{-- ========== TWO-COLUMN BOTTOM SECTION ========== --}}
        <div class="row g-4">
            
            {{-- Left Column: Recent Orders (col-lg-7) --}}
            <div class="col-lg-7">
                <div class="recent-orders-card soft-ui-card">
                    <div class="section-header">
                        <h5 class="section-title">Recent Orders</h5>
                        <a href="#" class="view-all-link">
                            View All <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>

                    @forelse($orders ?? [] as $order)
                        <div class="order-item">
                            <div class="order-info">
                                <div class="order-id">{{ $order->order_number ?? $order['order_number'] ?? 'ORD-001' }}</div>
                                <div class="order-details">
                                    {{ $order->item_count ?? $order['item_count'] ?? '1' }} items · 
                                    ₹{{ number_format($order->total_amount ?? $order['total_amount'] ?? 0, 2) }} · 
                                    {{ isset($order->order_date) ? date('Y-m-d', strtotime($order->order_date)) : ($order['order_date'] ?? now()->format('Y-m-d')) }}
                                </div>
                            </div>
                            <div class="order-status">
                                @php
                                    $status = $order->status ?? $order['status'] ?? 'pending';
                                    $statusClass = 'status-warning';
                                    if ($status === 'delivered' || $status === 'completed') {
                                        $statusClass = 'status-success';
                                    } elseif ($status === 'shipped' || $status === 'processing') {
                                        $statusClass = 'status-primary';
                                    }
                                @endphp
                                <span class="status-badge {{ $statusClass }}">
                                    {{ ucfirst($status) }}
                                </span>
                                <i class="bi bi-chevron-right chevron-icon"></i>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="bi bi-box-seam"></i>
                            </div>
                            <p>No recent orders found</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Right Column: Warranty Alerts (col-lg-5) --}}
            <div class="col-lg-5">
                <div class="warranty-card soft-ui-card">
                    <div class="section-header">
                        <h5 class="section-title">Warranty Alerts</h5>
                        <a href="#" class="view-all-link">
                            View All <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>

                    @forelse($warranties ?? [] as $warranty)
                        <div class="warranty-item">
                            <div class="warranty-image">
                                @if(isset($warranty->image) || isset($warranty['image']))
                                    <img src="{{ $warranty->image ?? $warranty['image'] }}" alt="{{ $warranty->product_name ?? $warranty['product_name'] }}">
                                @else
                                    <div class="warranty-image-placeholder">
                                        <i class="bi bi-image" style="font-size: 20px;"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="warranty-info">
                                <div class="warranty-title">{{ $warranty->product_name ?? $warranty['product_name'] ?? 'Product Name' }}</div>
                                <div class="warranty-serial">SN: {{ $warranty->serial_number ?? $warranty['serial_number'] ?? 'N/A' }}</div>
                                <div class="warranty-countdown">
                                    Expires in {{ $warranty->days_until_expiry ?? $warranty['days_until_expiry'] ?? '0' }} days
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <p>No warranty alerts</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
        {{-- End Two-Column Section --}}

    </div>
@endsection

