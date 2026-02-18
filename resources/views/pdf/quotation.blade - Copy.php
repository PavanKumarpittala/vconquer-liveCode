<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation - #{{ $quotation->id }}</title>
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"> --}}

    <style>
        * {
            padding: 0;
            margin:0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
            padding: 0;
            margin:0;
            widows: 100%;
            background:red;
        }

        .container2 {
            width: 100%;
            padding: 10px;
            margin: 0;
            border:solid 2px #ccc;
        }

        h1, h2, h4, p {
            margin: 0;
            padding: 0;
        }

        .header-section, .footer-section {
            text-align: center;
            background-color: #f4f4f4;
            padding: 15px;
        }

        .header-section {
            border-bottom: 3px solid #333;
        }

        .footer-section {
            border-top: 3px solid #333;
            margin-top: 30px;
        }

        .customer-info, .company-info {
            margin-bottom: 20px;
        }

        .customer-info h4, .company-info h4 {
            font-size: 18px;
            font-weight: bold;
        }

        .customer-info p, .company-info p {
            line-height: 1.5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }


    </style>
</head>
<body>

    <div class="container2">

        <!-- Header Section -->
        <div class="header-section">
            <h1>Quotation #{{ $quotation->id }}</h1>
            <p>Date: {{ $quotation->quotation_date }}</p>
        </div>

        <!-- Customer and Company Information -->
        <div class="row">
            <div class="customer-info">
                <h4>Customer Information</h4>
                <p>
                    <strong>{{ $quotation->customer_commonname }}</strong><br>
                    {{ $quotation->street }}<br>
                    {{ $quotation->city }}, {{ $quotation->state }}<br>
                    {{ $quotation->country }} - {{ $quotation->zip_code }}<br>
                    <strong>Contact:</strong> {{ $quotation->contact_name }} | {{ $quotation->cellolar }}
                </p>
            </div>

            <div class="company-info">
                <h4>Company Information</h4>
                <p>
                    <strong>Company:</strong> {{ $quotation->companyname }}<br>
                    <strong>Customer Code:</strong> {{ $quotation->customer_code }}<br>
                    <strong>Customer Web ID:</strong> {{ $quotation->customer_webid }}<br>
                    <strong>Payment Term:</strong> {{ $quotation->payment_term }}<br>
                    <strong>Status:</strong> {{ $quotation->qstatus }}<br>
                    <strong>Valid Till:</strong> {{ $quotation->valid_till }}<br>
                    <strong>Remarks:</strong> {{ $quotation->remarks }}
                </p>
            </div>
        </div>

        <!-- Quotation Items Table -->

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


        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Item No</th>
                        <th>Description</th>
                        <th class="text-right">Quantity</th>
                        <th class="text-right">UOM</th>
                        <th class="text-right">Unit Price</th>
                        <th class="text-right">Discount</th>
                        <th class="text-right">Disc (%)</th>
                        <th class="text-right">Price After Discount</th>
                        <th class="text-right">Total After Discount</th>
                        <th class="text-right">Tax %</th>
                        <th class="text-right">Tax Value</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total = 0;
                        $totalQty = 0;
                        $totalTax = 0;
                        $totalPriceAfterDisc = 0;
                    @endphp
                    @foreach ($quotation_items as $item)
                        @php
                            $total += $item->subtotal;
                            $totalQty += $item->quantity;
                            $totalTax += $item->gst_value;
                            $totalPriceAfterDisc += $item->price_total_af_disc;
                        @endphp
                        <tr>
                            <td>{{ $item->item_no }}</td>
                            <td>{{ $item->item_desc }}</td>
                            <td class="text-right">{{ $item->quantity }}</td>
                            <td class="text-right">{{ $item->uom_code }}</td>
                            <td class="text-right">{{ number_format($item->price, 2, '.', '') }}</td>
                            <td class="text-right">{{ number_format($item->disc_value, 2, '.', '') }}</td>
                            <td class="text-right">{{ $item->disc_percent }}</td>
                            <td class="text-right">{{ number_format($item->price_af_disc, 2, '.', '') }}</td>
                            <td class="text-right">{{ number_format($item->price_total_af_disc, 2, '.', '') }}</td>
                            <td class="text-right">{{ $item->gst_rate }}</td>
                            <td class="text-right">{{ number_format($item->gst_value, 2, '.', '') }}</td>
                            <td class="text-right">{{ number_format($item->subtotal, 2, '.', '') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="totals-row">
                        <td colspan="2">Total</td>
                        <td class="text-right">{{ $totalQty }}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="text-right">{{ number_format($totalPriceAfterDisc, 2, '.', '') }}</td>
                        <td></td>
                        <td class="text-right">{{ number_format($totalTax, 2, '.', '') }}</td>
                        <td class="text-right">{{ number_format($total, 2, '.', '') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Footer Section -->
        <div class="footer-section">
            <p>Thank you for your business!</p>
        </div>

    </div>

</body>
</html>
