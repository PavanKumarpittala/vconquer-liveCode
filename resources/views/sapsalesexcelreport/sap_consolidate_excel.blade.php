@extends('layouts.app')
<style>
    .text-right {
        text-align: right;
    }

    .text-left {
        text-align: left;
    }
</style>
<style>
    /* Disable text selection */
    body,
    #branch_table,
    #branch_table * {
        -webkit-user-select: none !important;
        -moz-user-select: none !important;
        -ms-user-select: none !important;
        user-select: none !important;
    }

    /* Disable image dragging */
    img {
        -webkit-user-drag: none;
        pointer-events: none;
    }

    /* Watermark */
    .screen-watermark {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-30deg);
        font-size: 50px;
        font-weight: bold;
        color: rgba(0, 0, 0, 0.08);
        z-index: 99999;
        pointer-events: none;
        white-space: nowrap;
    }

    /* Blur screen */
    .blur-screen {
        filter: blur(10px);
        pointer-events: none;
    }
</style>

@section('content')
    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Consolidate Reports</h5>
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
                                                            <select class="form-control" name="sales_type" id="sales_type">
                                                                        <option value=""> Select Sales Type</option>
                                                                        <option value="Sales Invoice">Sales Invoice</option>
                                                                        <option value="Sales Return">Sales Return</option>
                                                            </select>
                                                    </div> -->
                        <div class="col-md-3">
                            <div class="form-group">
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

                    </div>
                    <div class="row">
                        <!-- <div class="col-md-1"></div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="start_date">Start Date</label>
                                                    <input type="date" class="form-control" id="start_date" name="start_date
                        date" value="{{ date('Y-m-d') }}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="end_date">End Date</label>
                                                    <input type="date" class="form-control" id="end_date" name="end_date
                        date" value="{{ date('Y-m-d') }}" required>
                                                </div>
                                            </div> -->
                        <!-- <div class="col-md-2" style="margin-top: 23px;">
                                                <div>
                                                    <button id="exportExcel" class="btn btn-success">Export to Excel</button>
                                                </div>
                                            </div> -->
                    </div>

                    <div class="row">
                        <div class="col-md-12">


                            <div class="table-responsive">
                                <table id="items_table" class="table table-bordered dataTable no-footer">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Type</th>
                                            <th>Posting Date</th>
                                            <th>Doc Entry</th>
                                            <th>Doc Number</th>
                                            <th>U OldInvNo</th>
                                            <th>Reference No</th>
                                            <th>Card Code</th>
                                            <th>Customer Name</th>
                                            <th>Group Name</th>
                                            <th>Total</th>
                                            <th>Due Date</th>
                                            <th>Pymnt Group</th>
                                            <th>Due Amount</th>
                                            <th>Days Over Due</th>
                                            <th>EMP Over Due Days</th>
                                            <th>EMP Over Due Amount</th>
                                            <th>SalesEmployee</th>
                                            <th>Department</th>
                                            <th>Name</th>
                                            <th>Balance</th>
                                            <th>Group Code</th>
                                            <th>Branch</th>
                                            <th>created_at</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th colspan="10" style="text-align:right;">Total:</th>
                                            <th id="Total_Sum" class="text-right"></th> <!-- Total -->
                                            <th></th> <!-- Due Date -->
                                            <th></th> <!-- Pymnt Group -->
                                            <th id="total_due_amount" class="text-right"></th> <!-- Due Amount -->
                                            <th></th> <!-- Days Over Due -->
                                            <th></th> <!-- EMP Over Due Days -->
                                            <th id="total_emp_over_due_amount" class="text-right"></th> <!-- EMP Over Due Amount -->
                                            <th colspan="6"></th>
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
                        "url": "{{ url('sap-consolidate-report-json') }}",
                        "type": "GET",
                        "data": function(d) {
                            d.search = $('#search').val();
                            d.sales_type = $('#sales_type').val();
                            d.length = $('#page_length').val();
                            d.start_date = $('#start_date').val();
                            d.end_date = $('#end_date').val();
                            d.sales_emp_name = $('#sales_emp_name').val();
                        }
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
                            "data": "PostingDate",
                            "name": "PostingDate",
                            "defaultContent": '-'
                        },
                        {
                            "data": "DocEntry",
                            "name": "DocEntry",
                            "defaultContent": '-'
                        },
                        {
                            "data": "DocNum",
                            "name": "DocNum",
                            "defaultContent": '-'
                        },
                        {
                            "data": "U_OldInvNo",
                            "name": "U_OldInvNo",
                            "defaultContent": '-'
                        },
                        {
                            "data": "Reference_No",
                            "name": "Reference_No",
                            "defaultContent": '-'
                        },
                        {
                            "data": "CardCode",
                            "name": "CardCode",
                            "defaultContent": '-'
                        },
                        {
                            "data": "sap_customer_name",
                            "name": "sap_customer_name",
                            "defaultContent": '-'
                        },
                        {
                            "data": "Group_Name",
                            "name": "Group_Name",
                            "defaultContent": '-'
                        },
                        {
                            "data": "Total",
                            "name": "Total",
                            "defaultContent": '-'
                        }, // moved before DueDate
                        {
                            "data": "DueDate",
                            "name": "DueDate",
                            "defaultContent": '-'
                        },
                        {
                            "data": "PymntGroup",
                            "name": "PymntGroup",
                            "defaultContent": '-'
                        },
                        {
                            "data": "DueAmount",
                            "name": "DueAmount",
                            "defaultContent": '-'
                        },
                        {
                            "data": "Days_Over_Due",
                            "name": "Days_Over_Due",
                            "defaultContent": '-'
                        },
                        {
                            "data": "EMP_Over_Due_Days",
                            "name": "EMP_Over_Due_Days",
                            "defaultContent": '-'
                        },
                        {
                            "data": "EMP_Over_Due_Amount",
                            "name": "EMP_Over_Due_Amount",
                            "defaultContent": '-'
                        },
                        {
                            "data": "SalesEmployee",
                            "name": "SalesEmployee",
                            "defaultContent": '-'
                        },
                        {
                            "data": "Department",
                            "name": "Department",
                            "defaultContent": '-'
                        },
                        {
                            "data": "Name",
                            "name": "Name",
                            "defaultContent": '-'
                        },
                        {
                            "data": "Balance",
                            "name": "Balance",
                            "defaultContent": '-'
                        },
                        {
                            "data": "GroupCode",
                            "name": "GroupCode",
                            "defaultContent": '-'
                        },
                        {
                            "data": "Branch",
                            "name": "Branch",
                            "defaultContent": '-'
                        },
                        {
                            "data": "created_at",
                            "name": "created_at",
                            "defaultContent": '-'
                        }
                    ],
                    "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                        var page = this.api().page.info().page;
                        var length = this.api().page.info().length;
                        var index = (page * length + (iDisplayIndex + 1));
                        $('td:eq(0)', nRow).html(index);
                    },
                    "drawCallback": function(settings) {
                        var response = settings.json;
                        if (response) {
                            $('#Total_Sum').text(parseFloat(response.line_total || 0).toFixed(2));
                            $('#total_due_amount').text(parseFloat(response.line_due_total || 0).toFixed(
                                2));
                            $('#total_emp_over_due_amount').text(parseFloat(response
                                .line_emp_over_due_amount || 0).toFixed(2));
                        }
                    }
                });


                $('#search').on('keyup', function() {
                    itemsTable.draw();
                });

                $('#page_length').change(function() {
                    itemsTable.page.len($(this).val()).draw();
                });
                $('#sales_type').on('change', function() {
                    itemsTable.draw();
                });
                $('#start_date, #end_date').on('change', function() {
                    itemsTable.draw();
                });

                $('#sales_emp_name').on('change', function() {
                    itemsTable.draw();
                });

            });
            $('#exportExcel').on('click', function() {
                var salesType = $('#sales_type').val();
                var startDate = $('#start_date').val();
                var endDate = $('#end_date').val();
                var searchItems = $('#search').val();
                var pageLength = $('#page_length').val();

                window.location.href = "{{ url('export-consolidate-report') }}?sales_type=" + salesType +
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

        <script>
            $(document).ready(function() {

                // ===================================
                // Disable Right Click
                // ===================================
                $(document).on('contextmenu', function(e) {
                    e.preventDefault();
                    return false;
                });

                // ===================================
                // Disable Copy / Cut / Paste
                // ===================================
                $(document).on('copy cut paste', function(e) {
                    e.preventDefault();

                    toastr.warning('Copy is disabled');
                    return false;
                });

                // ===================================
                // Disable Text Selection
                // ===================================
                $(document).on('selectstart', function(e) {
                    e.preventDefault();
                    return false;
                });

                // ===================================
                // Disable Dragging
                // ===================================
                $(document).on('dragstart', function(e) {
                    e.preventDefault();
                    return false;
                });

                // ===================================
                // Disable Keyboard Shortcuts
                // ===================================
                $(document).keydown(function(e) {

                    // F12
                    if (e.keyCode === 123) {
                        e.preventDefault();
                        return false;
                    }

                    // Ctrl + key combinations
                    if (e.ctrlKey) {

                        // Ctrl+C, U, S, P, A, X
                        if ([67, 85, 83, 80, 65, 88].includes(e.keyCode)) {
                            e.preventDefault();
                            return false;
                        }

                        // Ctrl+Shift+I/J/C/K
                        if (
                            e.shiftKey && [73, 74, 67, 75].includes(e.keyCode)
                        ) {
                            e.preventDefault();
                            return false;
                        }
                    }

                    // CMD key (Mac)
                    if (e.metaKey) {
                        e.preventDefault();
                        return false;
                    }
                });

                // ===================================
                // Detect Developer Tools
                // ===================================
                let devtoolsOpen = false;

                setInterval(function() {

                    let widthThreshold =
                        window.outerWidth - window.innerWidth > 250;

                    let heightThreshold =
                        window.outerHeight - window.innerHeight > 250;

                    if (widthThreshold || heightThreshold) {

                        if (!devtoolsOpen) {

                            devtoolsOpen = true;

                            $('body').css({
                                'filter': 'blur(15px)',
                                'pointer-events': 'none'
                            });

                            toastr.error(
                                'Developer tools are not allowed'
                            );
                        }

                    } else {

                        devtoolsOpen = false;

                        $('body').css({
                            'filter': 'none',
                            'pointer-events': 'auto'
                        });
                    }

                }, 1000);

                // ===================================
                // Blur Screen On Tab Switch
                // ===================================
                document.addEventListener(
                    "visibilitychange",
                    function() {

                        if (document.hidden) {

                            $('body').css({
                                'filter': 'blur(15px)'
                            });

                        } else {

                            $('body').css({
                                'filter': 'none'
                            });
                        }
                    }
                );

                // ===================================
                // Disable Print Screen (Windows)
                // ===================================
                $(document).keyup(function(e) {

                    if (e.key === 'PrintScreen') {

                        navigator.clipboard.writeText('');

                        toastr.warning(
                            'Screenshot is restricted'
                        );
                    }
                });

            });
        </script>
    @endpush
