@extends('layouts.dashboard')

@section('title', 'Financial Statement Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-chart-line mr-2"></i>Financial Statement #{{ $statement->id ?? 1 }} <small class="text-muted">({{ $statement->title ?? 'Monthly Balance Sheet' }})</small></h1>
            <p class="text-muted mb-0">Financial statement details, analysis and breakdown</p>
        </div>
        <div>
            <a href="{{ route('financial-statements.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Statements
            </a>
            <a href="{{ route('financial-statements.edit', $statement->id ?? 1) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Statement
            </a>
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Financial Statement Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-coins"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Assets</span>
                    <span class="info-box-number">KSH {{ number_format($statement->total_assets ?? 287500, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Asset value
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-credit-card"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Liabilities</span>
                    <span class="info-box-number">KSH {{ number_format($statement->total_liabilities ?? 85000, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 30%"></div>
                    </div>
                    <span class="progress-description">
                        Liability amount
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-balance-scale"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Equity</span>
                    <span class="info-box-number">KSH {{ number_format($statement->total_equity ?? 202500, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        Owner equity
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-chart-line"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Net Income</span>
                    <span class="info-box-number">KSH {{ number_format($statement->net_income ?? 18750, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        Period profit
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Statement Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="statementTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="financial-tab" data-toggle="tab" href="#financial" role="tab" aria-controls="financial" aria-selected="false">
                                <i class="fas fa-calculator mr-1"></i> Financial Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="breakdown-tab" data-toggle="tab" href="#breakdown" role="tab" aria-controls="breakdown" aria-selected="false">
                                <i class="fas fa-list mr-1"></i> Account Breakdown
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="ratios-tab" data-toggle="tab" href="#ratios" role="tab" aria-controls="ratios" aria-selected="false">
                                <i class="fas fa-chart-pie mr-1"></i> Financial Ratios
                            </a>
                        </li>
                        @if($statement->notes ?? false)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="statementTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Statement Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Statement ID</th>
                                                <td><span class="badge badge-primary">{{ $statement->id ?? 1 }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-tag mr-2 text-info"></i>Statement Title</th>
                                                <td><strong>{{ $statement->title ?? 'Monthly Balance Sheet - September 2023' }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-chart-bar mr-2 text-success"></i>Statement Type</th>
                                                <td>
                                                    <span class="badge badge-{{ ($statement->statement_type ?? 'balance_sheet') == 'balance_sheet' ? 'success' : (($statement->statement_type ?? 'balance_sheet') == 'income_statement' ? 'primary' : 'info') }}">
                                                        {{ ucwords(str_replace('_', ' ', $statement->statement_type ?? 'Balance Sheet')) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-warning"></i>Reporting Period</th>
                                                <td>
                                                    <span class="badge badge-warning">
                                                        {{ $statement->period_start ? $statement->period_start->format('M d, Y') : 'Sep 1, 2023' }} - 
                                                        {{ $statement->period_end ? $statement->period_end->format('M d, Y') : 'Sep 30, 2023' }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-toggle-on mr-2 text-{{ ($statement->status ?? 'completed') == 'completed' ? 'success' : 'warning' }}"></i>Status</th>
                                                <td>
                                                    @php 
                                                        $status = $statement->status ?? 'completed';
                                                        $statusColor = $status == 'completed' ? 'success' : ($status == 'processing' ? 'info' : ($status == 'published' ? 'primary' : ($status == 'archived' ? 'secondary' : 'warning')));
                                                    @endphp
                                                    <span class="badge badge-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-money-bill-wave mr-2 text-info"></i>Currency</th>
                                                <td>{{ strtoupper($statement->currency ?? 'KSH') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-secondary"></i>Generated Date</th>
                                                <td>{{ $statement->generated_at ? $statement->generated_at->format('M d, Y H:i') : 'Oct 1, 2023 08:30' }}</td>
                                            </tr>
                                            @if($statement->format ?? false)
                                            <tr>
                                                <th><i class="fas fa-file mr-2 text-secondary"></i>Format</th>
                                                <td>{{ strtoupper($statement->format ?? 'PDF') }}</td>
                                            </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Financial Details Tab -->
                        <div class="tab-pane fade" id="financial" role="tabpanel" aria-labelledby="financial-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-calculator mr-2"></i>Financial Summary</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-chart-bar mr-2 bg-success"></i>Assets & Liabilities</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Total Assets:</th>
                                                            <td><strong class="text-success">KSH {{ number_format($statement->total_assets ?? 287500, 2) }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Total Liabilities:</th>
                                                            <td><strong class="text-warning">KSH {{ number_format($statement->total_liabilities ?? 85000, 2) }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Net Worth:</th>
                                                            <td>
                                                                <strong class="text-primary">
                                                                    KSH {{ number_format(($statement->total_assets ?? 287500) - ($statement->total_liabilities ?? 85000), 2) }}
                                                                </strong>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-chart-line mr-2 bg-info"></i>Profitability</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Net Income:</th>
                                                            <td><strong class="text-success">KSH {{ number_format($statement->net_income ?? 18750, 2) }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Total Equity:</th>
                                                            <td><strong class="text-primary">KSH {{ number_format($statement->total_equity ?? 202500, 2) }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Statement Age:</th>
                                                            <td>{{ $statement->created_at ? $statement->created_at->diffForHumans() : '1 week ago' }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if($statement->data_sources ?? false)
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="card border-warning">
                                                <div class="card-header bg-warning">
                                                    <h6 class="mb-0"><i class="fas fa-database mr-2"></i>Data Sources</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            @php
                                                                $dataSources = $statement->data_sources ?? ['milk_sales', 'livestock', 'equipment', 'crops'];
                                                                if (is_string($dataSources)) {
                                                                    $dataSources = json_decode($dataSources, true) ?? [];
                                                                }
                                                                $sourceLabels = [
                                                                    'milk_sales' => 'Milk Sales Revenue',
                                                                    'livestock' => 'Livestock Assets', 
                                                                    'equipment' => 'Equipment & Machinery',
                                                                    'crops' => 'Crop Production',
                                                                    'expenses' => 'Operating Expenses',
                                                                    'payroll' => 'Employee Payroll'
                                                                ];
                                                            @endphp
                                                            @foreach($dataSources as $source)
                                                                @if(isset($sourceLabels[$source]))
                                                                    <span class="badge badge-info mr-2 mb-1">{{ $sourceLabels[$source] }}</span>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Account Breakdown Tab -->
                        <div class="tab-pane fade" id="breakdown" role="tabpanel" aria-labelledby="breakdown-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-list mr-2"></i>Account Breakdown</h5>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Account Category</th>
                                                    <th>Current Period</th>
                                                    <th>Previous Period</th>
                                                    <th>Change</th>
                                                    <th>% Change</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $accounts = [
                                                        ['category' => 'Current Assets', 'current' => 125000, 'previous' => 115000, 'type' => 'asset'],
                                                        ['category' => 'Fixed Assets', 'current' => 162500, 'previous' => 150000, 'type' => 'asset'],
                                                        ['category' => 'Current Liabilities', 'current' => 35000, 'previous' => 40000, 'type' => 'liability'],
                                                        ['category' => 'Long-term Liabilities', 'current' => 50000, 'previous' => 45000, 'type' => 'liability'],
                                                        ['category' => 'Owner\'s Equity', 'current' => 202500, 'previous' => 180000, 'type' => 'equity'],
                                                    ];
                                                @endphp
                                                @foreach($accounts as $account)
                                                @php
                                                    $change = $account['current'] - $account['previous'];
                                                    $percentChange = $account['previous'] > 0 ? ($change / $account['previous']) * 100 : 0;
                                                    $changeColor = $change >= 0 ? 'success' : 'danger';
                                                    $changeIcon = $change >= 0 ? 'up' : 'down';
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <strong>{{ $account['category'] }}</strong>
                                                        @if($account['type'])
                                                            <br><small class="text-muted">{{ ucfirst($account['type']) }}</small>
                                                        @endif
                                                    </td>
                                                    <td class="font-weight-bold">KSH {{ number_format($account['current']) }}</td>
                                                    <td>KSH {{ number_format($account['previous']) }}</td>
                                                    <td class="text-{{ $changeColor }}">
                                                        <i class="fas fa-arrow-{{ $changeIcon }}"></i>
                                                        KSH {{ number_format(abs($change)) }}
                                                    </td>
                                                    <td class="text-{{ $changeColor }} font-weight-bold">
                                                        {{ number_format(abs($percentChange), 1) }}%
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Financial Ratios Tab -->
                        <div class="tab-pane fade" id="ratios" role="tabpanel" aria-labelledby="ratios-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-chart-pie mr-2"></i>Key Financial Ratios</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header bg-success">
                                                    <h6 class="mb-0 text-white"><i class="fas fa-tint mr-2"></i>Liquidity Ratios</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Current Ratio:</th>
                                                            <td><strong class="text-success">3.57</strong></td>
                                                            <td><small class="text-muted">Excellent</small></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Quick Ratio:</th>
                                                            <td><strong class="text-success">2.8</strong></td>
                                                            <td><small class="text-muted">Good</small></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header bg-info">
                                                    <h6 class="mb-0 text-white"><i class="fas fa-chart-line mr-2"></i>Profitability Ratios</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>ROA:</th>
                                                            <td><strong class="text-success">6.5%</strong></td>
                                                            <td><small class="text-muted">Strong</small></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Profit Margin:</th>
                                                            <td><strong class="text-success">12.3%</strong></td>
                                                            <td><small class="text-muted">Healthy</small></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mt-3">
                                            <div class="card border-warning">
                                                <div class="card-header bg-warning">
                                                    <h6 class="mb-0"><i class="fas fa-balance-scale mr-2"></i>Leverage Ratios</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Debt-to-Equity:</th>
                                                            <td><strong class="text-info">0.42</strong></td>
                                                            <td><small class="text-muted">Conservative</small></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Debt Ratio:</th>
                                                            <td><strong class="text-info">0.30</strong></td>
                                                            <td><small class="text-muted">Low Risk</small></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mt-3">
                                            <div class="card border-primary">
                                                <div class="card-header bg-primary">
                                                    <h6 class="mb-0 text-white"><i class="fas fa-cogs mr-2"></i>Efficiency Ratios</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Asset Turnover:</th>
                                                            <td><strong class="text-primary">1.25</strong></td>
                                                            <td><small class="text-muted">Good</small></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Inventory Days:</th>
                                                            <td><strong class="text-primary">45</strong></td>
                                                            <td><small class="text-muted">Efficient</small></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($statement->notes ?? false)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Statement Notes</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Additional Notes & Comments</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $statement->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                @if($statement->file_path ?? false)
                <div class="card-footer">
                    <a href="{{ route('financial-statements.download', $statement->id ?? 1) }}" class="btn btn-success mr-2">
                        <i class="fas fa-download mr-2"></i> Download Statement
                    </a>
                    <form action="{{ route('financial-statements.destroy', $statement->id ?? 1) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this statement? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Statement
                        </button>
                    </form>
                </div>
                @endif
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Statement Profile & Basic Info -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Statement Profile
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border: 4px solid #{{ ($statement->statement_type ?? 'balance_sheet') == 'balance_sheet' ? '28a745' : (($statement->statement_type ?? 'balance_sheet') == 'income_statement' ? '007bff' : '17a2b8') }};">
                            <i class="fas fa-{{ ($statement->statement_type ?? 'balance_sheet') == 'balance_sheet' ? 'balance-scale' : (($statement->statement_type ?? 'balance_sheet') == 'income_statement' ? 'chart-line' : 'chart-bar') }} fa-4x text-{{ ($statement->statement_type ?? 'balance_sheet') == 'balance_sheet' ? 'success' : (($statement->statement_type ?? 'balance_sheet') == 'income_statement' ? 'primary' : 'info') }}"></i>
                        </div>
                    </div>
                    
                    <h4>{{ $statement->title ?? 'Financial Statement' }}</h4>
                    <p class="text-muted">{{ ucwords(str_replace('_', ' ', $statement->statement_type ?? 'Balance Sheet')) }}</p>
                    <p>
                        @php 
                            $status = $statement->status ?? 'completed';
                            $statusColor = $status == 'completed' ? 'success' : ($status == 'processing' ? 'info' : ($status == 'published' ? 'primary' : ($status == 'archived' ? 'secondary' : 'warning')));
                        @endphp
                        <span class="badge badge-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                    </p>

                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $statement->statement_type ? strtoupper(str_replace('_', '', $statement->statement_type)) : 'BAL' }}</h5>
                                <span class="description-text">TYPE</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header">{{ $statement->currency ?? 'KSH' }}</h5>
                                <span class="description-text">CURRENCY</span>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('financial-statements.edit', $statement->id ?? 1) }}" class="btn btn-primary btn-block mt-3">
                        <i class="fas fa-edit mr-2"></i> Edit Statement
                    </a>
                </div>
            </div>

            <!-- Statement Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Statement Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Statement Type:</span>
                        <span class="font-weight-bold">{{ ucwords(str_replace('_', ' ', $statement->statement_type ?? 'Balance Sheet')) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Reporting Period:</span>
                        <span>{{ $statement->period_start ? $statement->period_start->format('M Y') : 'Sep 2023' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Assets:</span>
                        <span>KSH {{ number_format($statement->total_assets ?? 287500, 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Net Income:</span>
                        <span class="text-success font-weight-bold">
                            KSH {{ number_format($statement->net_income ?? 18750, 0) }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span>
                            @php 
                                $status = $statement->status ?? 'completed';
                                $statusColor = $status == 'completed' ? 'success' : ($status == 'processing' ? 'info' : ($status == 'published' ? 'primary' : ($status == 'archived' ? 'secondary' : 'warning')));
                            @endphp
                            <span class="badge badge-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('financial-statements.edit', $statement->id ?? 1) }}" class="btn btn-info btn-block">
                            <i class="fas fa-edit mr-2"></i> Edit Statement
                        </a>
                        @if($statement->file_path ?? false)
                        <a href="{{ route('financial-statements.download', $statement->id ?? 1) }}" class="btn btn-success btn-block">
                            <i class="fas fa-download mr-2"></i> Download PDF
                        </a>
                        @endif
                        <a href="{{ route('financial-statements.create', ['duplicate' => $statement->id ?? 1]) }}" class="btn btn-warning btn-block">
                            <i class="fas fa-copy mr-2"></i> Duplicate Statement
                        </a>
                        <button class="btn btn-secondary btn-block" onclick="printStatement()">
                            <i class="fas fa-print mr-2"></i> Print Statement
                        </button>
                    </div>
                </div>
            </div>

            <!-- Period Comparison -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Period Comparison
                    </h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong class="text-info">Current Period:</strong>
                        <br>
                        <i class="fas fa-calendar mr-2"></i>{{ $statement->period_start ? $statement->period_start->format('M d, Y') : 'Sep 1, 2023' }} - {{ $statement->period_end ? $statement->period_end->format('M d, Y') : 'Sep 30, 2023' }}
                    </div>
                    
                    <div class="mb-3">
                        <strong class="text-primary">Assets Growth:</strong>
                        <br>
                        <i class="fas fa-arrow-up mr-2 text-success"></i>+8.2% from previous period
                    </div>

                    <div>
                        <strong class="text-success">Profitability:</strong>
                        <br>
                        <i class="fas fa-chart-line mr-2 text-success"></i>ROA: 6.5% | Profit Margin: 12.3%
                    </div>
                </div>
            </div>
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('js')
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});

// Print statement function
function printStatement() {
    window.print();
}
</script>
@stop
