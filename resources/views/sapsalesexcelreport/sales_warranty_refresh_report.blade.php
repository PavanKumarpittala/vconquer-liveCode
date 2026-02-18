@extends('layouts.app')
<style>
    .text-right {
        text-align: right;
    }

    .text-left {
        text-align: left;
    }
</style>
@section('content')
    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Refresh Reports</h5>
                <div class="row">
                    <div class="row cust_data_form">
                        <div class="col-md-1">
                            <div class="form-group">
                                <select class="form-control" style="width: 100%;" id="page_length">
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                    <option value="10000">All</option>
                                    <!-- <option value="1000000">All</option> -->
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 margin pull-right no-m-top">
                            <div class="input-group">
                                <input type="text" class="form-control" id="search" placeholder="Search by  name...">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="start_date">Start Date</label>
                                <input type="date" class="form-control" id="start_date"
                                    name="start_date
                                        date" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="end_date">End Date</label>
                                <input type="date" class="form-control" id="end_date"
                                    name="end_date
                                        date" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                {{-- <select class="form-control" name="sales_emp_name" id="sales_emp_name"
                                    data-live-search="true"> --}}
                                <select class="form-control select2-checkbox" name="sales_emp_name[]" id="sales_emp_name"
                                    multiple>
                                    <option value="">Select SalesEmpName</option>

                                    @foreach ($saleEmpNames as $saleemp)
                                        <option value="{{ $saleemp->name }}"
                                            {{ $saleemp->name == $selectedEmpName ? 'selected' : '' }}>
                                            {{ $saleemp->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <select class="form-control" name="status" id="status">
                                <option value=""> Select Warranty status</option>
                                <option value="Warranty Expired">Warranty Expired</option>
                                <option value="Approaching Expiry">Approaching Expiry</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <select required class="form-control" name="updated_status" id="updated_status"
                                data-live-search="true">
                                <option value="">Select Status</option>
                                @foreach ($warranty_fresh_status as $groupType)
                                    <option value="{{ $groupType->name }}">{{ $groupType->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-----------Update Status ---------------->
                <div class="modal fade" id="update_active_status">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <!-- Modal Header -->
                            <div class="modal-header">
                                <h4 class="modal-title">Update Status</h4>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>

                            </div>

                            <!-- Modal body -->
                            <div class="modal-body">
                                <form id="update_status" action="javascript:void(0)" method="POST" class="form-inline">
                                    {{ csrf_field() }}
                                    <input type="hidden" name="id" id="id" value="">
                                    <input type="hidden" name="quantity_value" id="quantity_value" value="">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="status">Status:</label>
                                            <select required class="form-control" name="status_id" id="status_id"
                                                data-live-search="true">
                                                <option value="">Select status</option>
                                                @foreach ($warranty_fresh_status as $groupType)
                                                    <option value="{{ $groupType->id }}">{{ $groupType->name }}</option>
                                                @endforeach
                                                @if (Auth::user()->report_status == 1)
                                                    <option value="add_new">Add New</option>
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <!-- Input for Add New Warranty -->
                                    <div class="col-md-6" id="define_new_delivery" style="display:none;">
                                        <div class="form-group">
                                            <label for="add_new_status">Add Status: </label>
                                            <input type="text" class="form-control" id="add_new_status"
                                                name="add_new_status" placeholder="Add Status">
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary" name="button">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table id="items_table" class="table dataTable no-footer">
                                <thead>
                                    <tr>
                                        <th>S.NO</th>
                                        <th>Invoice No</th>
                                        <th>Invoice Date</th>
                                        <th>Warranty Expire Date</th>
                                        <th>Follow Up Date</th>
                                        <th>Customer Code</th>
                                        <th>Customer Name</th>
                                        <th>Warranty (years)</th>
                                        <th>Item Code</th>
                                        <th>Item Description</th>
                                        <th>Product Category</th>
                                        <th>Quantity</th>
                                        <th>Item Group</th>
                                        <th>Sales Emp Name</th>
                                        <th>Invoice Total</th>
                                        <th>Days Since Invoice</th>
                                        <th>Status</th>
                                        <th>Updated Status</th>
                                        <th>Update Status</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr id="totals_row">
                                        <th colspan="10" style="text-align:right;">Total:</th>
                                        <th></th>
                                        <th id="total_quantity">0.00</th>
                                        <th colspan="2"></th>
                                        <th id="top_invoice_total">0.00</th>
                                        <th colspan="4"></th>
                                    </tr>
                                </tfoot>
                            </table>

                        </div>
                    </div>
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

            var itemsTable = $('#items_table').DataTable({
                "dom": '<"html5buttons"B>tp',
                "buttons": buttons,
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "{{ url('sales_warranty_refresh_report') }}",
                    "type": "GET",
                    "data": function(d) {
                        d.search = $('#search').val();
                        d.length = $('#page_length').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                        d.sales_emp_name = $('#sales_emp_name').val();
                        d.status = $('#status').val();
                        d.updated_status = $('#updated_status').val();
                    },
                },

                "columns": [{
                        "data": "id",
                        "name": "id",
                        "defaultContent": '-'
                    },

                    {
                        "data": "invoice_no",
                        "name": "invoice_no",
                        "defaultContent": '-'
                    },

                    {
                        "data": "invoice_date",
                        "name": "invoice_date",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (!data) return '-';
                            let date = new Date(data);
                            let day = ('0' + date.getDate()).slice(-2);
                            let month = ('0' + (date.getMonth() + 1)).slice(-2);
                            let year = date.getFullYear();
                            return `${day}-${month}-${year}`;
                        }
                    },

                    {
                        "data": "warranty_expire_date",
                        "name": "warranty_expire_date",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (!data) return '-';
                            let date = new Date(data);
                            let day = ('0' + date.getDate()).slice(-2);
                            let month = ('0' + (date.getMonth() + 1)).slice(-2);
                            let year = date.getFullYear();
                            return `${day}-${month}-${year}`;
                        }
                    },

                    {
                        "data": "follow_up_date",
                        "name": "follow_up_date",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (!data) return '-';
                            let date = new Date(data);
                            let day = ('0' + date.getDate()).slice(-2);
                            let month = ('0' + (date.getMonth() + 1)).slice(-2);
                            let year = date.getFullYear();
                            return `${day}-${month}-${year}`;
                        }
                    },

                    {
                        "data": "customer_code",
                        "name": "customer_code",
                        "defaultContent": '-'
                    },

                    {
                        "data": "customer_name",
                        "name": "customer_name",
                        "defaultContent": '-',
                    },

                    {
                        "data": "warranty_years",
                        "name": "warranty_years",
                        "defaultContent": '-'
                    },

                    {
                        "data": "item_code",
                        "name": "item_code",
                        "defaultContent": '-'
                    },

                    {
                        "data": "item_description",
                        "name": "item_description",
                        "defaultContent": '-'
                    },

                    {
                        "data": "product_category",
                        "name": "product_category",
                        "defaultContent": '-'
                    },

                    {
                        "data": "quantity",
                        "name": "quantity",
                        "defaultContent": '-',
                    },

                    {
                        "data": "item_group",
                        "name": "item_group",
                        "defaultContent": '-'
                    },

                    {
                        "data": "sales_employee_name",
                        "name": "sales_employee_name",
                        "defaultContent": '-'
                    },

                    {
                        "data": "invoice_total",
                        "name": "invoice_total",
                        "defaultContent": '-',
                        "className": "text-end"
                    },

                    {
                        "data": "days_since_invoice",
                        "name": "days_since_invoice",
                        "defaultContent": '-',
                        "className": "text-end"
                    },

                    {
                        "data": "status",
                        "name": "status",
                        "defaultContent": '-'
                    },

                    {

                        "data": "updated_status",
                        "name": "updated_status",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            if (!data) return '-';
                            const color = stringToColor(data);
                            return `<span style="background-color: ${color}; color: #fff; padding: 5px 10px; border-radius: 12px; font-size: 0.85rem;">${data}</span>`;
                        }
                    },
                    {
                        "data": "update_status",
                        "name": "update_status",
                        "defaultContent": '-',
                        "render": function(data, type, row) {
                            return `
                            <a href="javascript:void(0);" 
                            class="btn btn-sm btn-primary update-status-btn" 
                            data-id="${row.id}"
                            data-quantity="${row.quantity}">
                            Update Status
                            </a>`;
                        }
                    },
                ],

                "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                    var page = this.api().page.info().page;
                    var length = this.api().page.info().length;
                    var index = (page * length + (iDisplayIndex + 1));
                    $('td:eq(0)', nRow).html(index);
                },
                "drawCallback": function(data) {
                    var response = data.json;
                    console.log(response);

                    if (response) {

                        $('#total_quantity').text(
                            response.total_quantity ?
                            Number(response.total_quantity).toLocaleString('en-IN', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }) :
                            '0.00'
                        );
                        $('#top_invoice_total').text(
                            response.top_invoice_total ?
                            Number(response.top_invoice_total).toLocaleString('en-IN', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }) :
                            '0.00'
                        );

                    }
                }

            });

            $('#search').on('keyup', function() {
                itemsTable.draw();
            });

            $('#page_length').change(function() {
                itemsTable.page.len($(this).val()).draw();
            });

            $('#start_date, #end_date').on('change', function() {
                itemsTable.draw();
            });

            $('#sales_emp_name').on('change', function() {
                itemsTable.draw();
            });

            $('#status').on('change', function() {
                itemsTable.draw();
            });

            $('#updated_status').on('change', function() {
                itemsTable.draw();
            });


        });

        $('#exportExcel').on('click', function() {
            var searchItems = $('#search').val();
            var pageLength = $('#page_length').val();

            window.location.href = "{{ url('export-sales-report') }}?group_type_item=" + salesType +
                "&start_date=" + startDate + "&end_date=" + endDate + "&search=" + searchItems + "&page_length=" +
                pageLength;
        });

        $(document).on('click', '.update-status-btn', function() {
            var userId = $(this).data('id');
            var Quantity = $(this).data('quantity');
            console.log("Clicked ID: " + userId);
            console.log("Quantity ID: " + Quantity);


            $('#update_active_status #id').val(userId);
            $('#update_active_status #quantity_value').val(Quantity);

            var myModal = new bootstrap.Modal(document.getElementById('update_active_status'));
            myModal.show();
        });

        $(document).ready(function() {
            $('#status_id').change(function() {
                if ($(this).val() === 'add_new') {
                    $('#define_new_delivery').show();
                } else {
                    $('#define_new_delivery').hide();
                }
            });
        });


        $("#update_status").validate({
            errorClass: "state-error",
            validClass: "state-success",
            errorElement: "em",
            ignore: [],

            /* @validation rules
            ------------------------------------------ */
            rules: {

            },
            /* @validation error messages
            ---------------------------------------------- */

            messages: {

            },
            submitHandler: function(form) {

                $.ajax({
                    url: public_path + '/update-warranty-status',
                    method: 'post',
                    data: new FormData($("#update_status")[0]),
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

        function stringToColor(str) {
            let hash = 0;
            for (let i = 0; i < str.length; i++) {
                hash = str.charCodeAt(i) + ((hash << 5) - hash);
            }
            const color = '#' + ((hash >> 24) & 0xFF).toString(16).padStart(2, '0') +
                ((hash >> 16) & 0xFF).toString(16).padStart(2, '0') +
                ((hash >> 8) & 0xFF).toString(16).padStart(2, '0');
            return color;
        }
        document.addEventListener('DOMContentLoaded', function() {
            const selectElement = document.getElementById('sales_emp_name');
            if (selectElement) {
                const firstOption = selectElement.querySelector('option[value=""]');
                if (firstOption) {
                    function toggleDisabledOption() {
                        if (selectElement.value) {
                            firstOption.disabled = true;
                        } else {
                            firstOption.disabled = false;
                        }
                    }
                    toggleDisabledOption();
                    selectElement.addEventListener('change', toggleDisabledOption);
                }
            }
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#sales_emp_name").select2();
            $("#status").select2();
            $("#updated_status").select2();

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
