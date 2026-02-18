@extends('layouts.app')
@section('content')
    <form id="new_quotation_form" action="javascript:void(0)" method="POST">
        {{ csrf_field() }}

        <div class="content-wrapper" id="quotation-page">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">New SaleOrder</h4>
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
                                        <label for="address">Address:</label>
                                        <select required class="form-control" name="address" id="address"
                                            data-live-search="true">
                                            <option selected value="">Select Address</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="contact">Contact:</label>
                                        <select required class="form-control" name="contact" id="contact"
                                            data-live-search="true">
                                            <option selected value="">Select Contact</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="customer_code">Customer Code:</label>
                                        <input class="form-control" name="customer_code" readonly type="text"
                                            value="" id="customer_code">
                                        <input class="form-control" name="customer_commonname" type="hidden" value=""
                                            id="customer_commonname">

                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="customer_webid">Customer WebId:</label>
                                        <input class="form-control" name="customer_webid" readonly type="text"
                                            value="" id="customer_webid">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="company">Company:</label>
                                        <select required class="form-control" name="company" id="company"
                                            data-live-search="true">
                                            <option selected value="">Select Company</option>
                                            @foreach ($companies as $company)
                                                <option value="{{ $company->id }}">{{ $company->name }}</option>
                                            @endForeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="payment_term">Payment Terms:</label>
                                        <input class="form-control" name="payment_term" type="text" value=""
                                            id="payment_term">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="status">Status:</label>
                                        <select readonly class="form-control" name="status" id="status"
                                            data-live-search="true">

                                                @foreach ($sstatuses as $status)
                                                @if ( $status->id == 1 )
                                                    <option selected
                                                        value="{{ $status->id }}">{{ $status->name }}
                                                    </option>
                                                    @endif
                                                @endForeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="valid_till">Delivery Date:</label>
                                        <input  class="form-control" name="delivery_date" type="date"
                                            value="" id="delivery_date">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="taxes">Taxes:</label>
                                        <input class="form-control" name="taxes" type="text" value=""
                                            id="taxes">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="availablity">Availablity:</label>
                                        <input class="form-control" name="availablity" type="text" value=""
                                            id="availablity">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="freight">Freight:</label>
                                        <input class="form-control" name="freight" type="text" value=""
                                            id="freight">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="validity">Validity:</label>
                                        <input class="form-control" name="validity" type="text" value=""
                                            id="validity">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="remarks">Remarks:</label>
                                        <input class="form-control" name="remarks" type="text" placeholder="Remarks"
                                            value="" id="remarks">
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
                                                data-live-search="true">
                                                <option selected value="">Select Item</option>
                                            </select>
                                        </td>
                                        <td class="bold item_desc">
                                            <select class="form-control row_item_desc select2-desc" name="row_item_desc[]"
                                                data-live-search="true">
                                                <option selected value="">Select Description</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text"  onblur="validateInteger(this); calculate_total();"
                                                name="row_item_qty[]"
                                                value="1" class="form-control">

                                        </td>
                                        <td>
                                            <input type="text" readonly name="row_item_uom_code[]"
                                                class="form-control input-transparent">
                                        </td>
                                        <td class="rate" id="rate">
                                            <input type="text" width:100px data-toggle="tooltip" title=""
                                                onblur="calculate_total();" onchange="calculate_total();"
                                                name="row_item_price[]" value="" readonly class="form-control">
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
                                                    id="dis_percentage" value="0" class="form-control text-left">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="price_af_discount">
                                                <input type="text" onblur="calculate_total(3);"
                                                    name="row_price_af_disc[]"
                                                    id="price_af_discount" class="form-control" value="0"
                                                    style="margin-bottom: 4px;">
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
                                                <input type="text" name="row_item_gst_rate[]" id="item_tax_percent"
                                                    value="" readonly class="form-control text-left">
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

            <div class="btn-bottom-toolbar bottom-transaction text-right mt-3">
                <button class="btn btn-primary mleft5 transaction-submit" type="submit">Save</button>
                <button type="button" class="btn btn-danger mleft10" onclick="location.reload();"> Cancel </button>
            </div>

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
                        url: public_path + '/store-sale-order-without-quotation',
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
                            alert('Error Try Again.')
                            if (error) {
                                var error_status = error.responseText;
                                alert(error.message);
                            }
                            $('#processingTextSubmit').hide();
                        }
                    });

                }
            });


        });

        $(document).ready(function() {
            $("#customer_id").select2({
                ajax: {
                    url: public_path + "/quotation-customer-search",
                    dataType: 'json',
                    data: function(params) {
                        var query = {
                            search: params.term,
                            type: 'user_search'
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
                minimumInputLength: 3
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
                        $('#contact').empty();
                        $('#address').append('<option value="">Select Address</option>');
                        $('#contact').append('<option value="">Select Contact</option>');
                        $.each(data.addresses, function(key, value) {
                            $('#address').append('<option value="' + value.id + '">' +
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
                                var query = {
                                    search: params.term,
                                    type: 'user_search'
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
                        minimumInputLength: 3
                    })
                    .on('select2:select', function(e) {
                        let selectedData = e.params.data;
                        let currentRow = element.closest('tr');

                        // Call API to fetch details based on the selected item_no or item_desc
                        $.ajax({
                            url: public_path + "/get-item/" + selectedData.id,
                            dataType: 'json',
                            success: function(data) {
                                // Fill in the corresponding fields in the same row
                                currentRow.find('input[name="row_item_id[]"]').val(data.id);
                                currentRow.find('input[name="row_item_price[]"]').val(data.price);
                                currentRow.find('input[name="row_item_uom_code[]"]').val(data
                                    .uom_code);
                                currentRow.find('input[name="row_item_gst_rate[]"]').val(data
                                    .gst_rate);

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
                                            <select class="form-control row_item_no select2-item" name="row_item_no[]" data-live-search="true">
                                                <option selected value="">Select Item</option>
                                            </select>
                                        </td>
                                        <td>
                                            <select class="form-control row_item_desc select2-desc" name="row_item_desc[]" data-live-search="true">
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
                                            <input type="text" onblur="calculate_total();" name="row_item_price[]" value="" readonly class="form-control">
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
                                                <input type="text" onblur="calculate_total(3);" name="row_price_af_disc[]" id="price_af_discount" class="form-control" value="0" style="margin-bottom: 4px;">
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
    </script>

    <script type="text/javascript">
        $(document).ready(function() {

            $("#new_subcategory").select2();
            $("#address").select2();
            $("#contact").select2();

        });
    </script>
@endpush
