@extends('layouts.app')
@section('content')

<div class="content-wrapper">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Users assigned List <a href="javascript:void(0);" style="margin-left:800px" type="button" class="btn btn-success btn-sm" id="edit-button" data-toggle="modal" data-target="#update_assigned_users">
                    <i class="ti-pencil-alt"></i>&nbsp;Add Team Member
                </a>
            </h4>
            <div class="row">
                <div class="col-md-12">
                    <!-- MainContent Col-12 -->
                    <div class="row cust_data_form">
                        <div class="col-md-1">
                            <div class="form-group">
                                <select class="form-control" style="width: 100%;" tabindex="-1" aria-hidden="true" id="branch_count">
                                    <option value="10" selected="selected">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 margin pull-right no-m-top">

                            <div class="input-group">
                                <input type="text" class="form-control no-border-right" id="search_quotation" placeholder="Search...">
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
                                            <th>S.no</th>
                                            <th>Manager</th>
                                            <th>Team Member</th>
                                            <th>Actions</th>
                                            <th>Team Member Names</th>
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

<!-- CREATON  -->
<div class="modal fade" id="update_assigned_users">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Team Memebers</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                <form id="user_assigned" method="POST">
                    {{ csrf_field() }}
                    <input type="hidden" name="hidden_id" id="hidden_id" />
                    <div class="col-12">
                        <div class="form-group">
                            <label for="user">Users:</label>
                            <select class="form-control" name="user" id="user" data-live-search="true">
                                <option selected value="">Select user</option>
                                @foreach($users as $user)
                                <option value="{{$user->id}}">{{$user->name}}</option>
                                @endForeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label">Team Member</label>
                        <select class="form-control"
                                name="assigned_user[]"
                                id="assigned_user"
                                multiple
                                data-live-search="true">
                            <option value="">Select user</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary" name="button">Submit</button>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- EDIT  -->
<div class="modal fade" id="update_user">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Edit Team Members</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                <form id="update_users_assigned" method="POST">
                    {{ csrf_field() }}
                    <input type="hidden" name="update_hidden_id" id="update_hidden_id" />
                    <input type="hidden" name="user_input_id" id="user_input_id"/>

                    <div class="col-12">
                        <div class="form-group">
                            <label for="user">Users:</label>
                            <select class="form-control" name="user_update" id="user_update" data-live-search="true">
                                <option selected value="">Select user</option>
                                @foreach($users as $user)
                                <option value="{{$user->id}}">{{$user->name}}</option>
                                @endForeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label">Team Member</label>
                        <select class="form-control"
                                name="assigned_user_update[]"
                                id="assigned_user_update"
                                multiple
                                data-live-search="true">
                            <option value="">Select user</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" name="button">Update</button>
                </form>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')


<script>
    var BranchListTable = $('#branch_table').DataTable({
        "dom": '<"html5buttons"B>tp'
        , "bServerSide": true
        , "serverSide": true
        , "processing": true
        , "bRetrieve": true
        , "paging": true
        , "ajax": {
            "url": public_path + '/assigned_user_json'
            , "type": "GET"
            , "data": function(d) {
                return $.extend({}, d, {
                    'branch_count': $('#branch_count').val() || ''
                    , "search_user": $('#search_user').val() || ''
                , });
            }
        },
        "columns": [{
                    "data": "id",
                    "name": "id",
                    "defaultContent": '-'
                },

                {
                    "data": "user",
                     "name": "user",
                     "defaultContent": '-'
                },
                {
                    "data": "assigned_user",
                    "name": "assigned_user",
                    "defaultContent": '-'
                },
                {
                    "data": "id",
                    "name" : "id",
                    "defaultContent": '-'
                },
                {
                    "data": "assigned_user_names",
                    "name" : "assigned_user_names",
                    "defaultContent": '-'
                },
                
            ],

            "order": [
                [0, "desc"]
            ],

        "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
            var page = this.fnPagingInfo().iPage;
            var length = this.fnPagingInfo().iLength;
            var index = (page * length + (iDisplayIndex + 1));

            $('td:eq(0)', nRow).html(index);

            var action1 = '<td class=""><a href="#" data-toggle="modal" data-target="#update_user" title="Edit" onclick="appendUserId(' + aData['id'] + ');">Edit</a></td>';
            $('td:eq(3)', nRow).html(action1);

        },

    });


    $('#search_user').on('keyup', function() {
        BranchListTable.draw();
    });

    $('#branch_count').change(function() {
        BranchListTable.page.len($('#branch_count').val()).draw();
    });

    $('#assigned_user').change(function() {
        $('#hidden_id').val($('#assigned_user').val());
        var query = $('#hidden_id').val();
    });




    $(document).ready(function () {
    $('#update_assigned_users').on('shown.bs.modal', function () {
        $('#user').select2({
            placeholder: 'Select user',
            allowClear: true,
            dropdownParent: $('#update_assigned_users') // Keeps dropdown within modal
        });

        $('#assigned_user').select2({
            placeholder: 'Select Team Members',
            allowClear: true,
            dropdownParent: $('#update_assigned_users') // Keeps dropdown within modal
        });
    });
});

$(document).ready(function () {
    $('#update_user').on('shown.bs.modal', function () {
        $('#user_update').select2({
            placeholder: 'Select user',
            allowClear: true,
            dropdownParent: $('#update_user')
        });

        $('#assigned_user_update').select2({
            placeholder: 'Select Team Members',
            allowClear: true,
            dropdownParent: $('#update_user')
        });
    });
});

$('#user_assigned').validate({
        errorClass: "state-error",
        validClass: "state-success",
        errorElement: "em",
        ignore: [],
        rules: {
            user: { required: true },
            assigned_user: { required: true }
        },
        messages: {
            user: { required: 'Please Select User' },
            assigned_user: { required: 'Please Select Team Member' }
        },
        submitHandler: function(form) {
            $.ajax({
                url: public_path + '/add_user_assigned',
                method: 'POST',
                data: new FormData($("#user_assigned")[0]),
                dataType: 'json',
                async: false,
                cache: false,
                processData: false,
                contentType: false,
                success: function(result) {
                    if (result.success === 1) {
                        Swal.fire({
                          type: 'success',
                          title: result.message,
                          showConfirmButton: true,
                                // timer: 1500
                        });
                     location.reload();
                    } else {
                        Swal.fire("Error", result.message, "warning");
                    }
                },
                error: function(error) {
                    Swal.fire("Error", "An unexpected error occurred.", "warning");
                }
            });
        }
    });

    $("#update_users_assigned" ).validate({
      errorClass: "state-error",
      validClass: "state-success",
      errorElement: "em",
      ignore: [],

      /* @validation rules
      ------------------------------------------ */
      rules: {
        user_update: {
              required: true,
          },
        },
      /* @validation error messages
      ---------------------------------------------- */

      messages:{
          update_password: {
              required: 'Please select user'
          }

      },
      submitHandler: function (form) {


    $.ajax({
            url:public_path + '/update-users',
            method:'post',
            data:new FormData($("#update_users_assigned")[0]),
            dataType:'json',
            async:false,
            cache: false,
            processData:false,
            contentType:false,
            success:function(result){
               if(result.success==1){
                // alert("Your Password Updated Successfully.!")
                  Swal.fire({
                          type: 'success',
                          title: result.message,
                          showConfirmButton: true,
                                // timer: 1500
                        });
                     location.reload();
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
   });




    function appendUserId(user_id)
    {
         $('#user_input_id').val(user_id);

            $.ajax({
                    url:public_path + '/get_users/'+user_id,
                    method:'get',
                    dataType:'json',
                    cache: false,
                    processData:false,
                    contentType:false,
                    success:function(result){
                       if(result.success==1){
                        $('#user_update').val(result.user.user);
                        var assignedUsers = result.user.assigned_user.split(',');
                        $('#assigned_user_update').val(assignedUsers);
                        $('#update_hidden_id').val(assignedUsers.join(','));
                        $('#user_input_id').val(result.user.id);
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

        $('#assigned_user_update').change(function() {
    var selectedValues = $('#assigned_user_update').val();
    var selectedValuesString = selectedValues && selectedValues.length > 0 ? selectedValues.join(',') : $('#update_hidden_id').val();
    $('#update_hidden_id').val(selectedValuesString);
    if (selectedValues && selectedValues.length === 0) {
        $('#update_hidden_id').val('No selection made');
    }
});

</script>
@endpush
