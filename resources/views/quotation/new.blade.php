@extends('layouts.app')

@section('content')
    <style>
        .extra-info {
            font-size: 9px;
            background-color: aliceblue;
            font-weight: 500px;
        }
    </style>

    <form id="new_quotation_form" class="new-opportunity-form" action="javascript:void(0)" method="POST">
        {{ csrf_field() }}

        <input class="form-control" name="customer_code" readonly type="hidden" value="" id="customer_code">
        <input class="form-control" name="customer_commonname" type="hidden" value="" id="customer_commonname">
        <input class="form-control" name="customer_webid" readonly type="hidden" value="" id="customer_webid">

        <div class="content-wrapper" id="quotation-page">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">New Quotation</h4>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="customer_id">Customer:</label>
                                        <select required onchange="customerSection()" class="form-control"
                                            name="customer_id" id="customer_id" data-live-search="true">
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="salesEmpName">SalesEmpName: </label>
                                        <select required class="form-control" name="sales_emp_name" id="sales_emp_name"
                                            data-live-search="true">
                                            <option selected value="">Select SaleEmpName</option>
                                            @foreach ($saleEmpNames as $saleemp)
                                                <option @if ($saleemp->id == $saleemp->name) selected @endif
                                                    value="{{ $saleemp->id }}">{{ $saleemp->name }}</option>
                                                <!-- <option value="{{ $saleemp->id }}">{{ $saleemp->name }}</option> -->
                                            @endforeach
                                        </select>

                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="payment_term">Credit Days</label>
                                        <input type="text" class="form-control" id="payment_term" name="payment_term"
                                            placeholder="credit Days" readonly>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-12">
                                <div class="row">

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="address">Bill To:</label>
                                            <select required class="form-control" name="address" id="address"
                                                data-live-search="true">
                                                <option selected value="">Select BillTo</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="address_shipto">Ship To:</label>
                                            <select required class="form-control" name="address_shipto" id="address_shipto"
                                                data-live-search="true">
                                                <option selected value="">Select ShipTo</option>
                                            </select>
                                        </div>
                                    </div>


                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="card_code">Conquer Warehouse</label>
                                            <select required class="form-control" name="ship_from" id="ship_from"
                                                data-live-search="true">
                                                <option selected value="">Select ShipFrom</option>
                                                @foreach ($branches as $branch)
                                                    <option value="{{ $branch->id }}">{{ $branch->branch_name }}
                                                    </option>
                                                @endForeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3" style="">
                                        <div class="form-group">
                                            <label for="category">OpportunityName:</label>
                                            <input type="text" class="form-control" id="opportunity_name"
                                                name="opportunity_name" placeholder="OpportunityName">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="card_code">Opportunity Type:</label>
                                            <select required class="form-control" name="opportunity_type"
                                                id="opportunity_type" data-live-search="true">
                                                <option selected disabled>Opportunity Type</option>
                                                <option value="New Business">New Business</option>
                                                <option value="Renewal">Renewal</option>
                                                <option value="ReOpen">ReOpen</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3" id="oppo_renewal_type_container" style="display: none">
                                        <div class="form-group">
                                            <label for="card_code">Opportunity RenewalType:</label>
                                            <select class="form-control" name="oppo_renewal_type" id="oppo_renewal_type"
                                                data-live-search="true">
                                                <option value="">Opportunity RenewalType</option>
                                                <option value="Mac book pro">Mac book pro</option>
                                                <option value="iPad">iPad</option>
                                                <option value="iPhone">iPhone</option>
                                                <option value="iPad Pro">iPad Pro</option>
                                                <option value="Macbook">Macbook</option>
                                                <option value="MBP">MBP</option>
                                                <option value="MacLaptops">MacLaptops</option>
                                                <option value="Kiran Photography">Kiran Photography</option>
                                                <option value="IT Infra - Laptop">IT Infra - Laptop</option>
                                                <option value="Single Customer">Single Customer</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="card_code">Opportunity SubType:</label>
                                            <input list="oppo_sub_types" placeholder="SubType" class="form-control"
                                                name="oppo_sub_type" id="oppo_sub_type" data-live-search="true">
                                            <datalist id="oppo_sub_types">
                                            </datalist>

                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="warranty">Warranty: </label>
                                            <select class="form-control" name="warranty" id="warranty"
                                                data-live-search="true">
                                                <option selected value="">Select Warranty</option>
                                                @foreach ($warranty_masters as $master)
                                                    <option value="{{ $master->id }}">{{ $master->name }}</option>
                                                @endforeach
                                                <option value="add_new">Add New</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- Input for Add New Warranty -->
                                    <div class="col-md-3" id="define_new_container" style="display:none;">
                                        <div class="form-group">
                                            <label for="define_new">Add Warranty: </label>
                                            <input type="text" class="form-control" id="define_new" name="define_new"
                                                placeholder="Add Warranty">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="delivery">Delivery:</label>
                                            <select class="form-control" name="delivery" id="delivery"
                                                data-live-search="true">
                                                <option selected value="">Select delivery</option>
                                                @foreach ($delivery_masters as $master)
                                                    <option value="{{ $master->id }}">{{ $master->name }}</option>
                                                @endforeach
                                                <option value="add_new_delivery">Add New</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- Input for Add New Warranty -->
                                    <div class="col-md-3" id="define_new_delivery" style="display:none;">
                                        <div class="form-group">
                                            <label for="define_delivery">Add Delivery: </label>
                                            <input type="text" class="form-control" id="define_delivery"
                                                name="define_delivery" placeholder="Add Delivery">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="validity">Validity:</label>
                                            <select class="form-control" name="validity" id="validity"
                                                data-live-search="true">
                                                <option selected value="">Select validity</option>
                                                @foreach ($validity_masters as $master)
                                                    <option value="{{ $master->id }}">{{ $master->name }}</option>
                                                @endforeach
                                                <option value="add_new_validity">Add New</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- Input for Add New Warranty -->
                                    <div class="col-md-3" id="define_new_validity" style="display:none;">
                                        <div class="form-group">
                                            <label for="define_validity">Add validity: </label>
                                            <input type="text" class="form-control" id="define_validity"
                                                name="define_validity" placeholder="Add validity">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="tax_value">Tax</label>
                                            <select class="form-control" name="tax_value" id="tax_value"
                                                data-live-search="true" onchange="updateGstRate(this)">
                                                <option selected disabled>Select Tax</option>
                                                <option value="Inclusive">GST @ 18% Inclusive</option>
                                                <option value="Exclusive">GST @ 18% Exclusive</option>
                                                <option value="sez">SEZ</option>
                                            </select>
                                        </div>
                                    </div>


                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="attachements" class="required">Attachments</label>
                                            <input type="file" class="form-control" id="attachements"
                                                name="attachements">
                                        </div>
                                    </div>

                                    <div class="col-md-3" style="">
                                        <div class="form-group">
                                            <label for="freight_charges">Freight charges</label>
                                            <input type="text" class="form-control" id="freight_charges"
                                                name="freight_charges" placeholder="Freight charges">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="expected_closing_date">Excepted Closing Date</label>
                                            <input required class="form-control" value=""
                                                name="expected_closing_date" type="date" value=""
                                                id="expected_closing_date">
                                        </div>
                                    </div>


                                </div>
                            </div> <!-- MainContent Col-12 -->
                        </div>
                    </div>
                </div>


                <div class="card items-card">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="branch_table"
                                    class="table no-footer small-padding small-heading quotation-form-table">
                                    <thead>
                                        <tr class="table-primary">
                                            <th width="12%" align="left"><i class="fa fa-exclamation-circle"
                                                    aria-hidden="true" data-toggle="tooltip"
                                                    data-title="New lines are not supported for item description. Use the item long description instead."
                                                    data-original-title="" title=""></i> Item No</th>

                                            <th width="20%" align="left">Description</th>
                                            <th width="10%" align="center">Quantity</th>
                                            <th width="10%" align="center">UOM</th>
                                            <th width="10%" align="center">&nbsp;&nbsp;Unit Price&nbsp;&nbsp;</th>
                                            <th width="10%" align="center">Discount</th>
                                            <th width="10%" align="center">Disc(%)</th>
                                            <th width="10%" align="center">Price Aft <br /> Disc.</th>
                                            <th width="10%" align="center">Total Aft Disc.</th>
                                            <th width="10%" align="center">&nbsp;&nbsp;Tax %&nbsp;&nbsp;</th>
                                            <th width="10%" align="center">Tax Value</th>
                                            <th width="15%" align="center">
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            </th>
                                            <th width="5%" align="center"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="items-row">
                                        <tr class="items">
                                            <input type="hidden" name="row_item_id[]">
                                            <td class="bold item_code">
                                                <select class="form-control row_item_no select2-item" name="row_item_no[]"
                                                    data-live-search="true" data-tags="true">
                                                    <option selected value="">Select Item</option>
                                                </select>
                                            </td>
                                            <td class="bold item_desc">
                                                <select class="form-control row_item_desc select2-desc"
                                                    name="row_item_desc[]" data-live-search="true" data-tags="true">
                                                    <option selected value="">Select Description</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" onblur="validateInteger(this); calculate_total();"
                                                    name="row_item_qty[]" value="1" class="form-control">

                                            </td>
                                            <td>
                                                <input type="text" readonly name="row_item_uom_code[]"
                                                    class="form-control input-transparent">
                                            </td>
                                            <td class="rate" id="rate">
                                                <input type="text" width:100px data-toggle="tooltip" title=""
                                                    onblur="calculate_total();" onchange="calculate_total();"
                                                    name="row_item_price[]" value="" class="form-control">
                                            </td>
                                            <td>
                                                <div class="row_discunt_val">
                                                    <input type="text" onblur="calculate_total(1);"
                                                        onchange="calculate_total(1);" name="row_item_disc[]"
                                                        id="row_discount" class="form-control" min="0"
                                                        value="0">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="dis_percentage_val">
                                                    <input type="text" name="row_item_disc_percent[]" min="0"
                                                        onblur="calculate_total(2);" onchange="calculate_total(2);"
                                                        id="dis_percentage" value="0"
                                                        class="form-control text-left">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="price_af_discount">
                                                    <input type="text" onblur="calculate_total(3);"
                                                        name="row_price_af_disc[]" id="price_af_discount"
                                                        class="form-control" value="0" style="margin-bottom: 4px;"
                                                        readonly>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="total_af_dis">
                                                    <input type="text" name="row_total_af_disc[]"
                                                        onblur="calculate_total();" onchange="calculate_total();"
                                                        id="total_af_dis" value="" readonly
                                                        class="form-control text-left">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="item_tax_pecent">
                                                    <input type="text" name="row_item_gst_rate[]"
                                                        id="item_tax_percent" value="" readonly
                                                        class="form-control text-left">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="item_tax_value">
                                                    <input type="text" name="row_item_gst_rate_value[]" id="tax_value"
                                                        value="" readonly class="form-control text-left">
                                                </div>
                                            </td>
                                            <td class="totpricetd" align="right">
                                                <p class="amount totprice form-control">0</p>
                                            </td>

                                            <!-- Add other columns as needed -->
                                            <td>
                                                <button type="button" class="btn btn-danger remove-row-btn">X</button>
                                            </td>
                                        </tr>
                                        <tr class="extra-info-row items">
                                            <td colspan="12">
                                                <div class="extra-info">
                                                    <!-- Extra item information will be displayed here -->
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr class="table-light totaltr">
                                            <td colspan="2"><strong>Total </strong></td>
                                            <td>
                                                <p id="total_qty" class="form-control">0</p>
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>
                                                <p id="total_af_disc" class="form-control">0</p>
                                            </td>
                                            <td></td>
                                            <td>
                                                <p id="total_tax" class="form-control">0</p>
                                            </td>
                                            <td>
                                                <p id="grand_total" class="form-control">0</p>
                                            </td>
                                            <td></td>
                                        </tr>
                                    </tfoot>


                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="">
                    <div class="row">
                        <div class="col-md-12" style="padding:10px 20px;">
                            <div class="form-group">
                                <label for="remarks">Other Terms and Conditions:</label>
                                <input class="form-control" name="other_term_condition" type="text"
                                    placeholder="Other Terms and Conditions" value="" id="other_term_condition">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="btn-bottom-toolbar bottom-transaction" style="text-align: end">
                    <button class="btn btn-primary transaction-submit" type="submit">Save</button>
                    <button type="button" class="btn btn-danger" onclick="location.reload();"> Cancel </button>
                </div>
                <br /><br />

            </div>
    </form>
@endsection




@push('scripts')
    <script>
        function validateInteger(inputElement) {
            var value = inputElement.value;
            var isInteger = /^[0-9]+$/.test(value);
            if (!isInteger && value !== '') {
                alert("Please enter a valid integer value.");
                inputElement.value = '1';
                inputElement.focus();
            }
        }


        $(document).ready(function() {
            // Handle radio button change

            $("#new_quotation_form").validate({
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

                    if ($('select[name="row_item_no[]"]').filter(function() {
                            return this.value !== "";
                        }).length === 0) {
                        Swal.fire({
                            type: 'warning',
                            title: 'At least one item is required.',
                            showConfirmButton: true,
                        });
                        return false;
                    }


                    if (!confirm('Are you sure to Submit?'))
                        return false;


                    $('#processingTextSubmit').show();
                    $.ajax({
                        url: public_path + '/store-quotation',
                        method: 'post',
                        data: new FormData($("#new_quotation_form")[0]),
                        dataType: 'json',
                        async: false,
                        cache: false,
                        processData: false,
                        contentType: false,
                        success: function(result) {
                            $('#processingTextSubmit').hide();
                            if (result.success == 1) {

                                Swal.fire({
                                    type: 'success',
                                    title: result.message,
                                    showConfirmButton: true,
                                    // timer: 1500
                                });

                                location.reload();

                                window.location.href = "{{ url('quotations') }}";



                            } else {
                                Swal.fire({
                                    type: 'warning',
                                    title: result.message,
                                    showConfirmButton: true,
                                    // timer: 1500
                                });
                                // swal("Error", result.message, "warning");
                            }
                        },
                        error: function(error) {
                            if (error) {
                                var error_status = error.responseText;
                                alert(error_status.message);
                            }
                            $('#processingTextSubmit').hide();
                        }
                    });

                }
            });


        });

        $(document).ready(function() {
            // var branch = $('#branch').val();
            // if (branch == '') {
            //     alert('Branch is required');
            //     return;
            // }

            $("#customer_id").select2({
                ajax: {
                    url: public_path + "/quotation-customer-search",
                    dataType: 'json',
                    data: function(params) {

                        var branch = $('#branch').val();

                        var query = {
                            search: params.term,
                            type: 'user_search',
                            branch: branch
                        }

                        // Query parameters will be ?search=[term]&type=user_search
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    }
                },
                cache: true,
                placeholder: 'Search for a Customer...',
                allowClear: true,
                debug: true,
                minimumInputLength: 1
            });


        });



        function customerSection() {
            var customerId = $('#customer_id').val();
            if (customerId) {
                $.ajax({
                    url: public_path + '/get-cust-addrs-contacts/' + customerId,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {

                        $('#address').empty();
                        $('#address_shipto').empty();
                        $('#contact').empty();
                        $('#address').append('<option value="">Select BillTo</option>');
                        $('#contact').append('<option value="">Select Contact</option>');
                        $('#address_shipto').append('<option value="">Select ShipTo</option>');
                        //     let salesname = data.sales_emp_name.trim();
                        //     let $salesEmpSelect = $('#sales_emp_name');

                        // let optionExists = $salesEmpSelect.find(`option[value="${salesname}"]`).length > 0;
                        // if (!optionExists) {
                        //     $salesEmpSelect.append(`<option value="${salesname}">${salesname}</option>`);
                        // }

                        // $salesEmpSelect.val(salesname).trigger('change');


                        let salesname = data.sales_emp_name.trim();
                        let $salesEmpSelect = $('#sales_emp_name');

                        // Add the option if it doesn't exist
                        if ($salesEmpSelect.find(`option[value="${salesname}"]`).length === 0) {
                            $salesEmpSelect.append(`<option value="${salesname}">${salesname}</option>`);
                        }

                        // Set the value and trigger any change listeners
                        $salesEmpSelect.val(salesname).trigger('change');

                        // Disable the dropdown to make it non-editable
                        $salesEmpSelect.prop('disabled', true);

                        // Add a hidden input to ensure value is submitted with the form
                        if ($('#hidden_sales_emp_name').length === 0) {
                            $('<input>').attr({
                                type: 'hidden',
                                id: 'hidden_sales_emp_name',
                                name: 'sales_emp_name',
                                value: salesname
                            }).appendTo('form'); // adjust selector if your form has a specific ID or class
                        } else {
                            $('#hidden_sales_emp_name').val(salesname);
                        }

                        $.each(data.addresses, function(key, value) {
                            $('#address').append('<option value="' + value.id + '">' +
                                (value.street || '') + ' ' +
                                (value.city || '') + ' ' +
                                (value.state || '') + ' ' +
                                (value.country || '') + '-' +
                                (value.zip_code || '') +
                                '</option>');
                        });

                        $.each(data.addresses_shipto, function(key, value) {
                            $('#address_shipto').append('<option value="' + value.id + '">' +
                                (value.street || '') + ' ' +
                                (value.city || '') + ' ' +
                                (value.state || '') + ' ' +
                                (value.country || '') + '-' +
                                (value.zip_code || '') +
                                '</option>');
                        });

                        $.each(data.contacts, function(key, value) {
                            $('#contact').append('<option value="' + value.id + '">' +
                                (value.name || '') + ' ' +
                                (value.cellolar || '') +
                                '</option>');
                        });

                        $('#payment_term').val(data.payment_term || "Immediate");
                        $('#customer_code').val(data.card_code);
                        $('#customer_webid').val(data.web_id);
                        $('#customer_commonname').val(data.u_trpbpnm);
                    }
                });
            } else {
                $('#customer_code').empty();
                $('#customer_webid').empty();
                // $('#address').empty();
                // $('#contact').empty();
            }
        }






        $(document).ready(function() {
            function initializeSelect2(element, type) {
                let url = '';

                // Determine the API URL based on the type of field
                if (type === 'item_no') {
                    url = public_path + "/item-search/item_no";
                } else if (type === 'item_desc') {
                    url = public_path + "/item-search/item_desc";
                }

                element.select2({
                        ajax: {
                            url: url, // Use the determined URL
                            dataType: 'json',
                            data: function(params) {
                                var customer_id = $('#customer_id').val();
                                if (!customer_id) {
                                    alert('Select Customer field');
                                    return false;
                                }
                                var query = {
                                    search: params.term,
                                    type: 'user_search',
                                };
                                return query;
                            },
                            processResults: function(data) {
                                return {
                                    results: data
                                };
                            },
                            cache: true
                        },
                        placeholder: 'Search for an Item...',
                        allowClear: true,
                        minimumInputLength: 1
                    })
                    .on('select2:select', function(e) {
                        let selectedData = e.params.data;
                        let currentRow = element.closest('tr');
                        var customer_id = $('#customer_id').val();
                        var tax_val = $('#tax_value').val();

                        // Call API to fetch details based on the selected item_no or item_desc
                        $.ajax({
                            url: public_path + "/get-quotationitem-price/" + selectedData.id + "/" +
                                customer_id,
                            dataType: 'json',
                            success: function(data) {
                                // Fill in the corresponding fields in the same row
                                currentRow.find('input[name="row_item_id[]"]').val(data.id);
                                currentRow.find('input[name="row_item_price[]"]').val(data.price);
                                currentRow.find('input[name="row_item_price[]"]').prop('readonly',
                                    true);
                                currentRow.find('input[name="row_item_gst_rate[]"]').prop(
                                    'readonly', true);
                                currentRow.find('input[name="row_item_uom_code[]"]').val(data
                                    .uom_code);
                                // currentRow.find('input[name="row_item_gst_rate[]"]').val(data
                                //     .gst_rate);
                                if (tax_val == 'sez') {
                                    currentRow.find('input[name="row_item_gst_rate[]"]').val(0);

                                } else {
                                    currentRow.find('input[name="row_item_gst_rate[]"]').val(data
                                        .gst_rate);
                                }

                                let $extraInfoRow = currentRow.next('.extra-info-row');
                                let $extraInfoDiv = $extraInfoRow.find('.extra-info');
                                $extraInfoDiv.html(`
                                    <span style="color: black; font-weight: bold;">Description:</span>
                                    <span style="color: #ae700c; font-weight: bold;">${data.item_desc || 'NULL'}</span>
                                `).show();

                                if (type === 'item_no') {
                                    // Manually add the description option
                                    let newOption = new Option(data.item_desc, data.id, true, true);
                                    currentRow.find('.select2-desc').append(newOption).trigger(
                                        'change');
                                } else if (type === 'item_desc') {
                                    // Manually add the item number option
                                    let newOption = new Option(data.item_no, data.id, true, true);
                                    currentRow.find('.select2-item').append(newOption).trigger(
                                        'change');
                                }

                                calculate_total(0, currentRow);
                            }
                        });

                        // Add a new row only if the last Select2 elements are not empty
                        if ($('.items-row .items:last .select2-item').val() !== '' ||
                            $('.items-row .items:last .select2-desc').val() !== '') {
                            addNewRow();
                        }
                    });


            }

            function addNewRow() {
                let newRow = `
           <tr class="items">
             <input type="hidden" name="row_item_id[]">
                                        <td class="bold item_code">
                                            <select class="form-control row_item_no select2-item" name="row_item_no[]" data-tags="true" data-live-search="true">
                                                <option selected value="">Select Item</option>
                                            </select>
                                        </td>
                                        <td>
                                            <select class="form-control row_item_desc select2-desc" name="row_item_desc[]" data-tags="true" data-live-search="true">
                                                <option selected value="">Select Description</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" onblur="calculate_total();" onchange="validateInteger(this); calculate_total();" name="row_item_qty[]" value="1" class="form-control" >

                                        </td>
                                        <td>
                                            <input type="text" name="row_item_uom_code[]" readonly class="form-control input-transparent">
                                        </td>
                                        <td class="rate" id="rate">
                                            <input type="text" onblur="calculate_total();" name="row_item_price[]" value="" class="form-control">
                                        </td>
                                        <td>
                                            <div class="row_discunt_val">
                                                <input type="text" onblur="calculate_total(1);" onchange="calculate_total(1);" name="row_item_disc[]" id="row_discount" class="form-control" min="0" value="0">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="dis_percentage_val">
                                                <input type="text" name="row_item_disc_percent[]"  min="0" onblur="calculate_total(2);" onchange="calculate_total(2);" id="dis_percentage" value="0" class="form-control text-left">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="price_af_discount">
                                                <input type="text" onblur="calculate_total(3);" name="row_price_af_disc[]" id="price_af_discount" class="form-control" value="0" style="margin-bottom: 4px;" readonly>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="total_af_dis">
                                                <input type="text" name="row_total_af_disc[]" onblur="calculate_total();" onchange="calculate_total();" id="total_af_dis" value="" readonly class="form-control text-left">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="item_tax_pecent">
                                                <input type="text" name="row_item_gst_rate[]" id="item_tax_percent" value="" readonly class="form-control text-left">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="item_tax_value">
                                                <input type="text" name="row_item_gst_rate_value[]" id="tax_value" value="" readonly class="form-control text-left">
                                            </div>
                                        </td>
                                        <td class="totpricetd" align="right">
                                         <p class="amount totprice form-control">0</p>
                                        </td>

                                        <!-- Add other columns as needed -->
                                        <td>
                                            <button type="button" class="btn btn-danger remove-row-btn">X</button>
                                        </td>
                                    </tr>
                                    <tr class="extra-info-row ">
                                        <td colspan="6">
                                            <div class="extra-info">
                                                <!-- Extra item information will be displayed here -->
                                            </div>
                                        </td>
                                    </tr>`;

                // Append the new row
                $('.items-row').append(newRow);

                // Initialize Select2 on the new row for both item and description fields
                initializeSelect2($('.items-row .items:last .select2-item'), 'item_no');
                initializeSelect2($('.items-row .items:last .select2-desc'), 'item_desc');
            }

            // Initialize Select2 on the first row for both item and description fields
            initializeSelect2($('.select2-item'), 'item_no');
            initializeSelect2($('.select2-desc'), 'item_desc');

            // Remove a row
            $('.items-row').on('click', '.remove-row-btn', function() {
                $(this).closest('.items').remove();
                grandTotal();
            });
        });

        $(document).on('select2:unselecting', '.select2-desc, .select2-item', function(e) {
            var $row = $(this).closest('tr');
            e.preventDefault();

            $row.find('input[name="row_item_id[]"]').val('');
            $row.find('input[name="row_item_qty[]"]').val('1');
            $row.find('input[name="row_item_uom_code[]"]').val('');
            $row.find('input[name="row_item_price[]"]').val('');
            $row.find('input[name="row_item_disc[]"]').val('0');
            $row.find('input[name="row_item_disc_percent[]"]').val('0');
            $row.find('input[name="row_price_af_disc[]"]').val('');
            $row.find('input[name="row_total_af_disc[]"]').val('');
            $row.find('input[name="row_item_gst_rate[]"]').val('');
            $row.find('input[name="row_item_gst_rate_value[]"]').val('');
            $row.find('.amount').text('0');

            $row.find('.select2-item').val(null).trigger('change');
            $row.find('.select2-desc').val(null).trigger('change');

            grandTotal();
        });


        function updateGstRate() {
            let selectedTax = $('#tax_value').val();
            // alert('tax value is ' + selectedTax);
            // console.log('Selected Tax: ' + selectedTax);
            if (selectedTax === 'sez') {

                $('input[name="row_item_gst_rate[]"]').each(function() {
                    $(this).val(0);
                });
                $('input[name="row_item_gst_rate_value[]"]').each(function() {
                    $(this).val(0);
                });

            }
        }


        function calculate_total(caller = 0, $row = null) {

            // var $row = $(event.target).closest('tr');
            var $row = $row || $(event.target).closest('tr');
            var qty = parseFloat($row.find('input[name="row_item_qty[]"]').val()) || 0;
            var price = parseFloat($row.find('input[name="row_item_price[]"]').val()) || 0;

            if (price == 0) {
                grandTotal();
                return;
            }

            if (caller == 3) {
                let InputPriceAfterDisc = parseFloat($row.find('input[name="row_price_af_disc[]"]').val()) || 0;
                let discountInp = price - InputPriceAfterDisc;
                $row.find('input[name="row_item_disc[]"]').val(discountInp);
                caller = 1;
            }

            var discount = parseFloat($row.find('input[name="row_item_disc[]"]').val()) || 0;
            var discountPercent = parseFloat($row.find('input[name="row_item_disc_percent[]"]').val()) || 0;
            if (caller === 2) {
                discount = (price * discountPercent) / 100;
                $row.find('input[name="row_item_disc[]"]').val(discount.toFixed(2));
            }

            if (caller === 1) {
                // if (price == 0)
                discountPercent = (discount / price) * 100;

                $row.find('input[name="row_item_disc_percent[]"]').val(discountPercent.toFixed(2));
            }

            var priceAfterDiscount = price - discount;
            $row.find('input[name="row_price_af_disc[]"]').val(priceAfterDiscount.toFixed(2));

            var totalAfterDiscount = priceAfterDiscount * qty;
            $row.find('input[name="row_total_af_disc[]"]').val(totalAfterDiscount.toFixed(2));

            var taxPercent = parseFloat($row.find('input[name="row_item_gst_rate[]"]').val()) || 0;
            var taxPerItem = (priceAfterDiscount * taxPercent) / 100;
            var taxValue = Math.round((totalAfterDiscount * taxPercent) / 100);
            $row.find('input[name="row_item_gst_rate_value[]"]').val(taxValue.toFixed(2));


            $row.find('.amount').text(Math.round(totalAfterDiscount + taxValue).toFixed(2));

            grandTotal();
        }

        function grandTotal() {
            var grandTotal = 0;
            var totalTax = 0;
            var totalQty = 0;
            var totalAfterDisc = 0;

            $('.items').each(function() {
                var finalAmount = parseFloat($(this).find('.amount').text()) || 0;
                grandTotal += finalAmount;

                var taxValue = parseFloat($(this).find('input[name="row_item_gst_rate_value[]"]').val()) || 0;
                totalTax += taxValue;

                var priceAfterDisc = parseFloat($(this).find('input[name="row_total_af_disc[]"]').val()) || 0;
                totalAfterDisc += priceAfterDisc;

                var itemNo = $(this).find('select[name="row_item_no[]"]')
                    .val(); // Check if row_item_no[] is not empty
                if (itemNo !== '' && itemNo !== null) {
                    var qty = parseFloat($(this).find('input[name="row_item_qty[]"]').val()) || 0;
                    totalQty += qty; // Count quantity only if item_no is not empty
                }
            });

            $('#grand_total').text(grandTotal.toFixed(2));
            $('#total_tax').text(totalTax.toFixed(2));
            $('#total_af_disc').text(totalAfterDisc.toFixed(2));
            $('#total_qty').text(totalQty);
        }

        $(document).ready(function() {
            $('#opportunity_type').change(function() {
                var selectedValue = $(this).val();
                var $renewalContainer = $('#oppo_renewal_type_container');
                var $subTypeDropdown = $('#oppo_sub_types');

                // Clear previous options in sub_type dropdown
                $subTypeDropdown.empty().append('<option selected disabled>Sub Type</option>');

                if (selectedValue === 'New Business') {

                    $renewalContainer.hide();
                    $subTypeDropdown.append('<option value="Entirely New">');
                    $subTypeDropdown.append('<option value="Expand">');
                    $subTypeDropdown.append('<option value="Initial Fill">');
                    $subTypeDropdown.append('<option value="Service">');
                    $subTypeDropdown.append('<option value="Upsell">');

                } else if (selectedValue === 'Renewal') {
                    $renewalContainer.show();
                    $subTypeDropdown.empty();

                } else if (selectedValue === 'ReOpen') {
                    $renewalContainer.hide();
                    $subTypeDropdown.empty();
                }
            });
        });


        $(document).ready(function() {
            $('#warranty').change(function() {
                if ($(this).val() === 'add_new') {
                    $('#define_new_container').show();
                } else {
                    $('#define_new_container').hide();
                }
            });
        });

        $(document).ready(function() {
            $('#delivery').change(function() {
                if ($(this).val() === 'add_new_delivery') {
                    $('#define_new_delivery').show();
                } else {
                    $('#define_new_delivery').hide();
                }
            });
        });

        $(document).ready(function() {
            $('#validity').change(function() {
                if ($(this).val() === 'add_new_validity') {
                    $('#define_new_validity').show();
                } else {
                    $('#define_new_validity').hide();
                }
            });
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function() {

            $("#new_subcategory").select2();
            $("#address").select2();
            $("#address_shipto").select2();
            $("#contact").select2();
            $("#sales_emp_name").select2();
            $("#warranty").select2();
            $("#delivery").select2();
            $("#validity").select2();




        });
    </script>
@endpush
