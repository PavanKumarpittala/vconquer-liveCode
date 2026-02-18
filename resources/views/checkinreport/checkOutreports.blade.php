@extends('layouts.app')

<style>
    .text-right {
        text-align: right;
    }

    .text-left {
        text-align: left;
    }
</style>

@section('content')
    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Check In Out Reports</h5>

                <div class="row cust_data_form">
                    <div class="col-md-1">
                        <div class="form-group">
                            <select class="form-control" style="width: 100%;" id="page_length">
                                <option value="50">50</option>
                                <option value="100">100</option>
                                <option value="10000">All</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3 margin pull-right no-m-top">
                        <div class="input-group">
                            <input type="text" class="form-control" id="search" placeholder="Search by name...">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="start_date">Start Date</label>
                            <input type="date" class="form-control" id="start_date" name="start_date">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="end_date">End Date</label>
                            <input type="date" class="form-control" id="end_date" name="end_date">
                        </div>
                    </div>
                    @php
                        $authUser = Auth::user()->name;
                        $roleId = Auth::user()->role;
                    @endphp
                    <div class="col-md-3">
                        <div class="form-group">
                            {{-- <label for="sales_emp_name">Sales Employee</label> --}}
                            {{-- <select class="form-control" name="sales_emp_name" id="sales_emp_name" data-live-search="true"> --}}
                            <select class="form-control select2-checkbox" name="sales_emp_name[]" id="sales_emp_name"
                                multiple>
                                <option value="">Select SalesEmpName</option>
                                @foreach ($saleEmpNames as $saleemp)
                                    {{-- <option value="{{ $saleemp->id }}" {{ $saleemp->name == $selectedEmpName }}>
                                    {{ $saleemp->name }}
                                </option> --}}
                                    <option value="{{ $saleemp->id }}" @if ($roleId != 1 && $saleemp->name == $authUser) selected @endif>
                                        {{ $saleemp->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table id="items_table" class="table table-bordered dataTable no-footer">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>User Name</th>
                                        <th>Customer Code</th>
                                        <th>Customer Name</th>
                                        <th>Region</th>
                                        <th>Levels</th>
                                        <th>Number Of Calls</th>
                                        <th>Existing Calls</th>
                                        <th>Number Of Quotations</th>
                                        <th>Quotations Count</th>
                                        <th>Quotation Value</th>
                                        <th>Description</th>
                                        <th>Opportunity ID</th>
                                        <th>Latitude</th>
                                        <th>Longitude</th>
                                        <th>Address</th>
                                        <th>Actual Address</th>
                                        <th>Checkin Time</th>
                                        <th>Checkout Time</th>
                                        <th>Check Status</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {

            var buttons = [];

            // Check if the user role is 1
            if (userRole === 1 || userName === 'B. Ravi-AMP' || userName === 'PVS Nehru-AMP') {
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
            var itemsTable = $('#items_table').DataTable({
                "dom": '<"html5buttons"B>tp',
                "buttons": buttons,
                "processing": true,
                "serverSide": true,
                "ordering": true,
                "ajax": {
                    "url": "{{ url('checkin_reports_data') }}",
                    "type": "GET",
                    "data": function(d) {
                        d.search = $('#search').val();
                        d.length = $('#page_length').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                        d.sales_emp_name = $('#sales_emp_name').val();
                    },
                },
                "columns": [{
                        "data": "id",
                        "defaultContent": '-'
                    },

                    {
                        "data": "user_name",
                        "defaultContent": '-'
                    },
                    {
                        "data": "customer_code",
                        "defaultContent": '-'
                    },
                    {
                        "data": "customer_name",
                        "defaultContent": '-'
                    },
                    {
                        "data": "region",
                        "defaultContent": '-'
                    },
                    {
                        "data": "user_levels",
                        "defaultContent": '-'
                    },
                    {
                        "data": "user_calls",
                        "defaultContent": '-'
                    },
                    {
                        "data": "calls_count",
                        "defaultContent": '-'
                    },
                    {
                        "data": "user_targer_quotations",
                        "defaultContent": '-'
                    },
                    {
                        "data": "quotation_count",
                        "defaultContent": '-'
                    },
                    {
                        "data": "quotation_value",
                        "defaultContent": '-'
                    },

                    {
                        "data": "description",
                        "defaultContent": '-'
                    },
                    {
                        "data": "opportunity_id",
                        "defaultContent": '-'
                    },
                    {
                        "data": "latitude",
                        "defaultContent": '-'
                    },
                    {
                        "data": "longitude",
                        "defaultContent": '-'
                    },
                    {
                        "data": "address",
                        "defaultContent": '-'
                    },
                    {
                        "data": "actual_address",
                        "defaultContent": '-'
                    },
                    {
                        "data": "checkin_time",
                        "defaultContent": '-',
                        "render": function(data) {
                            if (!data) return '-';
                            let date = new Date(data);
                            return date.toLocaleString('en-GB');
                        }
                    },
                    {
                        "data": "checkout_time",
                        "defaultContent": '-',
                        "render": function(data) {
                            if (!data) return '-';
                            let date = new Date(data);
                            return date.toLocaleString('en-GB');
                        }
                    },
                    {
                        "data": "check_status",
                        "defaultContent": '-',
                        "render": function(data) {
                            if (data == 0) {
                                return '<span style="color: red;">Check Out</span>';
                            } else if (data == 1) {
                                return '<span style="color: green;">Check In</span>';
                            } else {
                                return '-';
                            }
                        }
                    },
                    {
                        "data": "created_at",
                        "defaultContent": '-',
                        "render": function(data) {
                            if (!data) return '-';
                            let date = new Date(data);
                            return date.toLocaleString('en-GB');
                        }
                    }
                ],
                "fnRowCallback": function(nRow, aData, iDisplayIndex) {
                    var page = this.api().page.info().page;
                    var length = this.api().page.info().length;
                    var index = (page * length + (iDisplayIndex + 1));
                    $('td:eq(0)', nRow).html(index);
                },
                "drawCallback": function(settings) {
                    var api = this.api();
                    var totals = settings.json ? settings.json.totals : null;

                }
            });

            // Filters and Interactions
            $('#search').on('keyup', function() {
                itemsTable.draw();
            });

            $('#page_length').change(function() {
                itemsTable.page.len($(this).val()).draw();
            });

            $('#sales_emp_name, #start_date, #end_date').on('change', function() {
                itemsTable.draw();
            });

            $("#sales_emp_name").select2();

        });
    </script>
    <script>
        $(document).ready(function() {

            $(".select2-checkbox").select2({
                closeOnSelect: false,
                allowClear: true,
                placeholder: "Select options",
                templateResult: function(data) {
                    if (!data.id) {
                        return data.text;
                    }
                    var $checkbox = $('<span><input type="checkbox" style="margin-right:6px;" /> ' +
                        data.text + '</span>');
                    return $checkbox;
                },
                templateSelection: function(data) {
                    return data.text;
                }
            });

            // Sync checkbox states
            $(".select2-checkbox").on("select2:select select2:unselect", function() {
                let values = $(this).val() || [];
                $(this).next('.select2-container').find("input[type='checkbox']").each(function(index) {
                    let optionVal = $(this).parent().text().trim();
                    $(this).prop("checked", values.includes(optionVal));
                });
            });
        });
        document.addEventListener('DOMContentLoaded', function() {
            const selectElement = document.getElementById('sales_emp_name');
            const firstOption = selectElement.querySelector('option[value=""]');

            function toggleDisabledOption() {
                if (selectElement.value) {
                    firstOption.disabled = true;
                } else {
                    firstOption.disabled = false;
                }
            }

            // Run the function on page load and on change
            toggleDisabledOption();
            selectElement.addEventListener('change', toggleDisabledOption);
        });
    </script>
@endpush
