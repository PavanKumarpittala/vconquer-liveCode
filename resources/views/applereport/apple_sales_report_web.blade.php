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
                <h5 class="card-title">Apple Sales Reports</h5>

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

                    <div class="col-md-3">
                        <div class="form-group">
                            {{-- <label for="sales_emp_name">Sales Employee</label> --}}
                            <select class="form-control select2-checkbox" name="sales_emp_name[]" id="sales_emp_name"
                                multiple>
                                {{-- <select class="form-control" name="sales_emp_name" id="sales_emp_name" data-live-search="true"> --}}
                                <option value="">Select SalesEmpName</option>
                                @foreach ($saleEmpNames as $saleemp)
                                    <option value="{{ $saleemp->name }}" {{ $saleemp->name == $selectedEmpName }}>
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
                                        <th>Type</th>
                                        <th>Warehouse Code</th>
                                        <th>Document No</th>
                                        <th>Document Date</th>
                                        <th>Customer Reference No</th>
                                        <th>Customer Code</th>
                                        <th>Customer Name</th>
                                        <th>Group Name</th>
                                        <th>Group Code</th>
                                        <th>Sales Person Name</th>
                                        <th>U_Item</th>
                                        <th>Item Name</th>
                                        <th>Reason</th>
                                        <th>Item Property</th>
                                        <th>BP Property</th>
                                        <th>Item Group Name</th>
                                        <th>Item Code</th>
                                        <th>Description</th>
                                        <th class="text-right">Quantity</th>
                                        <th class="text-right">Price</th>
                                        <th class="text-right">Line Total</th>
                                        <th>Account Code</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th colspan="20">Totals</th>
                                        <th class="text-right">0.00</th>
                                        <th class="text-right">0.00</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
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
                "ajax": {
                    "url": "{{ url('apple_sales_report') }}",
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
                        "data": "type",
                        "defaultContent": '-'
                    },
                    {
                        "data": "whscode",
                        "defaultContent": '-'
                    },
                    {
                        "data": "docno",
                        "defaultContent": '-'
                    },
                    {
                        "data": "docdate",
                        "defaultContent": '-',
                        "render": function(data) {
                            if (!data) return '-';
                            let date = new Date(data);
                            return date.toLocaleDateString('en-GB');
                        }
                    },
                    {
                        "data": "numatcard",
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
                        "data": "groupname",
                        "defaultContent": '-'
                    },
                    {
                        "data": "groupcode",
                        "defaultContent": '-'
                    },
                    {
                        "data": "slpname",
                        "defaultContent": '-'
                    },
                    {
                        "data": "u_item",
                        "defaultContent": '-'
                    },
                    {
                        "data": "name",
                        "defaultContent": '-'
                    },
                    {
                        "data": "u_reason",
                        "defaultContent": '-'
                    },
                    {
                        "data": "itemproperty",
                        "defaultContent": '-'
                    },
                    {
                        "data": "bp_property",
                        "defaultContent": '-'
                    },
                    {
                        "data": "itmsgrpnam",
                        "defaultContent": '-'
                    },
                    {
                        "data": "itemcode",
                        "defaultContent": '-'
                    },
                    {
                        "data": "dscription",
                        "defaultContent": '-'
                    },
                    {
                        "data": "quantity",
                        "className": "text-right",
                        "defaultContent": '-'
                    },
                    {
                        "data": "price",
                        "className": "text-right",
                        "defaultContent": '-'
                    },
                    {
                        "data": "linetotal",
                        "className": "text-right",
                        "defaultContent": '-'
                    },
                    {
                        "data": "acctcode",
                        "defaultContent": '-'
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
                    if (totals) {
                        var totalQty = totals.total_quantity ? parseInt(totals.total_quantity) : '0'
                        var totalLineTotal = totals.total_linetotal ? parseFloat(totals.total_linetotal)
                            .toFixed(2) : '0.00';

                        $(api.table().footer()).html(
                            '<tr>' +
                            '<th colspan="19">Totals</th>' +
                            '<th class="text-right">' + totalQty + '</th>' +
                            '<th> </th>' +
                            '<th class="text-right">' + totalLineTotal + '</th>' +
                            '</tr>'
                        );
                    }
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

            // Initialize Select2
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
    </script>
@endpush
