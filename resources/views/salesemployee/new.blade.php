@extends('layouts.app')
<style>
    .btn-warning {
        background-color: #ff4747 !important;
    }

    .content-wrapper {
        min-height: 600px;
    }

    .form-group {
        margin-bottom: 0.75rem !important;
    }

    .select2-container--default .select2-selection--multiple .select2-search__field {
        font-size: 13px !important;
        padding: 15px 5px !important;
    }
</style>
@section('content')
    <form id="add_employee" action="javascript:void(0)" method="POST">
        {{ csrf_field() }}

        <div class="content-wrapper">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><a href="{{ url('users') }}">Back</a> <span style="margin-left: 50px"> New User
                        </span></h4>
                    <div class="row">
                        <div class="col-md-6 offset-md-1">
                            <div id="newuser-error-messages"></div>
                        </div>

                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="exampleInputUsername1">Name</label>
                                <input required type="text" class="form-control" placeholder="Name" id="employee_name"
                                    name="employee_name">
                            </div>
                        </div>


                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="exampleInputUsername1">Email</label>
                                <input type="email" class="form-control" id="employee_email" placeholder="Email"
                                    name="employee_email">
                            </div>
                        </div>

                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="exampleInputUsername1">Mobile Number</label>
                                <input type="text" required class="form-control" placeholder="mobile number"
                                    id="employee_mobile" name="employee_mobile">
                            </div>
                        </div>

                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="exampleInputUsername1">Password</label>
                                <input type="text" required class="form-control" placeholder="Password"
                                    id="employee_password" name="employee_password">
                            </div>
                        </div>

                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="reporting_to">Reporting To</label>
                                <select required class="form-control" name="reporting_to" id="reporting_to"
                                    data-live-search="true">
                                    <option selected value="">Select</option>
                                    @foreach ($sales_emp_names as $sales_name)
                                        <option value="{{ $sales_name->id }}">{{ $sales_name->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="exampleInputUsername1">Sap SalesEmp Code</label>
                                <input type="text" class="form-control" placeholder="code" id="sap_slp_code"
                                    name="sap_slp_code">
                            </div>
                        </div>

                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="exampleInputUsername1">Role</label>
                                <select name="employee_role" id="employee_role" class="form-control">
                                    <option value="" disabled selected>Select Role</option>
                                    <option value="1">Admin</option>
                                    <option value="2">Management</option>
                                    <option value="3">Head</option>
                                    <option value="4">Sales Manager</option>
                                    <option value="5">Sales Employee</option>
                                    <option value="6">Marketing Team</option>
                                    <option value="7">Pre Sales Employees</option>
                                    <option value="8">SCM Team</option>
                                </select>
                            </div>
                        </div>

                        {{-- <div class="col-md-6  offset-md-1">
                            <div class="form-group" id="manager-dropdown" style="display: none">
                                <label for="exampleInputUsername1">Managers</label>
                                <select class="js-example-basic-multiple w-100 select2-hidden-accessible" id="manager_select" name="manager_ids[]" multiple="multiple">
                                    @foreach ($managers as $m)
                                        <option value="{{ $m->id }}">{{ $m->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div> --}}
                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="exampleInputNumberOfCalls">Number of Calls</label>
                                <input required type="integer" class="form-control" placeholder="Entry Number Of Calls"
                                    id="number_of_calls" name="number_of_calls">
                            </div>
                        </div>


                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="exampleInputLevels">Levels</label>
                                <select name="levels" id="levels" class="form-control">
                                    <option value="" disabled selected>Select levels</option>
                                    <option value="L1">L1</option>
                                    <option value="L2">L2</option>
                                    <option value="L3">L3</option>
                                    <option value="L4">L4</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="exampleInputUsername1">Target Quotations</label>
                                <input type="integer" required class="form-control" placeholder="Entry Target Quotations"
                                    id="target_quotations" name="target_quotations">
                            </div>
                        </div>


                        <div class="col-md-6  offset-md-1">
                            <div class="form-group">
                                <div class="btn-bottom-toolbar bottom-transaction text-right mt-3">
                                    <button class="btn btn-primary btn-rounded btn-fw " type="submit">Save</button>
                                    <button type="button" class="btn btn-warning btn-rounded btn-fw mleft10"
                                        onclick="location.reload();"> Cancel </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div> <!-- MainContent Col-12 -->
            </div>
        </div>
        </div>




        </div>
    </form>
@endsection




@push('scripts')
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
                                window.location.href = public_path + '/users';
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



        $(document).ready(function() {

            $("#manager_select").select2({
                placeholder: "Select Managers",
                allowClear: true,
                width: '100%' // Adjust width as needed
            });

            // Toggle manager dropdown based on selected role
            $('#employee_role').change(function() {
                if ($(this).val() == 4) {
                    $('#manager-dropdown').show(); // Show manager multi-select
                } else {
                    $('#manager-dropdown').hide(); // Hide manager multi-select
                    $('#manager_select').val(null).trigger('change'); // Clear selected managers
                }
            });
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            $("#reporting_to").select2();
        });
    </script>
@endpush
