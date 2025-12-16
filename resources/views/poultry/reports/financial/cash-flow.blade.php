@extends('adminlte::page')

@section('title', 'Cash Flow Statement')

@section('content_header')
    <div class="d-flex justify-content-between">
        <h1>Cash Flow Statement</h1>
        <a href="{{ route('poultry.reports.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left"></i> Back to Reports
        </a>
    </div>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Statement of Cash Flows</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" onclick="window.print()">
                <i class="fas fa-print"></i> Print
            </button>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('poultry.reports.cash-flow') }}" class="mb-4">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="start_date">From Date</label>
                        <input type="date" name="start_date" id="start_date" 
                               class="form-control" value="{{ $startDate }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="end_date">To Date</label>
                        <input type="date" name="end_date" id="end_date" 
                               class="form-control" value="{{ $endDate }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-sync"></i> Refresh
                    </button>
                </div>
            </div>
        </form>

        <div class="text-center mb-4">
            <h4>POULTRY FARM MANAGEMENT SYSTEM</h4>
            <h5>Statement of Cash Flows</h5>
            <p>For the Period: {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}</p>
        </div>

        <div class="table-responsive">
            <table class="table">
                <!-- Operating Activities -->
                <tr class="table-success">
                    <th colspan="2"><h5>CASH FLOWS FROM OPERATING ACTIVITIES</h5></th>
                </tr>
                <tr>
                    <td class="pl-4">Cash receipts from customers</td>
                    <td class="text-right">{{ number_format($operatingCashFlow['receipts'], 2) }}</td>
                </tr>
                <tr>
                    <td class="pl-4">Cash payments to suppliers and employees</td>
                    <td class="text-right">({{ number_format($operatingCashFlow['payments'], 2) }})</td>
                </tr>
                <tr class="font-weight-bold table-light">
                    <td class="text-right">Net Cash from Operating Activities</td>
                    <td class="text-right">{{ number_format($operatingCashFlow['net'], 2) }}</td>
                </tr>

                <!-- Investing Activities -->
                <tr class="table-info">
                    <th colspan="2" class="pt-3"><h5>CASH FLOWS FROM INVESTING ACTIVITIES</h5></th>
                </tr>
                <tr>
                    <td class="pl-4">Purchase of equipment and assets</td>
                    <td class="text-right">({{ number_format($investingCashFlow['outflows'], 2) }})</td>
                </tr>
                <tr>
                    <td class="pl-4">Proceeds from asset sales</td>
                    <td class="text-right">{{ number_format($investingCashFlow['inflows'], 2) }}</td>
                </tr>
                <tr class="font-weight-bold table-light">
                    <td class="text-right">Net Cash from Investing Activities</td>
                    <td class="text-right">{{ number_format($investingCashFlow['net'], 2) }}</td>
                </tr>

                <!-- Financing Activities -->
                <tr class="table-warning">
                    <th colspan="2" class="pt-3"><h5>CASH FLOWS FROM FINANCING ACTIVITIES</h5></th>
                </tr>
                <tr>
                    <td class="pl-4">Proceeds from loans/borrowings</td>
                    <td class="text-right">{{ number_format($financingCashFlow['inflows'], 2) }}</td>
                </tr>
                <tr>
                    <td class="pl-4">Repayment of loans</td>
                    <td class="text-right">({{ number_format($financingCashFlow['outflows'], 2) }})</td>
                </tr>
                <tr class="font-weight-bold table-light">
                    <td class="text-right">Net Cash from Financing Activities</td>
                    <td class="text-right">{{ number_format($financingCashFlow['net'], 2) }}</td>
                </tr>

                <!-- Net Change in Cash -->
                <tr class="table-active font-weight-bold" style="border-top: 3px double #000;">
                    <td class="text-right"><strong>Net Increase (Decrease) in Cash</strong></td>
                    <td class="text-right"><strong>{{ number_format($netCashChange, 2) }}</strong></td>
                </tr>

                <!-- Cash Beginning and End -->
                <tr>
                    <td>Cash at beginning of period</td>
                    <td class="text-right">{{ number_format($cashAtBeginning, 2) }}</td>
                </tr>
                <tr class="{{ $netCashChange >= 0 ? 'table-success' : 'table-danger' }} font-weight-bold" style="border-top: 3px double #000;">
                    <td class="text-right"><h5><strong>Cash at End of Period</strong></h5></td>
                    <td class="text-right"><h5><strong>{{ number_format($cashAtEnd, 2) }}</strong></h5></td>
                </tr>
            </table>
        </div>

        <!-- Summary Cards -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h4>{{ number_format($operatingCashFlow['net'], 0) }}</h4>
                        <p>Operating Cash Flow</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-coins"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="small-box {{ $netCashChange >= 0 ? 'bg-success' : 'bg-danger' }}">
                    <div class="inner">
                        <h4>{{ number_format($netCashChange, 0) }}</h4>
                        <p>Net Change in Cash</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h4>{{ number_format($cashAtEnd, 0) }}</h4>
                        <p>Ending Cash Balance</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="alert alert-info mt-3">
            <i class="fas fa-info-circle"></i> <strong>Note:</strong> This is a simplified cash flow statement. 
            For complete accuracy, ensure all transactions are properly categorized as operating, investing, or financing activities.
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <p class="text-muted"><small>Report generated on: {{ now()->format('F d, Y H:i:s') }}</small></p>
            </div>
            <div class="col-md-6 text-right">
                <p class="text-muted"><small>Period: {{ \Carbon\Carbon::parse($startDate)->diffInDays(\Carbon\Carbon::parse($endDate)) }} days</small></p>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
@media print {
    .content-header, .card-tools, form, .btn, .small-box, .alert {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>
@stop
