@extends('layouts.app')
@section('content')
    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">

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

                            <div class="col-md-3 margin pull-right no-m-top">

                                <div class="input-group">
                                    <input type="text" class="form-control no-border-right" id="search_quotation"
                                        placeholder="Search...">
                                </div>
                            </div>


                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="start_date">Start Date</label>
                                    <input type="date" class="form-control" id="start_date"
                                        name="start_date
                                    date">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="end_date">End Date</label>
                                    <input type="date" class="form-control" id="end_date"
                                        name="end_date
                                    date">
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
                                                <th style="width: 30%; padding: 5px;">Customer Name</th>
                                                <th style="width: 5%; padding: 5px;">Item Id</th>
                                                <th style="width: 5%; padding: 5px;">Item Number</th>
                                                <th style="width: 5%; padding: 5px;">Item Group</th>
                                                <th style="width: 5%; padding: 5px;">Item Property</th>
                                                <th style="width: 35%; padding: 5px;">Item Description</th>
                                                <th style="width: 5%; padding: 5px;">Week1</th>
                                                <th style="width: 5%; padding: 5px;">Week2</th>
                                                <th style="width: 5%; padding: 5px;">Week3</th>
                                                <th style="width: 5%; padding: 5px;">Week4</th>
                                                <th style="width: 5%; padding: 5px;">Week5</th>
                                                <th style="width: 5%; padding: 5px;">Total Quantity</th>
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
                "scrollY": '260px',
                "scrollX": true,
                "scrollCollapse": true,
                "serverSide": true,
                "buttons": buttons,
                "processing": true,
                "bRetrieve": true,
                "paging": true,
                "ordering": false,
                "ajax": {
                    "url": public_path + '/opportunity-reports-json',
                    "type": "GET",
                    "data": function(d) {
                        return $.extend({}, d, {
                            'branch_count': $('#branch_count').val() || '',
                            "search_quotation": $('#search_quotation').val() || '',
                            "sales_emp_name": $('#sales_emp_name').val() || '',
                            "status": $('#status').val() || '',
                            "start_date": $('#start_date').val() || '',
                            "end_date": $('#end_date').val() || '',
                            "filter_status": $('#filter_status').val() || ''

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
                        "data": "customer_commonname",
                        "name": "customer_commonname",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (data) {

                                const maxLength = 50;
                                const regex = new RegExp(`.{1,${maxLength}}`, 'g');
                                const lines = data.match(regex) || [];
                                return lines.map(line => `<div>${line}</div>`).join(
                                    '');
                            }
                            return '';
                        }
                    },
                    {
                        "data": "item_id",
                        "name": "item_id",
                        "defaultContent": '-'
                    },
                    {
                        "data": "item_no",
                        "name": "item_no",
                        "defaultContent": '-'
                    },
                    {
                        "data": "item_groups",
                        "name": "item_groups",
                        "defaultContent": '-'
                    },
                    {
                        "data": "item_property",
                        "name": "item_property",
                        "defaultContent": '-'
                    },
                    {
                        "data": "item_desc",
                        "name": "item_desc",
                        "defaultContent": "-",
                        "render": function(data, type, row) {
                            if (data) {

                                const maxLength = 35;
                                const regex = new RegExp(`.{1,${maxLength}}`, 'g');
                                const lines = data.match(regex) || [];
                                return lines.map(line => `<div>${line}</div>`).join(
                                    '');
                            }
                            return '';
                        }
                    },
                    {
                        "data": "w1",
                        "name": "w1",
                        "defaultContent": "-",
                        "className": "text-end"
                    },
                    {
                        "data": "w2",
                        "name": "w2",
                        "defaultContent": "-",
                        "className": "text-end"
                    },
                    {
                        "data": "w3",
                        "name": "w3",
                        "defaultContent": "-",
                        "className": "text-end"
                    },
                    {
                        "data": "w4",
                        "name": "w4",
                        "defaultContent": "-",
                        "className": "text-end"
                    },
                    {
                        "data": "w5",
                        "name": "w5",
                        "defaultContent": "-",
                        "className": "text-end"
                    },
                    {
                        "data": "total_quantity",
                        "name": "total_quantity",
                        "defaultContent": "-",
                        "className": "text-end"
                    }
                ],
                "order": [
                    [0, "DESC"]
                ],
                "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                    var page = this.fnPagingInfo().iPage;
                    var length = this.fnPagingInfo().iLength;
                    var index = (page * length + (iDisplayIndex + 1));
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

            $('#sales_emp_name').change(function() {
                BranchListTable.draw();
            });

            $('#status').change(function() {
                BranchListTable.draw();
            });

            $('#filter_status').change(function() {
                BranchListTable.draw();
            });

            $('#start_date, #end_date').change(function() {
                BranchListTable.draw();
            });

            $('#branch_count').change(function() {
                BranchListTable.page.len($('#branch_count').val()).draw();
            });

        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#sales_emp_name").select2();
        });
    </script>
@endpush
