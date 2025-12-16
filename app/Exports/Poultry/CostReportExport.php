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

class CostReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    protected $batches;
    protected $reportType;

    public function __construct($batches, $reportType = 'breakdown')
    {
        $this->batches = $batches;
        $this->reportType = $reportType;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->batches;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Batch Code',
            'Farm',
            'Type',
            'Start Date',
            'End Date',
            'Initial Qty',
            'Current Qty',
            'Chick Cost',
            'Feed Cost',
            'Medication Cost',
            'Labor Cost',
            'Utilities Cost',
            'Overhead Cost',
            'Mortality Cost',
            'Total Cost',
            'Cost per Bird',
            'FCR',
            'Profitability',
        ];
    }

    /**
     * @param mixed $batch
     * @return array
     */
    public function map($batch): array
    {
        $batchCost = $batch->batchCost;
        $totalCost = $batchCost ? $batchCost->total_cost : 0;
        $costPerBird = $batch->current_quantity > 0 ? $totalCost / $batch->current_quantity : 0;

        return [
            $batch->batch_code,
            $batch->farm->name ?? 'N/A',
            ucfirst($batch->batch_type),
            $batch->placement_date->format('Y-m-d'),
            $batch->expected_harvest_date ? $batch->expected_harvest_date->format('Y-m-d') : 'N/A',
            $batch->initial_quantity,
            $batch->current_quantity,
            $batchCost ? $batchCost->chick_cost : 0,
            $batchCost ? $batchCost->feed_cost : 0,
            $batchCost ? $batchCost->medication_cost : 0,
            $batchCost ? $batchCost->labor_cost : 0,
            $batchCost ? $batchCost->utilities_cost : 0,
            $batchCost ? $batchCost->overhead_cost : 0,
            $batchCost ? $batchCost->mortality_cost : 0,
            $totalCost,
            round($costPerBird, 2),
            $batch->getAverageFCR() ?? 'N/A',
            $batch->calculatedProfitability ?? 'N/A',
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4']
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
        return 'Cost Report - ' . date('Y-m-d');
    }
}
