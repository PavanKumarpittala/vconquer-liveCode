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
                <h5 class="card-title">Top and Bottom Line Reports</h5>
                <div class="row">
                    <div class="row cust_data_form">
                        <div class="col-md-1">
                            <div class="form-group">
                                <select class="form-control" style="width: 100%;" id="page_length">
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                    <option value="10000">All</option>
                                    <!-- <option value="1000000">All</option> -->
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 margin pull-right no-m-top">
                            <div class="input-group">
                                <input type="text" class="form-control" id="search" placeholder="Search by  name...">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="start_date">Start Date</label>
                                <input type="date" class="form-control" id="start_date"
                                    name="start_date
                                        date"
                                    value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="end_date">End Date</label>
                                <input type="date" class="form-control" id="end_date"
                                    name="end_date
                                        date" value="{{ date('Y-m-d') }}"
                                    required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                {{-- <select class="form-control" name="sales_emp_name" id="sales_emp_name"
                                    data-live-search="true"> --}}
                                <select class="form-control select2-checkbox" name="sales_emp_name[]" id="sales_emp_name"
                                    multiple>
                                    <option value="">Select SalesEmpName</option>

                                    @foreach ($saleEmpNames as $saleemp)
                                        <option value="{{ $saleemp->name }}"
                                            {{ $saleemp->name == $selectedEmpName ? 'selected' : '' }}>
                                            {{ $saleemp->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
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
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table id="items_table" class="table dataTable no-footer">
                            <thead>
                                <tr>
                                    <th>S.NO</th>
                                    <th>TYPE</th>
                                    <th>WHSCODE</th>

                                    <th>DOCNO</th>
                                    <th>DOCDATE</th>
                                    <th>CUSTOMER CODE</th>
                                    <th>CUSTOMER NAME</th>
                                    <th>CUSTOMER GRPNAME</th>
                                    <th>ITEM CRT PRICE</th>
                                    <th>ITEM CRT VALUE</th>
                                    <th>SALES HEAD</th>
                                    <th>SLPNAME</th>
                                    <th>NAME</th>
                                    <th>DEPARTMENT</th>
                                    <th>FREIHGT</th>
                                    <th>U_COURIER</th>
                                    <th>CRT CLIM AMOUNT</th>
                                    <th>COMISSION</th>
                                    <th>CRT CLIMAMOUNT</th>
                                    <th>NUMATCARD</th>
                                    <th>ITEMPROPERTY</th>
                                    <th>ITMSGRPNAM</th>
                                    <th>ITEMCODE</th>
                                    <th>DSCRIPTION</th>
                                    <th>QUANTITY</th>
                                    <th>PRICE</th>
                                    <th>LINETOTAL</th>
                                    <th>Eup Price</th>
                                    <th>Cogs Amount</th>
                                    <th>Gross Profit</th>
                                    <th>DiscountPrcnt</th>
                                    <th>Backend Value 2.7%</th>
                                    <th>Backend Value 2%</th>
                                    <th>Ncr Backend 3%</th>
                                    <th>Impetus Backend 3%</th>
                                    <th>Developer Backend 3%</th>
                                    <th>Final Gp</th>
                                </tr>
                            </thead>

                            <tfoot>
                                <tr id="totals_row">
                                    <th colspan="12" style="text-align:right;">Total:</th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th id="total_quantity">0.00</th>
                                    <th></th>

                                    <th id="line_total">0.00</th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th id="final_gp_total">0.00</th>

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
                    "url": "{{ url('top_bottom_reports') }}",
                    "type": "GET",
                    "data": function(d) {
                        d.search = $('#search').val();
                        d.length = $('#page_length').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                        d.sales_emp_name = $('#sales_emp_name').val();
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
                        "data": "Type",
                        "name": "Type",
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
                        "data": "customer_grpname",
                        "name": "customer_grpname",
                        "defaultContent": '-'
                    },
                    {
                        "data": "item_crt_price",
                        "name": "item_crt_price",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (data == null || data === '') return '-';
                            return parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        "data": "item_crt_value",
                        "name": "item_crt_value",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (data == null || data === '') return '-';
                            return parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        "data": "sales_head",
                        "name": "sales_head",
                        "defaultContent": '-'
                    },
                    {
                        "data": "SlpName",
                        "name": "SlpName",
                        "defaultContent": '-'
                    },

                    {
                        "data": "name",
                        "name": "name",
                        "defaultContent": '-'
                    },
                    {
                        "data": "department",
                        "name": "department",
                        "defaultContent": '-'
                    },
                    {
                        "data": "freihgt",
                        "name": "freihgt",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (data == null || data === '') return '-';
                            return parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        "data": "U_Courier",
                        "name": "U_Courier",
                        "defaultContent": '-'
                    },
                    {
                        "data": "crt_clim_amount",
                        "name": "crt_clim_amount",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (data == null || data === '') return '-';
                            return parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        "data": "comission",
                        "name": "comission",
                        "defaultContent": '-'
                    },
                    {
                        "data": "CRT_ClimAmount",
                        "name": "CRT_ClimAmount",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (data == null || data === '') return '-';
                            return parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        "data": "NumAtCard",
                        "name": "NumAtCard",
                        "defaultContent": '-'
                    },
                    {
                        "data": "ItemProperty",
                        "name": "ItemProperty",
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
                        "data": "price",
                        "name": "price",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (data == null || data === '') return '-';
                            return parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        "data": "LineTotal",
                        "name": "LineTotal",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (data == null || data === '') return '-';
                            return parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        "data": "eup_price",
                        "name": "eup_price",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (data == null || data === '') return '-';
                            return parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        "data": "cogs_amount",
                        "name": "cogs_amount",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (data == null || data === '') return '-';
                            return parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        "data": "GrssProfit",
                        "name": "GrssProfit",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (data == null || data === '') return '-';
                            return parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        "data": "DiscPrcnt",
                        "name": "DiscPrcnt",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (data == null || data === '') return '-';
                            return parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        "data": "backend_value_2_7",
                        "name": "backend_value_2_7",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (data == null || data === '') return '-';
                            return parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        "data": "backend_value_2%",
                        "name": "backend_value_2%",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (data == null || data === '') return '-';
                            return parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        "data": "ncr_backend_3%",
                        "name": "ncr_backend_3%",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (data == null || data === '') return '-';
                            return parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        "data": "iMpetus_Backend_3%",
                        "name": "iMpetus_Backend_3%",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (data == null || data === '') return '-';
                            return parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        "data": "Developer_Backend_3%",
                        "name": "Developer_Backend_3%",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (data == null || data === '') return '-';
                            return parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        "data": "Final_GP",
                        "name": "Final_GP",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (data == null || data === '') return '-';
                            return parseFloat(data).toFixed(2);
                        }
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
                    console.log(response);

                    if (response) {
                        $('#line_total').text(
                            response.line_total ?
                            Number(response.line_total).toLocaleString('en-IN', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }) :
                            '0.00'
                        );
                        $('#total_quantity').text(
                            response.total_quantity ?
                            Number(response.total_quantity).toLocaleString('en-IN', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }) :
                            '0.00'
                        );
                        $('#top_line_sum').text(
                            response.top_line_sum ?
                            Number(response.top_line_sum).toLocaleString('en-IN', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }) :
                            '0.00'
                        );
                        $('#bottom_line_sum').text(
                            response.bottom_line_sum ?
                            Number(response.bottom_line_sum).toLocaleString('en-IN', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }) :
                            '0.00'
                        );

                        $('#final_gp_total').text(
                            response.final_gp_total ?
                            Number(response.final_gp_total).toLocaleString('en-IN', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }) :
                            '0.00'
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

            $('#start_date, #end_date').on('change', function() {
                itemsTable.draw();
            });

            $('#sales_emp_name').on('change', function() {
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
            $("#sales_segmentation").select2();
            $("#apple_sales_segmentation").select2();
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
