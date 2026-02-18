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
                <h5 class="card-title">CT Reports</h5>
                <div class="row">
                    <div class="row cust_data_form">
                        <div class="col-md-1">
                            <div class="form-group">
                                <select class="form-control" style="width: 100%;" id="page_length">
                                    <!-- <option value="10" selected>10</option>
                                                                    <option value="25">25</option> -->
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                    <option value="10000">All</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 margin pull-right no-m-top">
                            <div class="input-group">
                                <input type="text" class="form-control" id="search" placeholder="Search by  name...">

                            </div>
                        </div>
                        <!-- <div class="col-md-3">
                                                                
                                                              <select class="form-control" name="group_type_item" id="group_type_item">
                                                                    <option value="">Select Group Type</option>
                                                                    @foreach ($groupTypes as $groupType)
    <option value="{{ $groupType->group_type_item }}">{{ $groupType->group_type_item }}</option>
    @endforeach
                                                            </select>

                                                        </div> -->
                        @php
                            $loggedInUser = Auth::user()->name;
                            $role_id = Auth::user()->role ?? null;
                            $allowedReports = [
                                'davidsamuel-BLR' => ['Solutions'],
                                'Venkat-AMP' => ['NON - APPLE'],
                                'K.Naveen-AMP' => ['Education Target Report'],
                                // 'Tuhin-BLR' => ['Apple Programs Report'],
                                'Mukesh - AMP' => ['Apple Programs Report'],
                            ];
                        @endphp

                        <div class="col-md-3">
                            <select class="form-control" name="group_type_item" id="group_type_item"
                                {{ !in_array($role_id, [1, 2]) && $loggedInUser != 'PVS Nehru-AMP' ? 'disabled' : '' }}>

                                {{-- Only show "Select Group Type" for role 1, 2 and PVS Nehru --}}
                                @if (in_array($role_id, [1, 2]) || $loggedInUser == 'PVS Nehru-AMP')
                                    <option value="" selected>Select Group Type</option>
                                @endif

                                @foreach ($groupTypes as $groupType)
                                    {{-- Show all group types if role 1, 2, or PVS Nehru --}}
                                    @if (in_array($role_id, [1, 2]) || $loggedInUser == 'PVS Nehru-AMP')
                                        <option value="{{ $groupType->group_type_item }}">{{ $groupType->group_type_item }}
                                        </option>

                                        {{-- For other users, only show their allowed reports --}}
                                    @elseif(isset($allowedReports[$loggedInUser]) && in_array($groupType->group_type_item, $allowedReports[$loggedInUser]))
                                        <option value="{{ $groupType->group_type_item }}">{{ $groupType->group_type_item }}
                                        </option>
                                    @endif
                                @endforeach

                            </select>

                        </div>
                        <div class="col-md-3">
                            <select class="form-control" name="group_name" id="group_name">
                                <option value=""> Select Group Names</option>
                                <option value="Developer">Developer</option>
                                <option value="iMpetus">iMpetus</option>
                                <option value="NCR">NCR</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            {{-- <select class="form-control" name="apple_sales_segmentation" id="apple_sales_segmentation"> --}}
                            <select class="form-control select2-checkbox" name="apple_sales_segmentation[]"
                                id="apple_sales_segmentation" multiple>
                                <option value="">Select Groups</option>
                                @foreach ($items_groups as $groups)
                                    <option value="{{ $groups->group_name }}">
                                        {{ $groups->group_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            {{-- <select class="form-control" name="sales_segmentation" id="sales_segmentation"> --}}
                            <select class="form-control select2-checkbox" name="sales_segmentation[]"
                                id="sales_segmentation" multiple>
                                <option value="">Select Properties</option>
                                @foreach ($items_properties as $properties)
                                    <option value="{{ $properties->property_name }}">
                                        {{ $properties->property_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-1"></div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="start_date">Start Date</label>
                                <input type="date" class="form-control" id="start_date"
                                    name="start_date
                        date" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="end_date">End Date</label>
                                <input type="date" class="form-control" id="end_date"
                                    name="end_date
                        date" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-12">


                            <div class="table-responsive">
                                <table id="items_table" class="table dataTable no-footer">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>WhsCode</th>
                                            <th>DocNo</th>
                                            <th>DocDate</th>
                                            <th>NumAtCard</th>
                                            <th>Customer Code</th>
                                            <th>Customer Name</th>
                                            <th>Type</th>
                                            <th>GroupName</th>
                                            <th>GroupCode</th>
                                            <th>Sales Employee Name</th>
                                            <th>Monthly Target</th>
                                            <th>Quarterly Target</th>
                                            <th>Name</th>
                                            <th>Item Property</th>
                                            <th>BP Property</th>
                                            <th>Items GrpName</th>
                                            <th>ItemCode</th>
                                            <th>Description</th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                            <th>Line Total</th>
                                            <th>AcctCode</th>
                                            <th>Group Type</th>
                                            <th>Top Line</th>
                                            <th>Bottom Line</th>
                                            <th>Created at</th>


                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr id="totals_row">
                                            <th colspan="19" style="text-align:right;">Total:</th>
                                            <th id="total_quantity">0.00</th> <!-- 19th column (index 18) -->
                                            <th></th> <!-- 20th column -->
                                            <th id="line_total">0.00</th> <!-- 21st column (index 20) -->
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
                        "url": "{{ url('sales-ct-report-json') }}",
                        "type": "GET",
                        "data": function(d) {
                            d.search = $('#search').val();
                            d.group_type_item = $('#group_type_item').val();
                            d.length = $('#page_length').val();
                            d.start_date = $('#start_date').val();
                            d.end_date = $('#end_date').val();
                            d.sales_emp_name = $('#sales_emp_name').val();
                            d.group_name = $('#group_name').val();
                            d.sales_segmentation = $('#sales_segmentation').val();
                            d.apple_sales_segmentation = $('#apple_sales_segmentation').val();
                        },
                    },

                    "columns": [{
                            "data": "id",
                            "name": "id",
                            "defaultContent": '-'
                        },
                        {
                            "data": "WhsCode",
                            "name": "WhsCode",
                            "defaultContent": '-'
                        },
                        {
                            "data": "DocNo",
                            "name": "DocNo",
                            "defaultContent": '-'

                        },
                        {
                            "data": "DocDate",
                            "name": "DocDate",
                            "defaultContent": '-'

                        },
                        {
                            "data": "NumAtCard",
                            "name": "NumAtCard",
                            "defaultContent": '-'
                        },
                        {
                            "data": "customer_code",
                            "name": "customer_code",
                            "defaultContent": '-'

                        },
                        {
                            "data": "customer_name",
                            "name": "customer_name",
                            "defaultContent": '-'

                        },
                        {

                            "data": "Type",
                            "name": "Type",
                            "defaultContent": '-'
                        },
                        {
                            "data": "GroupName",
                            "name": "GroupName",
                            "defaultContent": '-'
                        },
                        {
                            "data": "GroupCode",
                            "name": "GroupCode",
                            "defaultContent": '-'

                        },
                        {
                            "data": "SlpName",
                            "name": "SlpName",
                            "defaultContent": '-'
                        },

                        {
                            "data": "monthly_target",
                            "name": "monthly_target",
                            "defaultContent": '-'
                        },

                        {
                            "data": "quarterly_target",
                            "name": "quarterly_target",
                            "defaultContent": '-'


                        },
                        {
                            "data": "Name",
                            "name": "Name",
                            "defaultContent": '-'

                        },
                        {
                            "data": "ItemProperty",
                            "name": "ItemProperty",
                            "defaultContent": '-'

                        },
                        {

                            "data": "bp_property",
                            "name": "bp_property",
                            "defaultContent": '-'

                        },
                        {
                            "data": "ItmsGrpNam",
                            "name": "ItmsGrpNam",
                            "defaultContent": '-'



                        },
                        {
                            "data": "ItemCode",
                            "name": "ItemCode",
                            "defaultContent": '-'


                        },
                        {
                            "data": "Dscription",
                            "name": "Dscription",
                            "defaultContent": '-'


                        },
                        {
                            "data": "Quantity",
                            "name": "Quantity",
                            "defaultContent": '-'


                        },
                        {
                            "data": "Price",
                            "name": "Price",
                            "defaultContent": '-'


                        },
                        {
                            "data": "LineTotal",
                            "name": "LineTotal",
                            "defaultContent": '-'


                        },
                        {
                            "data": "AcctCode",
                            "name": "AcctCode",
                            "defaultContent": '-'

                        },

                        {
                            "data": "group_type_item",
                            "name": "group_type_item",
                            "defaultContent": '-'
                        },

                        {
                            "data": "Top_Line",
                            "name": "Top_Line",
                            "defaultContent": '-'
                        },
                        {
                            "data": "Bottom_Line",
                            "name": "Bottom_Line=",
                            "defaultContent": '-'
                        },

                        {
                            "data": "created_at",
                            "name": "created_at",
                            "defaultContent": '-'
                        },

                    ],

                    "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                        var page = this.api().page.info().page;
                        var length = this.api().page.info().length;
                        var index = (page * length + (iDisplayIndex + 1));
                        $('td:eq(0)', nRow).html(index);
                    },
                    "drawCallback": function(data) {
                        var response = data.json;
                        console.log(response); // ✅ To inspect your response structure

                        if (response) {
                            // ✅ Update Line Total (Column 21)
                            $('#line_total').text(
                                response.line_total ? parseFloat(response.line_total).toFixed(2) :
                                '0.00'
                            );

                            // ✅ Update Total Quantity (Column 19)
                            $('#total_quantity').text(
                                response.total_quantity ? parseFloat(response.total_quantity).toFixed(
                                    2) : '0.00'
                            );
                        }
                    }
                });

                $('#search').on('keyup', function() {
                    itemsTable.draw();
                });

                $('#page_length').change(function() {
                    itemsTable.page.len($(this).val()).draw();
                });
                $('#group_type_item').on('change', function() {
                    itemsTable.draw();
                });

                $('#start_date, #end_date').on('change', function() {
                    itemsTable.draw();
                });

                $('#sales_emp_name').on('change', function() {
                    itemsTable.draw();
                });

                $('#group_name').on('change', function() {
                    itemsTable.draw();
                });

                $('#sales_segmentation').on('change', function() {
                    itemsTable.draw();
                });

                $('#apple_sales_segmentation').on('change', function() {
                    itemsTable.draw();
                });


            });
            $('#exportExcel').on('click', function() {
                var salesType = $('#group_type_item').val();
                var startDate = $('#start_date').val();
                var endDate = $('#end_date').val();
                var searchItems = $('#search').val();
                var pageLength = $('#page_length').val();

                window.location.href = "{{ url('export-sales-report') }}?group_type_item=" + salesType +
                    "&start_date=" + startDate + "&end_date=" + endDate + "&search=" + searchItems + "&page_length=" +
                    pageLength;
            });
            document.addEventListener('DOMContentLoaded', function() {
                const selectElement = document.getElementById('sales_emp_name');
                if (selectElement) {
                    const firstOption = selectElement.querySelector('option[value=""]');
                    if (firstOption) {
                        function toggleDisabledOption() {
                            if (selectElement.value) {
                                firstOption.disabled = true;
                            } else {
                                firstOption.disabled = false;
                            }
                        }
                        toggleDisabledOption();
                        selectElement.addEventListener('change', toggleDisabledOption);
                    }
                }
            });
        </script>
        <script type="text/javascript">
            $(document).ready(function() {
                $("#sales_emp_name").select2();
                $("#apple_sales_segmentation").select2();
                $("#sales_segmentation").select2();
                $("#group_name").select2();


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
