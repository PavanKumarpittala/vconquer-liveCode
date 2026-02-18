@extends('layouts.app')
@section('content')
 <form id="new_quotation_form" action="javascript:void(0)" method="POST">
    {{ csrf_field() }}

    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">New Quotation</h4>
                <div class="row">
                    <div class="col-md-12"> <!-- MainContent Col-12 -->
                        {{-- <form id="new_quotation_form" action="javascript:void(0)" method="POST">
                            {{ csrf_field() }}
                        </form> --}}

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="customer_id">Customer:</label>
                                    <select required onchange="customerSection()" class="form-control md-select2"
                                        name="customer_id" id="customer_id" data-live-search="true">
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6"></div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="address">Address:</label>
                                    <select required class="form-control md-select2" name="address" id="address"
                                        data-live-search="true">
                                        <option selected value="">Select Address</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="contact">Contact:</label>
                                    <select required class="form-control md-select2" name="contact" id="contact"
                                        data-live-search="true">
                                        <option selected value="">Select Contct</option>
                                    </select>
                                </div>
                            </div>

                        </div>

                    </div> <!-- MainContent Col-12 -->
                </div>
            </div>
        </div>

        <div class="card item-card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12"> <!-- MainContent Col-12 -->



                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="item">Item:</label>
                                    <select onchange="itemSelected()" class="form-control md-select2" name="item"
                                        id="item" data-live-search="true">
                                        <option selected value="">Select Item</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6"></div>
                        </div>
                    </div> <!-- MainContent Col-12 -->
                </div>
            </div>
        </div>

        <div class="card items-card">
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table id="branch_table" class="table no-footer small-padding">
                            <thead>
                                <tr class="table-primary">
                                    <th width="10%" align="left"><i class="fa fa-exclamation-circle"
                                            aria-hidden="true" data-toggle="tooltip"
                                            data-title="New lines are not supported for item description. Use the item long description instead."
                                            data-original-title="" title=""></i> Item No</th>

                                    <th width="20%" align="left">Description</th>
                                    <th width="10%" class="qty" align="center">QTY<br />UOM</th>
                                    <th width="13%" align="right">Unit Price</th>
                                    <th width="10%" align="right">Discount<p>Discount %</p></th>
                                    <th width="15%" align="right">Price after Disc. <p>Total After Disc.
                                        </p></th>
                                    <th width="10%" align="right">Tax % <br /> Tax Value</th>
                                    <th width="20%" align="right">Total</th>
                                    <th width="5%" align="right"></th>
                                </tr>
                            </thead>
                            <tbody class="items-row">
                                <tr class="main table-secondary">
                                    <input type="hidden" name="item_id" id="item_id">
                                    <td>
                                        <textarea name="item_no" id="item_no" rows="2" class="form-control" placeholder="Item No" readonly></textarea>
                                    </td>
                                    <td>
                                        <textarea name="item_desc" id="item_desc" rows="2" class="form-control" placeholder="Item description" readonly></textarea>
                                    </td>
                                    <td>
                                        <input type="number" name="quantity" id="quantity" min="1" value="1" class="form-control" placeholder="Quantity">
                                        <input type="text" readonly name="uom_code" id="uom_code" class="form-control" placeholder="Unit">
                                    </td>
                                    <td>
                                        <input type="text" name="price" id="price" class="form-control" placeholder="Rate">
                                    </td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                        <div class="item_tax_percent">
                                            <input type="text" name="gst_rate" readonly placeholder="Tax" id="gst_rate" value="" class="form-control">
                                        </div>
                                    </td>
                                    <td></td>
                                    <td>
                                        <button type="button" onclick="add_item_to_table(); return false;" class="btn pull-right btn-primary btn-sm">
                                            <i class="ti-check"></i>
                                        </button>
                                    </td>
                                </tr>




                            </tbody>
                            <tfoot>
                                <tr class="table-light">
                                    <td colspan="7" align="right"><strong>Total </strong></td>
                                    <td id="grand_total" align="right">0.00</td>
                                    <td></td>
                                </tr>
                            </tfoot>


                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="btn-bottom-toolbar bottom-transaction text-right">

        <button type="button" class="btn btn-danger mleft10"> Cancel  </button>
        <button class="btn btn-primary mleft5 transaction-submit" type="submit">Save</button>
   </div>

</form>

@endsection




@push('scripts')
    <script>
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

                    if ($('tr.items').length === 0) {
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

        $("#item").select2({
            ajax: {
                url: public_path + "/item-search",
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
            placeholder: 'Search for a Item...',
            allowClear: true,
            minimumInputLength: 3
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
                                value.street + ' ' + value.city + ' ' + value.state + ' ' + value
                                .country + '-' + value.zip_code + '</option>');
                        });

                        $.each(data.contacts, function(key, value) {
                            $('#contact').append('<option value="' + value.id + '">' +
                                value.name + ' ' + value.cellolar + ' ' + value.e_mail_l +
                                '</option>');
                        });
                    }
                });
            } else {
                // $('#address').empty();
                // $('#contact').empty();
            }
        }

        function itemSelected() {
            var itemId = $('#item').val();
            if (itemId) {
                $.ajax({
                    url: public_path + '/get-item/' + itemId,
                    type: "GET",
                    dataType: "json",
                    success: function(res) {

                        if (res.success) {
                            $('#item_id').val(res.item.id);
                            $('#item_no').val(res.item.item_no);
                            $('#item_desc').val(res.item.item_desc);
                            $('#uom_code').val(res.item.uom_code);
                            $('#gst_rate').val(res.item.gst_rate);
                            $('#price').val(res.item.price);

                        } else {
                            alert(res.message)
                        }

                    }
                });
            } else {
                // $('#address').empty();
                // $('#contact').empty();
            }
        }



        function delete_item(item) {
            $(item).closest('tr').remove();
            grandTotal();
        }

        function add_item_to_table() {

            let item_id = $('#item_id').val();

            if (item_id == '') return false;

            let item_no = $('#item_no').val();
            let item_desc = $('#item_desc').val();
            let quantity = $('#quantity').val();
            let uom_code = $('#uom_code').val();
            let price = parseFloat($('#price').val()).toFixed(2);
            let gst_rate = $('#gst_rate').val();

            let price_af_disc = price;
            let price_total_af_disc = quantity * price;
            let tax_value = price * gst_rate / 100;
            let total = price_total_af_disc * (gst_rate / 100 + 1);

            let row = `

                    <tr class="items">
                        <input type="hidden" name="row_item_id[]" value="${item_id}">
                        <td class="bold item_code">
                            <textarea name="row_item_no[]" class="form-control" rows="3" aria-invalid="false">${item_no}</textarea>
                        </td>
                        <td>
                            <textarea name="row_item_desc[]" class="form-control" rows="3" aria-invalid="false">${item_desc}</textarea>
                        </td>
                        <td>
                            <input type="number" min="1" onblur="calculate_total();" onchange="calculate_total();" data-quantity="" name="row_item_qty[]" value="${quantity}" class="form-control">
                            <input type="text" placeholder="" name="row_item_uom_code[]" class="form-control input-transparent text-right" value="${uom_code}">
                        </td>
                        <td class="rate" id="rate">
                            <input type="number" data-toggle="tooltip" title="" onblur="calculate_total();" onchange="calculate_total();" name="row_item_price[]" value="${price}" readonly class="form-control">
                        </td>
                        <td>
                            <div class="row_discunt_val">
                                <input type="text" onblur="calculate_total(1);" onchange="calculate_total(1);" name="row_item_disc[]" id="row_discount" class="form-control" min="0" value="0.00" style="margin-bottom: 4px;">
                            </div>
                            <div class="dis_percentage_val">
                                <input type="number" name="row_item_disc_percent[]"  min="0" onblur="calculate_total(2);" onchange="calculate_total(2);" id="dis_percentage" value="0.00" class="form-control text-left">
                            </div>
                        </td>
                        <td>
                            <div class="price_af_discount">
                                <input type="text" onblur="calculate_total();" onchange="calculate_total();" name="row_price_af_disc[]" id="price_af_discount" readonly class="form-control" value="${price_af_disc}" style="margin-bottom: 4px;">
                            </div>
                            <div class="total_af_dis">
                                <input type="number" name="row_total_af_disc[]" onblur="calculate_total();" onchange="calculate_total();" id="total_af_dis" value="${price_total_af_disc}" readonly class="form-control text-left">
                            </div>
                        </td>
                        <td>
                            <div class="item_tax_pecent">
                                <input type="text" name="row_item_gst_rate[]" id="item_tax_percent" value="${gst_rate}" readonly class="form-control text-left">
                            </div>
                            <div class="item_tax_value">
                                <input type="text" name="row_item_gst_rate_value[]" id="tax_value" value="${tax_value}" readonly class="form-control text-left">
                            </div>
                        </td>
                        <td class="amount" align="right">${total.toFixed(2)}</td>
                        <td>
                            <button type="button" onclick="delete_item(this); return false;" class="btn pull-right btn-danger btn-sm">
                                <i class="ti-trash"></i>
                            </button>
                        </td>
                    </tr>`;

            $('.items-row').append(row);

            $('#item_id').val('');
            $('#item_no').val('');
            $('#item_desc').val('');
            $('#quantity').val('1');
            $('#uom_code').val('');
            $('#price').val('');
            $('#gst_rate').val('');
            $('#item').empty();
            $('#item').append('<option value="">Select Item</option>');

            grandTotal();

        }


        function calculate_total(caller= 0)
        {

            var $row = $(event.target).closest('tr');
            var qty = parseFloat($row.find('input[name="row_item_qty[]"]').val()) || 0;
            var price = parseFloat($row.find('input[name="row_item_price[]"]').val()) || 0;

            if (price == 0)
                return;

            var discount = parseFloat($row.find('input[name="row_item_disc[]"]').val()) || 0;
            var discountPercent = parseFloat($row.find('input[name="row_item_disc_percent[]"]').val()) || 0;
            if (caller === 2) {
                discount = (price * discountPercent) / 100;
                $row.find('input[name="row_item_disc[]"]').val(discount.toFixed(2));
            }

            if (caller === 1 ) {
                if (price == 0)
                    discountPercent = (discount / price) * 100;

                $row.find('input[name="row_item_disc_percent[]"]').val(discountPercent.toFixed(2));
            }

            var priceAfterDiscount = price - discount;
            $row.find('input[name="row_price_af_disc[]"]').val(priceAfterDiscount.toFixed(2));

            var totalAfterDiscount = priceAfterDiscount * qty;
            $row.find('input[name="row_total_af_disc[]"]').val(totalAfterDiscount.toFixed(2));

            var taxPercent = parseFloat($row.find('input[name="row_item_gst_rate[]"]').val()) || 0;
            var taxPerItem = (priceAfterDiscount * taxPercent) / 100;
            var taxValue = (totalAfterDiscount * taxPercent) / 100;
            $row.find('input[name="row_item_gst_rate_value[]"]').val(taxPerItem.toFixed(2));

            $row.find('.amount').text((totalAfterDiscount + taxValue).toFixed(2));

            grandTotal();
        }

        function grandTotal() {
            var grandTotal = 0;
            $('.items').each(function() {
                var finalAmount = parseFloat($(this).find('.amount').text()) || 0;
                grandTotal += finalAmount;
            });
            $('#grand_total').text(grandTotal.toFixed(2));

        }

        $(document).on('click', '.select2-selection__clear', function() {
    alert('Clear button clicked!');
});
    </script>

    <script type="text/javascript">
        $(document).ready(function() {

            $("#new_subcategory").select2();
            $("#address").select2();
            $("#contact").select2();

        });
    </script>
@endpush
