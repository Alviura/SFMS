<?php

namespace App\Exports\Poultry;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class BudgetExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    protected $budgetItems;
    protected $budgetName;

    public function __construct($budgetItems, $budgetName = 'Budget')
    {
        $this->budgetItems = $budgetItems;
        $this->budgetName = $budgetName;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->budgetItems;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Category',
            'Budgeted Amount',
            'Actual Amount',
            'Variance',
            'Variance %',
            '% of Budget Used',
            'Status',
            'Notes',
        ];
    }

    /**
     * @param mixed $item
     * @return array
     */
    public function map($item): array
    {
        $variance = $item->variance;
        $variancePercent = $item->variance_percentage;
        $utilized = $item->amount > 0 ? ($item->actual_amount / $item->amount) * 100 : 0;
        
        $status = 'Within Budget';
        if ($item->actual_amount > $item->amount) {
            $status = 'Over Budget';
        } elseif ($utilized > 90) {
            $status = 'Near Limit';
        }

        return [
            ucfirst($item->name),
            $item->amount,
            $item->actual_amount,
            $variance,
            round($variancePercent, 2) . '%',
            round($utilized, 2) . '%',
            $status,
            $item->notes ?? '',
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '28A745']
                ],
                'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
            ],
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return substr($this->budgetName, 0, 31); // Excel sheet name limit
    }
}
