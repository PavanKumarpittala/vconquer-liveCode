@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">
                    Price Requests
                    @if (!empty($canCreate))
                        <a href="{{ url('new-price-request') }}" class="btn btn-success btn-sm float-end">
                            <i class="ti-plus"></i>&nbsp;New Price Request
                        </a>
                    @endif
                </h4>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="row mb-3">
                    <div class="col-md-3">
                        <input type="text" id="search_text" class="form-control" placeholder="Search sales / status / remarks">
                    </div>
                    <div class="col-md-2">
                        <button type="button" id="btn_search" class="btn btn-primary btn-sm">Search</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="price_request_table" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Sales Employee</th>
                                <th>Items</th>
                                <th>Request Date</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#price_request_table').DataTable({
            processing: true,
            serverSide: true,
            searching: false,
            ajax: {
                url: "{{ url('price-requests-json') }}",
                data: function(d) {
                    d.search_text = $('#search_text').val();
                }
            },
            columns: [
                {
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                { data: 'sales_emp_name' },
                { data: 'items_count' },
                { data: 'request_date' },
                {
                    data: 'status',
                    render: function(data) {
                        if (data === 'Pending') {
                            return '<span class="badge badge-warning">Pending</span>';
                        } else if (data === 'Approved') {
                            return '<span class="badge badge-success">Approved</span>';
                        } else if (data === 'Rejected') {
                            return '<span class="badge badge-danger">Rejected</span>';
                        }
                        return data;
                    }
                },
                { data: 'created_at' },
                {
                    data: 'id',
                    orderable: false,
                    render: function(data) {
                        return '<a href="{{ url("price-request") }}/' + data + '" class="btn btn-info btn-sm">View</a>';
                    }
                }
            ],
            order: [[0, 'desc']]
        });

        $('#btn_search').on('click', function() {
            table.ajax.reload();
        });

        $('#search_text').on('keypress', function(e) {
            if (e.which === 13) {
                table.ajax.reload();
            }
        });
    });
</script>
@endpush
