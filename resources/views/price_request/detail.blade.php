@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">
                    Price Request #{{ $priceRequest->id }}
                    <a href="{{ url('price-requests') }}" class="btn btn-secondary btn-sm float-end">
                        <i class="ti-arrow-left"></i>&nbsp;Back
                    </a>
                </h4>

                <div class="row mt-3">
                    <div class="col-md-3">
                        <p><strong>Sales Employee:</strong><br>{{ $priceRequest->sales_emp_name }}</p>
                    </div>
                    <div class="col-md-3">
                        <p><strong>Request Date:</strong><br>
                            {{ $priceRequest->request_date ? date('d-m-Y', strtotime($priceRequest->request_date)) : '-' }}
                        </p>
                    </div>
                    <div class="col-md-3">
                        <p><strong>Status:</strong><br>
                            @if ($priceRequest->status === 'Pending')
                                <span class="badge badge-warning">Pending</span>
                            @elseif ($priceRequest->status === 'Approved')
                                <span class="badge badge-success">Approved</span>
                            @elseif ($priceRequest->status === 'Rejected')
                                <span class="badge badge-danger">Rejected</span>
                            @else
                                {{ $priceRequest->status }}
                            @endif
                        </p>
                    </div>
                    <div class="col-md-3">
                        <p><strong>Remarks:</strong><br>{{ $priceRequest->remarks ?: '-' }}</p>
                    </div>
                </div>

                <hr>
                <h5>Items</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-primary">
                            <tr>
                                <th>#</th>
                                <th>Item Code</th>
                                <th>Item Description</th>
                                <th class="text-right">Qty</th>
                                <th class="text-right">Price</th>
                                <th class="text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $grandTotal = 0; @endphp
                            @forelse ($items as $index => $item)
                                @php
                                    $amount = $item->qty * $item->price;
                                    $grandTotal += $amount;
                                @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->item_code }}</td>
                                    <td>{{ $item->item_description }}</td>
                                    <td class="text-right">{{ number_format($item->qty, 2) }}</td>
                                    <td class="text-right">{{ number_format($item->price, 2) }}</td>
                                    <td class="text-right">{{ number_format($amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No items found</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($items->count())
                            <tfoot>
                                <tr>
                                    <th colspan="5" class="text-right">Total</th>
                                    <th class="text-right">{{ number_format($grandTotal, 2) }}</th>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
