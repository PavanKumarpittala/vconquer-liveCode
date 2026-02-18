<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sales Order</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;

        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            font-size: 12px;
        }

        .maintable {
            margin: 20px 40px 20px 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table.border {
            border-collapse: collapse;
            width: 100%;
            border: 1px solid black;
        }

        table.border th,
        table.border td {
            border: 1px solid black;
        }



        table.noborder {
            border-collapse: collapse;
            width: 100%;
            border: 0;
        }

        table.noborder th,
        table.noborder td {
            border: 0;
            padding: 0px;
        }

        table.paymentsTable {
            border-collapse: collapse;
            width: 100%;

        }

        table.paymentsTable th,
        table.paymentsTable td {
            border-bottom: 1px solid #ccc;
            padding: 2px;
            text-align: center;

        }

        table.productborder {
            border-collapse: collapse;
            border: 1px solid #131313;
            width: 100%;
        }

        table.productborder th,
        table.productborder td {
            border: 1px solid #131313;
            padding: 2px;
            text-align: right;
        }

        .productlist {
            vertical-align: top;
            height: 100px;
            color: rgb(255, 255, 255)
        }


        .padding-right {
            padding-right: 10px;
        }

        table.padding-4 tr td,
        table.padding-4 tr th {
            padding: 4px;
        }

        table.padding-2 tr td,
        table.padding-2 tr th {
            padding: 4px;
        }

        td.address p {
            font-size: 13px;
        }

        .address h3 {
            font-size: 16px;
        }

        .address h4 {
            font-size: 13px;
        }

        .mt-10 {
            margin-top: 10px;
        }

        .mt-20 {
            margin-top: 20px;
        }

        .mb-10 {
            margin-bottom: 10px;
        }

        .ml-20 {
            margin-left: 20px;
        }

        .ml-40 {
            margin-left: 60px;
        }

        table.quotations-table {
            border-collapse: collapse;
            width: 100%;
            border: 1px solid black;
        }

        table.quotations-table th,
        table.quotations-table tfoot td {
            border: 1px solid black;
            padding: 5px;
        }

        table.quotations-table td {
            border-left: 1px solid black;
            border-right: 1px solid black;
            padding: 3px;
        }

        .text-center {
            text-align: center;
        }

        .text-end {
            text-align: right;
        }

        .address small {
            font-size: 11px;
        }

        /* table.quotations-table tbody {
            display: block;
            min-height: 600px;

        } */

        .watermark {
            position: fixed;
            bottom: 0%;
            left: 0%;
            transform: translate(-50%, -50%);
            font-size: 80px;
            color: rgba(0, 0, 0, 0.1);
            z-index: -1;
            text-align: center;
            width: 100%;
            height: 100%;
            pointer-events: none;
            user-select: none;
        }

        .footer {
            position: fixed;
            bottom: 0px;
            left: 0px;
        }
        .watermarkbg {
            position: fixed;
            top: 35%;
            left: 20%;
            z-index: -3;
        }
    </style>
</head>

{{-- <td class="address" width="50%" style="text-align: center">
    <h3 style="text-transform: uppercase">{{ $saleorder->companyname}}</h3>
    <p>{{ $saleorder->companyaddress}}</p>
    <p>e-mail :{{ $saleorder->companyemail}}</p>
    <p class="mb-10">Ph:{{ $saleorder->companyphone}}, Fax : {{ $saleorder->companyfax}}</p>
    <small><strong>GSTIN:{{ $saleorder->companygstin}}<strong></small>
    <h4 class="mt-10"><u>QUOTATION</u></h4>
</td> --}}

<body>
    {{-- @if ($saleorder->status_id == 1)

    @endif --}}
    {{-- <div class="watermark">UNAPPROVED</div> --}}
    <div class="maintable">
        <table class="noborder">
            <tr>
                <td>
                    <table class="noborder">
                        <tr>
                            <td width="30%">

                            </td>
                            <td class="address" width="50%" style="text-align: center">
                                {{-- <h3 style="text-transform: uppercase">CONQUER TECHNOLOGIES</h3>
                            <p>113, Aditya Trade Center, Ameerpet, Hyderabad, Telangana, 500038</p>
                            <p>e-mail : enquiry@vconquer.com</p>
                            <p class="mb-10">Ph:1800 572 9904</p>
                            <small><strong>GSTIN:36AAEFC8933A1ZP <strong></small> --}}
                                {{-- <h4 class="mt-10">ESTIMATION</h4> --}}
                            </td>
                            <td width="30%" style="text-align: right; vertical-align:top">
                                <img height="80" src="{{ url('images/pdf-logo.jpeg') }}"
                                    alt="Vconquer Logo">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center" colspan="3">
                                <h3>SALES ORDER</h3>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td>
                    <table class="noborder">
                        <tr>
                            <td width="30%" style="vertical-align:top">
                                <p class="">TO <br /><br />
                                    {{ strtoupper($saleorder->customer_commonname) }} </p>
                                {{ $saleorder->street }} {{ $saleorder->city }} {{ $saleorder->country }}
                                {{ $saleorder->zip_code }}.
                            </td>
                            <td width="50%">
                            </td>
                            <td style="vertical-align:top" width="30%"><br /><br />
                                <p>Ref. No: {{ $saleorder->salesorder_no_prefix }} </p>
                                <p>Date: {{ \Carbon\Carbon::parse($saleorder->created_at)->format('d/M/Y') }}
                                </p>

                            </td>
                        </tr>
                    </table>
                    <br /><br />
                    {{-- <p> Kind Attention Mr./Ms. {{ $saleorder->contact_name }} </p><br /> --}}
                </td>
            </tr>
            <tr>
                <td>

                    <table id="branch_table" class="quotations-table">
                        <thead>
                            <tr class="table-primary">
                                <th width="3%" class="text-center">S.No</th>
                                <th width="15%" class="text-start">Item No</th>
                                <th width="20%" class="text-start">Description</th>
                                <th width="5%" class="text-center">Quantity</th>
                                {{-- <th width="5%" class="text-center">Unit Price</th> --}}
                                {{-- <th width="5%" class="text-center">Disc %</th> --}}
                                {{-- <th width="5%" class="text-center">Price Aft Disc.</th> --}}
                                {{-- <th width="10%" class="text-center">Total Aft Disc.</th> --}}
                                <th width="5%" class="text-center">Tax %</th>
                                {{-- <th width="10%" class="text-center">Tax Value</th> --}}
                                <th width="15%" class="text-center">Total</th>
                            </tr>
                        </thead>
                        @php
                            $total = 0;
                            $totalQty = 0;
                            $totalTax = 0;
                            $totalPriceAferDisc = 0;
                        @endphp
                        <tbody class="items-row">
                            @foreach ($saleorder_items as $item)
                                @php

                                    $total += $item->subtotal;
                                    $totalQty += $item->quantity;
                                    $totalTax += $item->gst_value;
                                    $totalPriceAferDisc += $item->price_total_af_disc;
                                @endphp
                                <tr class="items">
                                    <td class="text-center">
                                        {{ $loop->index + 1 }}
                                    </td>
                                    <td class="bold item_code">
                                        {{ $item->item_no }}
                                    </td>
                                    <td class="bold item_desc">
                                        {{ $item->item_desc }}
                                    </td>
                                    <td class="text-center">
                                        {{ $item->quantity }}
                                    </td>

                                    {{-- <td class="rate" id="rate">
                                        {{ number_format($item->price, 2, '.', '') }}
                                    </td> --}}

                                    {{-- <td class="text-center">
                                        <div class="dis_percentage_val">
                                            {{ $item->disc_percent }}
                                        </div>
                                    </td> --}}
                                    {{-- <td>
                                        <div class="price_af_discount">
                                            {{ number_format($item->price_af_disc, 2, '.', '') }}
                                        </div>
                                    </td> --}}
                                    {{-- <td>
                                    <div class="total_af_dis">
                                        {{  number_format($item->price_total_af_disc,2, '.', ''); }}
                                    </div>
                                </td> --}}
                                    <td class="text-center">
                                        <div class="item_tax_pecent">
                                            {{ $item->gst_rate }}
                                        </div>
                                    </td>
                                    {{-- <td>
                                    <div class="item_tax_value">
                                        {{  number_format($item->gst_value,2, '.', ''); }}
                                    </div>
                                </td> --}}
                                    <td class="amount totpricetd text-end">
                                        {{ number_format($item->subtotal, 2, '.', '') }}
                                    </td>
                                </tr>
                            @endforeach

                            @if ($saleorder_items->count() < 9)
                                <tr>
                                    <td style="height: {{ 200 - $saleorder_items->count() * 30 }}px;"></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    {{-- <td></td> --}}
                                    {{-- <td></td> --}}
                                    {{-- <td></td> --}}
                                </tr>
                            @endif

                        </tbody>
                        <tfoot>
                            <tr class="table-light totaltr">
                                <td class="text-center" colspan="3"><strong>Total </strong></td>
                                <td class="text-center">
                                    <p id="total_qty" class="form-control"><strong>{{ $totalQty }}</strong></p>
                                </td>

                                <td></td>
                                {{-- <td> --}}
                                    {{-- <p id="total_af_disc" class="form-control">{{  number_format($totalPriceAferDisc,2, '.', ''); }}</p> --}}
                                {{-- </td> --}}
                                {{-- <td></td> --}}
                                {{-- <td> --}}
                                    {{-- <p id="total_tax" class="form-control"> {{  number_format($totalTax,2, '.', ''); }}</p> --}}
                                {{-- </td> --}}

                                <td>
                                    <p id="grand_total" style="text-align: right" class="form-control">
                                        <strong>{{ number_format($total, 2, '.', '') }}</strong></p>
                                </td>

                            </tr>
                        </tfoot>
                    </table>
                </td>
            </tr>
            <tr>
                <td>
                    <br /><br />
                    <p><strong>Terms & Conditions:</strong></p><br />
                    <table class="noborder">
                        <tr>
                            <td width="10%">Payment</td>
                            <td width="1%">:</td>
                            <td width="94%">
                            {{ $saleorder->payment_term }}
                                {{-- {{ \Carbon\Carbon::parse($saleorder->order_date)->addDays(15)->format('d-m-Y') }} --}}
                            </td>
                        </tr>
                        <span style="margin-top:3px; display:block"></span>
                        <tr>
                            <td width="10%">Delivery</td>
                            <td width="1%">:</td>
                            <td width="40%">
                                {{ $saleorder->delivery_term }}
                            </td>
                        </tr>
                        <span style="margin-top:3px; display:block"></span>
                        <tr>
                            <td width="10%">Tax</td>
                            <td width="1%">:</td>
                            <td width="40%">GST @ 18% extra
                            </td>
                        </tr>
                        <span style="margin-top:3px; display:block"></span>
                        <tr>
                            <td width="10%">
                                Validity :
                            </td>
                            <td width="1%">:</td>
                            <td width="40%">
                                {{  \Carbon\Carbon::parse($saleorder->validity)->format('d-m-Y') }}
                            </td>
                        </tr>
                        <span style="margin-top:3px; display:block"></span>
                        <tr>
                            <td width="14%">
                                <strong>OUR GST #</strong>
                            </td>
                            <td width="1%">:</td>
                            <td width="85%">
                                <strong>{{ $saleorder->gst_regn_no }} </strong>
                            </td>
                        </tr>
                        <span style="margin-top:3px; display:block"></span>
                        <tr>
                            <td colspan="3">
                                <strong>SEZ officer endorsement is mandatory on the invoice for SEZ location
                                    billing.</strong>
                            </td>
                        </tr>
                    </table>

                </td>
            </tr>
            <tr>
                <td>
                    <br />
                    <h3>Bank Details:</h3>
                    <p>Account Name: CONQUER TECHNOLOGIES</p>
                    <p>Account Number: 50200018478624</p>
                    <p>Nature of Account: Current Account Bank: HDFC</p>
                    <p>Branch: HSR LAYOUT III, Sector 7, BANGALORE.</p>
                    <p>Nature of Account: Current Account Bank: HDFC</p>
                    <p>IFSC CODE: HDFC0004094</p>
                    <p>Bank Address: HSR LAYOUT III, 9th Main, 22nd Cross, Sector 7, HSR Layout, BANGALORE.</p>
                    <p>Supplier Email: mukesh@vconquer.com</p>
                    <br /><br />
                    <p>Thanking you</p><br />
                    <p>For CONQUER TECHNOLOGIES</p>
                </td>
            </tr>
        </table>
    </div>
    <div class="watermarkbg">
        <img width="100%" src="{{ url('images/pdf-watermark.jpeg') }}" alt="WaterMark Logo">
    </div>

    <div class="footer">
        <img width="100%" height="120" src="{{ url('images/pdf-footer.jpeg') }}" alt="Footer Logo">
    </div>

</body>

</html>
