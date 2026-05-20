@extends('layouts.app')
@section('content')
    <style>
        #view-more,
        #view-less,
        #cview-more,
        #cview-less,
        #scview-more,
        #scview-less {
            cursor: pointer;
            color: blue;
            text-decoration: underline;
            float: right;
        }

        .dataTables_wrapper .dataTables_paginate {
            display: none;
        }

        .table td {
            padding: .5rem;
        }

        .lead-size {
            font-size: 15px;
        }

        .customer-size {
            font-size: 14px;
        }

        /* Level 0 (Top-Level Managers) */
        .manager-row {
            background-color: #e3f2fd;
            /* Light Blue */
            font-weight: bold;
        }

        /* Level 1 (Subordinates) */
        .subordinate-row {
            background-color: #f1f8e9;
            /* Light Green */
        }

        /* Level 2 (Deeper Subordinates) */
        .level-2 {
            background-color: #fff3e0;
            /* Light Orange */
        }

        /* Toggle Button Styles */
        .toggle-btn {
            cursor: pointer;
            font-weight: bold;
        }

        /* Chain Structure */
        .subordinate-row td:first-child {
            border-left: 2px solid #007bff;
            /* Blue Line for Hierarchy */
            padding-left: 20px;
        }

        /* Highlight Negative and Positive Targets */
        .target-value {
            font-weight: bold;
        }

        .target-value:before {
            content: "₹ ";
        }

        .target-value {
            color: black;
            /* Default */
        }

        /* If the target is positive, show green */
        .target-value.positive {
            color: green;
        }

        /* If the target is negative, show red */
        .target-value.negative {
            color: red;
        }


        .card-string {
            min-height: auto;
            /* ✅ Allows the card to expand dynamically */
            display: flex;
            /* ✅ Enables flexbox for better structure */
            flex-direction: column;
            /* ✅ Maintains vertical structure */
            justify-content: space-between;
            /* ✅ Ensures balanced spacing */
        }

        .card-body {
            flex-grow: 1;
            /* ✅ Allows content to push the card height dynamically */
            overflow: visible;
            /* ✅ Prevents unwanted scrolling */
        }


        /* 10-07-2025 */
        .refresh-pipeline {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-start;
            gap: 20px;
            /* spacing between boxes */
        }

        .refresh-stage {
            display: flex;
            flex-direction: column-reverse;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            padding: 16px;
            min-width: 140px;
            border-radius: 8px;
            text-align: center;
            position: relative;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
        }

        .refresh-stage h6 {
            margin-bottom: 2px;
            font-size: 14px;
            font-weight: 600;
        }

        .refresh-stage .count-badge {
            background: #f8f9fa;
            color: #212529;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }

        /* arrow shape on right side of each box */
        .refresh-stage::after {
            content: "";
            position: absolute;
            top: 0;
            right: -16px;
            width: 0;
            height: 0;
            border-top: 38px solid transparent;
            border-bottom: 38px solid transparent;
            border-left: 16px solid currentColor;
            color: #a0af4c;
            z-index: 1;
        }

        /* remove arrow on last box */
        .refresh-stage:last-child::after {
            display: none;
        }
    </style>
    <div class="content-wrapper dashboard-page">
        <div class="row">
            <div class="col-md-12 grid-margin">
                <div class="row">
                    <div class="col-12 col-xl-5 mb-4 mb-xl-0">
                        <h4 class="fw-bold">Hi, Welcome back!</h4>
                        <h4 class="fw-normal mb-0">Conquer Dashboard,</h4>
                    </div>
                    <div class="col-12 col-xl-7">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <div class="border-right pe-4 mb-3 mb-xl-0">
                                {{-- <p class="text-muted">Balance</p>
                         <h4 class="mb-0 fw-bold">$40079.60 M</h4> --}}
                            </div>
                            <div class="border-right pe-4 mb-3 mb-xl-0">
                                {{-- <p class="text-muted">Today’s profit</p>
                        <h4 class="mb-0 fw-bold">$175.00 M</h4> --}}
                            </div>
                            <div class="border-right pe-4 mb-3 mb-xl-0">
                                {{-- <p class="text-muted">Purchases</p>
                        <h4 class="mb-0 fw-bold">4006</h4> --}}
                            </div>
                            <div class="mb-3 mb-xl-0">
                                {{-- <button id="btnCheckIn" class="btn btn-warning rounded-0 text-white">Check In</button>
                                <button id="btnCheckOut" class="btn btn-danger rounded-0 text-white ms-2">Check Out</button> --}}
                            </div>
                            <div class="pe-3 mb-3 mb-xl-0">
                                {{-- <p class="text-muted">Downloads</p>
                                <h4 class="mb-0 fw-bold">4006</h4> --}}
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">

            <!------------------------------------------------------------29-05-2025---------------------------->
            @php
                $loggedInUser = Auth::user()->name;
                $role_id = Auth::user()->role ?? null;

                // Define allowed reports for specific users
                $allowedReports = [
                    'davidsamuel-BLR' => ['Solutions'],
                    'Venkat-AMP' => ['NON - APPLE'],
                    'K.Naveen-AMP' => ['Education Target Report'],
                    'Tuhin-BLR' => ['Apple Programs Report'],
                    'Bala Krishna - AMP' => ['Accessories Sales'],
                ];

                // List of all reports (Ensuring 'Solutions' appears even if missing)
                $requiredReports = [
                    'Apple Programs Report',
                    'Education Target Report',
                    'NON - APPLE',
                    'Solutions',
                    'Accessories Sales',
                ];

                // Convert collection to associative array with 'group_name' as the key
                $reportData = collect($report_sums)->keyBy('group_name'); // ✅ Use correct property name

                // Extract the month-year dynamically from the first record
                $monthYear = !empty($report_sums[0])
                    ? $report_sums[0]->month_name . '-' . $report_sums[0]->year_name // ✅ Use correct property
                    : 'N/A';

                $userReports = $allowedReports[$loggedInUser] ?? [];
            @endphp

            @if (!empty($userReports))
                {{-- ✅ Show this card only for allowed users --}}
                <div class="col-md-3 grid-margin stretch-card">
                    <div class="card h-auto">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="card-title text-md-left text-xl-left mb-0">
                                    MTD -
                                    {{ !empty($monthlyWiseSalesData[0]) ? $monthlyWiseSalesData[0]->month_name . '-' . $monthlyWiseSalesData[0]->year_name : 'N/A' }}
                                </p>
                            </div>

                            @foreach ($userReports as $reportName)
                                @php
                                    // Get report total, default to 0 if missing
                                    $totalAmount = $reportData->has($reportName)
                                        ? $reportData->get($reportName)->total_amount // ✅ Use correct property
                                        : 0;

                                    $target = collect($targets_by_group)->firstWhere('group_name', $reportName);
                                    $monthlyTarget = $target ? $target['monthly_target'] : 0;
                                @endphp


                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <p class="mb-0">
                                        <span class="text-success ms-1 customer-size">Actual Target</span>
                                    </p>
                                    <h4 class="mb-0" style="font-size: 16px;">
                                        {{ indian_number_format($monthlyTarget) }}
                                    </h4>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <p class="mb-0">
                                        <span class="text-success ms-1 customer-size">{{ $reportName }}</span>
                                    </p>
                                    <h4 class="mb-0">
                                        <a class="hyperlink-nostyle" style="font-size: 16px;">
                                            {{ indian_number_format($totalAmount) }}
                                        </a>
                                    </h4>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                {{-- ✅ Show this card only for other users --}}
                <div class="col-md-3 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="card-title text-md-left text-xl-left mb-0">
                                    MTD -
                                    {{ !empty($monthlyWiseSalesData[0]) ? $monthlyWiseSalesData[0]->month_name . '-' . $monthlyWiseSalesData[0]->year_name : 'N/A' }}
                                </p>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="mb-0"><span class="text-success ms-1 customer-size"
                                        style="white-space: nowrap;">Total Line Target</span></p>
                                <h4 class="mb-0">
                                    <a class="hyperlink-nostyle" href="{{ url('sales_hierarcchy_tree_display') }}"
                                        style="font-size: 16px;">
                                        {{ isset($MonthlySalseTarget) ? indian_number_format($MonthlySalseTarget) : 0 }}
                                    </a>

                                </h4>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="mb-0">
                                    <span class="text-warning ms-1 customer-size" style="white-space: nowrap;">
                                        Top Line Achmt
                                    </span>
                                </p>

                                @if (Auth::user()->role != 6)
                                    <h4 class="mb-0">
                                        <a class="hyperlink-nostyle" href="{{ url('sales_hierarcchy_tree_display') }}"
                                            style="font-size: 16px;">
                                            {{ isset($monthlyTarget->total_amount) ? indian_number_format($monthlyTarget->total_amount) : '0' }}
                                        </a>
                                    </h4>
                                @else
                                    <h4 class="mb-0" style="font-size: 16px;">
                                        0
                                    </h4>
                                @endif
                            </div>


                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="mb-0"><span class="text-success ms-1 customer-size"
                                        style="white-space: nowrap;">Bottom Line Target</span></p>
                                <h4 class="mb-0">
                                    {{ indian_number_format($BottomMonthlyTarget) }}
                                </h4>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <p class="mb-0"><span class="text-warning ms-1 customer-size"
                                        style="white-space: nowrap;">Bottom Line Achmt</span></p>
                                @if (Auth::user()->role != 6)
                                    <h4 class="mb-0">
                                        <a class="hyperlink-nostyle" style="font-size: 16px;">
                                            {{ optional($monthlytop_bottom_line_sales->first())->bottom_line_achevement
                                                ? indian_number_format($monthlytop_bottom_line_sales->first()->bottom_line_achevement)
                                                : '0' }}
                                        </a>
                                    </h4>
                                @else
                                    <h4 class="mb-0" style="font-size: 16px;">
                                        0
                                    </h4>
                                @endif

                            </div>

                        </div>
                    </div>
                </div>
            @endif

            <!------------------------------------END-MTD-----------------------29-05-2025---------------------------->
            <!------------------------------------QTD-CT-REPORTS------------29-05-2025-------------------------------------------------------------------->

            @php
                $loggedInUser = Auth::user()->name;
                $role_id = Auth::user()->role ?? null;

                // Define allowed reports based on the logged-in user (except Admins)
                $allowedReports = [
                    'davidsamuel-BLR' => ['Solutions'],
                    'Venkat-AMP' => ['NON - APPLE'],
                    'K.Naveen-AMP' => ['Education Target Report'],
                    'Tuhin-BLR' => ['Apple Programs Report'],
                    'Bala Krishna - AMP' => ['Accessories Sales'],
                ];

                $userReports = $allowedReports[$loggedInUser] ?? [];
            @endphp

            @if (!empty($userReports))
                {{-- ✅ Show specific CT Reports cards --}}
                @foreach (['Apple Programs Report', 'Education Target Report', 'NON - APPLE', 'Solutions', 'Accessories Sales'] as $category)
                    @if (in_array($category, $userReports))
                        <div class="col-md-3 grid-margin">
                            <div class="card h-auto">
                                <div class="card-body">
                                    <p class="card-title text-md-center text-xl-left">CT Reports Data</p>

                                    @foreach ($quarterlyReports as $report)
                                        @if ($report['group_type_item'] === $category)
                                            @php
                                                $target = collect($targets_by_group)->firstWhere(
                                                    'group_name',
                                                    $report['group_type_item'],
                                                );
                                                $quarterlyTarget = $target ? $target['quarterly_target'] : 0;
                                            @endphp

                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <p class="card-title text-md-left text-xl-left mb-0">
                                                    QTD - {{ $report['quarter_name'] }} - {{ $report['year_name'] }}
                                                    ({{ $report['group_type_item'] }})
                                                </p>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <p class="mb-0"><span class="text-success ms-1 customer-size">Actual
                                                        Target</span></p>
                                                <h4 class="mb-0">
                                                    <a class="hyperlink-nostyle" style="font-size: 16px;">
                                                        {{ indian_number_format($quarterlyTarget) }}
                                                    </a>
                                                </h4>
                                            </div>

                                            @foreach ($report['months'] as $month)
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <p class="mb-0">{{ $month['month_name'] }}</p>
                                                    <h4 class="mb-0" style="font-size: 16px;">
                                                        {{ indian_number_format($month['total_amount']) }}
                                                    </h4>
                                                </div>
                                            @endforeach

                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <p class="mb-0">
                                                    <span class="text-success ms-1 customer-size">Total</span>
                                                </p>
                                                <h4 class="mb-0">
                                                    {{ indian_number_format($report['total_calculation_amount'], 2) }}
                                                </h4>
                                            </div>

                                            <hr>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            @else
                <div class="col-md-3 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="card-title text-md-left text-xl-left mb-0">
                                    <a class="fetch-quarter-data" data-quarter="{{ $QuarterlywiseResult['quarter_name'] }}"
                                        data-year="{{ $QuarterlywiseResult['year_name'] }}" style="cursor: pointer;">
                                        QTD - {{ $QuarterlywiseResult['quarter_name'] }} -
                                        {{ $QuarterlywiseResult['year_name'] }}
                                    </a>
                                </p>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="mb-0"><span class="text-success ms-1 customer-size"
                                        style="white-space: nowrap;">Top Line Target</span></p>
                                @if (Auth::user()->role != 6)
                                    <h4 class="mb-0">
                                        <a class="hyperlink-nostyle" style="font-size: 16px;">
                                            {{ isset($QuarterlyActualTarget) ? indian_number_format($QuarterlyActualTarget) : '0' }}
                                        </a>
                                    </h4>
                                @else
                                    <h4 class="mb-0" style="font-size: 16px;">
                                        0
                                    </h4>
                                @endif
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <p class="mb-0"><span class="text-warning ms-1 customer-size"
                                        style="white-space: nowrap;">Top Line Achmt</span></p>
                                @if (Auth::user()->role != 6)
                                    <h4 class="mb-0">
                                        <a class="fetch-quarter-data"
                                            data-quarter="{{ $QuarterlywiseResult['quarter_name'] }}"
                                            data-year="{{ $QuarterlywiseResult['year_name'] }}"
                                            style="font-size: 16px; cursor: pointer;">
                                            {{ isset($QuarterlywiseResult['total_calculation_amount']) ? indian_number_format($QuarterlywiseResult['total_calculation_amount'], 2) : '0.00' }}
                                        </a>
                                    </h4>
                                @else
                                    <h4 class="mb-0" style="font-size: 16px;">
                                        0
                                    </h4>
                                @endif
                            </div>

                            <!---------------- 02-07-2025 ------------------------------------------------------------>


                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="mb-0"><span class="text-success ms-1 customer-size"
                                        style="white-space: nowrap;">Bottom Line Target</span></p>
                                <h4 class="mb-0">
                                    <a class="hyperlink-nostyle" style="font-size: 16px;">
                                        {{ indian_number_format($QuarterlyBottomTarget) }}
                                        {{-- {{ isset($Quarterlywise_top_bottom_Result['total_bottom_line_target']) ? indian_number_format($Quarterlywise_top_bottom_Result['total_bottom_line_target']) : '0' }} --}}
                                    </a>
                                </h4>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="mb-0"><span class="text-warning ms-1 customer-size"
                                        style="white-space: nowrap;">Bottom Line Achmt</span></p>
                                @if (Auth::user()->role != 6)
                                    <h4 class="mb-0">
                                        <a class="hyperlink-nostyle" style="font-size: 16px;">
                                            {{ isset($Quarterlywise_top_bottom_Result['total_bottom_line_achevement']) ? indian_number_format($Quarterlywise_top_bottom_Result['total_bottom_line_achevement']) : '0' }}
                                        </a>
                                    </h4>
                                @else
                                    <h4 class="mb-0" style="font-size: 16px;">
                                        0
                                    </h4>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <!------------------------------------END-QTD-CT-REPORTS---------------------29-05-2025---------------------------->
            <!-------------------------------------YTD-CT-REPORTS---------------------29-05-2025---------------------------->

            @php
                $loggedInUser = Auth::user()->name;
                $role_id = Auth::user()->role ?? null;

                // Define allowed yearly reports based on the logged-in user
                $allowedReports = [
                    'davidsamuel-BLR' => ['Solutions'],
                    'Venkat-AMP' => ['NON - APPLE'],
                    'K.Naveen-AMP' => ['Education Target Report'],
                    'Tuhin-BLR' => ['Apple Programs Report'],
                    'Bala Krishna - AMP' => ['Accessories Sales'],
                ];
                $userReports = $allowedReports[$loggedInUser] ?? [];

            @endphp

            @if (!empty($userReports))
                <div class="col-md-3 grid-margin stretch-card"">
                    <div class="card h-auto">
                        <div class="card-body">
                            <p class="card-title text-md-center text-xl-left">YTD - {{ $currentFiscalYear }}</p>


                            @foreach ($yearlyReports as $report)
                                @if (in_array($report['group_type_item'], $userReports))
                                    @php
                                        $target = collect($targets_by_group)->firstWhere(
                                            'group_name',
                                            $report['group_type_item'],
                                        );
                                        $yearlyTarget = $target ? $target['yearly_target'] : 0;
                                    @endphp


                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <p class="mb-0"><span class="text-success ms-1 customer-size">Actual
                                                Target</span></p>

                                        <h4 class="mb-0" style="font-size: 16px;">
                                            {{ indian_number_format($yearlyTarget) }}
                                        </h4>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <p class="mb-0">{{ $report['group_type_item'] }}</p>
                                        <h4 class="mb-0" style="font-size: 16px;">
                                            {{ indian_number_format($report['total_calculation_amount']) }}
                                        </h4>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <div class="col-md-3 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="card-title text-md-left text-xl-left mb-0">
                                    <a href="#" class="fiscalYearLink"
                                        data-fiscal-year="{{ $yearlyWiseSalesData[0]->fiscal_year ?? 'N/A' }}">
                                        YTD - {{ $yearlyWiseSalesData[0]->fiscal_year ?? 'N/A' }}
                                    </a>
                                </p>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="mb-0"><span class="text-success ms-1 customer-size"
                                        style="white-space: nowrap;">Top Line Target</span></p>
                                <h4 class="mb-0">
                                    <a style="font-size: 16px;">
                                        {{ isset($yearlySalesTarget) ? indian_number_format($yearlySalesTarget) : '0' }}
                                    </a>

                                </h4>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="mb-0"><span class="text-warning ms-1 customer-size"
                                        style="white-space: nowrap;">Top Line Achmt</span></p>
                                @if (Auth::user()->role != 6)
                                    <h4 class="mb-0">
                                        <a class="fiscalYearLink" id="totalValueLink"
                                            style="font-size: 16px; cursor: pointer;">
                                            {{ !empty($yearlyWiseSalesData[0]) ? indian_number_format($yearlyWiseSalesData[0]->total_amount) : '0' }}
                                        </a>
                                    </h4>
                                @else
                                    <h4 class="mb-0" style="font-size: 16px;">
                                        0
                                    </h4>
                                @endif
                            </div>


                            <!---------------- 02-07-2025 ------------------------------------------------------------>
                            @php
                                $yearlyData = $yearlyWise_top_bottom_SalesData->first();
                            @endphp

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="mb-0"><span class="text-success ms-1 customer-size"
                                        style="white-space: nowrap;">Bottom Line Target</span></p>
                                <h4 class="mb-0">
                                    <a style="font-size: 16px;">
                                        {{ indian_number_format($yearlyBottomTarget) }}
                                        {{-- {{ isset($yearlyData->bottom_line_target) ? indian_number_format($yearlyData->bottom_line_target) : '0' }} --}}
                                    </a>
                                </h4>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="mb-0"><span class="text-warning ms-1 customer-size"
                                        style="white-space: nowrap;">Bottom Line Achmt</span></p>
                                @if (Auth::user()->role != 6)
                                    <h4 class="mb-0">
                                        <a style="font-size: 16px;">
                                            {{ isset($yearlyData->bottom_line_achevement) ? indian_number_format($yearlyData->bottom_line_achevement) : '0' }}
                                        </a>
                                    </h4>
                                @else
                                    <h4 class="mb-0" style="font-size: 16px;">
                                        0
                                    </h4>
                                @endif
                            </div>
                            <!---------------- 02-07-2025 ------------------------------------------------------------>

                            <!-- <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                                <p class="mb-0"><span class="text-success ms-1 customer-size">Total Value</span></p>
                                                                                                <h4 class="mb-0">
                                                                                                    <a class="fiscalYearLink" id="totalValueLink" style="font-size: 16px; cursor: pointer;">
                                                                                                        {{ !empty($yearlyWiseSalesData[0]) ? indian_number_format($yearlyWiseSalesData[0]->total_amount) : '0' }}
                                                                                                    </a>
                                                                                                </h4>
                                                                                            </div> -->

                        </div>
                    </div>
                </div>
            @endif

            <!------------------------------------END-YTD-CT-REPORTS---------------------29-05-2025---------------------------->

            <div class="col-md-3 grid-margin stretch-card">
                <div class="card card-string">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <p class="mb-0"><span class="ms-1 customer-size">Total Due</span></p>
                            <h4 class="mb-0">
                                <a class="hyperlink-nostyle" href="{{ url('hierarcchy_tree_display') }}">
                                    {{ indian_number_format($Total_Amount_Sum) }}
                                </a>
                            </h4>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <p class="mb-0"><span class="text-success ms-1 customer-size">Due</span></p>
                            <h4 class="mb-0">
                                <a class="hyperlink-nostyle" href="{{ url('hierarcchy_tree_display') }}">
                                    {{ isset($Due_Sum) ? indian_number_format($Due_Sum) : '0' }}
                                </a>
                            </h4>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <p class="mb-0"><span class="text-danger ms-1 customer-size">Emp Over Due</span></p>
                            <h4 class="mb-0">
                                <a class="hyperlink-nostyle text-danger" href="{{ url('hierarcchy_tree_display') }}">
                                    {{ isset($EMP_Over_Amount_Sum) ? indian_number_format($EMP_Over_Amount_Sum) : '0' }}
                                </a>
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
            {{-- NEW ACCounts Reports --}}
            <div class="col-md-3 grid-margin stretch-card">
                <div class="card card-string">
                    <div class="card-body">
                        <label style="display:block; text-align:center;font-size:16px;padding:10px 15px;">
                            New Accounts
                        </label>

                        {{-- Monthly --}}
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <p class="mb-0">
                                <span class="ms-1 customer-size">
                                    {{ $monthly_account_details_report->month_name }} -
                                    {{ $monthly_account_details_report->year_name }}
                                </span>
                            </p>
                            <h4 class="mb-0">
                                <a class="hyperlink-nostyle">
                                    {{ $monthly_account_details_report->total_records }}
                                </a>
                            </h4>
                        </div>

                        {{-- Quarterly --}}
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <p class="mb-0">
                                <span class="text-success ms-1 customer-size">
                                    {{ $quarterly_account_details_report->quarter_name }} -
                                    {{ $quarterly_account_details_report->year_name }}
                                </span>
                            </p>
                            <h4 class="mb-0">
                                <a class="hyperlink-nostyle">
                                    {{ $quarterly_account_details_report->total_records }}
                                </a>
                            </h4>
                        </div>

                        {{-- Yearly --}}
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <p class="mb-0">
                                <span class="ms-1 customer-size">
                                    {{ $yearly_account_details['fiscal_year'] }}
                                </span>
                            </p>
                            <h4 class="mb-0">
                                <a class="hyperlink-nostyle">
                                    {{ $yearly_account_details['total_records'] }}
                                </a>
                            </h4>
                        </div>

                    </div>
                </div>
            </div>

            <!-- <div class="col-md-3 grid-margin stretch-card"> -->
            <!-- <div class="card card-string">
                                                                                          <div class="card-body">
                                                                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                              <p class="card-title text-md-left text-xl-left mb-0">No. of opportunity</p>
                                                                                              <a onclick="setCustomerStatus('active')" class="hyperlink-nostyle" href="{{ url('opportunities') }}">
                                                                                                <h3 class="mb-0">{{ $OpportunitiesCount }}</h3>
                                                                                              </a>
                                                                                            </div>
                                                                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                              <p class="mb-0"><span class="text-success ms-1 customer-size">Open:</span></p>
                                                                                              <h4 class="mb-0">
                                                                                                <a class="hyperlink-nostyle" href="{{ url('opportunities') }}">
                                                                                                  {{ $openOpportunittes }}
                                                                                                </a>
                                                                                                <span id="invoices-active"></span>
                                                                                                <span class="text-black ms-1 customer-size">
                                                                                                  {{-- <small class="text-success">(open)</small> --}}
                                                                                                </span>
                                                                                              </h4>

                                                                                            </div>
                                                                                            <div class="d-flex justify-content-between align-items-center">
                                                                                              <p class="mb-0"><span class="text-warning ms-1 lead-size">Close:</span></p>
                                                                                              <h4 class="mb-0">
                                                                                                <a class="hyperlink-nostyle" href="{{ url('opportunities') }}">
                                                                                                    {{ $CloseOpportunities }}
                                                                                                </a>
                                                                                                <span id="invoices-inactive"></span>
                                                                                                <span class="text-warning ms-1 lead-size">
                                                                                                  {{-- <small>(close)</small> --}}
                                                                                                </span>
                                                                                              </h4>
                                                                                            </div>
                                                                                          </div>
                                                                                        </div> -->
            <!-- </div> -->

            <!-- <div class="col-md-3 grid-margin stretch-card">
                                                                                          <div class="card card-string">
                                                                                            <div class="card-body">
                                                                                              <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                                <p class="card-title text-md-left text-xl-left mb-0">No. of Quotations</p>
                                                                                                <a onclick="setCustomerStatus('active')" class="hyperlink-nostyle" href="{{ url('quotations') }}">
                                                                                                  <h3 class="mb-0">{{ $QuotationCount }}</h3>
                                                                                                </a>
                                                                                              </div>
                                                                                              <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                                <p class="mb-0"><span class="text-success ms-1 customer-size">Open:</span></p>
                                                                                                <h4 class="mb-0">
                                                                                                  <a class="hyperlink-nostyle" href="{{ url('quotations') }}">
                                                                                                    {{ $openquotations }}
                                                                                                  </a>
                                                                                                  <span id="invoices-active"></span>
                                                                                                  <span class="text-black ms-1 customer-size">
                                                                                                    {{-- <small class="text-success">(open)</small> --}}
                                                                                                  </span>
                                                                                                </h4>

                                                                                              </div>
                                                                                              <div class="d-flex justify-content-between align-items-center">
                                                                                                <p class="mb-0"><span class="text-warning ms-1 lead-size">Close:</span></p>
                                                                                                <h4 class="mb-0">
                                                                                                  <a class="hyperlink-nostyle" href="{{ url('opportunities') }}">
                                                                                                      {{ $Closequotations }}
                                                                                                  </a>
                                                                                                  <span id="invoices-inactive"></span>
                                                                                                  <span class="text-warning ms-1 lead-size">
                                                                                                    {{-- <small>(close)</small> --}}
                                                                                                  </span>
                                                                                                </h4>
                                                                                              </div>
                                                                                            </div>
                                                                                          </div>
                                                                                  </div> -->

            <!-- <div class="col-md-3 grid-margin stretch-card">
                                                                                    <div class="card card-string">
                                                                                      <div class="card-body card-string h-auto">
                                                                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                          <p class="card-title text-md-left text-xl-left mb-0">No. of Sales Order</p>
                                                                                          <a class="hyperlink-nostyle" href="{{ url('saleorders') }}">
                                                                                            <h3 class="mb-0">{{ $SalesOrderCount }}</h3>
                                                                                          </a>
                                                                                        </div>
                                                                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                          <p class="mb-0"><span class="text-success ms-1 customer-size">Open:</span></p>
                                                                                          <h4 class="mb-0">
                                                                                                <a class="hyperlink-nostyle" href="{{ url('saleorders') }}">
                                                                                                    {{ $opensalesOrder }}
                                                                                                </a>
                                                                                          </h4>
                                                                                        </div>
                                                                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                          <p class="mb-0"><span class="text-success ms-1 lead-size">Under Processed:</span></p>
                                                                                          <h4 class="mb-0">
                                                                                                <a class="hyperlink-nostyle" href="{{ url('saleorders') }}">
                                                                                                    {{ $salesunderprocesssedCount }}
                                                                                                </a>
                                                                                          </h4>
                                                                                        </div>
                                                                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                          <p class="mb-0"><span class="text-success ms-1 lead-size">Approved:</span></p>
                                                                                          <h4 class="mb-0">
                                                                                                <a class="hyperlink-nostyle" href="{{ url('saleorders') }}">
                                                                                                    {{ $salesapprovedCount }}
                                                                                                </a>
                                                                                          </h4>
                                                                                        </div>
                                                                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                          <p class="mb-0"><span class="text-warning ms-1 lead-size">Close:</span></p>
                                                                                          <h4 class="mb-0">
                                                                                            <a class="hyperlink-nostyle" href="{{ url('saleorders') }}">
                                                                                                {{ $Closesalesorder }}
                                                                                            </a>
                                                                                          </h4>
                                                                                        </div>
                                                                                      </div>
                                                                                    </div>
                                                                                  </div> -->

            <!-- <div class="col-md-3 grid-margin stretch-card"> -->
            <!-- <div class="card">
                                                                                      <div class="card-body">
                                                                                        <div class="statuses">
                                                                                          <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                            <p class="mb-0"style="color: #007bff;">Prospect:</p>
                                                                                            <h4 class="mb-0"><a onclick="setCustomerStatus('active')" class="hyperlink-nostyle" href="{{ url('opportunities') }}">{{ $Prospectcount }}</a></h4>
                                                                                          </div>
                                                                                          <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                            <p class="mb-0" style="color: #17a2b8;">Identify Account Needs:</p>
                                                                                            <h4 class="mb-0"><a onclick="setCustomerStatus('active')" class="hyperlink-nostyle" href="{{ url('opportunities') }}">{{ $identifyaccountCount }}</a></h4>
                                                                                          </div>
                                                                                          <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                            <p class="mb-0" style="color: #ffc107;">Proposal:</p>
                                                                                            <h4 class="mb-0"><a onclick="setCustomerStatus('active')" class="hyperlink-nostyle" href="{{ url('opportunities') }}">{{ $ProposalCount }}</a></h4>
                                                                                          </div>
                                                                                          <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                            <p class="mb-0" style="color: #ff9900;">Proposal / Quote:</p>
                                                                                            <h4 class="mb-0"><a onclick="setCustomerStatus('active')" class="hyperlink-nostyle" href="{{ url('opportunities') }}">{{ $proposal_quote }}</a></h4>
                                                                                          </div>
                                                                                          <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                            <p class="mb-0" style="color: #8bc34a;">Negotiate:</p>
                                                                                            <h4 class="mb-0"><a onclick="setCustomerStatus('active')" class="hyperlink-nostyle" href="{{ url('opportunities') }}">{{ $negotiate_count }}</a></h4>
                                                                                          </div>
                                                                                          <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                            <p class="mb-0" style="color: #4caf50;">Negotiate to Close:</p>
                                                                                            <h4 class="mb-0"><a onclick="setCustomerStatus('active')" class="hyperlink-nostyle" href="{{ url('opportunities') }}">{{ $negotiate_to_close }}</a></h4>
                                                                                          </div>
                                                                                          <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                            <p class="mb-0" style="color: #2ecc71;">Closed Won:</p>
                                                                                            <h4 class="mb-0"><a onclick="setCustomerStatus('active')" class="hyperlink-nostyle" href="{{ url('opportunities') }}">{{ $closed_won }}</a></h4>
                                                                                          </div>
                                                                                          <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                            <p class="mb-0" style="color: #e74a3b;">Closed Lost:</p>
                                                                                            <h4 class="mb-0"><a onclick="setCustomerStatus('active')" class="hyperlink-nostyle" href="{{ url('opportunities') }}">{{ $closed_lost }}</a></h4>
                                                                                          </div>
                                                                                          <div class="d-flex justify-content-between align-items-center">
                                                                                            <p class="mb-0" style="color: #6c757d;">Closed Abandoned:</p>
                                                                                            <h4 class="mb-0"><a onclick="setCustomerStatus('active')" class="hyperlink-nostyle" href="{{ url('opportunities') }}">{{ $closed_abandoded }}</a></h4>
                                                                                          </div>
                                                                                        </div>
                                                                                      </div>
                                                                                    </div> -->
            <!-- </div> -->


            <!-----------------------------------------Refresh Reports--------------10-07-2025-------------------------------------------------------->

            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Refresh Report</h4>

                        <div class="refresh-pipeline">

                            @foreach ($refresh_reports as $report)
                                <div class="refresh-stage" style="background-color: {{ $report->fresh_name }};"
                                    id="status-{{ Str::slug($report->fresh_name) }}">
                                    <h6>{{ $report->fresh_name }}</h6>
                                    <span class="count-badge">
                                        {{ $report->count_report ?? 0 }}
                                    </span>
                                </div>
                            @endforeach

                        </div>

                    </div>
                </div>
            </div>


            <!-----------------------------------------CT Reports Starting Data-------------27-05-2025-------------------------------------------------------->

            @php
                $loggedInUser = Auth::user()->name;
                $role_id = Auth::user()->role ?? null;

                // Define allowed reports for specific users
                $allowedReports = [
                    'davidsamuel-BLR' => ['Solutions'],
                    'Venkat-AMP' => ['NON - APPLE'],
                    'K.Naveen-AMP' => ['Education Target Report'],
                    'Tuhin-BLR' => ['Apple Programs Report'],
                    'Bala Krishna - AMP' => ['Accessories Sales'],
                ];

                $requiredReports = [
                    'Apple Programs Report',
                    'Education Target Report',
                    'NON - APPLE',
                    'Solutions',
                    'Accessories Sales',
                ];

                // Convert collection to associative array with 'group_name' as the key
                $reportData = collect($report_sums)->keyBy('group_name'); // ✅ Use correct property name

                // Extract the month-year dynamically from the first record
                $monthYear = !empty($report_sums[0])
                    ? $report_sums[0]->month_name . '-' . $report_sums[0]->year_name // ✅ Use correct property
                    : 'N/A';

                // Determine visible reports for the user
                $userReports =
                    $role_id == 1 || Auth::user()->name == 'PVS Nehru-AMP' || Auth::user()->name == 'B. Ravi-AMP'
                        ? $requiredReports // ✅ Admins see all reports
                        : $allowedReports[$loggedInUser] ?? [];
            @endphp

            @php
                $excludedUsers = ['Venkat-AMP', 'davidsamuel-BLR', 'K.Naveen-AMP', 'Tuhin-BLR', 'Bala Krishna - AMP'];
            @endphp
            @if (
                $role_id == 1 ||
                    $loggedInUser == 'PVS Nehru-AMP' ||
                    $loggedInUser == 'B. Ravi-AMP' ||
                    (!in_array($loggedInUser, $excludedUsers) && $monthYear != 'N/A'))
                <div class="col-md-4 grid-margin">
                    <div class="card h-auto">
                        <div class="card-body">
                            <p class="card-title text-md-center text-xl-left">MTD - {{ $monthYear }}</p>

                            @foreach ($userReports as $reportName)
                                @php
                                    $totalAmount = $reportData->get($reportName)->total_amount ?? 0;
                                @endphp

                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <p class="mb-0">{{ $reportName }}</p>
                                    <h4 class="mb-0" style="font-size: 16px;">
                                        {{ indian_number_format($totalAmount) }}
                                    </h4>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            @endif



            <!--------------------------------------------END------------------------------------------>
            <!--------------------------------YEARLY REPORTS------------28-05-2025------------------------------------------>
            @php
                $loggedInUser = Auth::user()->name;
                $role_id = Auth::user()->role ?? null;

                // Define allowed yearly reports based on the logged-in user
                $allowedReports = [
                    'davidsamuel-BLR' => ['Solutions'],
                    'Venkat-AMP' => ['NON - APPLE'],
                    'K.Naveen-AMP' => ['Education Target Report'],
                    'Tuhin-BLR' => ['Apple Programs Report'],
                    'Bala Krishna - AMP' => ['Accessories Sales'],
                ];

                // Determine accessible reports for the user
                $userReports =
                    $role_id == 1 || $role_id == 2 || $loggedInUser == 'PVS Nehru-AMP'
                        ? collect($yearlyReports)->pluck('group_type_item')->toArray()
                        : $allowedReports[$loggedInUser] ?? [];

                $excludedUsers = ['Venkat-AMP', 'davidsamuel-BLR', 'K.Naveen-AMP', 'Tuhin-BLR', 'Bala Krishna - AMP'];
            @endphp

            @if ($loggedInUser == 'PVS Nehru-AMP' || (!in_array($loggedInUser, $excludedUsers) && !empty($userReports)))
                <div class="col-md-4 grid-margin">
                    <div class="card h-auto">
                        <div class="card-body">
                            <p class="card-title text-md-center text-xl-left">YTD - {{ $currentFiscalYear }}</p>

                            @foreach ($yearlyReports as $report)
                                @if (in_array($report['group_type_item'], $userReports))
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <p class="mb-0">{{ $report['group_type_item'] }} - </p>
                                        <h4 class="mb-0" style="font-size: 16px;">
                                            {{ indian_number_format($report['total_calculation_amount']) }}
                                        </h4>
                                    </div>
                                @endif
                            @endforeach

                        </div>
                    </div>
                </div>
            @endif

            <!--------------------------------------------END------------------------------------------>
            <!--------------------------------QUARTERLY REPORTS------------28-05-2025------------------------------------------>

            @php
                $loggedInUser = Auth::user()->name;
                $role_id = Auth::user()->role ?? null;

                // Define allowed reports based on the logged-in user (except Admins)
                $allowedReports = [
                    'davidsamuel-BLR' => ['Solutions'],
                    'Venkat-AMP' => ['NON - APPLE'],
                    'K.Naveen-AMP' => ['Education Target Report'],
                    'Tuhin-BLR' => ['Apple Programs Report'],
                    'Bala Krishna - AMP' => ['Accessories Sales'],
                ];

                // ✅ If role_id is 1 or 2, allow all reports
                $userReports =
                    $role_id == 1 || $role_id == 2 || Auth::user()->name == 'PVS Nehru-AMP'
                        ? [
                            'Apple Programs Report',
                            'Education Target Report',
                            'NON - APPLE',
                            'Solutions',
                            'Accessories Sales',
                        ]
                        : $allowedReports[$loggedInUser] ?? [];
            @endphp


            @php
                $excludedUsers = ['Venkat-AMP', 'davidsamuel-BLR', 'K.Naveen-AMP', 'Tuhin-BLR', 'Bala Krishna - AMP'];
            @endphp


            @if (!in_array(Auth::user()->name, $excludedUsers))
                <div class="row">
                    @foreach ($userReports as $category)
                        @if (in_array($category, $userReports))
                            <!-- ✅ Role-based filtering -->
                            <div class="col-md-6 grid-margin">
                                <div class="card h-auto">
                                    <div class="card-body">
                                        <p class="card-title text-md-center text-xl-left">CT Reports Data</p>

                                        @foreach ($quarterlyReports as $report)
                                            @if ($report['group_type_item'] === $category)
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <p class="card-title text-md-left text-xl-left mb-0">
                                                        QTD - {{ $report['quarter_name'] }} - {{ $report['year_name'] }}
                                                        ({{ $report['group_type_item'] }})
                                                    </p>
                                                </div>

                                                @foreach ($report['months'] as $month)
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <p class="mb-0">{{ $month['month_name'] }}</p>
                                                        <h4 class="mb-0" style="font-size: 16px;">
                                                            {{ indian_number_format($month['total_amount']) }}
                                                        </h4>
                                                    </div>
                                                @endforeach

                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <p class="mb-0"><span class="text-success ms-1 customer-size">Total
                                                            for {{ $report['group_type_item'] }}</span></p>
                                                    <h4 class="mb-0">
                                                        {{ indian_number_format($report['total_calculation_amount'], 2) }}
                                                    </h4>
                                                </div>

                                                <hr> <!-- Adds separation between different reports -->
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
            <!--------------------------------------------END------------------------------------------>




            <div class="row">
                <div class="col-md-12 grid-margin">
                    <div class="card bg-primary border-0 position-relative">
                        <div class="card-body">
                            <p class="card-title text-white">Performance Overview</p>
                            <div id="performanceOverview"
                                class="carousel slide performance-overview-carousel position-static pt-2"
                                data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <!-- ✅ Only Opportunities, Quotations, and Sales Orders -->
                                    <div class="carousel-item active">
                                        <div class="row">
                                            <!-- 🔹 Opportunities -->
                                            {{-- <div class="col-md-4 item">
                                                <div class="d-flex flex-column flex-xl-row mt-4 mt-md-0">
                                                    <div class="icon icon-a text-white me-3">
                                                        <i class="ti-cup icon-lg ms-3"></i>
                                                    </div>
                                                    <div class="content text-white">
                                                        <div class="d-flex flex-wrap align-items-center mb-2 mt-3 mt-xl-1">
                                                            <h3 class="fw-light me-2 mb-1">Opportunity -</h3>
                                                            <h3 class="mb-0"><a class="hyperlink-nostyle"
                                                                    href="{{ url('opportunities') }}">{{ $OpportunitiesCount }}</a>
                                                            </h3>
                                                        </div>
                                                        <div
                                                            class="col-8 col-md-7 d-flex border-bottom border-info align-items-center justify-content-between px-0 pb-2 mb-3">
                                                            <h3 class="mb-0"><a class="hyperlink-nostyle"
                                                                    href="{{ url('opportunities') }}">{{ indian_number_format($opportunitiesSum) }}</a>
                                                            </h3>
                                                        </div>
                                                        <p class="text-white fw-light pe-lg-2 pe-xl-5">Total opportunities
                                                            within the date range.</p>
                                                    </div>
                                                </div>
                                            </div> --}}

                                            <!-- 🔹 Quotations -->
                                            {{-- <div class="col-md-4 item">
                                                <div class="d-flex flex-column flex-xl-row mt-5 mt-md-0">
                                                    <div class="icon icon-b text-white me-3">
                                                        <i class="ti-bar-chart icon-lg ms-3"></i>
                                                    </div>
                                                    <div class="content text-white">
                                                        <div class="d-flex flex-wrap align-items-center mb-2 mt-3 mt-xl-1">
                                                            <h3 class="fw-light me-2 mb-1">Quotations -</h3>
                                                            <h3 class="mb-0"><a class="hyperlink-nostyle"
                                                                    href="{{ url('quotations') }}">{{ $QuotationCount }}</a>
                                                            </h3>
                                                        </div>
                                                        <div
                                                            class="col-8 col-md-7 d-flex border-bottom border-info align-items-center justify-content-between px-0 pb-2 mb-3">
                                                            <h3 class="mb-0"><a class="hyperlink-nostyle"
                                                                    href="{{ url('quotations') }}">{{ indian_number_format($quotationSum) }}</a>
                                                            </h3>
                                                        </div>
                                                        <p class="text-white fw-light pe-lg-2 pe-xl-5">Total quotations
                                                            created within the date range.</p>
                                                    </div>
                                                </div>
                                            </div> --}}

                                            <!-- 🔹 Sales Order -->
                                            <div class="col-md-4 item">
                                                <div class="d-flex flex-column flex-xl-row mt-5 mt-md-0">
                                                    <div class="icon icon-c text-white me-3">
                                                        <i class="ti-shopping-cart-full icon-lg ms-3"></i>
                                                    </div>
                                                    <div class="content text-white">
                                                        <div class="d-flex flex-wrap align-items-center mb-2 mt-3 mt-xl-1">
                                                            <h3 class="fw-light me-2 mb-1">Open Orders -</h3>
                                                            <h3 class="mb-0"><a class="hyperlink-nostyle"
                                                                    href="{{ url('open-sales-orders') }}">{{ $SalesOrderCount }}</a>
                                                            </h3>
                                                        </div>
                                                        <div
                                                            class="col-8 col-md-7 d-flex border-bottom border-info align-items-center justify-content-between px-0 pb-2 mb-3">
                                                            <h3 class="mb-0"><a class="hyperlink-nostyle"
                                                                    href="{{ url('open-sales-orders') }}">{{ indian_number_format($salesOrderSum) }}</a>
                                                            </h3>
                                                        </div>
                                                        <p class="text-white fw-light pe-lg-2 pe-xl-5">Total sales orders
                                                            placed within the date range.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- 🔹 Carousel Controls -->
                                <a class="carousel-control-prev" href="#performanceOverview" role="button"
                                    data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                </a>
                                <a class="carousel-control-next" href="#performanceOverview" role="button"
                                    data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="row" id="dash-datatable-saleemp-row">
                <!-- <div class="col-md-7 grid-margin stretch-card">
                                                                                    <div class="card">
                                                                                      <div class="card-body">
                                                                                        <p class="card-title mb-0">Sales Employees<strong>({{ $totalCustomerByAllSalesEmp }})</strong></p>
                                                                                        <div class="table-responsive">
                                                                                          <table id="dash-datatable-saleemp" class="table table-striped table-borderless">
                                                                                            <thead>
                                                                                              <tr>
                                                                                                <th>Sales Employee</th>
                                                                                                <th>Customers </th>
                                                                                              </tr>
                                                                                            </thead>
                                                                                            <tbody>
                                                                                                @foreach ($customersBySalesEmp as $result)
    <tr>
                                                                                                    <td>{{ $result['sales_emp_name'] }}</td>
                                                                                                    <td class="fw-bold"><a href="{{ url('sap-webid-customers') }}" onclick="setSalesEmployeeFilter('{{ $result['sales_emp_name'] }}')">{{ $result['total'] }}</a></td>
                                                                                                  </tr>
    @endforeach
                                                                                            </tbody>
                                                                                          </table>
                                                                                          <div id="view-more">View More</div>
                                                                                          <div id="view-less" style="display: none;">View Less</div>
                                                                                        </div>
                                                                                      </div>
                                                                                    </div>
                                                                                  </div> -->
                <!-- <div class="col-md-5 grid-margin stretch-card">
                                                                                    <div class="card">
                                                                                        <div class="card-body">
                                                                                          <p class="card-title mb-0">Category</p>
                                                                                          <div class="table-responsive">
                                                                                            <table id="dash-datatable-category" class="table table-striped table-borderless">
                                                                                              <thead>
                                                                                                <tr>
                                                                                                  <th>Category</th>
                                                                                                  <th>Customers</th>
                                                                                                </tr>
                                                                                              </thead>
                                                                                              <tbody>
                                                                                                  @foreach ($customersByCategory as $result)
    <tr>
                                                                                                      <td>{{ $result['category'] }}</td>
                                                                                                      <td class="fw-bold"><a href="{{ url('sap-webid-customers') }}" onclick="setCategoryFilter('{{ $result['category'] }}')">{{ $result['total'] }}</a></td>
                                                                                                    </tr>
    @endforeach
                                                                                              </tbody>
                                                                                            </table>
                                                                                            <div id="cview-more">View More</div>
                                                                                            <div id="cview-less" style="display: none;">View Less</div>
                                                                                          </div>
                                                                                        </div>
                                                                                      </div>
                                                                                  </div> -->
            </div>
            <div class="row">
                <!-- <div class="col-md-6 stretch-card grid-margin">
                                                                                      <div class="card">
                                                                                          <div class="card-body">
                                                                                            <p class="card-title mb-0">Sub Category</p>
                                                                                            <div class="table-responsive">
                                                                                              <table id="dash-datatable-subcategory" class="table table-striped table-borderless">
                                                                                                <thead>
                                                                                                  <tr>
                                                                                                    <th>Sub Category</th>
                                                                                                    <th>Customers</th>
                                                                                                  </tr>
                                                                                                </thead>
                                                                                                <tbody>
                                                                                                    @foreach ($customersBySubCategory as $result)
    <tr>
                                                                                                        <td>{{ $result['subcategory'] }}</td>
                                                                                                        <td class="fw-bold"><a href="{{ url('sap-webid-customers') }}" onclick="setSubCategoryFilter('{{ $result['subcategory'] }}')">{{ $result['total'] }}</a></td>
                                                                                                      </tr>
    @endforeach
                                                                                                </tbody>
                                                                                              </table>
                                                                                                  <div id="scview-more">View More</div>
                                                                                                <div id="scview-less" style="display: none;">View Less</div>
                                                                                          </div>
                                                                                          </div>
                                                                                      </div>
                                                                                  </div> -->

                <div class="col-md-6 stretch-card grid-margin">
                    <div class="card">

                    </div>

                    @push('scripts')
                        <script>
                            document.addEventListener("DOMContentLoaded", function() {
                                document.querySelectorAll('.toggle-node').forEach(toggle => {
                                    toggle.addEventListener('click', function() {
                                        const targetId = this.dataset.target;
                                        const childRows = document.querySelectorAll(`[data-parent="${targetId}"]`);
                                        childRows.forEach(row => {
                                            const isHidden = row.classList.toggle('d-none');
                                            if (!isHidden) {
                                                row.querySelector('.toggle-node')
                                                    ?.click(); // auto-collapse nested
                                            }
                                        });
                                    });
                                });
                            });
                        </script>
                    @endpush

                </div>



            </div>


        </div>
        <div class="row">
            <!-- <div class="col-md-6 grid-margin stretch-card">
                                                                                      <div class="card">
                                                                                        <div class="card-body">
                                                                                          <p class="card-title">Order and Downloads</p>
                                                                                          <p class="text-muted fw-light">The total number of sessions within the date range. It is the period time a user is actively engaged with your website, page or app, etc</p>
                                                                                          <div class="d-flex flex-wrap mb-5">
                                                                                            <div class="me-5 mt-3">
                                                                                              <p class="text-muted">Order value</p>
                                                                                              <h3>12.3k</h3>
                                                                                            </div>
                                                                                            <div class="me-5 mt-3">
                                                                                              <p class="text-muted">Orders</p>
                                                                                              <h3>14k</h3>
                                                                                            </div>
                                                                                            <div class="me-5 mt-3">
                                                                                              <p class="text-muted">Users</p>
                                                                                              <h3>71.56%</h3>
                                                                                            </div>
                                                                                            <div class="mt-3">
                                                                                              <p class="text-muted">Downloads</p>
                                                                                              <h3>34040</h3>
                                                                                            </div>
                                                                                          </div>
                                                                                          <canvas id="order-chart"></canvas>
                                                                                        </div>
                                                                                      </div>
                                                                                    </div> -->
            <!-- <div class="col-md-6 grid-margin stretch-card">
                                                                                      <div class="card">
                                                                                        <div class="card-body">
                                                                                          <p class="card-title">Sales Report</p>
                                                                                          <p class="text-muted fw-light">The total number of sessions within the date range. It is the period time a user is actively engaged with your website, page or app, etc</p>
                                                                                          <div id="sales-legend" class="chartjs-legend mt-4 mb-2"></div>
                                                                                          <canvas id="sales-chart"></canvas>
                                                                                        </div>
                                                                                        <div class="card border-right-0 border-left-0 border-bottom-0">
                                                                                          <div class="d-flex justify-content-center justify-content-md-end">
                                                                                            <div class="dropdown flex-md-grow-1 flex-xl-grow-0">
                                                                                              <button class="btn btn-lg btn-outline-dark dropdown-toggle rounded-0 border-top-0 border-bottom-0" type="button" id="dropdownMenuDate2" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                                                                Today
                                                                                              </button>
                                                                                              <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuDate2">
                                                                                                <a class="dropdown-item" href="#">January - March</a>
                                                                                                <a class="dropdown-item" href="#">March - June</a>
                                                                                                <a class="dropdown-item" href="#">June - August</a>
                                                                                                <a class="dropdown-item" href="#">August - November</a>
                                                                                              </div>
                                                                                            </div>
                                                                                            <button class="btn btn-lg btn-outline-light text-primary rounded-0 border-0 d-none d-md-block" type="button"> View all </button>
                                                                                          </div>
                                                                                        </div>
                                                                                      </div>
                                                                                    </div> -->
        </div>

        <div class="row">
            <!-- <div class="col-md-12 grid-margin stretch-card">
                                                                                    <div class="card position-relative">
                                                                                      <div class="card-body">
                                                                                        <p class="card-title">Detailed Reports</p>
                                                                                        <div id="detailedReports" class="carousel slide detailed-report-carousel position-static pt-2" data-bs-ride="carousel">
                                                                                          <div class="carousel-inner">
                                                                                            <div class="carousel-item active">
                                                                                              <div class="row">
                                                                                                <div class="col-md-12 col-xl-3 d-flex flex-column justify-content-center">
                                                                                                  <div class="ms-xl-4">
                                                                                                    <h1>$34040</h1>
                                                                                                    <h3 class="fw-light mb-xl-4">North America</h3>
                                                                                                    <p class="text-muted mb-2 mb-xl-0">The total number of sessions within the date range. It is the period time a user is actively engaged with your website, page or app, etc</p>
                                                                                                  </div>
                                                                                                  </div>
                                                                                                <div class="col-md-12 col-xl-9">
                                                                                                  <div class="row">
                                                                                                    <div class="col-md-6">
                                                                                                      <div class="table-responsive mb-3 mb-md-0">
                                                                                                        <table class="table table-borderless report-table">
                                                                                                          <tr>
                                                                                                            <td class="text-muted">Illinois</td>
                                                                                                            <td class="w-100 px-0">
                                                                                                              <div class="progress progress-md mx-4">
                                                                                                                <div class="progress-bar bg-success" role="progressbar" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
                                                                                                              </div>
                                                                                                            </td>
                                                                                                            <td><h5 class="fw-bold mb-0">713</h5></td>
                                                                                                          </tr>
                                                                                                          <tr>
                                                                                                            <td class="text-muted">Washington</td>
                                                                                                            <td class="w-100 px-0">
                                                                                                              <div class="progress progress-md mx-4">
                                                                                                                <div class="progress-bar bg-warning" role="progressbar" style="width: 30%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"></div>
                                                                                                              </div>
                                                                                                            </td>
                                                                                                            <td><h5 class="fw-bold mb-0">583</h5></td>
                                                                                                          </tr>
                                                                                                          <tr>
                                                                                                            <td class="text-muted">Mississippi</td>
                                                                                                            <td class="w-100 px-0">
                                                                                                              <div class="progress progress-md mx-4">
                                                                                                                <div class="progress-bar bg-danger" role="progressbar" style="width: 95%" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100"></div>
                                                                                                              </div>
                                                                                                            </td>
                                                                                                            <td><h5 class="fw-bold mb-0">924</h5></td>
                                                                                                          </tr>
                                                                                                          <tr>
                                                                                                            <td class="text-muted">California</td>
                                                                                                            <td class="w-100 px-0">
                                                                                                              <div class="progress progress-md mx-4">
                                                                                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 60%" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                                                                                                              </div>
                                                                                                            </td>
                                                                                                            <td><h5 class="fw-bold mb-0">664</h5></td>
                                                                                                          </tr>
                                                                                                          <tr>
                                                                                                            <td class="text-muted">Maryland</td>
                                                                                                            <td class="w-100 px-0">
                                                                                                              <div class="progress progress-md mx-4">
                                                                                                                <div class="progress-bar bg-success" role="progressbar" style="width: 40%" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
                                                                                                              </div>
                                                                                                            </td>
                                                                                                            <td><h5 class="fw-bold mb-0">560</h5></td>
                                                                                                          </tr>
                                                                                                          <tr>
                                                                                                            <td class="text-muted">Alaska</td>
                                                                                                            <td class="w-100 px-0">
                                                                                                              <div class="progress progress-md mx-4">
                                                                                                                <div class="progress-bar bg-danger" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                                                                                                              </div>
                                                                                                            </td>
                                                                                                            <td><h5 class="fw-bold mb-0">793</h5></td>
                                                                                                          </tr>
                                                                                                        </table>
                                                                                                      </div>
                                                                                                    </div>
                                                                                                    <div class="col-md-6 mt-3">
                                                                                                      <canvas id="north-america-chart"></canvas>
                                                                                                      <div id="north-america-legend"></div>
                                                                                                    </div>
                                                                                                  </div>
                                                                                                </div>
                                                                                              </div>
                                                                                            </div>
                                                                                            <div class="carousel-item">
                                                                                              <div class="row">
                                                                                                <div class="col-md-12 col-xl-3 d-flex flex-column justify-content-center">
                                                                                                  <div class="ms-xl-4">
                                                                                                    <h1>$61321</h1>
                                                                                                    <h3 class="fw-light mb-xl-4">South America</h3>
                                                                                                    <p class="text-muted mb-2 mb-xl-0">It is the period time a user is actively engaged with your website, page or app, etc. The total number of sessions within the date range. </p>
                                                                                                  </div>
                                                                                                </div>
                                                                                                <div class="col-md-12 col-xl-9">
                                                                                                  <div class="row">
                                                                                                    <div class="col-md-6">
                                                                                                      <div class="table-responsive mb-3 mb-md-0">
                                                                                                        <table class="table table-borderless report-table">
                                                                                                          <tr>
                                                                                                            <td class="text-muted">Brazil</td>
                                                                                                            <td class="w-100 px-0">
                                                                                                              <div class="progress progress-md mx-4">
                                                                                                                <div class="progress-bar bg-success" role="progressbar" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
                                                                                                              </div>
                                                                                                            </td>
                                                                                                            <td><h5 class="fw-bold mb-0">613</h5></td>
                                                                                                          </tr>
                                                                                                          <tr>
                                                                                                            <td class="text-muted">Argentina</td>
                                                                                                            <td class="w-100 px-0">
                                                                                                              <div class="progress progress-md mx-4">
                                                                                                                <div class="progress-bar bg-warning" role="progressbar" style="width: 30%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"></div>
                                                                                                              </div>
                                                                                                            </td>
                                                                                                            <td><h5 class="fw-bold mb-0">483</h5></td>
                                                                                                          </tr>
                                                                                                          <tr>
                                                                                                            <td class="text-muted">Peru</td>
                                                                                                            <td class="w-100 px-0">
                                                                                                              <div class="progress progress-md mx-4">
                                                                                                                <div class="progress-bar bg-danger" role="progressbar" style="width: 95%" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100"></div>
                                                                                                              </div>
                                                                                                            </td>
                                                                                                            <td><h5 class="fw-bold mb-0">824</h5></td>
                                                                                                          </tr>
                                                                                                          <tr>
                                                                                                            <td class="text-muted">Chile</td>
                                                                                                            <td class="w-100 px-0">
                                                                                                              <div class="progress progress-md mx-4">
                                                                                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 60%" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                                                                                                              </div>
                                                                                                            </td>
                                                                                                            <td><h5 class="fw-bold mb-0">564</h5></td>
                                                                                                          </tr>
                                                                                                          <tr>
                                                                                                            <td class="text-muted">Colombia</td>
                                                                                                            <td class="w-100 px-0">
                                                                                                              <div class="progress progress-md mx-4">
                                                                                                                <div class="progress-bar bg-success" role="progressbar" style="width: 40%" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
                                                                                                              </div>
                                                                                                            </td>
                                                                                                            <td><h5 class="fw-bold mb-0">460</h5></td>
                                                                                                          </tr>
                                                                                                          <tr>
                                                                                                            <td class="text-muted">Uruguay</td>
                                                                                                            <td class="w-100 px-0">
                                                                                                              <div class="progress progress-md mx-4">
                                                                                                                <div class="progress-bar bg-danger" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                                                                                                              </div>
                                                                                                            </td>
                                                                                                            <td><h5 class="fw-bold mb-0">693</h5></td>
                                                                                                          </tr>
                                                                                                        </table>
                                                                                                      </div>
                                                                                                    </div>
                                                                                                    <div class="col-md-6 mt-3">
                                                                                                      <canvas id="south-america-chart"></canvas>
                                                                                                      <div id="south-america-legend"></div>
                                                                                                    </div>
                                                                                                  </div>
                                                                                                </div>
                                                                                              </div>
                                                                                            </div>
                                                                                          </div>
                                                                                          <a class="carousel-control-prev" href="#detailedReports" role="button" data-bs-slide="prev">
                                                                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                                                          </a>
                                                                                          <a class="carousel-control-next" href="#detailedReports" role="button" data-bs-slide="next">
                                                                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                                                          </a>
                                                                                        </div>
                                                                                      </div>
                                                                                    </div>
                                                                                  </div> -->
        </div>

    </div>
    <!-- content-wrapper ends -->


@endsection

@push('scripts')
    <script src="{{ asset('vendors/chart.js/Chart.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/dashboard.js') }}"></script>

    <script type="text/javascript" src="{{ asset('js/off-canvas.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/hoverable-collapse.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/template.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/settings.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/todolist.js') }}"></script>
    <script>
        $(document).ready(function() {

            var buttons = [];

            // Check if the user role is 1
            if (userRole === 1) {
                buttons = [{
                        extend: 'copy',
                        text: 'Copy',
                        className: 'btn btn-secondary'
                    },
                    {
                        extend: 'csv',
                        text: 'CSV',
                        className: 'btn btn-secondary'
                    },
                    {
                        extend: 'excel',
                        text: 'Excel',
                        className: 'btn btn-secondary'
                    }
                ];
            }

            var salesemptable = $('#dash-datatable-saleemp').DataTable({
                paging: true,
                pageLength: 10,
                lengthChange: false,
                order: [
                    [1, 'desc']
                ],
                dom: 'Bfrtip',
                buttons: buttons,
            });

            $('#view-more').on('click', function() {
                salesemptable.page.len(-1).draw();
                $(this).hide();
                $('#view-less').show();
            });

            $('#view-less').on('click', function() {
                salesemptable.page.len(10).draw(false);
                $(this).hide();
                $('#view-more').show();
                $('html, body').animate({
                    scrollTop: $("#dash-datatable-saleemp").offset().top - 120
                }, 0);
            });


            var categorytable = $('#dash-datatable-category').DataTable({
                paging: true,
                pageLength: 10,
                lengthChange: false,
                searching: true,
                order: [
                    [1, 'desc']
                ],
                dom: 'Bfrtip',
                buttons: buttons,
            });

            $('#cview-more').on('click', function() {
                categorytable.page.len(-1).draw();
                $(this).hide();
                $('#cview-less').show();
            });

            $('#cview-less').on('click', function() {
                categorytable.page.len(10).draw(false);
                $(this).hide();
                $('#cview-more').show();
                $('html, body').animate({
                    scrollTop: $("#dash-datatable-category").offset().top - 120
                }, 0);
            });

            var subcategorytable = $('#dash-datatable-subcategory').DataTable({
                paging: true,
                pageLength: 10,
                lengthChange: false,
                searching: true,
                order: [
                    [1, 'desc']
                ],
                dom: 'Bfrtip',
                buttons: buttons,
            });

            $('#scview-more').on('click', function() {
                subcategorytable.page.len(-1).draw();
                $(this).hide();
                $('#scview-less').show();
            });

            $('#scview-less').on('click', function() {
                subcategorytable.page.len(10).draw(false);
                $(this).hide();
                $('#scview-more').show();
                $('html, body').animate({
                    scrollTop: $("#dash-datatable-subcategory").offset().top - 120
                }, 0);
            });

        });
    </script>
    <script>
        function setSalesEmployeeFilter(salesempname) {
            sessionStorage.setItem('dashboardSaleEmpName', salesempname);
        }

        function setCategoryFilter(category) {
            sessionStorage.setItem('dashboardCategory', category);
        }

        function setSubCategoryFilter(subcategory) {
            sessionStorage.setItem('dashboardSubCategory', subcategory);
        }

        function setCustomerStatus(status) {
            sessionStorage.setItem('dashboardStatus', status);
        }

        function setSalesEmployeeTargetFilter(salesempnameTarget) {
            sessionStorage.setItem('dashboardSaleEmpNameTarget', salesempnameTarget);
        }
    </script>
    <script>
        $(document).ready(function() {
            $(".toggle-btn").click(function() {
                var managerId = $(this).data("target");
                var subordinates = $("tr[data-manager-id='" + managerId + "']");

                if (subordinates.is(":visible")) {
                    subordinates.hide();
                    $(this).text("+");
                } else {
                    subordinates.show();
                    $(this).text("-");
                }
            });

            // Hide all subordinates initially
            $("tr.subordinate-row").hide();

            // Apply color coding based on target values
            $(".target-value").each(function() {
                var value = parseFloat($(this).text().replace(/,/g, ""));
                if (value > 0) {
                    $(this).addClass("positive");
                } else if (value < 0) {
                    $(this).addClass("negative");
                }
            });
        });


        $(document).ready(function() {
            $('.fetch-month-data').on('click', function(e) {
                e.preventDefault();

                const selectedMonth = $(this).data('month');

                $.ajax({
                    url: "{{ url('fetch-monthly-sales-hierarchy') }}",
                    method: "POST",
                    data: {
                        month: selectedMonth,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        // Replace the entire HTML only if controller returns a view
                        $('body').html(response);
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        alert("Error fetching data for " + selectedMonth);
                    }
                });
            });
        });

        //---------------------13-05-2025--------------------------------------
        $(document).ready(function() {
            $('.fiscalYearLink').on('click', function(e) {
                e.preventDefault();

                const fiscalYear = $(this).data('fiscal-year');

                $.ajax({
                    url: "{{ url('fetchTotalSalesHierarchy') }}",
                    method: "POST",
                    data: {
                        fiscal_year: fiscalYear,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        $('body').html(response); // or target a specific container
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        alert("Error fetching data for fiscal year " + fiscalYear);
                    }
                });
            });
        });

        //----------Quarterly wise total=-----------------
        $(document).ready(function() {
            $('.fetch-quarter-data').on('click', function(e) {
                e.preventDefault();

                const selectedQuarter = $(this).data('quarter');
                const selectedYear = $(this).data('year');

                $.ajax({

                    url: "{{ url('fetchQuarterlySalesHierarchy') }}",
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        quarter: selectedQuarter,
                        year: selectedYear
                    },
                    success: function(response) {
                        $('body').html(response);
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        alert("Error fetching hierarchy.");
                    }
                });
            });
        });


        //-----------------10-07-2025-------------------------------------
        function stringToColor(str) {
            let hash = 0;
            for (let i = 0; i < str.length; i++) {
                hash = str.charCodeAt(i) + ((hash << 5) - hash);
            }
            const color = '#' +
                ((hash >> 24) & 0xFF).toString(16).padStart(2, '0') +
                ((hash >> 16) & 0xFF).toString(16).padStart(2, '0') +
                ((hash >> 8) & 0xFF).toString(16).padStart(2, '0');
            return color;
        }

        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll("[id^='status-']").forEach(function(elem) {
                const statusName = elem.id.replace('status-', '').replace(/-/g, ' ');
                const color = stringToColor(statusName);
                elem.style.backgroundColor = color;
            });
        });
    </script>

    <script>
        // ✅ Add this at the top: Laravel generates the correct full URL automatically
        const saveCheckinUrl = "{{ url('save-checkin') }}";

        function requestLocationAndSend(action) {
            if (!navigator.geolocation) {
                alert('Geolocation is not supported by this browser.');
                return;
            }

            navigator.geolocation.getCurrentPosition(function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    // ✅ Use the correct URL here
                    fetch(saveCheckinUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                action: action,
                                latitude: lat,
                                longitude: lng
                            })
                        })
                        .then(response => response.json())
                        .then(js => {
                            if (js.status) {
                                let message = js.message;
                                if (js.address) message += `\n📍 Location: ${js.address}`;
                                if (js.checkin_time) message += `\n🕓 Time: ${js.checkin_time}`;
                                alert(message);
                            } else {
                                alert('❌ Error: ' + (js.message || 'Unknown error occurred'));
                            }
                        })
                        .catch(error => {
                            console.error('Network error:', error);
                            alert('Network error occurred.');
                        });
                },
                function(error) {
                    console.warn('Location access error:', error);
                    switch (error.code) {
                        case error.PERMISSION_DENIED:
                            alert("You denied location access. Please enable location.");
                            break;
                        case error.POSITION_UNAVAILABLE:
                            alert("Location information unavailable.");
                            break;
                        case error.TIMEOUT:
                            alert("Location request timed out.");
                            break;
                        default:
                            alert("An unknown error occurred while retrieving location.");
                            break;
                    }
                }, {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                });
        }

        // ✅ Event bindings
        document.getElementById('btnCheckIn').addEventListener('click', () => requestLocationAndSend('checkin'));
        document.getElementById('btnCheckOut').addEventListener('click', () => requestLocationAndSend('checkout'));
    </script>
@endpush
