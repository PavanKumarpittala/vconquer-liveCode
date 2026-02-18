@extends('layouts.app')
@section('content')
    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Sales Orders Reports</h4>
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
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    {{-- <label for="domain_update">Status:</label> --}}
                                    <select class="form-control" name="status" id="status"
                                        data-live-search="true">
                                        <option selected value="">Select Status</option>
                                        @foreach ($salesStatues as $status)
                                            <option value="{{ $status->id }}">{{ $status->name }}</option>
                                        @endForeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3 margin pull-right no-m-top">

                                <div class="input-group">
                                    <input type="text" class="form-control no-border-right" id="search_quotation"
                                        placeholder="Search...">
                                </div>
                            </div>
                            <div class="col-md-3 margin pull-right no-m-top">
                                <div class="input-group">
                                    <input type="date" class="form-control no-border-right" id="from_date" placeholder="From Date">
                                </div>
                            </div>

                            <div class="col-md-3 margin pull-right no-m-top">
                                <div class="input-group">
                                    <input type="date" class="form-control no-border-right" id="to_date" placeholder="To Date">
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
                                                <th>DocTotal</th>
                                                <th>Status</th>
                                                <th>Approval Draft Doc No</th>
                                                <th>Approval Draft Doc Entry</th>
                                                <th>Sap Doc No</th>
                                                <th>Sap Doc Entry</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>

                            </div>
                        </div>

                    </div> <!-- MainContent Col-12 -->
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
            if (userRole === 1) {
                buttons = [
                    {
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
                "ordering": false,
                "ajax": {
                    "url": public_path + '/sales-reports-json',
                    "type": "GET",
                    "data": function(d) {
                        return $.extend({}, d, {
                            'branch_count': $('#branch_count').val() || '',
                            "search_quotation": $('#search_quotation').val() || '',
                            "status": $('#status').val() || '',
                            "from_date": $('#from_date').val() || '',
                             "to_date": $('#to_date').val() || ''
                        });
                    },
                    "beforeSend": function() {
                        $('.loading-spinner').show();
                    },
                    "complete": function() {
                        $('.loading-spinner').hide();
                    }
                },
                "columns": [
                    {
                        "data": "id",
                        "name": "id",
                        "defaultContent": '-'
                    },
                    {
                        "data": "id",
                        "name": "id",
                        "defaultContent": '-'
                    },
                    {
                        "data": "customer_code",
                        "name": "customer_code",
                        "defaultContent": '-'
                    },
                    {
                        "data": "customer_commonname",
                        "name": "customer_commonname",
                        "defaultContent": '-'
                    },
                    {
                        "data": "created_at",
                        "name": "created_at",
                        "defaultContent": '-'
                    },
                    {
                        "data": "total_amount",
                        "name": "total_amount",
                        "defaultContent": '-'
                    },
                    {
                        "data": "status_id",
                        "name": "status_id",
                        "defaultContent": '-'
                    },

                    {
                        "data": "approval_draft_docnum",
                        "name": "approval_draft_docnum",
                        "defaultContent": '-'
                    },
                    {
                        "data": "approval_draft_docentry",
                        "name": "approval_draft_docentry",
                        "defaultContent": '-'
                    },
                    {
                        "data": "sap_doc_number",
                        "name": "sap_doc_number",
                        "defaultContent": '-'
                    },
                    {
                        "data": "sap_doc_entry",
                        "name": "sap_doc_entry",
                        "defaultContent": '-'
                    },

                ],
                "order": [
                    [1, "asc"]
                ],
                "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                    var page = this.fnPagingInfo().iPage;
                    var length = this.fnPagingInfo().iLength;
                    var index = (page * length + (iDisplayIndex + 1));

                   var elink = ` <a href="${public_path}/edit-quotation/${aData['id']}" class="btn btn-warning btn-sm">Edit</a> `;
                    var quoteNo  = aData['id'].toString().padStart(6, '0');
                    var link = ` <a href="${public_path}/saleorder/${aData['id']}">SO-${quoteNo}</a>`;


                    var quoteNo = aData['id'].toString().padStart(6, '0');
                        var salesOrderNo = aData['salesorder_no_prefix'];

                        $('td:eq(1)', nRow).html(salesOrderNo);

                    var status_order = '';

                        if (aData['status_id'] == 1) {
                            status_order = '<label class="badge badge-info">Open</label>';
                        } else if (aData['status_id'] == 2) { // Close
                            status_order = '<label class="badge badge-danger">Close</label>';
                        }
                        $('td:eq(6)', nRow).html(status_order);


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

            $('#from_date').on('keyup', function() {
                BranchListTable.draw();
            });
            $('#to_date').on('keyup', function() {
                BranchListTable.draw();
            });

            $('#status').change(function() {
                BranchListTable.draw();
            });

            $('#branch_count').change(function() {
                BranchListTable.page.len($('#branch_count').val()).draw();
            });



        });


    </script>


@endpush
