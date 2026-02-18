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
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    {{-- <label for="domain_update">Status:</label> --}}
                                    <select class="form-control" name="status" id="status"
                                        data-live-search="true">
                                        <option selected value="">Select Status</option>
                                        @foreach ($sstatuses as $status)
                                            <option value="{{ $status->id }}">{{ $status->name }}</option>
                                        @endForeach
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
                                                {{-- <th>Approval</th> --}}
                                                <th>CardName</th>
                                                <th>SalesOrderDate</th>
                                                <th>DocTotal</th>
                                                <th>Status</th>
                                                <th>ViewPdf</th>
                                                <th>Attachements</th>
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

<!-- Edit -->
<div class="modal fade" id="update_order">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Update Order</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                <form id="update_orders" action="javascript:void(0)" method="POST">
                    {{ csrf_field() }}
                    <input type="hidden" name="saleorder_hidden" id="saleorder_hidden">
                    <div class="form-group">
                        <label for="update_order_status" class="required">Order Status:</label>
                        <select name="update_order_status" id="update_order_status" class="form-control">
                            <option value="" disabled selected>Select Status</option>
                            <option value="1">UN APPROVED</option>
                            <option value="2">APPROVED</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" name="button">Submit</button>
                </form>
            </div>

            <!-- Modal footer -->
            {{-- <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div> --}}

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
                    "url": public_path + '/saleorders-approval-json',
                    "type": "GET",
                    "data": function(d) {
                        return $.extend({}, d, {
                            'branch_count': $('#branch_count').val() || '',
                            "search_quotation": $('#search_quotation').val() || '',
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
                    // {
                    //     "data": "id",
                    //     "name" : "id",
                    //     "defaultContent": '-'
                    // },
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
                        "data": "approval_status",
                        "name": "approval_status",
                        "defaultContent": '-'
                    },
                    {
                        "data": "-",
                        "name": "-",
                        "defaultContent": ''
                    },
                    {
                        "data" : "attachements",
                        "defaultContent":"-",
                        "render": function (data, type, row) {
                                if (data && data.trim() !== '') {
                                    return '<a class="btn btn-primary" href="' + data + '" target="_blank">View Attachment</a>';
                                } else {
                                    return '-';
                                }
                            }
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


                    // var action1 = '<td class=""><button type="button" class="btn btn-success" data-toggle="modal" data-target="#update_order" title="Edit" onclick="appendOrderId(' + aData['id'] + ');">Approval</button></td>';
                    // $('td:eq(3)', nRow).html(action1);


                    //$('td:eq(0)', nRow).html(elink);
                   // $('td:eq(0)', nRow).html(link);

                    var quoteNo  = aData['id'].toString().padStart(6, '0');
                    var link = ` <a href="${public_path}/saleorder-approvals/${aData['id']}">${aData['salesorder_no_prefix']}</a>`;

                    // $('td:eq(1)', nRow).html(aData['salesorder_no_prefix']);


                    $('td:eq(1)', nRow).html(link);

                    var status_order = '';

                    if (aData['approval_status'] === 0 || aData['approval_status'] === undefined) {
                            status_order = '<label class="badge badge-secondary">UNKNOWN STATUS</label>';
                        } else if (aData['approval_status'] == 1) {
                            status_order = '<label class="badge badge-danger">UNAPPROVED</label>';
                        } else if (aData['approval_status'] == 2) {
                            status_order = '<label class="badge badge-success">APPROVED</label>';
                        }

                    $('td:eq(6)', nRow).html(status_order);


                    var viewpdf = `<a class="btn btn-warning" href="${public_path}/saleorder/${aData['id']}/saleorder_${aData['id']}.pdf" target="_blank">
                                        View PDF
                                    </a>`;
                    $('td:eq(7)', nRow).html(viewpdf);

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


            $('#branch_count').change(function() {
                BranchListTable.page.len($('#branch_count').val()).draw();
            });


            $("#update_orders").validate({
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
                        url: public_path + '/update_order_status',
                        method: 'post',
                        data: new FormData($("#update_orders")[0]),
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

        function appendOrderId(id)
        {
         $('#saleorder_hidden').val(id);

            $.ajax({
                    url:public_path + '/get_order_status/'+id,
                    method:'get',
                    dataType:'json',
                    cache: false,
                    processData:false,
                    contentType:false,
                    success:function(result){
                       if(result.success==1){
                        $('#update_order_status').val(result.saleorder.status_id);

                       }else{
                          swal("Error", result.message, "warning");
                       }
                    },
                    error: function(error){
                       if(error){
                            var error_status = error.responseText;
                            alert(error_status.message) ;
                       }
                    }
              });
        }
    </script>


@endpush
