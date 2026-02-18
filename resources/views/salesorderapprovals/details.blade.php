@extends('layouts.app')
@section('content')


        <div class="content-wrapper" id="quotation-page">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><a  href="{{ url('sales-order-approvals')}}">Back</a><span style="margin-left: 50px">SalesOrder Details</h4>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="bold">{{ $saleorder->customer_commonname}}</label>
                                        <p>
                                            {{ $saleorder->street}} <br />
                                            {{ $saleorder->city}} <br />
                                            {{ $saleorder->state}} -
                                            {{ $saleorder->zip_code}},   {{ $saleorder->country}}.
                                        </p>
                                    </div>
                                    <div class="form-group">
                                        <label  class="bold">Contact:</label>
                                        <label>{{ $saleorder->contact_name}} {{ $saleorder->cellolar}}</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#update_order" title="Edit" onclick="appendOrderId({{ $saleorder->id }})">Approval</button>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    @if(count($files) > 0)
                                        <a  class="btn btn-primary"  href="{{ asset('saleorders/' . $saleorder->id . '/' . basename($files[0])) }}" target="_blank">
                                            View PDF
                                        </a>
                                    @endif
                                </div>


                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="bold">Customer Code:</label>
                                        <label> {{ $saleorder->customer_code}}</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="bold">Customer WebId:</label>
                                        <label>{{ $saleorder->customer_webid}}</label>
                                    </div>
                                </div>



                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="bold">Payment Term:</label>
                                        <label>{{ $saleorder->payment_term }}</label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label  class="bold">Status:</label>
                                        <label>{{ $saleorder->qstatus ?? 'Unknown Status' }}</label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="bold">Delivery Date:</label>
                                        <label>{{ $saleorder->delivery_date }}</label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="bold">Remarks:</label>
                                        <label>{{ $saleorder->remarks }}</label>
                                    </div>
                                </div>

                            </div>

                        </div> <!-- MainContent Col-12 -->
                    </div>
                </div>
            </div>


            <div class="modal fade" id="update_order">
                <div class="modal-dialog">
                    <div class="modal-content">

                        <!-- Modal Header -->
                        <div class="modal-header">
                            <h4 class="modal-title">Update Order</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>

                        <!-- Modal body -->
                        <div class="modal-body">
                            <form id="update_orders" action="javascript:void(0)" method="POST">
                                {{ csrf_field() }}
                                <input type="hidden" name="saleorder_hidden" id="saleorder_hidden">
                                <div class="form-group">
                                    <label for="update_order_status" class="required">Order Status:</label>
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
                                    @foreach ($saleorder_items as  $item)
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
@endsection




@push('scripts')
    <script>
        $(document).ready(function() {
            // Handle radio button change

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
                        url: public_path + '/update_order_status',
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

                                window.location.href = "{{ url('sales-order-approvals') }}";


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
                    url:public_path + '/get_order_status/'+id,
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

    <script type="text/javascript">
        $(document).ready(function() {

            $("#new_subcategory").select2();
            $("#address").select2();
            $("#contact").select2();

        });
    </script>
@endpush
