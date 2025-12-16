<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\View;

class ReportExportService
{
    /**
     * Export data to PDF
     *
     * @param string $view Blade view name
     * @param array $data Data to pass to view
     * @param string $filename Output filename
     * @param string $orientation Page orientation (portrait/landscape)
     * @return \Illuminate\Http\Response
     */
    public function exportToPdf($view, $data, $filename, $orientation = 'portrait')
    {
        $pdf = Pdf::loadView($view, $data)
            ->setPaper('a4', $orientation)
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'sans-serif'
            ]);

        return $pdf->download($filename . '.pdf');
    }

    /**
     * Export data to Excel
     *
     * @param mixed $export Export class instance
     * @param string $filename Output filename
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportToExcel($export, $filename)
    {
        return Excel::download($export, $filename . '.xlsx');
    }

    /**
     * Export data to CSV
     *
     * @param mixed $export Export class instance
     * @param string $filename Output filename
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportToCsv($export, $filename)
    {
        return Excel::download($export, $filename . '.csv', \Maatwebsite\Excel\Excel::CSV);
    }

    /**
     * Generate PDF view for preview
     *
     * @param string $view Blade view name
     * @param array $data Data to pass to view
     * @return \Illuminate\Http\Response
     */
    public function previewPdf($view, $data)
    {
        $pdf = Pdf::loadView($view, $data)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'sans-serif'
            ]);

        return $pdf->stream();
    }

    /**
     * Format data for export
     *
     * @param mixed $data
     * @return array
     */
    public function formatDataForExport($data)
    {
        if (is_object($data) && method_exists($data, 'toArray')) {
            return $data->toArray();
        }

        if (is_array($data)) {
            return $data;
        }

        return [$data];
    }

    /**
     * Generate filename with timestamp
     *
     * @param string $prefix
     * @return string
     */
    public function generateFilename($prefix)
    {
        return $prefix . '_' . now()->format('Y-m-d_His');
    }
}
