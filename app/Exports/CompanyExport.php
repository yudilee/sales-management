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

class CompanyExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle, WithEvents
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

        $query = DB::table('sales_company')
            ->where('sales_company.isDelete', 0)
            ->when($user->mlevel == 4, function ($q) use ($user) {
                return $q->where('sales_company.cdempl', $user->employeeid);
            })
            ->when($this->from, function ($q) {
                return $q->whereDate('sales_company.cretime', '>=', $this->from);
            })
            ->when($this->to, function ($q) {
                return $q->whereDate('sales_company.cretime', '<=', $this->to);
            })
            ->select(
                'sales_company.companyid',
                'sales_company.compname',
                'sales_company.city',
                DB::raw("CASE sales_company.category WHEN 1 THEN 'A' WHEN 2 THEN 'B' WHEN 3 THEN 'C' ELSE '-' END as category"),
                'sales_company.cdempl as salesman',
                'sales_company.contname as contact',
                'sales_company.workphone as phone',
                'sales_company.emailname as email'
            )
            ->orderBy('sales_company.compname')
            ->get();

        return $query;
    }

    public function headings(): array
    {
        return ['Company ID', 'Company Name', 'City', 'Category', 'Salesman', 'Contact', 'Phone', 'Email'];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 14,
            'B' => 35,
            'C' => 22,
            'D' => 12,
            'E' => 16,
            'F' => 20,
            'G' => 18,
            'H' => 25,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0A665D']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ],
        ];
    }

    public function title(): string
    {
        return 'Companies';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();
                $lastCol = 'H';

                // Header row height
                $sheet->getRowDimension(1)->setRowHeight(28);

                // Borders for all data
                $sheet->getStyle("A1:{$lastCol}{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'D1D5DB'],
                        ],
                    ],
                ]);

                // Alternating row colors
                for ($row = 2; $row <= $lastRow; $row++) {
                    if ($row % 2 == 0) {
                        $sheet->getStyle("A{$row}:{$lastCol}{$row}")->applyFromArray([
                            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F0FDFA']],
                        ]);
                    }
                }

                // Auto filter
                $sheet->setAutoFilter("A1:{$lastCol}1");

                // Freeze first row
                $sheet->freezePane('A2');
            },
        ];
    }
}
