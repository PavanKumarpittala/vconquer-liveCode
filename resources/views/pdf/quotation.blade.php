<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Quotation</title>
    <style>
        .item-container {
            page-break-inside: avoid;
        }

        .card {
            padding: 1px;
        }

        .quotation {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        header h1 {
            color: rgb(255, 123, 0);
            margin-top: -40px;
        }

        @page {
            margin: 5mm 8mm 15mm 8mm;
        }

        body {
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
            margin-bottom: 150px;
        }

        .footer {
            position: fixed;
            bottom: 2px;
            ;
            left: 0;
            right: 0;
            height: 30px;
            text-align: center;
            padding: 5px;
            / line-height: -20px;/ border-top: 1px solid #ccc;
            margin-bottom: 10px;
        }

        footer .pagenum:before {
            content: counter(page);
        }

        footer {
            position: fixed;
            margin-bottom: -70px;
            left: 0px;
            right: 0px;
            font-size: 20px !important;
            background-color: #000;
            color: white;
            text-align: center;
        }

        .footer table {
            width: 100%;
            border-collapse: collapse;
            border-top: 1px dotted rgb(151, 151, 151);
        }

        .footer td {
            font-size: 12px;
            padding: 5px;
        }

        .table-borderless {
            border: none;
        }

        .table-borderless tr,
        .table-borderless td {
            border: none !important;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 7px 0;
        }

        table {
            border: 1px solid rgb(219, 217, 217);
        }

        td {
            /*border-bottom:1px solid #e2e2e2*/
            border-bottom: 1px dotted rgb(184, 179, 179);
        }

        th,
        td {
            /*border: 1px solid #e2e2e2;*/
            padding: 6px;
            text-align: left;
            font-size: 12px;
        }

        th {
            background-color: #f2f2f2;
        }

        .watermarkbg {
            position: absolute;
            top: 35%;
            left: 20%;
            z-index: -3;
            opacity: 0.1;
            width: 60%;
        }

        .footer-row img {
            max-height: 60px;
        }

        .footer-row {

            padding: 30px;
        }

        .total {
            width: 50px;
            padding-left: 6px;
        }

        @media screen and (max-width: 768px) {
            .flex-container {
                flex-direction: column;
            }

            header {
                flex-direction: column;
                align-items: flex-end;
            }

            .watermarkbg {
                width: 80%;
                left: 10%;
            }
        }

        .invoice-header {
            background-color: #000;
            /* background: white; */
            font-weight: bold;
            color: white;
            font-size: 12px;
        }

        .invoice-header th {
            background-color: #000;
            font-size: 12px;
            color: white;
        }

        /*.itemstbl{
            border-bottom: 1px dotted #000;
        }*/
    </style>
</head>

<div class="footer item-container">
    <table class="table table-borderless">
        <tr>
            <td class="col-2 highlight-p text-start">
                <img src="{{ asset('images/1995-logo.png') }}" alt="Logo" width="60px;">
            </td>
            <td class="col-4 highlight-p text-center" style="font-size: 12px; ">
                <div style="background-color:#e6e6e6;padding:10px; margin-top:5px;"><span
                        style="color: rgb(255, 123, 0);">Our
                        Presence:</span> Hyderabad | Chennai | Bengaluru |
                    Mumbai
                    | Gurgaon | Vizag | Vijayawada</div>
                <div style="margin-top:5px;">
                    <span style="width: 25%; text-align: left; font-size: 11px; margin-left:0px;">
                        Your IT Sustainability Partner
                    </span>
                    <span style="width: 40%; text-align: center; font-size: 11px; margin-left:15px;">
                        ** This is a Software Generated Quotation
                    </span>
                    <span style="width: 20%; text-align: right; font-size: 11px;margin-left:30px;">
                        <a href="https://www.vconquer.com" target="_blank" style="text-decoration: none; color: green;">
                            https://www.vconquer.com
                        </a>
                    </span>
                </div>

            </td>
            <td class="col-4 highlight-p text-end">
                <img src="{{ asset('images/scan-qr.png') }}" alt="QR Code" width="80px;">
            </td>
        </tr>
    </table>
</div>

<body>
    <div class="card">
        <header>
            <table class="table table-borderless">
                <tr>
                    <td class="col-4 text-start">
                        <h1>Conquer Technologies LLP</h1>
                        <div style="max-width: 350px; font-size:12px; margin-left:5px;">
                            {{ $quotation->address }}.
                        </div><br>
                        <div style="max-width: 500px; font-size:12px;margin-top:-10px;margin-left:5px;">
                            {{ $quotation->gst_reg_no }}
                        </div>
                    </td>
                    <td class="col-4 text-center"></td>
                    <td class="col-4 text-end" style="text-align: right;">
                        <img height="100" style=" margin-top:15px;" src="{{ url('images/logo-mini.webp') }}"
                            alt="Vconquer Logo">

                    </td>
                </tr>
            </table>
        </header>
        <div class="watermarkbg">
            <img width="100%" src="{{ url('images/pdf-watermark.jpeg') }}" alt="Watermark Logo">
        </div>
        <div class="item-container">
            <table style="width: 400px; height: 60px;margin-top:-5px">
                <tr>
                    <td style="font-size:12px; font-weight:bold;">Quote No:</td>
                    <td style="font-size:12px;">CONQ-{{ $quotation->branch_code }}-{{ $quotation->quotation_no_prefix }}
                    </td>
                    {{-- <td style="font-size:12px;"></td>
                    <td style="font-size:12px;"></td> --}}
                </tr>
                <tr>
                    <td style="font-size:12px; font-weight:bold;">Date:</td>
                    <td style="font-size:12px;">{{ \Carbon\Carbon::parse($quotation->created_at)->format('d/M/Y') }}
                    </td>
                    {{-- <td style="font-size:12px; font-weight:bold;">Ref:</td>
                    <td style="font-size:12px;">{{ $quotation->quotation_no_prefix }}</td> --}}
                </tr>
            </table>

            <table>
                <tr>
                    <th style="font-size:12px;">To:</th>
                </tr>
                <tr>
                    <td>
                        <div style="font-size:12px;">{{ strtoupper($quotation->customer_commonname) }}</div><br />
                        {{-- <div style="font-size:12px;">{{ $quotation->phone1 }}</div> --}}
                        <div style="font-size:12px;margin-bottom:-5px">{{ $quotation->street }} {{ $quotation->city }}
                            {{ $quotation->country }}</div><br />
                        <div style="font-size:12px;margin-bottom:-5px;">{{ $quotation->zip_code }}.</div>
                    </td>
                </tr>
            </table>
        </div>

        <div style="min-height: 0px;">
            <table>
                <thead>
                    <tr class="invoice-header">
                        <th>S.No</th>
                        <th>Item No</th>
                        <th>Item Description</th>
                        <th>HSN Code</th>
                        <th>Qty</th>
                        <th>Price Aft Disc</th>
                        {{-- <th>Disc %</th> --}}
                        {{-- <th>Tax %</th> --}}
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody class="item-container" style="margin-bottom: 20px;">
                    @php
                        $total = 0;
                        $totalQty = 0;
                        $totalTax = 0;
                        $totalPriceAferDisc = 0;
                    @endphp
                    @foreach ($quotation_items as $item)
                        @php
                            $total += $item->subtotal;
                            $totalQty += $item->quantity;
                            $totalTax += $item->gst_value;
                            $totalPriceAferDisc += $item->price_total_af_disc;
                        @endphp

                        <tr class="itemstbl" style="font-size:12px;">
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $item->item_no }}</td>
                            <td style="text-align: left">{{ $item->item_desc }}</td>
                            <td style="text-align: right">{{ $item->hsn_code }}</td>
                            <td style="text-align: right">{{ $item->quantity }}</td>
                            <td style="text-align: right">{{ number_format($item->price_af_disc, 2, '.', ',') }}</td>
                            {{-- <td style="text-align: right">{{ number_format($item->disc_percent, 2, '.', ',') }}</td> --}}
                            {{-- <td>{{ number_format($item->gst_rate,  2, ',', '.') }}</td> --}}
                            <td style="text-align: right">{{ number_format($item->price_total_af_disc, 2, '.', ',') }}
                            </td>
                        </tr>
                        <tr style="padding: 1px !important;">
                            <td colspan="1" style="padding: 2px !important;"></td>
                            <td colspan="3" style="text-align: left; padding: 2px !important; white-space: nowrap;">
                                @php
                                    $gst_cal = $item->price * 0.18;
                                    $finalPrice = $item->price + $gst_cal;
                                @endphp

                                <span><strong>MRP: </strong> {{ number_format(round($finalPrice), 0) }}</span>

                                {{-- <span>
                                    <strong>MRP: </strong>
                                    {{ !empty($item->mrp_price) ? number_format(round($item->mrp_price), 0) : 0 }}
                                </span> --}}

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex-container item-container" style="display: flex; flex-direction: row; align-items: center;">
            <div style="width: 49%; margin-right: auto;">
                <table style="width: 100%; border-collapse: collapse; table-layout: fixed;">
                    <thead>
                        <tr>
                            <th style="height: 20px; font-size: 12px;">Terms & Conditions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="padding: 10px; padding-top:0px; vertical-align: top; height: 155px;">
                                <p
                                    style="margin-bottom: 7px; font-size: 12px; font-weight: 400; border-bottom: 1px dotted rgb(184, 179, 179);">
                                    <strong>Delivery</strong> <span style="margin-left: 40px;">:
                                        {{ $quotation->delivery }}</span>
                                </p>
                                <p
                                    style="margin-bottom: 7px; font-size: 12px; font-weight: 400; border-bottom: 1px dotted rgb(184, 179, 179);">
                                    <strong>Quote Validity</strong><span style="margin-left: 10px;">:
                                        {{ $quotation->validity }}</span>
                                </p>
                                <p
                                    style="margin-bottom: 7px; font-size: 12px; font-weight: 400; border-bottom: 1px dotted rgb(184, 179, 179);">
                                    <strong>Payment</strong><span style="margin-left: 40px;">:
                                        {{ $quotation->payment_term }}</span>
                                </p>
                                <p
                                    style="margin-bottom: 7px; font-size: 12px; font-weight: 400; border-bottom: 1px dotted rgb(184, 179, 179);">
                                    <strong>Warranty</strong><span style="margin-left: 38px;">:
                                        {{ $quotation->warranty }}
                                    </span>
                                </p>
                                <p
                                    style="margin-bottom: 7px; font-size: 12px; font-weight: 400; border-bottom: 1px dotted rgb(184, 179, 179);">
                                    <strong>Taxes</strong><span style="margin-left: 56px;">:
                                        {{ $quotation->tax }}</span>
                                </p>
                                <p
                                    style="margin-bottom: 7px; font-size: 12px; font-weight: 400; border-bottom: 1px dotted rgb(184, 179, 179);">
                                    <strong>Freight</strong><span style="margin-left: 50px;">:
                                        {{ $quotation->freight }}</span>

                                </p>
                                <p style="margin-bottom: 7px; font-size: 12px; font-weight: 400;">
                                    <strong>Other</strong><span style="margin-left: 56px;"> :
                                        {{ $quotation->other_term_condition }}</span>

                                </p>
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

            <div style="width: 49%; margin-left: auto;margin-top:-300px; ">
                <table style="width: 100%; border-collapse: collapse; height:80px;">
                    <tr style="padding:20px">
                        <td style="font-size:12px;">SubTotal (INR)</td>
                        <td style="width: 50px;font-size:12px;"></td>
                        {{-- <td style="font-size:12px;text-align:right">{{ number_format($sub_total, 2) }}</td> --}}
                        <td style="font-size:12px;text-align:right">{{ number_format(round($sub_total), 2) }}</td>

                    </tr>
                    <tr>
                        <td style="font-size:12px;">Taxes</td>
                        <td style="width: 50px;font-size:12px;text-align:center">18%</td>
                        <td style="font-size:12px;text-align:right">{{ number_format($gst_total, 2) }}</td>
                    </tr>

                    <tr>
                        <td style="font-size:12px;">Grand Total (INR)</td>
                        <td style="width: 50px;font-size:12px"></td>
                        <td style="font-size:12px;text-align:right">{{ number_format(round($grand_total), 2) }}</td>
                    </tr>
                </table>

                <p style="border: 1px dotted rgb(200, 200, 200); margin-bottom:22px;"></p>


                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <th style="font-size:12px;">Sales Employee Prepared By:</th>
                        <th style="font-size:12px;"></th>
                    </tr>
                    <tr>
                        <td style="font-size:12px;">Name:</td>
                        <td style="font-size:12px; text-align:left;">{{ $userName }}</td>
                    </tr>
                    <tr>
                        <td style="font-size:12px;">Email:</td>
                        <td style="font-size:12px; text-align:left;">{{ $useremail }}</td>
                    </tr>
                    <tr>
                        <td style="font-size:12px;">Phone:</td>
                        <td style="font-size:12px; text-align:left;">{{ $userphone }}</td>
                    </tr>
                </table>
            </div>
        </div>
        <!--<p style="border: 1px dotted rgb(200, 200, 200); margin-bottom:-5px;"></p>-->
    </div>
    <div style="font-size:12px; margin-top:10px; padding:8px; border:1px dotted #ccc;">
        <strong>Note:</strong> All stocks are subject to availability with OEM, and prices are subject to changes as per
        OEM’s policies
    </div>

</body>

</html>
