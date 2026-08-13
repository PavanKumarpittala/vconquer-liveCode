@extends('layouts.app')
<style>
    .form-group .select2-container {
        width: 240px !important;
    }
</style>
@section('content')
    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Users</h4>
                <div class="row">
                    <div class="col-md-12">
                        <!-- MainContent Col-12 -->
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
                                    <select class="form-control" name="sales_emp_role" id="sales_emp_role"
                                        data-live-search="true">
                                        <option selected value="">Select Role</option>
                                        {{-- <option value="1">Admin</option> --}}
                                        <option value="2">Management</option>
                                        <option value="3">Head</option>
                                        <option value="4">Sales Manager</option>
                                        <option value="5">Sales Employee</option>
                                        <option value="6">Marketing Team</option>
                                        <option value="7">Pre Sale Employee</option>
                                        <option value="8">SCM Team</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4 margin pull-right no-m-top">

                                <div class="input-group">
                                    <input type="text" class="form-control no-border-right" id="search_user"
                                        placeholder="Search...">
                                </div>
                            </div>
                            <div class="col-md-2"></div>
                            <div class="col-md-2 pull-right">
                                <a class="btn btn-primary" href="./add-user">New
                                    User</a>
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
                                                <th>Name</th>
                                                <th>SAP SalesEmp Code</th>
                                                <th>Email ID</th>
                                                <th>Role</th>
                                                <th>User Status</th>
                                                <th>Status</th>
                                                {{-- <th>Manager | SaleEmp</th> --}}
                                                <th></th>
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

    {{-- <div class="modal fade" id="user"> --}}
    <div id="user" class="modal hide fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">

        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">User Details</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">

                    <div id="newuser-error-messages"></div>
                    <form id="add_employee" action="javascript:void(0)" method="POST">
                        {{ csrf_field() }}

                        <div class="form-group">
                            {{-- <label for="employee_name" class="required">Name:</label> --}}
                            <input required type="text" class="form-control" placeholder="Name" id="employee_name"
                                name="employee_name">
                        </div>
                        <div class="form-group">
                            {{-- <label for="employee_email" class="required">Employee Email:</label> --}}
                            <input type="email" class="form-control" id="employee_email" placeholder="Email"
                                name="employee_email">
                        </div>
                        <div class="form-group">
                            {{-- <label for="employee_password" class="required">Employee Password:</label> --}}
                            <input type="text" required class="form-control" placeholder="Password"
                                id="employee_password" name="employee_password">
                        </div>

                        <div class="form-group">
                            {{-- <label for="employee_role" class="required">Role:</label> --}}
                            <select name="employee_role" id="employee_role" class="form-control">
                                <option value="" disabled selected>Select Role</option>
                                {{-- <option value="1">Admin</option> --}}
                                <option value="2">Management</option>
                                <option value="3">Head</option>
                                <option value="4">Sales Manager</option>
                                <option value="5">Sales Employee</option>
                                <option value="6">Marketing Team</option>
                                <option value="7">Pre Sale Employee</option>
                                <option value="8">SCM Team</option>
                            </select>
                        </div>

                        <div class="form-group" id="manager-dropdown">
                            <select id="manager_select" name="manager_ids[]" multiple="multiple">
                                <option value="1">Manager 1</option>
                                <option value="2">Manager 2</option>
                            </select>
                        </div>

                        {{-- <div class="form-group">
                            <label for="employee_role" class="required">Manager:</label>
                            <select name="manager_id" id="manager_id" class="form-control">
                                <option value="" disabled selected>Select Manager</option>
                                @foreach ($managers as $m)
                                    <option value="{{ $m->id }}">{{ $m->name }}</option>
                    @endforeach
                    </select>
            </div> --}}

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

    <!-- Edit -->
    <div class="modal fade" id="update_user">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Update Details</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <form id="update_users" action="javascript:void(0)" method="POST">
                        {{ csrf_field() }}
                        <input type="hidden" name="user_hidden" id="user_hidden">
                        <div class="form-group">
                            <label for="update_name">Employee Name:</label>
                            <input type="text" class="form-control" id="update_name" name="update_name">
                        </div>
                        <div class="form-group">
                            <label for="update_email">Employee Email:</label>
                            <input type="email" class="form-control" id="update_email" name="update_email">
                        </div>
                        <div class="form-group">
                            <label for="update_password">Employee Password:</label>
                            <input type="text" class="form-control" id="update_password" name="update_password"
                                placeholder="*******">
                        </div>
                        <div class="form-group">
                            <label for="update_employee_role" class="required">Employee Role:</label>
                            <select name="update_employee_role" id="update_employee_role" class="form-control">
                                <option value="" disabled selected>Select Role</option>
                                <option value="1">Admin</option>
                                <option value="4">Management</option>
                                <option value="2">Manager</option>
                                <option value="3">Sales Employee</option>
                            </select>
                        </div>



                        <div class="form-group">
                            <label for="employee_role" class="required">Manager:</label>
                            <select name="update_manager_id" id="update_manager_id" class="form-control">
                                <option value="" disabled selected>Select Manager</option>
                                @foreach ($managers as $m)
                                    <option value="{{ $m->id }}">{{ $m->name }}</option>
                                @endforeach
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
                buttons = [{
                    extend: 'copy',
                    text: 'Copy',
                    className: 'btn btn-secondary'
                }, {
                    extend: 'csv',
                    text: 'CSV',
                    className: 'btn btn-secondary'
                }, {
                    extend: 'excel',
                    text: 'Excel',
                    className: 'btn btn-secondary'
                }];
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
                    "url": public_path + '/sales-employees-json',
                    "type": "GET",
                    "data": function(d) {
                        return $.extend({}, d, {
                            'branch_count': $('#branch_count').val() || '',
                            "search_user": $('#search_user').val() || '',
                            "sales_emp_role": $('#sales_emp_role').val() || ''
                        });
                    },
                    "beforeSend": function() {
                        // Show the loading spinner
                        $('.loading-spinner').show();
                    },
                    "complete": function() {
                        // Hide the loading spinner
                        $('.loading-spinner').hide();
                    }
                },
                "columns": [{
                        "data": "id",
                        "name": "id",
                        "defaultContent": '-'
                    },
                    {
                        "data": "name",
                        "name": "name",
                        "defaultContent": '-'
                    },
                    {
                        "data": "sales_emp_code",
                        "name": "sales_emp_code",
                        "defaultContent": '-'
                    },
                    {
                        "data": "email",
                        "name": "email",
                        "defaultContent": '-'
                    }, {
                        "data": "role",
                        "name": "role",
                        "defaultContent": '-'
                    },
                    {
                        "data": "delete_status",
                        "name": "delete_status",
                        "defaultContent": '-'
                    },
                    // {
                    //     "data": "manager_name",
                    //     "name": "manager_name",
                    //     "defaultContent": '-'
                    // },
                    {
                        "data": "id",
                        "name": "id",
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
                    $('td:eq(0)', nRow).html(index);

                    if (aData['role'] == 2) {
                        var role = '<label class="badge badge-success">Management</label>';
                    } else if (aData['role'] == 3) {
                        var role = '<label class="badge badge-info">Head</label>';
                    } else if (aData['role'] == 4) {
                        var role = '<label class="badge badge-warning">Sales Manager</label>';
                    } else if (aData['role'] == 5) {
                        var role = '<label class="badge badge-danger">Sales Executive</label>';
                    } else if (aData['role'] == 6) {
                        var role = '<label class="badge badge-secondary">Marketing Team</label>';
                    } else if (aData['role'] == 7) {
                        var role = '<label class="badge badge-secondary">Pre Sales Employee</label>';
                    } else if (aData['role'] == 8) {
                        var role = '<label class="badge badge-secondary">SCM Team</label>';
                    } else {
                        var role = '-';
                    }


                    $('td:eq(4)', nRow).html(role);

                    var status = '';
                    if (aData['delete_status'] == 0) {
                        status = '<span style="color: green;">Active</span>';
                    } else if (aData['delete_status'] == 1) {
                        status = '<span style="color: red;">Inactive</span>';
                    } else {
                        status = '-';
                    }
                    $('td:eq(5)', nRow).html(status);

                    var action = '';
                    if (aData['delete_status'] != 1) {
                        action = `
                        <a href="./edit-user/${aData['id']}" class="btn btn-primary aediticon">
                            <i class="ti-pencil-alt"></i>
                        </a>
                        <a style="margin-left:15px;" href="./view-user/${aData['id']}" class="btn btn-warning aediticon">
                            <i class="ti-eye"></i>
                        </a>
                    `;
                        if (userRole === 1) {
                            action += `
                            <a style="margin-left: 15px;" onclick="deleteUser(${aData['id']})" class="btn btn-danger aediticon"><i class="ti-trash"></i>
                            </a>
                        `;
                        }
                        action += '';
                    } else {
                        action = '-';
                    }
                    $('td:eq(6)', nRow).html(action);

                    //     var action = `
                //         <a href="./edit-user/${aData['id']}" class="btn btn-primary aediticon">
                //             <i class="ti-pencil-alt"></i>
                //         </a>
                //         <a style="margin-left:15px;" href="./view-user/${aData['id']}" class="btn btn-warning aediticon">
                //             <i class="ti-eye"></i>
                //         </a>
                //         <a style="margin-left: 15px;" onclick="deleteUser(${aData['id']})" class="btn btn-danger aediticon"><i class="ti-trash"></i>
                //     </a>
                //     `;
                    // $('td:eq(4)', nRow).html(action);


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



            $('#search_user').on('keyup', function() {
                BranchListTable.draw();
            });


            $('#sales_emp_role').change(function() {
                BranchListTable.draw();
            });


            $('#branch_count').change(function() {
                BranchListTable.page.len($('#branch_count').val()).draw();
            });
        });

        function appendUserId(user_id) {
            $('#user_hidden').val(user_id);

            $.ajax({
                url: public_path + '/get_user/' + user_id,
                method: 'get',
                dataType: 'json',
                cache: false,
                processData: false,
                contentType: false,
                success: function(result) {
                    if (result.success == 1) {
                        $('#update_name').val(result.user.name);
                        $('#update_email').val(result.user.email);
                        $('#update_employee_role').val(result.user.role);
                        $('#update_manager_id').val(result.user.manager_id);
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
    </script>
    <script>
        $(document).ready(function() {

            $("#add_employee").validate({
                errorClass: "state-error",
                validClass: "state-success",
                errorElement: "em",
                ignore: [],

                /* @validation rules
                ------------------------------------------ */
                rules: {

                    employee_name: {
                        required: true
                    },
                    employee_email: {
                        required: true
                    },
                    employee_password: {
                        required: true
                    },
                    employee_role: {
                        required: true
                    },
                },
                /* @validation error messages
                ---------------------------------------------- */

                messages: {

                    employee_name: {
                        required: 'Please add Employee Name'
                    },
                    employee_email: {
                        required: 'Please add Employee Email'
                    },
                    employee_password: {
                        required: 'Please add Employee Password'
                    },
                    employee_role: {
                        required: 'Please add Employee Role'
                    },

                },
                submitHandler: function(form) {


                    $.ajax({
                        url: public_path + '/add_user',
                        method: 'post',
                        data: new FormData($("#add_employee")[0]),
                        dataType: 'json',
                        async: false,
                        cache: false,
                        processData: false,
                        contentType: false,
                        success: function(result) {
                            if (result.success == 1) {
                                // alert("Employee Details Added Successfully.!")

                                //      location.reload();
                                Swal.fire({
                                    type: 'success',
                                    title: result.message,
                                    showConfirmButton: true,

                                });
                                location.reload();
                            } else {
                                swal("Error", result.message, "warning");
                            }
                        },
                        error: function(xhr) {
                            if (xhr.status === 422) { // Laravel validation error status
                                // Clear previous errors
                                $("#newuser-error-messages").html("");

                                // Loop through errors and display them in the modal
                                $.each(xhr.responseJSON.errors, function(field, messages) {
                                    $.each(messages, function(index, message) {
                                        $("#newuser-error-messages").append(
                                            '<p class="text-danger">' +
                                            message + '</p>');
                                    });
                                });

                                // Show the modal with error messages
                                // $('#errorModal').modal('show');
                            }
                        }

                    });

                }
            });

            $("#update_users").validate({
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
                        url: public_path + '/update_users',
                        method: 'post',
                        data: new FormData($("#update_users")[0]),
                        dataType: 'json',
                        async: false,
                        cache: false,
                        processData: false,
                        contentType: false,
                        success: function(result) {
                            if (result.success == 1) {
                                // alert("Your Password Updated Successfully.!")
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

        function deleteUser(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You Want to Delete User",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#5947B2',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes'
            }).then((result) => {
                if (result.value == true) {

                    $.ajax({
                        url: public_path + '/delete_users/' + id,
                        method: 'get',
                        data: new FormData($("#delete_user")[0]),
                        dataType: 'json',
                        async: false,
                        cache: false,
                        processData: false,
                        contentType: false,
                        success: function(result) {
                            if (result.success == 1) {
                                // alert(result.message);
                                Swal.fire({
                                    type: 'warning',
                                    title: result.message,
                                    showConfirmButton: true,
                                    // timer: 1500
                                });
                                location.reload();
                                $('#branch_table').DataTable().ajax.reload();

                            } else {

                                alert(result.message);
                                //swal("Error", result.message, "warning");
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
            })

        }


        $(document).ready(function() {

            // Toggle manager dropdown based on selected role
            $('#employee_role').change(function() {
                if ($(this).val() == 3) {
                    $('#manager-dropdown').show(); // Show manager multi-select
                } else {
                    $('#manager-dropdown').hide(); // Hide manager multi-select
                    $('#manager_select').val(null).trigger('change'); // Clear selected managers
                }
            });
        });
    </script>
@endpush
