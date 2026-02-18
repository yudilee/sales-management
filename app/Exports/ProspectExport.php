<?php

namespace App\Exports;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ProspectExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    protected $from;
    protected $to;

    public function __construct($from = null, $to = null)
    {
        $this->from = $from;
        $this->to = $to;
    }

    public function collection()
    {
        $user = Auth::user();

        $query = DB::table('sales_prospect')
            ->join('sales_company', 'sales_prospect.codeid', '=', 'sales_company.companyid')
            ->where('sales_prospect.isDelete', 0)
            ->when($user->mlevel == 4, function ($q) use ($user) {
                return $q->where('sales_prospect.employeeid', $user->employeeid);
            })
            ->when($this->from, function ($q) {
                return $q->whereDate('sales_prospect.cretime', '>=', $this->from);
            })
            ->when($this->to, function ($q) {
                return $q->whereDate('sales_prospect.cretime', '<=', $this->to);
            })
            ->select(
                'sales_prospect.prospectid',
                'sales_company.compname',
                'sales_company.city',
                DB::raw("CASE sales_prospect.status WHEN 0 THEN 'Open' WHEN 1 THEN 'Won' WHEN 2 THEN 'Lost' ELSE '-' END as status"),
                DB::raw("CONCAT(sales_prospect.progress, '%') as progress"),
                'sales_prospect.dnxtvisit as next_visit',
                'sales_prospect.employeeid as salesman',
                DB::raw("CASE sales_prospect.paymntype WHEN 'C' THEN 'Cash' WHEN 'L' THEN 'Leasing' WHEN 'K' THEN 'Credit' ELSE '-' END as payment_type")
            )
            ->orderBy('sales_prospect.prospectid', 'desc')
            ->get();

        return $query;
    }

    public function headings(): array
    {
        return ['Prospect ID', 'Company Name', 'City', 'Status', 'Progress', 'Next Visit', 'Salesman', 'Payment Type'];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 16,
            'B' => 35,
            'C' => 22,
            'D' => 10,
            'E' => 12,
            'F' => 14,
            'G' => 16,
            'H' => 15,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '058173']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ],
        ];
    }

    public function title(): string
    {
        return 'Prospects';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();
                $lastCol = 'H';

                $sheet->getRowDimension(1)->setRowHeight(28);

                $sheet->getStyle("A1:{$lastCol}{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'D1D5DB'],
                        ],
                    ],
                ]);

                for ($row = 2; $row <= $lastRow; $row++) {
                    if ($row % 2 == 0) {
                        $sheet->getStyle("A{$row}:{$lastCol}{$row}")->applyFromArray([
                            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EFFEFB']],
                        ]);
                    }
                }

                $sheet->setAutoFilter("A1:{$lastCol}1");
                $sheet->freezePane('A2');
            },
        ];
    }
}
