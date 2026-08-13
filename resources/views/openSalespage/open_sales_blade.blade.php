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
                <h5 class="card-title">Open Sales Orders</h5>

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
                            <select class="form-control select2-checkbox" name="sales_emp_name[]" id="sales_emp_name"
                                multiple>
                                <option value="">Select SalesEmpName</option>
                                @foreach ($saleEmpNames as $saleemp)
                                    <option value="{{ $saleemp->name }}">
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
                                        <th>DocEntry</th>
                                        <th>DocNum</th>
                                        <th>DocDate</th>
                                        <th>CardCode</th>
                                        <th>CardName</th>
                                        <th>CustomerRefNo</th>
                                        <th>DocTotal</th>
                                        <th>DocStatus</th>
                                        <th>Canceled</th>
                                        <th>SlpCode</th>
                                        <th>SalesEmployeeName</th>
                                        <th>BranchName</th>
                                        <th>NetTax</th>
                                        <th>NetAmount</th>
                                        <th>Remarks</th>
                                        <th>DocDueDate</th>
                                        <th>CreateDate</th>
                                        <th>UpdateDate</th>
                                    </tr>
                                </thead>

                                <tfoot>
                                    <tr>
                                        <th colspan="7" class="text-right">Grand Total :</th>
                                        <th class="text-right" id="grand_total_footer">0.00</th>
                                        <th colspan="5"></th>
                                        <th class="text-right" id="netax_total_footer">0.00</th>
                                        <th class="text-right" id="netamount_total_footer">0.00</th>
                                        <th colspan="3"></th>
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
            if (userRole === 1 || userRole === 8 || userName === 'B. Ravi-AMP' || userName === 'PVS Nehru-AMP') {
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
                    "url": "{{ url('open-sales-reportsjson') }}",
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
                        "data": "DocEntry",
                        "defaultContent": '-'
                    },
                    {
                        "data": "DocNum",
                        "defaultContent": '-'
                    },

                    {
                        "data": "DocDate",
                        "defaultContent": '-',
                        "render": function(data) {
                            if (!data) return '-';
                            let date = new Date(data);
                            return date.toLocaleDateString('en-GB');
                        }
                    },

                    {
                        "data": "CardCode",
                        "defaultContent": '-'
                    },
                    {
                        "data": "CardName",
                        "defaultContent": '-'
                    },
                    {
                        "data": "CustomerRefNo",
                        "defaultContent": '-'
                    },
                    {
                        data: "DocTotal",
                        className: "text-end",
                        render: function(data) {
                            if (!data) return "-";

                            let value = parseFloat(data).toFixed(2);
                            return indian_number_format(value);
                        }
                    },

                    {
                        data: "DocStatus",
                        defaultContent: "-",
                        className: "text-center align-middle"
                    },
                    {
                        data: "Canceled",
                        defaultContent: "-",
                        className: "text-center align-middle"
                    },
                    {
                        data: "SlpCode",
                        defaultContent: "-",
                        className: "text-center align-middle"
                    },

                    {
                        "data": "SalesEmployeeName",
                        "defaultContent": '-'
                    },

                    {
                        "data": "BranchName",
                        "defaultContent": '-'
                    },

                    {
                        data: "NetTax",
                        className: "text-end",
                        render: function(data) {
                            if (!data) return "-";

                            let value = parseFloat(data).toFixed(2);
                            return indian_number_format(value);
                        }
                    },

                    {
                        data: "NetAmount",
                        className: "text-end",
                        render: function(data) {
                            if (!data) return "-";

                            let value = parseFloat(data).toFixed(2);
                            return indian_number_format(value);
                        }
                    },

                    {
                        "data": "Remarks",
                        "defaultContent": '-'
                    },

                    {
                        "data": "DocDueDate",
                        "defaultContent": '-',
                        "render": function(data) {
                            if (!data) return '-';
                            let date = new Date(data);
                            return date.toLocaleDateString('en-GB');
                        }
                    },

                    {
                        "data": "CreateDate",
                        "defaultContent": '-',
                        "render": function(data) {
                            if (!data) return '-';
                            let date = new Date(data);
                            return date.toLocaleDateString('en-GB');
                        }
                    },

                    {
                        "data": "UpdateDate",
                        "defaultContent": '-',
                        "render": function(data) {
                            if (!data) return '-';
                            let date = new Date(data);
                            return date.toLocaleDateString('en-GB');
                        }
                    },
                ],

                // Row counter
                "fnRowCallback": function(nRow, aData, iDisplayIndex) {
                    var page = this.api().page.info().page;
                    var length = this.api().page.info().length;
                    var index = (page * length + (iDisplayIndex + 1));
                    $('td:eq(0)', nRow).html(index);
                },

                // ====== UPDATE GRAND TOTAL IN FOOTER ======
                "drawCallback": function(settings) {
                    let api = this.api();
                    let json = api.ajax.json();

                    let formatNum = function(num) {
                        if (!num || isNaN(num)) return "0.00";
                        return Number(num).toLocaleString("en-IN", {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                    };

                    if (json && json.totals) {
                        $("#grand_total_footer").text(formatNum(json.totals.grandTotal));
                        $("#netax_total_footer").text(formatNum(json.totals.totalNetTax));
                        $("#netamount_total_footer").text(formatNum(json.totals.totalNetAmount));
                    } else {
                        $("#grand_total_footer, #netax_total_footer, #netamount_total_footer")
                            .text("0.00");
                    }
                }

            });

            // Filters
            $('#search').on('keyup', function() {
                itemsTable.draw();
            });

            $('#page_length').change(function() {
                itemsTable.page.len($(this).val()).draw();
            });

            $('#sales_emp_name, #start_date, #end_date').on('change', function() {
                itemsTable.draw();
            });

            // Select2 Checkboxes
            $("#sales_emp_name").select2({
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
            $("#sales_emp_name").on("select2:select select2:unselect", function() {
                let values = $(this).val() || [];
                $(this).next('.select2-container').find("input[type='checkbox']").each(function(index) {
                    let optionVal = $(this).parent().text().trim();
                    $(this).prop("checked", values.includes(optionVal));
                });
            });

        });

        function indian_number_format(num) {
            num = num.toString();

            let parts = num.split(".");
            let integer = parts[0];
            let decimal = parts.length > 1 ? "." + parts[1] : "";

            let lastThree = integer.substring(integer.length - 3);
            let otherNumbers = integer.substring(0, integer.length - 3);
            if (otherNumbers !== "") {
                lastThree = "," + lastThree;
            }

            return otherNumbers.replace(/\B(?=(\d{2})+(?!\d))/g, ",") + lastThree + decimal;
        }
    </script>
@endpush
