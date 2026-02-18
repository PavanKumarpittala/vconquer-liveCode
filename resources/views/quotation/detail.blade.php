@extends('layouts.app')
@section('content')
    <form id="new_quotation_form" action="javascript:void(0)" method="POST">
        {{ csrf_field() }}

        <div class="content-wrapper" id="quotation-page">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">
                        Quotation Details<p>
                        </h4>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="bold">{{ $quotation->customer_commonname}}</label>
                                        <p>
                                            BillTo: <br />
                                            {{ $quotation->street}} <br />
                                            {{ $quotation->city}} <br />
                                            {{ $quotation->state}} -
                                            {{ $quotation->zip_code}},   {{ $quotation->country}}.
                                        </p>
                                    </div>
                                    <div class="form-group">
                                        <label  class="bold">Contact:</label>
                                        <label>{{ $quotation->contact_name}} {{ $quotation->cellolar}}</label>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <p> <br />
                                        ShipTo: <br />
                                        {{ $quotation->ship_street}} <br />
                                        {{ $quotation->ship_city}} <br />
                                        {{ $quotation->ship_state}} -
                                        {{ $quotation->ship_zip_code}},   {{ $quotation->ship_country}}.
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="bold">Branch:</label>
                                        <p>
                                            {{ $quotation->branch_name}}
                                        </p>
                                    </div>
                                </div>

                                <div class="col-md-2">

                                    <a style="font-size:11px" class="btn btn-primary btn-sm" href="{{ asset('quotations/' . $quotation->id . '/' . basename('quotation_'.$quotation->id.'.pdf')) }}" target="_blank">
                                        View PDF
                                    </a>

                                    @if ($quotation->status_id == 1 && auth()->user()->role != 3)
                                        <a style="margin-top: 10px;font-size:11px" data-toggle="modal" data-target="#update_order" onclick="appendOrderId({{ $quotation->id }})"  href="#" class="btn btn-success btn-sm">
                                            UN APPROVED
                                        </a>
                                    @endif


                                    <div class="dropdown" style="display: none">
                                        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                          View PDF
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                            @php
                                                $count = count($files);
                                            @endphp
                                            @if(count($files) > 0)
                                                @foreach($files as $file)
                                                    <a class="dropdown-item"  href="{{ asset('quotations/' . $quotation->id . '/' . basename($file)) }}" target="_blank">
                                                        Download
                                                    </a>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="bold">Customer Code:</label>
                                        <label> {{ $quotation->customer_code}}</label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="bold">DocNum:</label>
                                        <label> {{ $quotation->quotation_no_prefix}}</label>
                                    </div>
                                </div>


                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="bold">Payment Term:</label>
                                        <label>{{ $quotation->payment_term }}</label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label  class="bold">Status:</label>
                                        <label>{{ $quotation->qstatus }}</label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="bold">Valid Till:</label>
                                        <label>{{ $quotation->valid_till }}</label>
                                    </div>
                                </div>


                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="bold">Remarks:</label>
                                        <label>{{ $quotation->remarks }}</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="bold">Delivery Terms:</label>
                                        <label>{{ $quotation->delivery_term }}</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="bold">Other Terms & Conditions:</label>
                                        <label>{{ $quotation->other_term_condition }}</label>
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
                            <table id="branch_table" class="table no-footer small-padding small-heading quotation-form-table quotation-detail-table">
                                <thead>
                                    <tr class="table-primary">
                                        <th width="15%" class="text-start">Item No</th>
                                        <th width="20%" class="text-start">Description</th>
                                        <th width="5%" class="text-center">Quantity</th>
                                        <th width="5%" class="text-center">UOM</th>
                                        <th width="5%" class="text-center">Unit Price</th>
                                        <th width="5%" class="text-center">Discount</th>
                                        <th width="5%" class="text-center">Disc(%)</th>
                                        <th width="5%" class="text-center">Price Aft Disc.</th>
                                        <th width="10%" class="text-center">Total Aft Disc.</th>
                                        <th width="5%" class="text-center">&nbsp;&nbsp;Tax %&nbsp;&nbsp;</th>
                                        <th width="10%" class="text-center">Tax Value</th>
                                        <th width="10%" class="text-center">Total</th>
                                    </tr>
                                </thead>
                                @php
                                            $total = 0;
                                    $totalQty = 0;
                                    $totalTax = 0;
                                    $totalPriceAferDisc = 0;
                                @endphp
                                <tbody class="items-row">
                                    @foreach ($quotation_items as  $item)
                                    @php
                                        $total += $item->subtotal;
                                        $totalQty += $item->quantity;
                                        $totalTax += $item->gst_value;
                                        $totalPriceAferDisc += $item->price_total_af_disc;
                                    @endphp
                                        <tr class="items">
                                            <td class="bold item_code">
                                                {{ $item->item_no }}
                                            </td>
                                            <td class="bold item_desc">
                                                {{ $item->item_desc }}
                                            </td>
                                            <td>
                                                {{ $item->quantity }}
                                            </td>
                                            <td>
                                                {{ $item->uom_code }}
                                            </td>
                                            <td class="rate" id="rate">
                                                {{  number_format($item->price,2, '.', ''); }}
                                            </td>
                                            <td>
                                                <div class="row_discunt_val">
                                                    {{  number_format($item->disc_value,2, '.', ''); }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="dis_percentage_val">
                                                    {{ $item->disc_percent }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="price_af_discount">
                                                    {{  number_format($item->price_af_disc,2, '.', ''); }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="total_af_dis">
                                                    {{  number_format($item->price_total_af_disc,2, '.', ''); }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="item_tax_pecent">
                                                    {{ $item->gst_rate }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="item_tax_value">
                                                    {{  number_format($item->gst_value,2, '.', ''); }}
                                                </div>
                                            </td>
                                            <td class="amount totpricetd text-end">
                                                   {{  number_format($item->subtotal,2, '.', ''); }}
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>
                                <tfoot>
                                    <tr class="table-light totaltr">
                                        <td colspan="2"><strong>Total </strong></td>
                                        <td>
                                            <p id="total_qty" class="form-control">{{  $totalQty }}</p>
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>
                                           <p id="total_af_disc" class="form-control">{{  number_format($totalPriceAferDisc,2, '.', ''); }}</p>
                                        </td>
                                        <td></td>
                                        <td>
                                            <p id="total_tax" class="form-control"> {{  number_format($totalTax,2, '.', ''); }}</p>
                                        </td>
                                        <td>
                                            <p id="grand_total" style="text-align: right" class="form-control">{{  number_format($total,2, '.', ''); }}</p>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>


                        </div>
                    </div>
                </div>
            </div>


        </div>
    </form>

<!-- Edit -->
<div class="modal fade" id="update_order">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Update Status</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                <form id="update_orders" action="javascript:void(0)" method="POST">
                    {{ csrf_field() }}
                    <input type="hidden" name="saleorder_hidden" id="saleorder_hidden">
                    <div class="form-group">
                        <labelq for="update_order_status" class="required"></labelq>
                        <select name="update_order_status" id="update_order_status" class="form-control">
                            <option value="" disabled selected>Select Status</option>
                            <option value="1">UN APPROVED</option>
                            <option value="2">APPROVED</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" name="button">Submit</button>
                </form>
            </div>

            <!-- Modal footer -->
            {{-- <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div> --}}

        </div>
    </div>
</div>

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

                    if ($('select[name="row_item_no[]"]').filter(function() { return this.value !== ""; }).length === 0) {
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
                url: url,  // Use the determined URL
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
                    currentRow.find('input[name="row_item_uom_code[]"]').val(data.uom_code);
                    currentRow.find('input[name="row_item_gst_rate[]"]').val(data.gst_rate);

                    if (type === 'item_no') {
                        // Manually add the description option
                        let newOption = new Option(data.item_desc, data.id, true, true);
                        currentRow.find('.select2-desc').append(newOption).trigger('change');
                    } else if (type === 'item_desc') {
                        // Manually add the item number option
                        let newOption = new Option(data.item_no, data.id, true, true);
                        currentRow.find('.select2-item').append(newOption).trigger('change');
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
                                            <input type="text" min="1" onblur="calculate_total();" onchange="calculate_total();" data-quantity="" name="row_item_qty[]" value="1" class="form-control">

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
                                                <input type="text" onblur="calculate_total();" onchange="calculate_total();" name="row_price_af_disc[]" id="price_af_discount" readonly class="form-control" value="" style="margin-bottom: 4px;">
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
    $row.find('.amount').text('');

    $row.find('.select2-item').val(null).trigger('change');
    $row.find('.select2-desc').val(null).trigger('change');

    grandTotal();
});





        function calculate_total(caller = 0, $row = null) {

            // var $row = $(event.target).closest('tr');
            var $row = $row || $(event.target).closest('tr');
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


    </script>

    <script type="text/javascript">
        $(document).ready(function() {

            $("#new_subcategory").select2();
            $("#address").select2();
            $("#contact").select2();


            $("#update_orders").validate({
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
                        url: public_path + '/update_quotation_status',
                        method: 'post',
                        data: new FormData($("#update_orders")[0]),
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




        });


        function appendOrderId(id)
            {

            $('#saleorder_hidden').val(id);

                $.ajax({
                        url:public_path + '/get_quotation_status/'+id,
                        method:'get',
                        dataType:'json',
                        cache: false,
                        processData:false,
                        contentType:false,
                        success:function(result){
                        if(result.success==1){
                            $('#update_order_status').val(result.saleorder.status_id);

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


    </script>
@endpush
