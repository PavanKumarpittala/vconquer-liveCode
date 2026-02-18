@extends('layouts.customer.app')

@section('title', 'Allocated Stock')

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

        /* Stats Cards */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card-mini {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e5e7eb;
        }

        .stat-label {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
        }

        .stat-value.orange {
            color: #ea580c;
        }

        .stat-value.green {
            color: #16a34a;
        }

        .stat-value.purple {
            color: #9333ea;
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

        /* Allocated Items Table */
        .items-card {
            border-radius: 16px;
            border: 1px solid #f1f1f1;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            background: #fff;
            overflow: hidden;
        }

        .items-header {
            padding: 20px 24px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .items-title {
            font-size: 18px;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        .items-count {
            font-size: 14px;
            color: #6b7280;
            background: #f3f4f6;
            padding: 4px 12px;
            border-radius: 20px;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table th {
            padding: 16px 24px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: #f9fafb;
            border-bottom: 1px solid #f3f4f6;
        }

        .items-table td {
            padding: 16px 24px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 14px;
            color: #1f2937;
        }

        .items-table tbody tr {
            transition: all 0.2s ease;
        }

        .items-table tbody tr:hover {
            background-color: #fafafa;
        }

        .item-name {
            font-weight: 600;
            color: #1f2937;
        }

        .item-code {
            font-family: monospace;
            font-size: 13px;
            color: #6b7280;
        }

        .item-sku {
            display: inline-block;
            background: #f3f4f6;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            color: #4b5563;
        }

        .quantity-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .quantity-total {
            background: #f3f4f6;
            color: #374151;
        }

        .quantity-available {
            background: #dcfce7;
            color: #16a34a;
        }

        .quantity-used {
            background: #fef3c7;
            color: #d97706;
        }

        .price-value {
            font-weight: 600;
            color: #1f2937;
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
        @media (max-width: 991px) {
            .stats-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 767px) {
            .items-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
        }
    </style>

    {{-- ========== MAIN CONTENT ========== --}}
    <div class="container-fluid content-area" style="padding-top: 32px; padding-bottom: 40px;">
        
        {{-- Page Header --}}
        <div class="page-header">
            <h1 class="page-title">Allocated Stock</h1>
            <p class="page-subtitle">View your allocated inventory items</p>
        </div>

        {{-- Stats Cards --}}
        <div class="stats-row">
            <div class="stat-card-mini">
                <div class="stat-label">Total SKUs Allocated</div>
                <div class="stat-value orange">{{ $totalSkus ?? 0 }}</div>
            </div>
            <div class="stat-card-mini">
                <div class="stat-label">Total Units</div>
                <div class="stat-value green">{{ $totalUnits ?? 0 }}</div>
            </div>
            <div class="stat-card-mini">
                <div class="stat-label">Available Units</div>
                <div class="stat-value purple">{{ $availableUnits ?? 0 }}</div>
            </div>
        </div>

        {{-- Filter Tabs --}}
        <div class="filter-tabs">
            <a href="{{ route('customer.allocated-stock', ['type' => 'all']) }}" 
               class="filter-tab {{ $type == 'all' ? 'active' : '' }}">
                All Items
            </a>
            <a href="{{ route('customer.allocated-stock', ['type' => 'available']) }}" 
               class="filter-tab {{ $type == 'available' ? 'active' : '' }}">
                Available Only
            </a>
        </div>

        {{-- Items Card --}}
        <div class="items-card soft-ui-card">
            <div class="items-header">
                <h5 class="items-title">Allocated Items</h5>
                <span class="items-count">{{ $allocatedItems->count() }} items</span>
            </div>

            @forelse($allocatedItems as $item)
                <div class="table-responsive">
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>Item Details</th>
                                <th>SKU Code</th>
                                <th>Total Qty</th>
                                <th>Available</th>
                                <th>Unit Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="item-name">{{ $item->item_name }}</div>
                                    <div class="item-code">{{ $item->item_code }}</div>
                                </td>
                                <td>
                                    <span class="item-sku">{{ $item->sku_code ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <span class="quantity-badge quantity-total">{{ $item->quantity }}</span>
                                </td>
                                <td>
                                    @php
                                        $available = $item->available_quantity ?? 0;
                                        $used = $item->quantity - $available;
                                    @endphp
                                    <span class="quantity-badge quantity-available">{{ $available }}</span>
                                    @if($used > 0)
                                        <span class="quantity-badge quantity-used" style="margin-left: 4px;">{{ $used }} used</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="price-value">₹{{ number_format($item->unit_price, 2) }}</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @empty
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="bi bi-box"></i>
                    </div>
                    <div class="empty-title">No allocated items found</div>
                    <div class="empty-text">
                        @switch($type)
                            @case('available')
                                You don't have any items with available quantity.
                                @break
                            @default
                                You don't have any allocated stock items.
                        @endswitch
                    </div>
                    <a href="{{ route('customer.dashboard') }}" class="btn-back">
                        <i class="bi bi-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            @endforelse
        </div>

    </div>
@endsection

