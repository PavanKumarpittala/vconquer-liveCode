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
    <form id="update_users" action="javascript:void(0)" method="POST">
        {{ csrf_field() }}
        <input type="hidden" name="user_hidden" id="user_hidden" value="{{ $user->id }}">
        <div class="content-wrapper">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><a href="{{ url('users') }}">Back</a> <span style="margin-left: 60px">Edit User
                            Details</span></h4>
                    <div class="row">
                        <div class="col-md-6 offset-md-1">
                            <div id="newuser-error-messages"></div>
                        </div>

                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="exampleInputUsername1">Name</label>
                                <input required type="text" class="form-control" placeholder="Name" id="update_name"
                                    name="update_name" value="{{ $user->name }}">
                            </div>
                        </div>


                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="exampleInputUsername1">Email</label>
                                <input type="email" class="form-control" id="update_email" placeholder="Email"
                                    name="update_email" value="{{ $user->email }}">
                            </div>
                        </div>


                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="exampleInputUsername1">Mobile Number</label>
                                <input required type="text" class="form-control" placeholder="Mobile Number"
                                    id="update_mobile" name="update_mobile" value="{{ $user->mobile }}">
                            </div>
                        </div>

                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="exampleInputUsername1">Password</label>
                                <input type="password" class="form-control" id="update_password" placeholder="Password"
                                    name="update_password">
                            </div>
                        </div>

                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="exampleInputUsername1">Sap SalesEmp Code</label>
                                <input type="text" required class="form-control" placeholder="code" id="sap_slp_code"
                                    name="sap_slp_code" value="{{ $user->sales_emp_code }}">
                            </div>
                        </div>

                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="reporting_to">Reporting To</label>
                                <select required class="form-control" name="reporting_to" id="reporting_to"
                                    data-live-search="true">
                                    <option selected value="">Select</option>
                                    @foreach ($sales_emp_names as $sales_name)
                                        <option @if ($sales_name->id == $user->reporting_to) selected @endif
                                            value="{{ $sales_name->id }}">{{ $sales_name->name }}</option>
                                    @endforeach

                                </select>
                            </div>
                        </div>

                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="exampleInputUsername1">Role</label>
                                <select name="update_employee_role" id="update_employee_role" class="form-control">
                                    <option value="" disabled selected>Select Role</option>
                                    {{-- <option value="1">Admin</option> --}}
                                    <option @if ($user->role == 2) selected @endif value="2">Management
                                    </option>
                                    <option @if ($user->role == 3) selected @endif value="3">Head</option>
                                    <option @if ($user->role == 4) selected @endif value="4">Sales Manager
                                    </option>
                                    <option @if ($user->role == 5) selected @endif value="5">Sales Executive
                                    </option>
                                    <option @if ($user->role == 6) selected @endif value="6">Marketing Team
                                    </option>
                                    <option @if ($user->role == 7) selected @endif value="7">Pre Sales
                                        Employees
                                    </option>
                                    <option @if ($user->role == 8) selected @endif value="8">SCM Team
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="exampleInputNumberOfCalls">Number of Calls</label>
                                <input required type="integer" class="form-control" placeholder="Entry Number Of Calls"
                                    id="update_number_of_calls" name="update_number_of_calls"
                                    value="{{ $user->number_of_calls }}">
                            </div>
                        </div>

                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="exampleInputLevels">Levels</label>
                                <select name="update_levels" id="update_levels" name="update_levels" class="form-control">
                                    <option value="" disabled>Select levels</option>
                                    <option value="L1"
                                        {{ isset($user->levels) && $user->levels == 'L1' ? 'selected' : '' }}>L1
                                    </option>
                                    <option value="L2"
                                        {{ isset($user->levels) && $user->levels == 'L2' ? 'selected' : '' }}>L2
                                    </option>
                                    <option value="L3"
                                        {{ isset($user->levels) && $user->levels == 'L3' ? 'selected' : '' }}>L3
                                    </option>
                                    <option value="L4"
                                        {{ isset($user->levels) && $user->levels == 'L4' ? 'selected' : '' }}>L4
                                    </option>
                                </select>
                            </div>
                        </div>


                        <div class="col-md-6 offset-md-1">
                            <div class="form-group">
                                <label for="exampleInputUsername1">Target Quotations</label>
                                <input type="integer" required class="form-control" placeholder="Entry Target Quotations"
                                    id="update_target_quotations" name="update_target_quotations"
                                    value="{{ $user->target_quotations }}">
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

        });



        $(document).ready(function() {

            $("#manager_select").select2({
                placeholder: "Select Managers",
                allowClear: true,
                width: '100%' // Adjust width as needed
            });

            // Toggle manager dropdown based on selected role
            $('#update_employee_role').change(function() {
                // alert('wroks'+ $(this).val());
                if ($(this).val() == 4) {
                    $('#manager-dropdown').show(); // Show manager multi-select
                } else {
                    $('#manager-dropdown').hide(); // Hide manager multi-select
                    $('#manager_select').val(null).trigger('change'); // Clear selected managers
                }
            });
        });
    </script>
@endpush
