<!doctype html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sales Order</title>
    <style>
        @page {
            margin: 100px 0px 100px 0px;
        }


        header {
            position: fixed;
            top: -80px;
            left: 0cm;
            right: 25px;
            height: 2cm;
            /* background-color: #eaeaea; */
            color: black;
            text-align: right;
            line-height: 1.5cm;
        }

        /** Define the footer rules **/
        footer {
            position: fixed;
            bottom: -70px;
            left: 0cm;
            right: 0cm;
            height: 2cm;
            background-color: #eaeaea;
            color: black;
            text-align: center;
            line-height: 1.5cm;
        }

        main {
            margin: 0 25px;
        }


        body {
            font-size: 13px;
            padding: 0;
            margin: 0;
        }

        h4 {
            margin: 0;
        }

        .w-full {
            width: 100%;
        }

        .w-half {
            width: 50%;
        }

        .w-75 {
            width: 75%;
        }

        .w-25 {
            width: 25%;
        }

        .margin-top {
            margin-top: 1.25rem;
        }

        .footer {
            font-size: 0.875rem;
            padding: 1rem;
            background-color: rgb(241 245 249);
        }

        table {
            width: 100%;
            border-spacing: 0;
            border-collapse: collapse;
        }

        table.products {
            font-size: 0.875rem;
        }

        table.products tr {
            /* background-color: rgb(96 165 250); */
        }

        table.products th {
            color: #000000;
            padding: 0.5rem;
            border: solid 1px #666;
        }

        table tr.items {
            /* background-color: rgb(241 245 249); */
        }

        table tr.items td {
            padding: 0.5rem;
            border: solid 1px #666;
        }

        .total {
            text-align: right;
            margin-top: 1rem;
            font-size: 0.875rem;
        }

        .watermarkbg {
            position: fixed;
            top: 35%;
            left: 20%;
            z-index: -3;
        }

        .center {
            text-align: center;
        }
        .totaltr{
            border: 1px solid black;
        }
    </style>
</head>

<body>
    <header>
        <img height="80" src="{{ url('images/pdf-logo.jpeg') }}" alt="Vconquer Logo">
    </header>

    <div class="watermarkbg">
        <img width="100%" src="{{ url('images/pdf-watermark.jpeg') }}" alt="WaterMark Logo">
    </div>

    <footer><img height="120" src="{{ url('images/pdf-footer.jpeg') }}" alt="Footer Logo"> </footer>

    <main>

        <div class="margin-top">
            <h3 class="center">SALES ORDER</h3>
            <table class="w-full">
                <tr>
                    <td class="w-half">
                        <div>
                            <h4>To:</h4>
                        </div>
                        <div>{{ strtoupper($saleorder->customer_commonname) }}</div>
                        <div>{{ $saleorder->street }} {{ $saleorder->city }} {{ $saleorder->country }}</div>
                        <div> {{ $saleorder->zip_code }}.</div>
                    </td>
                    <td class="w-25">
                    </td>
                    <td class="w-25">
                        <div>Ref. No: {{ $saleorder->salesorder_no_prefix }}</div>
                        <div>Date: {{ \Carbon\Carbon::parse($saleorder->created_at)->format('d/M/Y') }}</div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="margin-top">
            <table class="products">
                <thead>
                    <tr class="table-primary">
                        <th width="3%" class="text-center">S.No</th>
                        <th width="15%" class="text-start">Item No</th>
                        <th width="20%" class="text-start">Description</th>
                        <th width="5%" class="text-center">Quantity</th>
                        <th width="5%" class="text-center">Unit Price</th>
                        {{-- <th width="5%" class="text-center">Disc %</th> --}}
                        {{-- <th width="5%" class="text-center">Price Aft Disc.</th> --}}
                        {{-- <th width="5%" class="text-center">Tax %</th> --}}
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
                            //   if ($loop->index >= 10) continue;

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

                            <td class="rate" id="rate">
                                {{ number_format($item->price, 2, '.', '') }}
                            </td>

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
                            {{-- <td class="text-center">
                                <div class="item_tax_pecent">
                                    {{ $item->gst_rate }}
                                </div>
                            </td> --}}
                            <td class="amount totpricetd text-end">
                                {{ number_format($item->subtotal, 2, '.', '') }}
                            </td>
                        </tr>
                    @endforeach

                </tbody>
                <tfoot>
                    <tr class="table-light totaltr">
                        <td class="text-center" colspan="3"><strong>Total </strong></td>
                        <td class="text-center">
                            <p id="total_qty" class="form-control"><strong>{{ $totalQty }}</strong></p>
                        </td>

                        <td></td>
                        {{-- <td>
                        </td>
                        <td></td>
                        <td>
                        </td> --}}

                        <td>
                            <p id="grand_total" style="text-align: right" class="form-control">
                                <strong>{{ number_format($total, 2, '.', '') }}</strong>
                            </p>
                        </td>

                    </tr>
                </tfoot>
            </table>

        </div>

        <div class="margin-top">
            <p><strong>Terms & Conditions:</strong></p>
            <table class="noborder">
                <tr>
                    <td width="10%">Payment</td>
                    <td width="1%">:</td>
                    <td width="94%">
                    {{ $saleorder->payment_term }}

                        {{-- {{ \Carbon\Carbon::parse($saleorder->quotation_date)->addDays(15)->format('d-m-Y') }} --}}
                    </td>
                </tr>
                <tr>
                    <td width="10%">Freight</td>
                    <td width="1%">:</td>
                    <td width="94%">
                    {{ $saleorder->freight }}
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
                        {{ \Carbon\Carbon::parse($saleorder->validity)->format('d-m-Y') }}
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
        </div>

        <div class="margin-top">
            <h3>Bank Details:</h3>
            <p>Account Name: CONQUER TECHNOLOGIES</p>
            <p>Account Number: 50200018478624</p>
            <p>Nature of Account: Current Account Bank: HDFC</p>
            <p>Branch: HSR LAYOUT III, Sector 7, BANGALORE.</p>
            <p>IFSC CODE: HDFC0004094</p>
            <p>Bank Address: HSR LAYOUT III, 9th Main, 22nd Cross, Sector 7, HSR Layout, BANGALORE.</p>
            <p>Supplier Email: mukesh@vconquer.com</p>
            <br />
            <p>Thanking you</p>
            <p>For CONQUER TECHNOLOGIES</p>

        </div>

    </main>


</body>

</html>
