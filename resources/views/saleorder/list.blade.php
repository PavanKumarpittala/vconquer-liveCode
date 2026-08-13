@extends('layouts.app')


<style>
    .text-right {
        text-align: right;
    }

    .text-left {
        text-align: left;
    }

    /* ==========================================
       SECURITY STYLE
    ========================================== */

    html,
    body {
        overflow-x: hidden;
    }

    /* Disable selection */
    html,
    body,
    * {
        -webkit-user-select: none !important;
        -moz-user-select: none !important;
        -ms-user-select: none !important;
        user-select: none !important;

        -webkit-touch-callout: none !important;
        -webkit-tap-highlight-color: transparent !important;
    }

    /* Disable drag */
    img,
    a,
    table,
    tr,
    td,
    div,
    span {
        -webkit-user-drag: none !important;
        user-drag: none !important;
        -webkit-touch-callout: none !important;
    }

    /* Disable text highlight */
    ::selection {
        background: transparent !important;
    }

    ::-moz-selection {
        background: transparent !important;
    }

    /* Blur class for screenshot protection */
    .screen-protected {
        filter: blur(20px) !important;
        transition: 0.2s ease;
        pointer-events: none !important;
    }

    /* Disable print completely */
    @media print {

        html,
        body {
            display: none !important;
            visibility: hidden !important;
        }

        * {
            display: none !important;
        }
    }
</style>

@section('content')
    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                @if (Auth::user()->role == 6)
                    <h4 class="card-title">SalesOrders <a href="{{ url('new-sale-order') }}" style="margin-left:800px"
                            type="button" class="btn btn-success btn-sm" id="edit-button"><i class="ti-pencil-alt"></i>
                            &nbsp;New</a></h4>
                @endif
                <div class="row">
                    <div class="col-md-12"> <!-- MainContent Col-12 -->
                        <div class="row cust_data_form">
                            <div class="col-md-1">
                                <div class="form-group">
                                    <select class="form-control" style="width: 100%;" tabindex="-1" aria-hidden="true"
                                        id="branch_count">
                                        <option value="10" selected="selected">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="1000000">All</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    {{-- <label for="domain_update">Status:</label> --}}
                                    <select class="form-control" name="status" id="status" data-live-search="true">
                                        <option value="0">Open</option>
                                        <option value="2">Under Processed</option>
                                        <option value="3">Approved</option>
                                        <option value="4">Closed</option>

                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <select class="form-control" name="sales_emp_name" id="sales_emp_name"
                                        data-live-search="true">
                                        <option selected value="">Select Sales Emp Name</option>
                                        @foreach ($saleEmpNames as $saleemp)
                                            <option value="{{ $saleemp->id }}">{{ $saleemp->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                            <div class="col-md-4 margin pull-right no-m-top">

                                <div class="input-group">
                                    <input type="text" class="form-control no-border-right" id="search_quotation"
                                        placeholder="Search...">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">

                                <div class="loading-spinner" style="display:none;">
                                    <div class="jumping-dots-loader">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table id="branch_table" class="table dataTable no-footer">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>DocNum</th>
                                                <th>CardCode</th>
                                                <th>CardName</th>
                                                <th>SalesOrderDate</th>
                                                <th>Sales Employee Name</th>
                                                <th>DocTotal</th>
                                                <th>Status</th>
                                                <th>ViewPdf</th>
                                                <th>Attachements</th>
                                                <th>Remarks</th>
                                                <th>Approval Draft Doc No</th>
                                                <th>Approval Draft Doc Entry</th>
                                                <th>Sap Doc No</th>
                                                <th>Sap Doc Entry</th>
                                                <th>Sap Sync Errors</th>
                                                <th>Sync To Sap</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                                <th colspan="6" style="text-align:right; font-weight:bold;">
                                                    Total :
                                                </th>
                                                <th id="footerDocTotal"
                                                    style="font-size:18px; font-weight:bold; text-align:right;"></th>
                                                <th colspan="10"></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                            </div>
                        </div>

                    </div> <!-- MainContent Col-12 -->
                </div>
            </div>
        </div>
    </div>

    <!-- Update Sales Employee -->
    <div class="modal fade" id="sales_emp_name_update">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Update Sales Employee</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <form id="update_sales_name" action="javascript:void(0)" method="POST">
                        {{ csrf_field() }}
                        <input type="hidden" name="saleorder_hidden" id="saleorder_hidden">

                        <div class="form-group">
                            <select class="form-control" name="update_sales_emp_name" id="update_sales_emp_name"
                                data-live-search="true">
                                <option selected value="">Select Sales Emp Name</option>
                                @foreach ($saleEmpNames as $saleemp)
                                    <option value="{{ $saleemp->id }}">{{ $saleemp->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary" name="button">Submit</button>
                    </form>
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


            var BranchListTable = $('#branch_table').DataTable({
                "dom": '<"html5buttons"B>tp',
                "bServerSide": true,
                "serverSide": true,
                "buttons": buttons,
                "processing": true,
                "bRetrieve": true,
                "paging": true,
                "ordering": true,
                "ajax": {
                    "url": public_path + '/saleorders-json',
                    "type": "GET",
                    "data": function(d) {
                        return $.extend({}, d, {
                            'branch_count': $('#branch_count').val() || '',
                            "search_quotation": $('#search_quotation').val() || '',
                            "sales_emp_name": $('#sales_emp_name').val() || '',
                            "status": $('#status').val() || ''
                        });
                    },
                    "beforeSend": function() {
                        $('.loading-spinner').show();
                    },
                    "complete": function() {
                        $('.loading-spinner').hide();
                    }
                },
                "columns": [{
                        "data": "id",
                        "name": "id",
                        "defaultContent": '-',
                        orderable: false
                    },
                    {
                        "data": "id",
                        "name": "id",
                        "defaultContent": '-',
                        orderable: false
                    },
                    {
                        "data": "customer_code",
                        "name": "customer_code",
                        "defaultContent": '-',
                        orderable: true
                    },
                    {
                        "data": "customer_commonname",
                        "name": "customer_commonname",
                        "defaultContent": '-',
                        orderable: true
                    },
                    {
                        "data": "created_at",
                        "name": "created_at",
                        "defaultContent": '-',
                        orderable: true
                    },
                    {
                        "data": "sales_emp_name",
                        "name": "sales_emp_name",
                        "defaultContent": '-',
                        orderable: false
                    },
                    {
                        "data": "total_amount",
                        "name": "total_amount",
                        "defaultContent": '-',
                        orderable: true,
                        render: function(data, type, row) {
                            if (!data || isNaN(data)) return '-';
                            return '₹' + indian_number_format(parseFloat(data).toFixed(2));
                        },
                        className: "text-end"
                    },
                    {
                        "data": "approval_status",
                        "name": "approval_status",
                        "defaultContent": '-',
                        orderable: false
                    },
                    {
                        "data": "-",
                        "name": "-",
                        "defaultContent": '',
                        orderable: false
                    },
                    {
                        "data": "attachements",
                        "defaultContent": "-",
                        orderable: false,
                        "render": function(data, type, row) {
                            if (data && data.trim() !== '') {
                                return '<a class="btn btn-primary" href="' + data +
                                    '" target="_blank">View Attachment</a>';
                            } else {
                                return '-';
                            }
                        }
                    },

                    {
                        "data": "remarks",
                        "name": "remarks",
                        "defaultContent": '-',
                        orderable: false
                    },
                    {
                        "data": "approval_draft_docnum",
                        "name": "approval_draft_docnum",
                        "defaultContent": '-',
                        orderable: false
                    },
                    {
                        "data": "approval_draft_docentry",
                        "name": "approval_draft_docentry",
                        "defaultContent": '-',
                        orderable: false
                    },
                    {
                        "data": "sap_doc_number",
                        "name": "sap_doc_number",
                        "defaultContent": '-',
                        orderable: false
                    },
                    {
                        "data": "sap_doc_entry",
                        "name": "sap_doc_entry",
                        "defaultContent": '-',
                        orderable: false
                    },
                    {
                        "data": "sync_errors",
                        "name": "sync_errors",
                        "defaultContent": '-',
                        orderable: false
                    },
                    {
                        "data": "id",
                        "name": "id",
                        "defaultContent": '-',
                        orderable: false
                    },

                ],
                "order": [
                    [4, "DESC"]
                ],
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();

                    var total = api
                        .column(6, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {

                            var x = typeof a === 'string' ?
                                parseFloat(a.replace(/[\₹,]/g, '')) || 0 :
                                parseFloat(a) || 0;

                            var y = typeof b === 'string' ?
                                parseFloat(b.replace(/[\₹,]/g, '')) || 0 :
                                parseFloat(b) || 0;

                            return x + y;
                        }, 0);

                    $('#footerDocTotal').html(
                        '₹' + indian_number_format(total.toFixed(2))
                    );
                },
                "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                    var page = this.fnPagingInfo().iPage;
                    var length = this.fnPagingInfo().iLength;
                    var index = (page * length + (iDisplayIndex + 1));

                    var elink =
                        ` <a href="${public_path}/edit-quotation/${aData['id']}" class="btn btn-warning btn-sm">Edit</a> `;
                    var quoteNo = aData['id'].toString().padStart(6, '0');
                    var link = ` <a href="${public_path}/saleorder/${aData['id']}">SO-${quoteNo}</a>`;

                    //$('td:eq(0)', nRow).html(elink);
                    // $('td:eq(0)', nRow).html(link);

                    var quoteNo = aData['id'].toString().padStart(6, '0');
                    var link =
                        ` <a href="${public_path}/saleorder/${aData['id']}">${aData['salesorder_no_prefix']}</a>`;

                    // $('td:eq(1)', nRow).html(aData['salesorder_no_prefix']);


                    $('td:eq(1)', nRow).html(link);

                    var status_order = '';

                    switch (aData['approval_status']) {
                        case 0:
                            status_order = '<label class="badge badge-info">Open</label>';
                            break;
                        case 2:
                            status_order = '<label class="badge badge-warning">Under Processed</label>';
                            break;
                        case 3:
                            status_order = '<label class="badge badge-success">Approved</label>';
                            break;
                        case 4:
                            status_order = '<label class="badge badge-danger">Closed</label>';
                            break;
                        default:
                            status_order =
                                '<label class="badge badge-dark">Unknown</label>'; // Fallback for unexpected values
                    }

                    $('td:eq(7)', nRow).html(status_order);



                    var viewpdf = `<a class="btn btn-warning" href="${public_path}/saleorder/${aData['id']}/saleorder_${aData['id']}.pdf" target="_blank">
                                        View PDF
                                    </a>`;
                    $('td:eq(8)', nRow).html(viewpdf);

                    if (aData['sync_errors'] && aData['sync_errors'].trim() !== '') {
                        let sync =
                            `
                                <a href="./api/syncorders-to-sap/${aData['id']}" class="btn btn-primary aediticon">Re-Sync-To-Sap</a>`;
                        $('td:eq(16)', nRow).html(sync);
                    } else {
                        $('td:eq(16)', nRow).html('');
                    }

                    //-------------------- 16-06-2025
                    var salesEmpName = aData['sales_emp_name'];
                    if (salesEmpName === '-No Sales Employee-') {
                        if (userRole === 1) {
                            var content = `
                                        <div>${salesEmpName}</div>
                                        <a href="#" style="font-size:12px; color: #007bff;" onclick="event.preventDefault(); appendOrderId(${aData['id']})">
                                            Update Sales Employee
                                        </a>
                                    `;
                            $('td:eq(5)', nRow).html(content);
                        } else {
                            $('td:eq(5)', nRow).html(salesEmpName);
                        }
                    } else {
                        $('td:eq(5)', nRow).html(salesEmpName);
                    }


                }
            });

            $('#branch_table tbody').on('click', 'button.toggle-details', function() {
                var tr = $(this).closest('tr');
                var row = BranchListTable.row(tr);

                if (row.child.isShown()) {
                    row.child.hide();
                    tr.removeClass('shown');
                } else {
                    row.child(format(row.data())).show();
                    tr.addClass('shown');
                }
            });



            $('#search_quotation').on('keyup', function() {
                BranchListTable.draw();
            });



            $('#status').change(function() {
                BranchListTable.draw();
            });


            $('#sales_emp_name').change(function() {
                BranchListTable.draw();
            });


            $('#branch_count').change(function() {
                BranchListTable.page.len($('#branch_count').val()).draw();
            });


            $("#update_sales_name").validate({
                errorClass: "state-error",
                validClass: "state-success",
                errorElement: "em",
                ignore: [],

                /* @validation rules
                ------------------------------------------ */
                rules: {
                    // update_password: {
                    //     required: true,
                    // },
                },
                /* @validation error messages
                ---------------------------------------------- */

                messages: {
                    // update_password: {
                    //     required: 'Please Enter Password'
                    // }

                },
                submitHandler: function(form) {

                    $.ajax({
                        url: public_path + '/update_salesorder_sales_name',
                        method: 'post',
                        data: new FormData($("#update_sales_name")[0]),
                        dataType: 'json',
                        async: false,
                        cache: false,
                        processData: false,
                        contentType: false,
                        success: function(result) {
                            if (result.success == 1) {
                                Swal.fire({
                                    type: 'success',
                                    title: result.message,
                                    showConfirmButton: true,
                                    // timer: 1500
                                });
                                location.reload();
                            } else {
                                swal("Error", result.message, "warning");
                            }
                        },
                        error: function(error) {
                            if (error) {
                                var error_status = error.responseText;
                                alert(error_status.message);
                            }
                        }
                    });

                }
            });

        });

        function appendOrderId(id) {
            $('#saleorder_hidden').val(id);
            $('#sales_emp_name_update').modal('show');
        }

        $(".close").click(function() {
            $("#sales_emp_name_update").modal("hide");
        });



        function indian_number_format(x) {
            x = x.toString();
            let afterPoint = '';
            if (x.indexOf('.') > 0)
                afterPoint = x.substring(x.indexOf('.'));
            x = Math.floor(x);
            x = x.toString();
            let lastThree = x.substring(x.length - 3);
            let otherNumbers = x.substring(0, x.length - 3);
            if (otherNumbers !== '')
                lastThree = ',' + lastThree;
            return otherNumbers.replace(/\B(?=(\d{2})+(?!\d))/g, ",") + lastThree + afterPoint;
        }
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#sales_emp_name").select2();
        });
    </script>

    <script>
        $(document).ready(function() {

            // ==========================================
            // 1. DISABLE RIGHT CLICK
            // Windows + Mac
            // ==========================================
            document.addEventListener('contextmenu', function(e) {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }, true);

            window.oncontextmenu = function() {
                return false;
            };


            // ==========================================
            // 2. DISABLE DRAGGING
            // ==========================================
            document.addEventListener('dragstart', function(e) {
                e.preventDefault();
                return false;
            }, true);

            document.addEventListener('drop', function(e) {
                e.preventDefault();
                return false;
            }, true);

            $('img, a').on('dragstart', function(e) {
                e.preventDefault();
                return false;
            });


            // ==========================================
            // 3. DISABLE PRINT
            // Ctrl + P (Windows)
            // Cmd + P (Mac)
            // ==========================================
            document.addEventListener('keydown', function(e) {

                // Windows CTRL + P
                if (e.ctrlKey && e.key.toLowerCase() === 'p') {
                    e.preventDefault();
                    return false;
                }

                // Mac CMD + P
                if (e.metaKey && e.key.toLowerCase() === 'p') {
                    e.preventDefault();
                    return false;
                }

            });

            // Override print function
            window.print = function() {
                return false;
            };

            // Hide content before print
            window.onbeforeprint = function() {
                document.body.style.display = 'none';
            };

            // Restore after print
            window.onafterprint = function() {
                document.body.style.display = 'block';
            };


            // ==========================================
            // 4. SCREENSHOT BLUR (BEST EFFORT)
            // ==========================================
            function blurScreen() {

                $('body').addClass('screen-protected');

                setTimeout(function() {
                    $('body').removeClass('screen-protected');
                }, 1200);
            }

            document.addEventListener('keydown', function(e) {

                // Windows PrintScreen
                if (e.key === 'PrintScreen') {
                    blurScreen();
                }

                // Windows Snipping Tool
                if (e.ctrlKey && e.shiftKey && e.key.toLowerCase() === 's') {
                    blurScreen();
                }

                // Mac Screenshot:
                // Cmd + Shift + 3
                // Cmd + Shift + 4
                // Cmd + Shift + 5
                if (
                    e.metaKey &&
                    e.shiftKey && ['3', '4', '5'].includes(e.key)
                ) {
                    blurScreen();
                }

            });


            // ==========================================
            // 5. DEVELOPER TOOLS DETECTION
            // Blur screen if devtools open
            // ==========================================
            const threshold = 160;

            setInterval(function() {

                if (
                    window.outerWidth - window.innerWidth > threshold ||
                    window.outerHeight - window.innerHeight > threshold
                ) {

                    $('body').addClass('screen-protected');

                } else {

                    $('body').removeClass('screen-protected');
                }

            }, 500);


            // ==========================================
            // 6. DISABLE KEY SHORTCUTS
            // ==========================================
            document.addEventListener('keydown', function(e) {

                // F12
                if (e.keyCode === 123) {
                    e.preventDefault();
                    return false;
                }

                // Ctrl+Shift+I
                if (e.ctrlKey && e.shiftKey && e.key.toLowerCase() === 'i') {
                    e.preventDefault();
                    return false;
                }

                // Ctrl+Shift+J
                if (e.ctrlKey && e.shiftKey && e.key.toLowerCase() === 'j') {
                    e.preventDefault();
                    return false;
                }

                // Ctrl+U
                if (e.ctrlKey && e.key.toLowerCase() === 'u') {
                    e.preventDefault();
                    return false;
                }

                // Mac Cmd+Option+I
                if (e.metaKey && e.altKey && e.key.toLowerCase() === 'i') {
                    e.preventDefault();
                    return false;
                }

            });

        });
    </script>
@endpush
