@extends('layouts.app')
@section('content')
<style>
    .extra-info-items{
        font-size:9px;
        background-color:aliceblue;
        font-weight: 500px;
    }
    .extra-info{
        font-size:9px;
        background-color:aliceblue;
        font-weight: 500px;
    }
    .readonly-select {
        pointer-events: none; /* Prevents interaction */
        background-color: #c4d0db; /* Optional: Make it look visually disabled */
    }
</style>
    <form id="new_quotation_form" action="javascript:void(0)" method="POST">
        {{ csrf_field() }}

        <div class="content-wrapper" id="quotation-page">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit Quotation</h4>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="hidden" name="quotation_id" value="{{ $quotation->id }}">
                                        <label for="customer_id">Customer:</label>
                                        <select class="form-control" name="customer_id" id="customer_id">
                                            <option value="{{ $quotation->customer_webid }}">
                                                {{ $quotation->customer_commonname }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="address">Address:</label>
                                        <select required class="form-control" name="address" id="address"
                                            data-live-search="true">
                                            <option selected value="">Select Address</option>
                                            @isset($customer['addresses'])
                                                @foreach ($customer['addresses'] as $address)
                                                    <option @if ($address->id == $quotation->address_id) selected @endif
                                                        value="{{ $address->id }}">{{ $address->street }} {{ $address->city }}
                                                        {{ $address->state }} {{ $address->country }} {{ $address->zip_code }}
                                                    </option>
                                                @endForeach
                                            @endisset
                                        </select>
                                    </div>
                                </div>
                                {{-- <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="sales_emp_name">Sales Employee Name</label>
                                        <input class="form-control" name="sales_emp_name" readonly type="text"
                                            value="{{ $quotation->sales_emp_name }}" id="sales_emp_name">
                                    </div>
                                </div> --}}
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="sales_emp_name">Sales Employee Name</label>
                                        <select class="form-control" name="sales_emp_name" id="sales_emp_name" data-live-search="true" disabled>
                                            <option selected value="">Select sales_emp_name</option>
                                            @foreach ($sales_emp_names as $master)
                                            <option @if ($master->id == $quotation->sales_emp_name) selected @endif
                                                value="{{ $master->id }}">{{ $master->name }}</option>
                                            @endforeach
                                        </select>

                                        <!-- Hidden input for actual form submission -->
                                        <input type="hidden" name="sales_emp_name" value="{{ $quotation->sales_emp_name }}">

                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="payment_term">Credit Days</label>
                                        <input type="text" class="form-control" id="payment_term" name="payment_term" placeholder="credit Days" value="{{ $quotation->payment_term }}" readonly>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="customer_code">Customer Code:</label>
                                        <input class="form-control" name="customer_code" readonly type="text"
                                            value="{{ $quotation->customer_code }}" id="customer_code">
                                        <input class="form-control" name="customer_commonname" type="hidden"
                                            value="{{ $quotation->customer_commonname }}" id="customer_commonname">

                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="card_code">Conquer Warehouse</label>
                                        <select required class="form-control" name="ship_from" id="ship_from" data-live-search="true">
                                            <option value="" {{ $quotation->ship_from ? '' : 'selected' }}>Select ShipFrom</option>
                                            @foreach ($branches as $branch)
                                                <option value="{{ $branch->id }}" {{ $branch->id == $quotation->ship_from ? 'selected' : '' }}>
                                                    {{ $branch->branch_name }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </div>
                                </div>

                                <div class="col-md-3" style="">
                                    <div class="form-group">
                                        <label for="category">OpportunityName:</label>
                                        <input type="text" class="form-control" id="opportunity_name" name="opportunity_name" placeholder="OpportunityName" value="{{  $quotation->opportunity_name }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="card_code">Opportunity Type:</label>
                                        <select  class="form-control" name="opportunity_type" id="opportunity_type" data-live-search="true">
                                            <option selected disabled>Opportunity Type</option>
                                            <option value="New Business" {{ $quotation->opportunity_type == 'New Business' ? 'selected' : '' }}>New Business</option>
                                            <option value="Renewal" {{ $quotation->opportunity_type == 'Renewal' ? 'selected' : '' }}>Renewal</option>
                                            <option value="ReOpen" {{ $quotation->opportunity_type == 'ReOpen' ? 'selected' : '' }}>ReOpen</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3" id="oppo_renewal_type_container" style="display: none">
                                    <div class="form-group">
                                        <label for="card_code">Opportunity RenewalType:</label>
                                        <select class="form-control" name="oppo_renewal_type" id="oppo_renewal_type" data-live-search="true">
                                            <option value="">Opportunity RenewalType</option>
                                            <option value="Mac book pro" {{ $quotation->opportunity_renewal == 'Mac book pro' ? 'selected' : '' }}>Mac book pro</option>
                                            <option value="iPad" {{ $quotation->opportunity_renewal == 'iPad' ? 'selected' : '' }}>iPad</option>
                                            <option value="iPhone" {{ $quotation->opportunity_renewal == 'iPhone' ? 'selected' : '' }}>iPhone</option>
                                            <option value="iPad Pro" {{ $quotation->opportunity_renewal == 'iPad Pro' ? 'selected' : '' }}>iPad Pro</option>
                                            <option value="Macbook" {{ $quotation->opportunity_renewal == 'Macbook' ? 'selected' : '' }}>Macbook</option>
                                            <option value="MBP" {{ $quotation->opportunity_renewal == 'MBP' ? 'selected' : '' }}>MBP</option>
                                            <option value="MacLaptops" {{ $quotation->opportunity_renewal == 'MacLaptops' ? 'selected' : '' }}>MacLaptops</option>
                                            <option value="Kiran Photography" {{ $quotation->opportunity_renewal == 'Kiran Photography' ? 'selected' : '' }}>Kiran Photography</option>
                                            <option value="IT Infra - Laptop" {{ $quotation->opportunity_renewal == 'IT Infra - Laptop' ? 'selected' : '' }}>IT Infra - Laptop</option>
                                            <option value="Single Customer" {{ $quotation->opportunity_renewal == 'Single Customer' ? 'selected' : '' }}>Single Customer</option>
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="card_code">Opportunity SubType:</label>
                                        <input list="oppo_sub_types" placeholder="SubType" class="form-control" name="oppo_sub_type" id="oppo_sub_type" data-live-search="true" value="{{ $quotation->opportunity_subtype }}">
                                        <datalist id="oppo_sub_types">
                                        </datalist>

                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="tax_value">Tax</label>
                                        <select class="form-control" name="tax_value" id="tax_value" data-live-search="true" onchange="updateGstRate(this)">
                                            <option selected disabled>Select Tax</option>
                                            <option value="Inclusive" {{ $quotation->tax == 'Inclusive' ? 'selected' : '' }}>GST @ 18% Inclusive</option>
                                            <option value="Exclusive" {{ $quotation->tax == 'Exclusive' ? 'selected' : '' }}>GST @ 18% Exclusive</option>
                                            <option value="sez" {{ $quotation->tax == 'sez' ? 'selected' : '' }} >SEZ</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="delivery">Delivery:</label>
                                        <select  class="form-control" name="delivery" id="delivery" data-live-search="true">
                                            <option selected value="">Select delivery</option>
                                            @foreach ($delivery_masters as $master)
                                            <option @if ($master->id == $quotation->delivery) selected @endif
                                                value="{{ $master->id }}">{{ $master->name }}</option>
                                                {{-- <option value="{{ $master->id }}">{{ $master->name }}</option> --}}
                                            @endforeach
                                            <option value="add_new_delivery">Add New</option>
                                        </select>
                                    </div>
                                </div>
                                <!-- Input for Add New Warranty -->
                                <div class="col-md-3" id="define_new_delivery" style="display:none;">
                                    <div class="form-group">
                                        <label for="define_delivery">Add Delivery: </label>
                                        <input type="text" class="form-control" id="define_delivery" name="define_delivery" placeholder="Add Delivery">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="warranty">Warranty: </label>
                                        <select  class="form-control" name="warranty" id="warranty" data-live-search="true">
                                            <option selected value="">Select Warranty</option>
                                            @foreach ($warranty_masters as $master)
                                            <option @if ($master->id == $quotation->warranty) selected @endif
                                                value="{{ $master->id }}">{{ $master->name }}</option>
                                                {{-- <option value="{{ $master->id }}">{{ $master->name }}</option> --}}
                                            @endforeach
                                            <option value="add_new">Add New</option>
                                        </select>
                                    </div>
                                </div>
                                <!-- Input for Add New Warranty -->
                                <div class="col-md-3" id="define_new_container" style="display:none;">
                                    <div class="form-group">
                                        <label for="define_new">Add Warranty: </label>
                                        <input type="text" class="form-control" id="define_new" name="define_new" placeholder="Add Warranty">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="freight">Freight charges:</label>
                                        <input class="form-control" name="freight" type="text" value="{{ $quotation->freight }}"
                                            id="freight">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="validity">Validity:</label>
                                        <select class="form-control" name="validity" id="validity" data-live-search="true">
                                            <option selected value="">Select validity</option>
                                            @foreach ($validity_masters as $master)
                                                <option @if ($master->id == $quotation->validity) selected @endif
                                                    value="{{ $master->id }}">{{ $master->name }}</option>
                                            @endforeach
                                            <option value="add_new_validity">Add New</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Input for Add New Warranty -->
                                <div class="col-md-3" id="define_new_validity" style="display:none;">
                                    <div class="form-group">
                                        <label for="define_validity">Add validity: </label>
                                        <input type="text" class="form-control" id="define_validity" name="define_validity" placeholder="Add validity">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="remarks">Remarks:</label>
                                        <input class="form-control" name="remarks" type="text" placeholder="Remarks"
                                            value="{{ $quotation->remarks }}" id="remarks">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="update_expected_closing_date">Expected Closing Date</label>
                                        <input required class="form-control" type="date"
                                            name="update_expected_closing_date" id="update_expected_closing_date"
                                            value="{{ $quotation->expected_closing_date ?? date('Y-m-d') }}">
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
                                        <th width="12%" align="left">Item No</th>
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
                                @php
                                    $total = 0;
                                    $totalQty = 0;
                                    $totalTax = 0;
                                    $totalPriceAferDisc = 0;
                                @endphp
                                <tbody class="items-row">
                                    @foreach ($quotation_items as $item)
                                        @php
                                            $total += $item->subtotal;
                                            $totalQty += $item->quantity;
                                            $totalTax += $item->gst_value;
                                            $totalPriceAferDisc += $item->price_total_af_disc;
                                        @endphp
                                        <tr class="items" data-select2-id="select2-data-{{ $item->id }}">
                                            <input type="hidden" value="{{ $item->id }}" name="quotation_item_id[]">
                                            <input type="hidden" value="{{ $item->item_id }}" name="row_item_id[]">
                                            <td class="bold item_code">
                                                <select class="form-control row_item_no" name="row_item_no[]"
                                                    data-live-search="true">
                                                    <option selected value="{{ $item->item_id }}">{{ $item->item_no }}
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="bold item_desc">
                                                <select class="form-control row_item_desc"
                                                    name="row_item_desc[]" data-live-search="true">
                                                    <option selected value="{{ $item->item_id }}">{{ $item->item_desc }}
                                                    </option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" onblur="validateInteger(this);calculate_total();"
                                                    name="row_item_qty[]"
                                                    value="{{ $item->quantity }}" class="form-control">

                                            </td>
                                            <td>
                                                <input type="text" value="{{ $item->uom_code }}" readonly
                                                    name="row_item_uom_code[]" class="form-control input-transparent">
                                            </td>
                                            <td class="rate" id="rate">
                                                <input type="text" name="row_item_price[]"
                                                    value="{{  number_format($item->price,2, '.', ''); }}" readonly class="form-control">
                                            </td>
                                            <td>
                                                <div class="row_discunt_val">
                                                    <input type="text" onblur="calculate_total(1);"
                                                        onchange="calculate_total(1);" name="row_item_disc[]"
                                                        id="row_discount" class="form-control" min="0"
                                                        value="{{  number_format($item->disc_value,2, '.', ''); }}">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="dis_percentage_val">
                                                    <input type="text" name="row_item_disc_percent[]" min="0"
                                                        onblur="calculate_total(2);" onchange="calculate_total(2);"
                                                        id="dis_percentage" value="{{  number_format($item->disc_percent,3, '.', ''); }}"
                                                        class="form-control text-left">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="price_af_discount">
                                                    <input type="text" onblur="calculate_total(3);"
                                                        name="row_price_af_disc[]"
                                                        id="price_af_discount" class="form-control"
                                                        value="{{  number_format($item->price_af_disc,2, '.', ''); }}">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="total_af_dis">
                                                    <input type="text" name="row_total_af_disc[]"
                                                        onblur="calculate_total();" id="total_af_dis"
                                                        value="{{  number_format($item->price_total_af_disc,2, '.', ''); }}" readonly
                                                        class="form-control text-left">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="item_tax_pecent">
                                                    <input type="text" name="row_item_gst_rate[]"
                                                        id="item_tax_percent" value="{{ $item->gst_rate }}" readonly
                                                        class="form-control text-left">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="item_tax_value">
                                                    <input type="text" name="row_item_gst_rate_value[]" id="tax_value"
                                                        value="{{  number_format($item->gst_value,2, '.', ''); }}" readonly
                                                        class="form-control text-left">
                                                </div>
                                            </td>
                                            <td class="totpricetd" align="right">
                                                <p class="amount totprice form-control">{{  number_format($item->subtotal,2, '.', ''); }}</p>
                                            </td>

                                            <!-- Add other columns as needed -->
                                            <td>
                                                <button type="button" class="btn btn-danger remove-row-btn">X</button>
                                            </td>
                                        </tr>
                                        <tr class="extra-info-items-row items">
                                            <td colspan="12">
                                                <div class="extra-info-items">
                                                    <span>{{ $item->item_desc }}</span>
                                                    <!-- Extra item information will be displayed here -->
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    <tr class="items">
                                        {{-- <input type="hidden" name="quotation_item_id[]"> --}}
                                        <input type="hidden" name="row_item_id[]">
                                        <td class="bold item_code">
                                            <select class="form-control row_item_no select2-item" name="row_item_no[]" data-live-search="true">
                                                <option selected value="">Select Item</option>
                                            </select>
                                        </td>
                                        <td class="bold item_desc">
                                            <select class="form-control row_item_desc select2-desc" name="row_item_desc[]" data-live-search="true">
                                                <option selected value="">Select Description</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" onblur="validateInteger(this);calculate_total();" name="row_item_qty[]" value="1" class="form-control">

                                        </td>
                                        <td>
                                            <input type="text" readonly name="row_item_uom_code[]" class="form-control input-transparent">
                                        </td>
                                        <td class="rate" id="rate">
                                            <input type="text" width:100px data-toggle="tooltip" title="" onblur="calculate_total();" onchange="calculate_total();" name="row_item_price[]" value="" readonly class="form-control">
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
                                                <input type="text" onblur="calculate_total(3);" name="row_price_af_disc[]" id="price_af_discount" class="form-control" value="" style="margin-bottom: 4px;">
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
                                    </tr>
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
                                            <p id="total_tax" class="form-control">{{  number_format($totalTax,2, '.', ''); }}</p>
                                        </td>
                                        <td>
                                            <p id="grand_total" class="form-control">{{  number_format($total,2, '.', ''); }}</p>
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
                <button class="btn btn-primary mleft5 transaction-submit" type="submit">Update</button>
                <button type="button" class="btn btn-danger mleft10" onclick="window.location.href='{{ url('quotations') }}';"> Cancel </button>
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
                        url: public_path + '/update-quotation',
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
                                });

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
            // function initializeSelect2(element, type) {
            //     let url = '';

            //     // Determine the API URL based on the type of field
            //     if (type === 'item_no') {
            //         url = public_path + "/item-search/item_no";
            //     } else if (type === 'item_desc') {
            //         url = public_path + "/item-search/item_desc";
            //     }

            //     element.select2({
            //             ajax: {
            //                 url: url, // Use the determined URL
            //                 dataType: 'json',
            //                 data: function(params) {
            //                     var query = {
            //                         search: params.term,
            //                         type: 'user_search'
            //                     };
            //                     return query;
            //                 },
            //                 processResults: function(data) {
            //                     return {
            //                         results: data
            //                     };
            //                 },
            //                 cache: true
            //             },
            //             placeholder: 'Search for an Item...',
            //             allowClear: true,
            //             minimumInputLength: 3
            //         })
            //         .on('select2:select', function(e) {
            //             let selectedData = e.params.data;
            //             let currentRow = element.closest('tr');

            //             console.log(currentRow, 'current row');

            //             // Call API to fetch details based on the selected item_no or item_desc
            //             $.ajax({
            //                 url: public_path + "/get-item/" + selectedData.id,
            //                 dataType: 'json',
            //                 success: function(data) {
            //                     // Fill in the corresponding fields in the same row
            //                     currentRow.find('input[name="row_item_id[]"]').val(data.id);
            //                     currentRow.find('input[name="row_item_price[]"]').val(data.price);
            //                     currentRow.find('input[name="row_item_uom_code[]"]').val(data
            //                         .uom_code);
            //                     currentRow.find('input[name="row_item_gst_rate[]"]').val(data
            //                         .gst_rate);

            //                     if (type === 'item_no') {
            //                         // Manually add the description option
            //                         let newOption = new Option(data.item_desc, data.id, true, true);
            //                         currentRow.find('.select2-desc').append(newOption).trigger(
            //                             'change');
            //                     } else if (type === 'item_desc') {
            //                         // Manually add the item number option
            //                         let newOption = new Option(data.item_no, data.id, true, true);
            //                         currentRow.find('.select2-item').append(newOption).trigger(
            //                             'change');
            //                     }

            //                     calculate_total(0, currentRow);
            //                 }
            //             });

            //             // Add a new row only if the last Select2 elements are not empty
            //             if ($('.items-row .items:last .select2-item').val() !== '' ||
            //                 $('.items-row .items:last .select2-desc').val() !== '') {
            //                 addNewRow();
            //             }
            //         });


            // }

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
        minimumInputLength: 1
    })
    .on('select2:select', function(e) {
        let selectedData = e.params.data;
        let currentRow = $(this).closest('tr');  // Use $(this) to target the current row
         var customer_id = $('#customer_code').val();
         var tax_val = $('#tax_value').val();
        console.log(currentRow, 'current row');

        // Call API to fetch details based on the selected item_no or item_desc
        $.ajax({
            url: public_path +"/get-item-price/" + selectedData.id + "/" + customer_id,
            dataType: 'json',
            success: function(data) {
                // Fill in the corresponding fields in the same row
                currentRow.find('input[name="row_item_id[]"]').val(data.id);
                currentRow.find('input[name="row_item_price[]"]').val(data.price);
                currentRow.find('input[name="row_item_uom_code[]"]').val(data.uom_code);
                // currentRow.find('input[name="row_item_gst_rate[]"]').val(data.gst_rate);

                if(tax_val == 'sez'){
                                    currentRow.find('input[name="row_item_gst_rate[]"]').val(0);

                                }else{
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
                    let newOption = new Option(data.item_desc, data.id, true, true);
                    currentRow.find('.select2-desc').append(newOption).trigger('change');
                } else if (type === 'item_desc') {
                    let newOption = new Option(data.item_no, data.id, true, true);
                    currentRow.find('.select2-item').append(newOption).trigger('change');
                }

                calculate_total(0, currentRow);  // Pass the current row to calculate total for this row only
            }
        });

        // Check if the last row is empty before adding a new row
        if ($('.items-row .items:last .select2-item').val() !== '' || $('.items-row .items:last .select2-desc').val() !== '') {
            addNewRow();
        }
    });
}


            function addNewRow() {
                let newRow = `
           <tr class="items">
             <!-- <input type="hidden" name="quotation_item_id[]"> -->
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
                                            <input type="text" onblur="validateInteger(this);calculate_total();" onchange="calculate_total();" name="row_item_qty[]" value="1" class="form-control">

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
                                                <input type="text" onblur="calculate_total(3);"  name="row_price_af_disc[]" id="price_af_discount" class="form-control" value="" style="margin-bottom: 4px;">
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
                    var $renewalDropdown = $('#oppo_renewal_type');

                    $subTypeDropdown.empty().append('<option selected disabled>Sub Type</option>');

                    $renewalDropdown.val('');
                    if (selectedValue === 'New Business') {
                        $renewalContainer.hide();
                        $subTypeDropdown.append('<option value="Entirely New">Entirely New</option>');
                        $subTypeDropdown.append('<option value="Expand">Expand</option>');
                        $subTypeDropdown.append('<option value="Initial Fill">Initial Fill</option>');
                        $subTypeDropdown.append('<option value="Service">Service</option>');
                        $subTypeDropdown.append('<option value="Upsell">Upsell</option>');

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


    </script>

    <script type="text/javascript">
        $(document).ready(function() {

            $("#new_subcategory").select2();
            $("#address").select2();
            $("#contact").select2();
            $("#warranty").select2();
            $("#delivery").select2();
            $("#validity").select2();
            $("#tax").select2();


        });
    </script>
@endpush
