@extends('adminlte::page')

@section('title', 'Balance Sheet')

@section('content_header')
    <div class="d-flex justify-content-between">
        <h1>Balance Sheet</h1>
        <a href="{{ route('poultry.reports.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left"></i> Back to Reports
        </a>
    </div>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Balance Sheet</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" onclick="window.print()">
                <i class="fas fa-print"></i> Print
            </button>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('poultry.reports.balance-sheet') }}" class="mb-4">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="as_of_date">As of Date</label>
                        <input type="date" name="as_of_date" id="as_of_date" 
                               class="form-control" value="{{ $asOfDate }}">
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
            <h5>Balance Sheet</h5>
            <p>As of {{ \Carbon\Carbon::parse($asOfDate)->format('F d, Y') }}</p>
        </div>

        <div class="row">
            <div class="col-md-6">
                <!-- ASSETS -->
                <table class="table">
                    <tr class="table-primary">
                        <th colspan="2"><h5>ASSETS</h5></th>
                    </tr>
                    
                    <!-- Current Assets -->
                    <tr class="table-active">
                        <td colspan="2"><strong>Current Assets</strong></td>
                    </tr>
                    @foreach($currentAssets as $item)
                    <tr>
                        <td class="pl-4">{{ $item['account']->account_name }}</td>
                        <td class="text-right">{{ number_format($item['balance'], 2) }}</td>
                    </tr>
                    @endforeach
                    <tr class="font-weight-bold">
                        <td class="text-right">Total Current Assets</td>
                        <td class="text-right">{{ number_format($totalCurrentAssets, 2) }}</td>
                    </tr>

                    <!-- Fixed Assets -->
                    <tr class="table-active">
                        <td colspan="2" class="pt-3"><strong>Fixed Assets</strong></td>
                    </tr>
                    @foreach($fixedAssets as $item)
                    <tr>
                        <td class="pl-4">{{ $item['account']->account_name }}</td>
                        <td class="text-right">{{ number_format($item['balance'], 2) }}</td>
                    </tr>
                    @endforeach
                    <tr class="font-weight-bold">
                        <td class="text-right">Total Fixed Assets</td>
                        <td class="text-right">{{ number_format($totalFixedAssets, 2) }}</td>
                    </tr>

                    <!-- Total Assets -->
                    <tr class="table-success font-weight-bold" style="border-top: 3px double #000;">
                        <td class="text-right"><h5>TOTAL ASSETS</h5></td>
                        <td class="text-right"><h5>{{ number_format($totalAssets, 2) }}</h5></td>
                    </tr>
                </table>
            </div>

            <div class="col-md-6">
                <!-- LIABILITIES -->
                <table class="table">
                    <tr class="table-warning">
                        <th colspan="2"><h5>LIABILITIES & EQUITY</h5></th>
                    </tr>

                    <!-- Current Liabilities -->
                    <tr class="table-active">
                        <td colspan="2"><strong>Current Liabilities</strong></td>
                    </tr>
                    @foreach($currentLiabilities as $item)
                    <tr>
                        <td class="pl-4">{{ $item['account']->account_name }}</td>
                        <td class="text-right">{{ number_format($item['balance'], 2) }}</td>
                    </tr>
                    @endforeach
                    <tr class="font-weight-bold">
                        <td class="text-right">Total Current Liabilities</td>
                        <td class="text-right">{{ number_format($totalCurrentLiabilities, 2) }}</td>
                    </tr>

                    <!-- Long-term Liabilities -->
                    @if($longTermLiabilities->count() > 0)
                    <tr class="table-active">
                        <td colspan="2" class="pt-3"><strong>Long-term Liabilities</strong></td>
                    </tr>
                    @foreach($longTermLiabilities as $item)
                    <tr>
                        <td class="pl-4">{{ $item['account']->account_name }}</td>
                        <td class="text-right">{{ number_format($item['balance'], 2) }}</td>
                    </tr>
                    @endforeach
                    <tr class="font-weight-bold">
                        <td class="text-right">Total Long-term Liabilities</td>
                        <td class="text-right">{{ number_format($totalLongTermLiabilities, 2) }}</td>
                    </tr>
                    @endif

                    <tr class="font-weight-bold">
                        <td class="text-right">Total Liabilities</td>
                        <td class="text-right">{{ number_format($totalLiabilities, 2) }}</td>
                    </tr>

                    <!-- EQUITY -->
                    <tr class="table-active">
                        <td colspan="2" class="pt-3"><strong>Equity</strong></td>
                    </tr>
                    @foreach($equityAccounts as $item)
                    <tr>
                        <td class="pl-4">{{ $item['account']->account_name }}</td>
                        <td class="text-right">{{ number_format($item['balance'], 2) }}</td>
                    </tr>
                    @endforeach
                    <tr>
                        <td class="pl-4">Retained Earnings</td>
                        <td class="text-right">{{ number_format($retainedEarnings, 2) }}</td>
                    </tr>
                    <tr class="font-weight-bold">
                        <td class="text-right">Total Equity</td>
                        <td class="text-right">{{ number_format($totalEquityWithEarnings, 2) }}</td>
                    </tr>

                    <!-- Total Liabilities & Equity -->
                    <tr class="table-success font-weight-bold" style="border-top: 3px double #000;">
                        <td class="text-right"><h5>TOTAL LIABILITIES & EQUITY</h5></td>
                        <td class="text-right"><h5>{{ number_format($totalLiabilitiesAndEquity, 2) }}</h5></td>
                    </tr>
                </table>
            </div>
        </div>

        @if(abs($totalAssets - $totalLiabilitiesAndEquity) < 0.01)
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> Balance Sheet is balanced. Assets equal Liabilities + Equity.
        </div>
        @else
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i> Warning: Balance Sheet is out of balance by {{ number_format(abs($totalAssets - $totalLiabilitiesAndEquity), 2) }}.
        </div>
        @endif

        <div class="row mt-4">
            <div class="col-md-6">
                <p class="text-muted"><small>Report generated on: {{ now()->format('F d, Y H:i:s') }}</small></p>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
@media print {
    .content-header, .card-tools, form, .btn, .alert {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>
@stop
