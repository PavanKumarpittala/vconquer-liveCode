<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;


class SalesReportExport implements FromArray, WithHeadings, WithColumnFormatting
{

    protected $data;
    protected $totalAmount;

    public function __construct($salesData, $totalAmount)
    {
        $this->data = $salesData;
        $this->totalAmount = $totalAmount;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function array(): array
    {
        $rows = array_map(function ($item) {
            return [
                'Id' => $item->id ?? '', 
                'WhsCode' => $item->WhsCode ?? '',
                'Document Number' => $item->DocNo ?? '',
                'Document Date' => $item->DocDate ?? '',
                'NumberAtCard' => $item->NumAtCard ?? '',
                'Customer Code' => $item->Customer_Code ?? '',
                'Customer Name' => $item->customer_name ?? '',
                'Type' => $item->Type ?? '',
                'Group Name' => $item->GroupName ?? '',
                'Group Code' => $item->GroupCode ?? '',
                'Sales Employe Name' => $item->SlpName ?? '',
                'Monthly Target' => $item->Monthly_Target ?? '',
                'Quarterly Target' => $item->Quarterly_Target ?? '',
                'Name' => $item->Name ?? '',
                'Item Property' => $item->ItemProperty ?? '',
                'BP Property' => $item->BP_Property ?? '',
                'Items GrpName' => $item->ItmsGrpNam ?? '',
                'Item Code' => $item->ItemCode ?? '',
                'Description' => $item->Dscription ?? '',
                'Quantity' => $item->Quantity ?? '',
                'Price' => number_format($item->Price, 2),
                'Line Total' => number_format($item->LineTotal, 2),
                'Account Code' => $item->AcctCode ?? '',
            ];
        }, $this->data);

        // Add a summary row
        $rows[] = [
            'Id' => '',
            'WhsCode' => '',
            'Document Number' => '',
            'Document Date' => '',
            'NumberAtCard' => '',
            'Customer Code' => '',
            'Customer Name' => '',
            'Type' => '',
            'Group Name' => '',
            'Group Code' => '',
            'Sales Employe Name' => '',
            'Monthly Target' => '',
            'Quarterly Target' => '',
            'Name' => '',
            'Item Property' => '',
            'BP Property' => '',
            'Items GrpName' => '',
            'Item Code' => '',
            'Description' => '',
            'Quantity' => '',
            'Price' => '',
            'Line Total' => 'Total: ' . number_format($this->totalAmount, 2),
            'Account Code' => '',
        ];

        return $rows;
    }

    public function headings(): array
    {
        return [
            'Id', 'WhsCode', 'Document Number', 'Document Date', 'NumberAtCard', 'Customer Code', 'Customer Name',
            'Type', 'Group Name', 'Group Code', 'Sales Employe Name', 'Monthly Target',
            'Quarterly Target', 'Name', 'Item Property', 'BP Property', 'Items GrpName',
            'Item Code', 'Description', 'Quantity', 'Price', 'Line Total', 'Account Code'
        ];
    }

    public function columnFormats(): array
    {
        return [
            'L' => NumberFormat::FORMAT_NUMBER_00, // Monthly Target
            'M' => NumberFormat::FORMAT_NUMBER_00, // Quarterly Target
            'U' => NumberFormat::FORMAT_NUMBER_00, // Price
            'V' => NumberFormat::FORMAT_NUMBER_00, // Line Total
        ];
    }
}
