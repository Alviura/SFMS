@extends('adminlte::page')

@section('title', 'Income Statement')

@section('content_header')
    <div class="d-flex justify-content-between">
        <h1>Income Statement (Profit & Loss)</h1>
        <a href="{{ route('poultry.reports.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left"></i> Back to Reports
        </a>
    </div>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Income Statement</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" onclick="window.print()">
                <i class="fas fa-print"></i> Print
            </button>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('poultry.reports.income-statement') }}" class="mb-4">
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
            <h5>Income Statement (Profit & Loss)</h5>
            <p>For the Period: {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}</p>
        </div>

        <div class="table-responsive">
            <table class="table">
                <!-- REVENUE SECTION -->
                <tr class="table-active">
                    <th colspan="2"><strong>REVENUE</strong></th>
                </tr>
                @foreach($revenueAccounts as $item)
                <tr>
                    <td class="pl-4">{{ $item['account']->account_name }}</td>
                    <td class="text-right">{{ number_format($item['balance'], 2) }}</td>
                </tr>
                @endforeach
                <tr class="font-weight-bold">
                    <td class="text-right">Total Revenue</td>
                    <td class="text-right">{{ number_format($totalRevenue, 2) }}</td>
                </tr>

                <!-- COST OF GOODS SOLD -->
                <tr class="table-active">
                    <th colspan="2" class="pt-3"><strong>COST OF GOODS SOLD</strong></th>
                </tr>
                @foreach($cogsAccounts as $item)
                <tr>
                    <td class="pl-4">{{ $item['account']->account_name }}</td>
                    <td class="text-right">{{ number_format($item['balance'], 2) }}</td>
                </tr>
                @endforeach
                <tr class="font-weight-bold">
                    <td class="text-right">Total Cost of Goods Sold</td>
                    <td class="text-right">{{ number_format($totalCOGS, 2) }}</td>
                </tr>

                <!-- GROSS PROFIT -->
                <tr class="table-success font-weight-bold">
                    <td class="text-right"><strong>GROSS PROFIT</strong></td>
                    <td class="text-right"><strong>{{ number_format($grossProfit, 2) }}</strong></td>
                </tr>

                <!-- OPERATING EXPENSES -->
                <tr class="table-active">
                    <th colspan="2" class="pt-3"><strong>OPERATING EXPENSES</strong></th>
                </tr>
                @foreach($operatingExpenses as $item)
                <tr>
                    <td class="pl-4">{{ $item['account']->account_name }}</td>
                    <td class="text-right">{{ number_format($item['balance'], 2) }}</td>
                </tr>
                @endforeach
                <tr class="font-weight-bold">
                    <td class="text-right">Total Operating Expenses</td>
                    <td class="text-right">{{ number_format($totalOperatingExpenses, 2) }}</td>
                </tr>

                <!-- OPERATING INCOME -->
                <tr class="table-info font-weight-bold">
                    <td class="text-right"><strong>OPERATING INCOME</strong></td>
                    <td class="text-right"><strong>{{ number_format($operatingIncome, 2) }}</strong></td>
                </tr>

                <!-- OTHER INCOME AND EXPENSES -->
                @if($otherIncome->count() > 0 || $otherExpenses->count() > 0)
                <tr class="table-active">
                    <th colspan="2" class="pt-3"><strong>OTHER INCOME & EXPENSES</strong></th>
                </tr>
                @foreach($otherIncome as $item)
                <tr>
                    <td class="pl-4">{{ $item['account']->account_name }}</td>
                    <td class="text-right">{{ number_format($item['balance'], 2) }}</td>
                </tr>
                @endforeach
                @foreach($otherExpenses as $item)
                <tr>
                    <td class="pl-4">{{ $item['account']->account_name }}</td>
                    <td class="text-right">({{ number_format($item['balance'], 2) }})</td>
                </tr>
                @endforeach
                @endif

                <!-- NET INCOME -->
                <tr class="{{ $netIncome >= 0 ? 'table-success' : 'table-danger' }} font-weight-bold" style="border-top: 3px double #000;">
                    <td class="text-right"><h5><strong>NET INCOME (LOSS)</strong></h5></td>
                    <td class="text-right"><h5><strong>{{ number_format($netIncome, 2) }}</strong></h5></td>
                </tr>
            </table>
        </div>

        <!-- Summary Cards -->
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h4>{{ number_format($totalRevenue, 0) }}</h4>
                        <p>Total Revenue</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h4>{{ number_format($grossProfit, 0) }}</h4>
                        <p>Gross Profit</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h4>{{ number_format($operatingIncome, 0) }}</h4>
                        <p>Operating Income</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="small-box {{ $netIncome >= 0 ? 'bg-success' : 'bg-danger' }}">
                    <div class="inner">
                        <h4>{{ number_format($netIncome, 0) }}</h4>
                        <p>Net Income</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-{{ $netIncome >= 0 ? 'thumbs-up' : 'exclamation-triangle' }}"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Financial Ratios -->
        @if($totalRevenue > 0)
        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Key Performance Indicators</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <strong>Gross Profit Margin:</strong><br>
                                <span class="badge badge-success">{{ number_format(($grossProfit / $totalRevenue) * 100, 2) }}%</span>
                            </div>
                            <div class="col-md-3">
                                <strong>Operating Margin:</strong><br>
                                <span class="badge badge-info">{{ number_format(($operatingIncome / $totalRevenue) * 100, 2) }}%</span>
                            </div>
                            <div class="col-md-3">
                                <strong>Net Profit Margin:</strong><br>
                                <span class="badge badge-{{ $netIncome >= 0 ? 'success' : 'danger' }}">{{ number_format(($netIncome / $totalRevenue) * 100, 2) }}%</span>
                            </div>
                            <div class="col-md-3">
                                <strong>Expense Ratio:</strong><br>
                                <span class="badge badge-warning">{{ number_format((($totalCOGS + $totalOperatingExpenses) / $totalRevenue) * 100, 2) }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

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
    .content-header, .card-tools, form, .btn, .small-box {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>
@stop
