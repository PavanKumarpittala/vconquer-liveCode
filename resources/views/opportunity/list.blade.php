@extends('layouts.app')
@section('content')
    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Opportunities <a href="{{ url('new-opportunity') }}" style="margin-left:800px"
                        type="button" class="btn btn-success btn-sm" id="edit-button"><i class="ti-pencil-alt"></i>
                        &nbsp;New</a></h4>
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
                            <div class="col-md-2">
                                <div class="form-group">
                                    {{-- <label for="domain_update">Status:</label> --}}
                                    <select class="form-control" name="status" id="status" data-live-search="true">
                                        <option selected value="">Select Status</option>
                                        @foreach ($qstatuses as $status)
                                            <option value="{{ $status->id }}">{{ $status->name }}</option>
                                        @endForeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    {{-- <select class="form-control" name="sales_emp_name" id="sales_emp_name"
                                        data-live-search="true">
                                        <option selected value="">Select Sales Emp Name</option> --}}
                                    <select class="form-control select2-checkbox" name="sales_emp_name[]"
                                        id="sales_emp_name" multiple>
                                        @foreach ($saleEmpNames as $saleemp)
                                            <option value="{{ $saleemp->id }}">{{ $saleemp->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <select class="form-control" name="filter_status" id="filter_status"
                                        data-live-search="true">
                                        <option selected value="">Select Status</option>
                                        <option value="0">Open</option>
                                        <option value="1">Close</option>
                                    </select>
                                </div>
                            </div>

                            <!-------------------------------------26-05-2025------------------------------------------>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select class="form-control" name="oem_list" id="oem_list" data-live-search="true"
                                        required>
                                        <option selected value="" disabled>Oem List:</option>
                                        @foreach ($oem_data as $master)
                                            <option value="{{ $master->name }}">{{ $master->name }}</option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>


                            @php
                                $isSingle = count($solutionArchitecturename) == 1;
                                $selectedId = $isSingle ? $solutionArchitecturename->first()->id : '';
                            @endphp

                            <div class="col-md-2">
                                <div class="form-group">
                                    <select class="form-control" name="solution_name" id="solution_name"
                                        data-live-search="true">

                                        <option value="" {{ $isSingle ? 'disabled' : 'selected' }}>
                                            Pre SalesEmployee Name
                                        </option>

                                        @foreach ($solutionArchitecturename as $solutionname)
                                            <option value="{{ $solutionname->id }}"
                                                {{ $selectedId == $solutionname->id ? 'selected' : '' }}>
                                                {{ $solutionname->name }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>

                            <!-------------------------------------26-05-2025------------------------------------------>

                            <div class="col-md-3 margin pull-right no-m-top">

                                <div class="input-group">
                                    <input type="text" class="form-control no-border-right" id="search_quotation"
                                        placeholder="Search...">
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <!-- <label>Start Time</label> -->
                                    <input type="date" class="form-control datepicker" name="start_date" id="start_date"
                                        placeholder="Start Date">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <!-- <label>End Time</label> -->
                                    <input type="date" class="form-control datepicker" name="end_date" id="end_date"
                                        placeholder="End Date">
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-md-12 mt-2">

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
                                                <th>OppDate</th>
                                                <th>Opp.Total</th>
                                                <th>Opp.Status</th>
                                                <th>OEM</th>
                                                <th>Pre SalesEmployee Name</th>
                                                <th>SalesEmployee</th>
                                                <th>Convert Quotation</th>
                                                <th>Attachements</th>
                                                <th>Status</th>
                                                <th>Check In Time</th>
                                                <th>check Out Time</th>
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


    <!--------------------------- Update Sales Employee ---------------------->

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
                "scrollY": '260px',
                "scrollX": true,
                "scrollCollapse": true,
                "serverSide": true,
                "buttons": buttons,
                "processing": true,
                "bRetrieve": true,
                "paging": true,
                "ordering": true,
                "ajax": {
                    "url": public_path + '/opportunities-json',
                    "type": "GET",
                    "data": function(d) {
                        return $.extend({}, d, {
                            'branch_count': $('#branch_count').val() || '',
                            "search_quotation": $('#search_quotation').val() || '',
                            "sales_emp_name": $('#sales_emp_name').val() || '',
                            "status": $('#status').val() || '',
                            "filter_status": $('#filter_status').val() || '',
                            "solution_name": $('#solution_name').val() || '',
                            "oem_list": $('#oem_list').val() || '',
                            "start_date": $('#start_date').val() || '',
                            "end_date": $('#end_date').val() || '',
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
                        orderable: true,
                        "render": function(data) {
                            if (data) {
                                const maxLength = 45;
                                const regex = new RegExp(`.{1,${maxLength}}`, 'g');
                                const lines = data.match(regex) || [];
                                return lines.map(line => `<div>${line}</div>`).join('');
                            }
                            return '';
                        }
                    },
                    {
                        "data": "created_at",
                        "name": "created_at",
                        "defaultContent": '-',
                        orderable: true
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
                        "data": "status_id",
                        "name": "status_id",
                        "defaultContent": '-',
                        orderable: false
                    },
                    {
                        "data": "oem_list",
                        "name": "oem_list",
                        "defaultContent": '-',
                        orderable: false
                    },
                    {
                        "data": "solution_architect_name",
                        "name": "solution_architect_name",
                        "defaultContent": '-',
                        orderable: false
                    },
                    {
                        "data": "sales_emp_name",
                        "name": "sales_emp_name",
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
                        "data": "attachements",
                        "defaultContent": '-',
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
                        "data": "opprty_status",
                        "name": "opprty_status",
                        "defaultContent": '-',
                        orderable: false
                    },


                    {
                        "data": "checkin_time",
                        "name": "checkin_time",
                        "defaultContent": '-',
                        orderable: false
                    },

                    {
                        "data": "checkout_time",
                        "name": "checkout_time",
                        "defaultContent": '-',
                        orderable: false
                    },

                ],
                "order": [
                    [4, "DESC"]
                ],
                "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                    var page = this.fnPagingInfo().iPage;
                    var length = this.fnPagingInfo().iLength;
                    var index = (page * length + (iDisplayIndex + 1));
                    var elink_url =
                        `<a href="${public_path}/edit-opportunity/${aData['id']}" class="btn btn-warning btn-sm">Edit</a> `;
                    var elink = `<a href="#" class="btn btn-warning btn-sm">Edit</a> `;

                    $('td:eq(0)', nRow).html(elink_url);

                    var quoteNo = aData['id'].toString().padStart(6, '0');
                    var link =
                        ` <a href="${public_path}/opportunity/${aData['id']}">${aData['opportunity_no_prefix']}</a>`;


                    $('td:eq(1)', nRow).html(link);


                    if (aData['order_status'] != 3) {
                        var copytoorder = `<a class="status-label" href="${public_path}/new-opportunity-quotation/${aData['id']}">
                        <label class="badge badge-success">Convert to Quotation</label></a>`;
                    } else {
                        var copytoorder = '<label class="badge badge-danger">Completed</label>'
                    }

                    $('td:eq(10)', nRow).html(copytoorder);

                    var status = '';

                    if (aData['status_id'] == 1) {
                        status = '<label class="badge badge-info">Prospect</label>';
                    } else if (aData['status_id'] == 2) {
                        status = '<label class="badge badge-primary">Identify Account Needs</label>';
                    } else if (aData['status_id'] == 10) {
                        status = '<label class="badge badge-warning">Proposal</label>';
                    } else if (aData['status_id'] == 11) {
                        status = '<label class="badge badge-warning">Proposal / Quote</label>';
                    } else if (aData['status_id'] == 12) {
                        status = '<label class="badge badge-secondary">Negotiate</label>';
                    } else if (aData['status_id'] == 13) {
                        status = '<label class="badge badge-dark">Negotiate to Close</label>';
                    } else if (aData['status_id'] == 14) {
                        status = '<label class="badge badge-success">Closed Won</label>';
                    } else if (aData['status_id'] == 15) {
                        status = '<label class="badge badge-danger">Closed Lost</label>';
                    } else if (aData['status_id'] == 16) {
                        status = '<label class="badge badge-dark">Closed Abandoned</label>';
                    } else if (aData['status_id'] == 17) {
                        status = '<label class="badge badge-dark">Qualification</label>';
                    } else if (aData['status_id'] == 18) {
                        status = '<label class="badge badge-dark">Solutioning</label>';
                    } else if (aData['status_id'] == 19) {
                        status = '<label class="badge badge-dark">Demo/POC</label>';
                    } else if (aData['status_id'] == 20) {
                        status = '<label class="badge badge-dark">Commit</label>';
                    } else if (aData['status_id'] == 21) {
                        status = '<label class="badge badge-dark">Closed Drop</label>';
                    } else if (aData['status_id'] == 22) {
                        status = '<label class="badge badge-dark">Closed Hold</label>';
                    } else {
                        status = '<label class="badge badge-warning">Unknown</label>';
                    }

                    // Update the row content
                    $('td:eq(6)', nRow).html(status);

                    // var viewpdf = `<a class="btn btn-warning" href="${public_path}/quotations/${aData['id']}/quotation_${aData['id']}.pdf" target="_blank">
                //                     View PDF
                //                 </a>`;

                    // $('td:eq(9)', nRow).html(viewpdf);

                    var status_oppty = '';

                    if (aData['opprty_status'] == 0) {
                        status_oppty = '<label class="badge badge-info">Open</label>';
                    } else if (aData['opprty_status'] == 1) { // Close
                        status_oppty = '<label class="badge badge-danger">Close</label>';
                    }
                    $('td:eq(12)', nRow).html(status_oppty);

                    //--------------------- 16-06-2025------------------
                    var salesEmpName = aData['sales_emp_name'];
                    if (salesEmpName === '-No Sales Employee-') {
                        if (userRole === 1) {
                            var content = `
                                    <div>${salesEmpName}</div>
                                    <a href="#" style="font-size:12px; color: #007bff;" onclick="event.preventDefault(); appendOrderId(${aData['id']})">
                                        Update Sales Employee
                                    </a>
                                `;
                            $('td:eq(9)', nRow).html(content);
                        } else {
                            $('td:eq(9)', nRow).html(salesEmpName);
                        }
                    } else {
                        $('td:eq(9)', nRow).html(salesEmpName);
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

            $('#sales_emp_name').change(function() {
                BranchListTable.draw();
            });

            $('#status').change(function() {
                BranchListTable.draw();
            });

            $('#filter_status').change(function() {
                BranchListTable.draw();
            });


            $('#branch_count').change(function() {
                BranchListTable.page.len($('#branch_count').val()).draw();
            });

            $('#oem_list').change(function() {
                BranchListTable.draw();
            });

            $('#solution_name').change(function() {
                BranchListTable.draw();
            });

            $('#start_date, #end_date').change(function() {
                BranchListTable.draw();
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
                        url: public_path + '/update_opportunity_sales_name',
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
            $("#oem_list").select2();
            $("#status").select2();
            $("#solution_name").select2();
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
