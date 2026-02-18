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
                <h5 class="card-title">Account Details Reports</h5>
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
                    </div>
                </div>


                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table id="items_table" class="table dataTable no-footer">
                                <thead>
                                    <tr>
                                        <th>S.NO</th>
                                        <th>Customer Code</th>
                                        <th>Customer Name</th>
                                        <th>Bp Created Date</th>
                                        <th>Bp Group</th>
                                        <th>Sales Employee Code</th>
                                        <th>Sales Employee Name</th>
                                        <th>First Invoice Docentry</th>
                                        <th>First Invoice DocNum</th>
                                        <th>First Invoice Date</th>
                                        <th>First Invoice Total</th>
                                        <th>No of Devices</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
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
                "ordering": true,
                "ajax": {
                    "url": "{{ url('account_details_report_json') }}",
                    "type": "GET",
                    "data": function(d) {
                        d.search = $('#search').val();
                        d.length = $('#page_length').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                        d.sales_emp_name = $('#sales_emp_name').val();
                    },
                },
                "columns": [{
                        "data": "id",
                        "name": "id",
                        "defaultContent": '-'
                    },
                    {
                        "data": "customer_code",
                        "name": "customer_code",
                        "defaultContent": '-'
                    },
                    {
                        "data": "customer_name",
                        "name": "customer_name",
                        "defaultContent": '-'
                    },
                    {
                        "data": "bp_create_date",
                        "name": "bp_create_date",
                        "defaultContent": '-',
                        "render": function(data) {
                            if (!data) return '-';
                            let date = new Date(data);
                            let day = ('0' + date.getDate()).slice(-2);
                            let month = ('0' + (date.getMonth() + 1)).slice(-2);
                            let year = date.getFullYear();
                            return `${day}-${month}-${year}`;
                        }
                    },
                    {
                        "data": "bp_group",
                        "name": "bp_group",
                        "defaultContent": '-'
                    },
                    {
                        "data": "sales_emp_code",
                        "name": "sales_emp_code",
                        "defaultContent": '-'
                    },
                    {
                        "data": "sales_emp_name",
                        "name": "sales_emp_name",
                        "defaultContent": '-'
                    },
                    {
                        "data": "first_invoice_docentry",
                        "name": "first_invoice_docentry",
                        "defaultContent": '-'
                    },
                    {
                        "data": "first_invoice_docnum",
                        "name": "first_invoice_docnum",
                        "defaultContent": '-'
                    },
                    {
                        "data": "first_invoice_date",
                        "name": "first_invoice_date",
                        "defaultContent": '-',
                        "render": function(data) {
                            if (!data) return '-';
                            let date = new Date(data);
                            let day = ('0' + date.getDate()).slice(-2);
                            let month = ('0' + (date.getMonth() + 1)).slice(-2);
                            let year = date.getFullYear();
                            return `${day}-${month}-${year}`;
                        }
                    },
                    {
                        "data": "first_invoice_total",
                        "name": "first_invoice_total",
                        "defaultContent": '-',
                        "className": "text-end"
                    },
                    {
                        "data": "no_of_devices",
                        "name": "no_of_devices",
                        "defaultContent": '-',
                        "className": "text-end"
                    },
                    {
                        "data": "created_at",
                        "name": "created_at",
                        "defaultContent": '-'
                    }
                ],
                "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                    var page = this.api().page.info().page;
                    var length = this.api().page.info().length;
                    var index = (page * length + (iDisplayIndex + 1));
                    $('td:eq(0)', nRow).html(index);
                },
                "drawCallback": function(settings) {
                    var response = settings.json;
                    console.log(response);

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

            $('#exportExcel').on('click', function() {
                var salesType = '';
                var searchItems = $('#search').val();
                var pageLength = $('#page_length').val();
                var startDate = $('#start_date').val();
                var endDate = $('#end_date').val();
                var salesEmpName = $('#sales_emp_name').val();

                var exportUrl = "{{ url('export-sales-report') }}" +
                    "?group_type_item=" + encodeURIComponent(salesType) +
                    "&start_date=" + encodeURIComponent(startDate) +
                    "&end_date=" + encodeURIComponent(endDate) +
                    "&search=" + encodeURIComponent(searchItems) +
                    "&sales_emp_name=" + encodeURIComponent(salesEmpName) +
                    "&page_length=" + encodeURIComponent(pageLength);

                window.location.href = exportUrl;
            });
        });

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
