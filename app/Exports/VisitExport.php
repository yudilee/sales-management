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

class VisitExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle, WithEvents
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

        $query = DB::table('sales_visit')
            ->join('sales_prospect', 'sales_visit.prospectid', '=', 'sales_prospect.prospectid')
            ->join('sales_company', 'sales_prospect.codeid', '=', 'sales_company.companyid')
            ->when($user->mlevel == 4, function ($q) use ($user) {
                return $q->where('sales_visit.employeeid', $user->employeeid);
            })
            ->when($this->from, function ($q) {
                return $q->whereDate('sales_visit.datevisit', '>=', $this->from);
            })
            ->when($this->to, function ($q) {
                return $q->whereDate('sales_visit.datevisit', '<=', $this->to);
            })
            ->select(
                'sales_visit.datevisit as visit_date',
                'sales_visit.prospectid',
                'sales_company.compname',
                DB::raw("CONCAT(sales_visit.fprogress, '%') as progress"),
                'sales_visit.memovisit as memo',
                'sales_visit.employeeid as salesman',
                DB::raw("IFNULL(sales_visit.latitude, '-') as latitude"),
                DB::raw("IFNULL(sales_visit.longitude, '-') as longitude")
            )
            ->orderBy('sales_visit.datevisit', 'desc')
            ->get();

        return $query;
    }

    public function headings(): array
    {
        return ['Visit Date', 'Prospect ID', 'Company Name', 'Progress', 'Memo', 'Salesman', 'Latitude', 'Longitude'];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 18,
            'B' => 16,
            'C' => 35,
            'D' => 12,
            'E' => 40,
            'F' => 16,
            'G' => 14,
            'H' => 14,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1DE4C6']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ],
        ];
    }

    public function title(): string
    {
        return 'Visits';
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
                            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F0FDFA']],
                        ]);
                    }
                }

                // Wrap text for memo column
                $sheet->getStyle("E2:E{$lastRow}")->getAlignment()->setWrapText(true);

                $sheet->setAutoFilter("A1:{$lastCol}1");
                $sheet->freezePane('A2');
            },
        ];
    }
}
