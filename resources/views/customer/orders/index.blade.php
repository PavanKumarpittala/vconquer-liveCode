@extends('layouts.customer.app')

@section('title', 'My Orders')

@section('content')
    {{-- ========== PAGE STYLES ========== --}}
    <style>
        .content-area {
            background-color: #fbfbfb;
            min-height: 100vh;
        }

        /* Page Header */
        .page-header {
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 4px;
        }

        .page-subtitle {
            font-size: 14px;
            color: #6b7280;
        }

        /* Filter Tabs */
        .filter-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .filter-tab {
            padding: 10px 20px;
            border-radius: 10px;
            background: #fff;
            border: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .filter-tab:hover {
            border-color: #d27d54;
            color: #d27d54;
        }

        .filter-tab.active {
            background: #d27d54;
            border-color: #d27d54;
            color: white;
        }

        /* Orders Card */
        .orders-card {
            border-radius: 16px;
            border: 1px solid #f1f1f1;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            background: #fff;
            overflow: hidden;
        }

        .orders-header {
            padding: 20px 24px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .orders-title {
            font-size: 18px;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        .orders-count {
            font-size: 14px;
            color: #6b7280;
            background: #f3f4f6;
            padding: 4px 12px;
            border-radius: 20px;
        }

        /* Order Item */
        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 24px;
            border-bottom: 1px solid #f3f4f6;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-item:hover {
            background-color: #fafafa;
        }

        .order-info {
            flex: 1;
        }

        .order-number {
            font-size: 16px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 6px;
        }

        .order-meta {
            font-size: 13px;
            color: #9ca3af;
            display: flex;
            gap: 16px;
        }

        .order-amount {
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
            margin-right: 24px;
        }

        .order-status {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background-color: #fef3c7;
            color: #d97706;
        }

        .status-approved {
            background-color: #dbeafe;
            color: #2563eb;
        }

        .status-shipped {
            background-color: #e0e7ff;
            color: #4f46e5;
        }

        .status-in-transit {
            background-color: #f3e8ff;
            color: #9333ea;
        }

        .status-delivered {
            background-color: #dcfce7;
            color: #16a34a;
        }

        .chevron-icon {
            color: #9ca3af;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .order-item:hover .chevron-icon {
            color: #d27d54;
            transform: translateX(4px);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-icon {
            font-size: 56px;
            color: #d1d5db;
            margin-bottom: 16px;
        }

        .empty-title {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .empty-text {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 24px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: #d27d54;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-back:hover {
            background: #c07248;
            color: white;
        }

        /* Responsive */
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

    {{-- ========== MAIN CONTENT ========== --}}
    <div class="container-fluid content-area" style="padding-top: 32px; padding-bottom: 40px;">
        
        {{-- Page Header --}}
        <div class="page-header">
            <h1 class="page-title">My Orders</h1>
            <p class="page-subtitle">View and track all your orders</p>
        </div>
        {{-- Filter Tabs --}}
        <div class="filter-tabs">
            <a href="{{ route('customer.orders', ['type' => 'all']) }}" 
               class="filter-tab {{ $type == 'all' ? 'active' : '' }}">
                All Orders
            </a>
            <a href="{{ route('customer.orders', ['type' => 'pending']) }}" 
               class="filter-tab {{ $type == 'pending' ? 'active' : '' }}">
                Pending Approval
            </a>
            <a href="{{ route('customer.orders', ['type' => 'approved']) }}" 
               class="filter-tab {{ $type == 'approved' ? 'active' : '' }}">
                Approved
            </a>
            <a href="{{ route('customer.orders', ['type' => 'in_transit']) }}" 
               class="filter-tab {{ $type == 'in_transit' ? 'active' : '' }}">
                In Transit
            </a>
            <a href="{{ route('customer.orders', ['type' => 'delivered']) }}" 
               class="filter-tab {{ $type == 'delivered' ? 'active' : '' }}">
                Delivered
            </a>
        </div>

        {{-- Orders Card --}}
        <div class="orders-card soft-ui-card">
            <div class="orders-header">
                <h5 class="orders-title">
                    {{-- @switch($type)
                        @case('pending')
                            Pending Approval Orders
                            @break
                        @case('in_transit')
                            In Transit Orders
                            @break
                        @case('approved')
                            Approved Orders
                            @break
                        @case('delivered')
                            Delivered Orders
                            @break
                        @default
                            All Orders
                    @endswitch --}}
                </h5>
                <span class="orders-count">{{ $orders->count() }} orders</span>
            </div>

            @forelse($orders as $order)
                <div class="order-item">
                    <div class="order-info">
                        <div class="order-number">{{ $order->id }}</div>
                        <div class="order-meta">
                            <span><i class="bi bi-calendar"></i> {{ date('Y-m-d', strtotime($order->order_date)) }}</span>
                            @if($order->salesorder_no_prefix)
                                <span><i class="bi bi-hash"></i> SAP: {{ $order->salesorder_no_prefix }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="order-amount">₹{{ number_format($order->total_amount, 2) }}</div>
                    <div class="order-status">
                        @php
                            $statusClass = 'status-pending';
                            $statusText = 'Pending';
                            
                            if ($order->approval_status == 1) {
                                $statusClass = 'status-in-transit';
                                $statusText = 'In Transit';
                            } elseif ($order->status_id == 4) {
                                $statusClass = 'status-delivered';
                                $statusText = 'Delivered';
                            } elseif ($order->approval_status == 1) {
                                $statusClass = 'status-approved';
                                $statusText = 'Approved';
                            } elseif ($order->approval_status == 2) {
                                $statusClass = 'status-rejected';
                                $statusText = 'Rejected';
                            }
                        @endphp
                        <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                        <i class="bi bi-chevron-right chevron-icon"></i>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="empty-title">No orders found</div>
                    <div class="empty-text">
                        {{-- @switch($type)
                            @case('pending')
                                You don't have any pending orders.
                                @break
                            @case('in_transit')
                                You don't have any orders in transit.
                                @break
                            @case('approved')
                                You don't have any approved orders.
                                @break
                            @case('delivered')
                                You don't have any delivered orders.
                                @break
                            @default
                                You haven't placed any orders yet.
                        @endswitch --}}
                    </div>
                    <a href="{{ route('customer.dashboard') }}" class="btn-back">
                        <i class="bi bi-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            @endforelse
        </div>

    </div>
@endsection

