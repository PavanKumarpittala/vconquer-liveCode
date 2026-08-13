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
    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title"><a href="{{ url('users') }}">Back</a> <span style="margin-left: 60px">User
                        Details</span></h4>
                <div class="row">
                    <div class="col-md-6 offset-md-1">
                        <div id="newuser-error-messages"></div>
                    </div>

                    <div class="col-md-6 offset-md-1">
                        <div class="form-group">
                            <label for="exampleInputUsername1">Name</label>
                            <input required type="text" class="form-control" placeholder="Name" id="update_name"
                                name="update_name" value="{{ $user->name }}" readonly>
                        </div>
                    </div>


                    <div class="col-md-6 offset-md-1">
                        <div class="form-group">
                            <label for="exampleInputUsername1">Email</label>
                            <input type="email" class="form-control" value="{{ $user->email }}" readonly>
                        </div>
                    </div>

                    <div class="col-md-6 offset-md-1">
                        <div class="form-group">
                            <label for="exampleInputUsername1">Reporting TO</label>
                            <input type="text" class="form-control" placeholder="Email"
                                value="{{ $role_names->reporting_to }}" readonly>
                        </div>
                    </div>

                    <div class="col-md-6 offset-md-1">
                        <div class="form-group">
                            <label for="exampleInputUsername1">Sales Employee Code</label>
                            <input type="text" class="form-control" value="{{ $user->sales_emp_code }}" readonly>
                        </div>
                    </div>

                    <div class="col-md-6 offset-md-1">
                        <div class="form-group">
                            <label for="exampleInputUsername1">Role</label>
                            <select name="update_employee_role" id="update_employee_role" class="form-control" disabled>
                                <option value="" selected>Select Role</option>
                                <option @if ($user->role == 2) selected @endif value="2">Management</option>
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
                                value="{{ $user->number_of_calls }}" disabled>
                        </div>
                    </div>

                    <div class="col-md-6 offset-md-1">
                        <div class="form-group">
                            <label for="exampleInputLevels">Levels</label>
                            <select name="update_levels" id="update_levels" name="update_levels" class="form-control"
                                disabled>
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
                                value="{{ $user->target_quotations }}" disabled>
                        </div>
                    </div>


                </div> <!-- MainContent Col-12 -->
            </div>
        </div>
    </div>
    </div>
@endsection
