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
                <h4 class="card-title">Customers WebId</h4>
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
                                        @if (Auth::user()->role == 1)
                                            <option value="5000">5000</option>
                                            <option value="-1">All</option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <select class="form-control" name="alphabet" id="alphabet">
                                    <option value="">Select Alphabet</option>
                                    <!-- Add alphabet options dynamically -->
                                    <script>
                                        const alphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ".split("");
                                        const select = document.getElementById("alphabet");

                                        alphabet.forEach(letter => {
                                            const option = document.createElement("option");
                                            option.value = letter;
                                            option.text = letter;
                                            // if (letter === 'A') {
                                            //     option.selected = true;
                                            // }
                                            select.appendChild(option);
                                        });
                                    </script>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    {{-- <label for="domain_update">SalesEmpName:</label> --}}
                                    <select class="form-control" name="sales_emp_name" id="sales_emp_name"
                                        data-live-search="true">
                                        <option selected value="">Select SalesEmpName</option>
                                        @foreach ($saleEmpNames as $saleemp)
                                            <option value="{{ $saleemp->id }}">{{ $saleemp->name }}</option>

                                            {{-- <option value="{{ $saleemp->sales_emp_name }}">{{ $saleemp->sales_emp_name }} --}}
                                            </option>
                                        @endForeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    {{-- <label for="domain_update">Category:</label> --}}
                                    <select class="form-control" name="category" id="category" data-live-search="true">
                                        <option selected value="">Select Category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->name }}">{{ $category->name }}</option>
                                        @endForeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3 ml-auto">
                                <div class="form-group">
                                    {{-- <label for="domain_update">SubCategory:</label> --}}
                                    <select class="form-control" name="subcategory" id="subcategory"
                                        data-live-search="true">
                                        <option selected value="">Select SubCategory</option>
                                        @foreach ($subcategories as $scategory)
                                            <option value="{{ $scategory->name }}">{{ $scategory->name }}
                                            </option>
                                        @endForeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2 margin pull-right no-m-top">
                                <div class="form-check">
                                    <label class="form-check-label">
                                        <input type="checkbox" name="created_web" id="created_web" value="1"
                                            class="form-check-input">
                                        Web Customers
                                        <i class="input-helper"></i></label>
                                </div>

                                {{-- <div class="input-group">
                                    <input type="text" class="form-control no-border-right" id="search_user"
                                        placeholder="Search...">
                                </div> --}}
                            </div>
                            <div class="col-md-3 margin pull-right no-m-top">

                                <div class="input-group">
                                    <input type="text" class="form-control no-border-right" id="search_user"
                                        placeholder="Search...">
                                </div>
                            </div>


                            <div class="col-md-3">
                                <div class="form-group">
                                    {{-- <label for="domain_update">SalesEmpName:</label> --}}
                                    <select class="form-control" name="customer_types" id="customer_types"
                                        data-live-search="true">
                                        <option selected value="all">All Customers</option>
                                        <option value="lead">Lead</option>
                                        <option value="customer">Customer</option>
                                    </select>
                                </div>
                            </div>
                            <!-- ------------------------25-05-2025 -------------------------------->
                            <div class="col-md-3 ml-auto">
                                <div class="form-group">
                                    <select class="form-control" name="solution_architecture_name"
                                        id="solution_architecture_name" data-live-search="true">
                                        <option selected value="">Select Name </option>
                                        @foreach ($solution_architect_name as $scategory)
                                            <option value="{{ $scategory->name }}">{{ $scategory->name }}
                                            </option>
                                        @endForeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">

                                    <select class="form-control" name="oem_list" id="oem_list" data-live-search="true">
                                        <option selected value="">OEM</option>
                                        <option value="committed">Palo Alto</option>
                                        <option value="JAMF">JAMF</option>
                                        <option value="Hexnode">Hexnode</option>
                                        <option value="Cisco">Cisco</option>
                                        <option value="Eventus">Eventus</option>
                                        <option value="Microsoft">Microsoft</option>
                                        <option value="Veeam">Veeam</option>
                                        <option value="Omnissa">Omnissa</option>
                                        <option value="Fortinet">Fortinet</option>
                                        <option value="Security">Security</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <!-- <label>Start Time</label> -->
                                    <input type="date" class="form-control datepicker" name="start_date"
                                        id="start_date" placeholder="Start Date">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <!-- <label>End Time</label> -->
                                    <input type="date" class="form-control datepicker" name="end_date" id="end_date"
                                        placeholder="End Date">
                                </div>
                            </div>

                            <!-- ------------------------25-05-2025 -------------------------------->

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
                                            <th>CardCode</th>
                                            <th>CustomerName</th>
                                            {{-- <th>PAN</th> --}}
                                            <th>Category</th>
                                            <th>SubCategory</th>
                                            <th>OEM</th>
                                            <th>Solution Architect Name</th>
                                            <th>Opportunity Size</th>
                                            <th>SalesEmpName</th>
                                            <th>Created Date</th>
                                            <th>CntPerson</th>
                                            <th>ContactNo</th>
                                            <th>Phone1</th>
                                            <th>Email</th>
                                            <th>Address</th>
                                            <th>City</th>
                                            <th>State</th>
                                            <th>GSTIN</th>
                                            {{-- <th>GST Status</th> --}}
                                            <th>Status</th>
                                            <th>Lead Status</th>
                                            <th>Sap Sync </th>
                                            <th>Sap Error Message </th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>

                            {{-- <div class="loading-spinner" style="display:none;">
                                <div class="jumping-dots-loader">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                  </div>
                            </div> --}}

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


            let dashboardSaleEmpName = sessionStorage.getItem("dashboardSaleEmpName");
            let dashboardCategory = sessionStorage.getItem("dashboardCategory");
            let dashboardSubCategory = sessionStorage.getItem("dashboardSubCategory");
            let dashboardStatus = sessionStorage.getItem("dashboardStatus");

            if (dashboardSaleEmpName) {
                $('#sales_emp_name').val(dashboardSaleEmpName)
                $('#active_status').val('active')
                sessionStorage.removeItem('dashboardSaleEmpName');

            }
            if (dashboardCategory) {
                $('#category').val(dashboardCategory)
                $('#active_status').val('active')
                sessionStorage.removeItem('dashboardCategory');
            }
            if (dashboardSubCategory) {
                $('#subcategory').val(dashboardSubCategory)
                $('#active_status').val('active')
                sessionStorage.removeItem('dashboardSubCategory');
            }
            if (dashboardStatus) {
                $('#active_status').val(dashboardStatus)
                sessionStorage.removeItem('dashboardStatus');
            }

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
                "ordering": false,
                "ajax": {
                    "url": public_path + '/sap-customers-webid-json',
                    "type": "GET",
                    "data": function(d) {
                        return $.extend({}, d, {
                            'branch_count': $('#branch_count').val() || '',
                            "search_user": $('#search_user').val() || '',
                            "alphabet": $('#alphabet').val() || '',
                            "sales_emp_name": $('#sales_emp_name').val() || '',
                            "customer_types": $('#customer_types').val() || '',
                            "category": $('#category').val() || '',
                            "subcategory": $('#subcategory').val() || '',
                            "active_status": $('#active_status').val() || '',
                            "created_web": $('#created_web').is(':checked') ? '1' : '0',
                            "solution_architecture_name": $('#solution_architecture_name')
                                .val() || '',
                            "oem_list": $('#oem_list').val() || '',
                            "start_date": $('#start_date').val() || '',
                            "end_date": $('#end_date').val() || '',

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
                        "data": "card_code",
                        "name": "card_code"
                    },
                    {
                        "data": "card_name",
                        "name": "card_name",
                        "defaultContent": '-'
                    },

                    {
                        "data": "new_u_csubcat",
                        "name": "new_u_csubcat",
                        "defaultContent": '-'
                    },
                    {
                        "data": "new_u_csubcat2",
                        "name": "new_u_csubcat2",
                        "defaultContent": '-'
                    },
                    {
                        "data": "oem_list",
                        "name": "new_u_csubcat2",
                        "defaultContent": '-'
                    },
                    {
                        "data": "solution_architect_name",
                        "name": "solution_architect_name",
                        "defaultContent": '-'
                    },
                    {
                        "data": "opportunity_size",
                        "name": "opportunity_size",
                        "defaultContent": '-'
                    },
                    {
                        "data": "sales_emp_name",
                        "name": "sales_emp_name",
                        "defaultContent": '-'
                    },
                    {
                        "data": "created_at",
                        "name": "created_at",
                        "defaultContent": '-',
                        render: function(data, type, row) {
                            if (!data) return '-';
                            return data.split(' ')[0]; // "2025-05-25 22:50:58" → "2025-05-25"
                        }
                    },
                    {
                        "data": "cntct_prsn",
                        "name": "cntct_prsn",
                        "defaultContent": '-'
                    },
                    {
                        "data": "cellular",
                        "name": "cellular",
                        "defaultContent": '-'
                    },
                    {
                        "data": "phone1",
                        "name": "phone1",
                        "defaultContent": '-'
                    },
                    {
                        "data": "e_mail",
                        "name": "e_mail",
                        "defaultContent": '-'
                    },
                    {
                        "data": "street",
                        "name": "street",
                        "defaultContent": '-'
                    },
                    {
                        "data": "city",
                        "name": "city",
                        "defaultContent": '-'
                    },
                    {
                        "data": "state",
                        "name": "state",
                        "defaultContent": '-'
                    },
                    {
                        "data": "gst_regn_no",
                        "name": "gst_regn_no",
                        "defaultContent": '-'
                    },
                    // {
                    //     "data": "gst_status",
                    //     "name": "gst_status",
                    //     "defaultContent": '-'
                    // },
                    {
                        "data": "customer_types",
                        "name": "customer_types",
                        "defaultContent": '-'
                    },
                    {
                        "data": "lead_status",
                        "name": "lead_status",
                        "defaultContent": 'Assigned'
                    },
                    {
                        "data": "id",
                        "name": "id",
                        "render": function(data, type, row) {
                            if (
                                row.is_created_in_sap == 0 &&
                                row.card_code &&
                                row.card_code.startsWith('CW')
                            ) {
                                return `
                        <button class="btn btn-primary viewCredit" 
                            onclick="sapPost(${row.id})">
                            Post SAP
                        </button>`;
                            }
                            return '-';
                        },
                        "createdCell": function(td, cellData, rowData, row, col) {
                            $(td).addClass('text-left');
                        }
                    },

                    {
                        "data": "sap_error_message",
                        "name": "sap_error_message",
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


                    var url = public_path + '/sap-webid-customer-companies/' + aData['id'];
                    // var pan = '<td>' + aData['u_vsppan'] + '(' + aData['distinct_pan_count'] + ')</td>';
                    // $('td:eq(4)', nRow).html(pan);

                    // var updateSalesEmployee = '<td><a href="' + url + '">' + aData['sales_emp_name'] + '</a></td>';
                    // var dbmaster = '';
                    // $('td:eq(6)', nRow).html(updateSalesEmployee);


                    var commonName = '<td><a href="' + url + '">' + aData['card_name'] + '</a></td>';
                    var dbmaster = '';
                    $('td:eq(2)', nRow).html(commonName);

                    // var dbmaster = '<td><a href="' + url + '">' + aData['db_master'] + '</a></td>';
                    // $('td:eq(18)', nRow).html(dbmaster);

                    // var slpName = '<td>' + aData['slp_name'] + '(' + aData['distinct_slp_count'] + ')</td>';
                    // $('td:eq(10)', nRow).html(slpName);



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

            // function format(d) {
            //     let addressesHtml = '';
            //     d.addresses.forEach(address => {
            //         addressesHtml += `
        //             <tr>
        //                 <td>${address.address}</td>
        //                 <td>${address.street}</td>
        //                 <td>${address.block}</td>
        //                 <td>${address.zip_code}</td>
        //                 <td>${address.city}</td>
        //                 <td>${address.state}</td>
        //                 <td>${address.gst_regn_no}</td>
        //             </tr>`;
            //     });

            //     return `<table cellpadding="5" cellspacing="0" border="1" style="margin-left:20px;">
        //                     <tr>
        //                         <th>Address</th>
        //                         <th>Street</th>
        //                         <th>Block</th>
        //                         <th>Zip Code</th>
        //                         <th>City</th>
        //                         <th>State</th>
        //                         <th>GST Registration No</th>
        //                     </tr>
        //                     ${addressesHtml}
        //                 </table>`;
            // }

            $('#search_user').on('keyup', function() {
                BranchListTable.draw();
            });


            $('#alphabet').change(function() {
                BranchListTable.draw();
            });

            $('#sales_emp_name').change(function() {
                BranchListTable.draw();
            });

            $('#category').change(function() {
                BranchListTable.draw();
            });

            $('#subcategory').change(function() {
                BranchListTable.draw();
            });

            $('#active_status').change(function() {
                BranchListTable.draw();
            });

            $('#customer_types').change(function() {
                BranchListTable.draw();
            });

            $('#created_web').change(function() {
                BranchListTable.draw();
            });

            $('#branch_count').change(function() {
                BranchListTable.page.len($('#branch_count').val()).draw();
            });
            //-----------------------------25-05-2025------------------------------------------
            $('#solution_architecture_name').change(function() {
                BranchListTable.draw();
            });

            $('#oem_list').change(function() {
                BranchListTable.draw();
            });

            $('#start_date, #end_date').change(function() {
                BranchListTable.draw();
            });


        });
    </script>
    <script>
        $(document).ready(function() {

            $('#sales_emp_name').change(function() {

                var sales_emp_name = $(this).val();

                if (sales_emp_name) {
                    $.ajax({
                        url: public_path + '/sales-emp-categories/' + sales_emp_name,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            $('#category').empty();
                            $('#category').append('<option value="">Select Category</option>');
                            $.each(data, function(key, value) {
                                $('#category').append('<option value="' + value
                                    .category + '">' +
                                    value.category + '</option>');
                            });
                            $('#subcategory').empty();
                            $('#subcategory').append(
                                '<option value="">Select Sub Category</option>');

                        }
                    });
                } else {
                    $('#category').empty();
                    $('#category').append('<option value="">Select Category</option>');
                    $('#subcategory').empty();
                    $('#subcategory').append('<option value="">Select Sub Category</option>');
                }
            });

            $('#category').change(function() {

                var sales_emp_name = $('#sales_emp_name').val();
                var category = $(this).val();

                if (category) {
                    $.ajax({
                        url: public_path + '/sales-emp-cat-subcats/' + sales_emp_name + '/' +
                            category,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            $('#subcategory').empty();
                            $('#subcategory').append(
                                '<option value="">Select Sub Category</option>');
                            $.each(data, function(key, value) {
                                $('#subcategory').append('<option value="' + value
                                    .subcategory + '">' +
                                    value.subcategory + '</option>');
                            });
                        }
                    });
                } else {
                    $('#subcategory').empty();
                    $('#subcategory').append('<option value="">Select Sub Category</option>');
                }
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#category").select2();
            $("#subcategory").select2();
            $("#sales_emp_name").select2();
        });
    </script>
    <script>
        //      function sapPost(id) {
        //         const url = `api/sync_web_customers_to_sap/${id}`;
        //         fetch(url, {
        //             method: 'GET',
        //             headers: {
        //                 'Accept': 'application/json',
        //                 'X-Requested-With': 'XMLHttpRequest'
        //             }
        //         })
        //         .then(response => {
        //             if (!response.ok) {
        //                 throw new Error('Failed to Post SAP');
        //             }
        //             return response.json();
        //         })
        //         .then(data => {
        //             alert(data.message || 'Post SAP successfully!');
        //             window.open(url, '_blank'); 
        //         })
        //         .catch(error => {
        //             alert('Error: ' + error.message);
        //         });
        // }
        function sapPost(id) {
            const url = `api/sync_web_customers_to_sap/${id}`;

            fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        return response.text().then(text => {
                            throw new Error(`Error ${response.status}: ${text || 'Unknown error'}`);
                        });
                    }

                    return response.text().then(text => text ? JSON.parse(text) : {});
                })
                .then(data => {
                    alert(data.message || 'Post SAP successfully!');
                    window.open(url, '_blank');
                })
                .catch(error => {
                    alert('Error: ' + error.message);
                    console.error('SAP Sync Error:', error);
                });
        }
    </script>
@endpush
