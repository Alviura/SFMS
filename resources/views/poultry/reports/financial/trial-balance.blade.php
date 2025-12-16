@extends('adminlte::page')

@section('title', 'Trial Balance')

@section('content_header')
    <div class="d-flex justify-content-between">
        <h1>Trial Balance</h1>
        <a href="{{ route('poultry.reports.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left"></i> Back to Reports
        </a>
    </div>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Trial Balance Report</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" onclick="window.print()">
                <i class="fas fa-print"></i> Print
            </button>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('poultry.reports.trial-balance') }}" class="mb-4">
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

        <div class="text-center mb-3">
            <h4>POULTRY FARM MANAGEMENT SYSTEM</h4>
            <h5>Trial Balance</h5>
            <p>As of {{ \Carbon\Carbon::parse($asOfDate)->format('F d, Y') }}</p>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>Account Code</th>
                        <th>Account Name</th>
                        <th>Account Type</th>
                        <th class="text-right">Debit</th>
                        <th class="text-right">Credit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accounts as $item)
                    <tr>
                        <td>{{ $item['account']->account_code }}</td>
                        <td>{{ $item['account']->account_name }}</td>
                        <td>
                            <span class="badge badge-info">{{ ucfirst($item['account']->account_type) }}</span>
                        </td>
                        <td class="text-right">{{ $item['debit'] > 0 ? number_format($item['debit'], 2) : '-' }}</td>
                        <td class="text-right">{{ $item['credit'] > 0 ? number_format($item['credit'], 2) : '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">No transactions found for this period</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="font-weight-bold">
                    <tr class="bg-light">
                        <td colspan="3" class="text-right">TOTAL:</td>
                        <td class="text-right">{{ number_format($totalDebits, 2) }}</td>
                        <td class="text-right">{{ number_format($totalCredits, 2) }}</td>
                    </tr>
                    <tr class="{{ abs($difference) < 0.01 ? 'table-success' : 'table-danger' }}">
                        <td colspan="3" class="text-right">DIFFERENCE:</td>
                        <td colspan="2" class="text-right">
                            {{ number_format($difference, 2) }}
                            @if(abs($difference) < 0.01)
                                <i class="fas fa-check-circle text-success ml-2"></i>
                                <small class="text-success">(Balanced)</small>
                            @else
                                <i class="fas fa-exclamation-triangle text-danger ml-2"></i>
                                <small class="text-danger">(Out of Balance)</small>
                            @endif
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if(abs($difference) < 0.01)
        <div class="alert alert-success mt-3">
            <i class="fas fa-check-circle"></i> The books are balanced. Total debits equal total credits.
        </div>
        @else
        <div class="alert alert-danger mt-3">
            <i class="fas fa-exclamation-triangle"></i> Warning: The books are out of balance by {{ number_format(abs($difference), 2) }}. 
            Please review journal entries for errors.
        </div>
        @endif

        <div class="row mt-4">
            <div class="col-md-6">
                <p class="text-muted"><small>Report generated on: {{ now()->format('F d, Y H:i:s') }}</small></p>
            </div>
            <div class="col-md-6 text-right">
                <p class="text-muted"><small>Total Accounts: {{ count($accounts) }}</small></p>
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
