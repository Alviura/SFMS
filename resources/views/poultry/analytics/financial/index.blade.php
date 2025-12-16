@extends('layouts.dashboard')

@section('title', 'Financial Analytics')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-chart-line mr-2"></i>Financial Analytics</h1>
            <p class="text-muted mb-0">Comprehensive financial performance analysis and insights</p>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Cards -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="info-box elevation-2 bg-success">
                <span class="info-box-icon">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Monthly Revenue</span>
                    <span class="info-box-number">
                        ${{ number_format($stats['monthly_revenue'], 2) }}
                    </span>
                    <small>Current month</small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="info-box elevation-2 bg-warning">
                <span class="info-box-icon">
                    <i class="fas fa-chart-pie"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Monthly Costs</span>
                    <span class="info-box-number">
                        ${{ number_format($stats['monthly_costs'], 2) }}
                    </span>
                    <small>Current month</small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="info-box elevation-2 bg-{{ $stats['monthly_profit'] >= 0 ? 'primary' : 'danger' }}">
                <span class="info-box-icon">
                    <i class="fas fa-hand-holding-usd"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Monthly Profit</span>
                    <span class="info-box-number">
                        ${{ number_format($stats['monthly_profit'], 2) }}
                    </span>
                    <small>Current month</small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="info-box elevation-2 bg-info">
                <span class="info-box-icon">
                    <i class="fas fa-percentage"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Profit Margin</span>
                    <span class="info-box-number">
                        {{ number_format($stats['profit_margin'], 1) }}%
                    </span>
                    <small>Current month</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Financial Metrics -->
    <div class="row">
        <div class="col-lg-6 col-6">
            <div class="small-box bg-gradient-success">
                <div class="inner">
                    <h3>${{ number_format($stats['cash_balance'], 2) }}</h3>
                    <p>Cash Balance</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-6 col-6">
            <div class="small-box bg-gradient-warning">
                <div class="inner">
                    <h3>${{ number_format($stats['accounts_receivable'], 2) }}</h3>
                    <p>Accounts Receivable</p>
                </div>
                <div class="icon">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Analytics Links -->
    <div class="row">
        <div class="col-md-3">
            <div class="card card-widget widget-user-2" style="cursor: pointer;" onclick="window.location='{{ route('poultry.analytics.financial.cash-flow') }}'">
                <div class="widget-user-header bg-success">
                    <div class="widget-user-image">
                        <i class="fas fa-chart-area fa-3x text-white"></i>
                    </div>
                    <h3 class="widget-user-username">Cash Flow Analysis</h3>
                    <h5 class="widget-user-desc">Track inflows and outflows</h5>
                </div>
                <div class="card-footer p-3">
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check-circle text-success mr-2"></i>Monthly trends</li>
                        <li><i class="fas fa-check-circle text-success mr-2"></i>Source breakdown</li>
                        <li><i class="fas fa-check-circle text-success mr-2"></i>Net cash flow</li>
                    </ul>
                    <button class="btn btn-success btn-block">
                        <i class="fas fa-arrow-right mr-1"></i>View Analysis
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-widget widget-user-2" style="cursor: pointer;" onclick="window.location='{{ route('poultry.analytics.financial.ratios') }}'">
                <div class="widget-user-header bg-info">
                    <div class="widget-user-image">
                        <i class="fas fa-calculator fa-3x text-white"></i>
                    </div>
                    <h3 class="widget-user-username">Financial Ratios</h3>
                    <h5 class="widget-user-desc">Key performance indicators</h5>
                </div>
                <div class="card-footer p-3">
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check-circle text-success mr-2"></i>Profit margins</li>
                        <li><i class="fas fa-check-circle text-success mr-2"></i>Cost percentages</li>
                        <li><i class="fas fa-check-circle text-success mr-2"></i>Return metrics</li>
                    </ul>
                    <button class="btn btn-info btn-block">
                        <i class="fas fa-arrow-right mr-1"></i>View Ratios
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-widget widget-user-2" style="cursor: pointer;" onclick="window.location='{{ route('poultry.analytics.financial.revenue-trends') }}'">
                <div class="widget-user-header bg-primary">
                    <div class="widget-user-image">
                        <i class="fas fa-chart-line fa-3x text-white"></i>
                    </div>
                    <h3 class="widget-user-username">Revenue Trends</h3>
                    <h5 class="widget-user-desc">Growth and patterns</h5>
                </div>
                <div class="card-footer p-3">
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check-circle text-success mr-2"></i>Monthly revenue</li>
                        <li><i class="fas fa-check-circle text-success mr-2"></i>By product type</li>
                        <li><i class="fas fa-check-circle text-success mr-2"></i>Top customers</li>
                    </ul>
                    <button class="btn btn-primary btn-block">
                        <i class="fas fa-arrow-right mr-1"></i>View Trends
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-widget widget-user-2" style="cursor: pointer;" onclick="window.location='{{ route('poultry.analytics.financial.profitability') }}'">
                <div class="widget-user-header bg-warning">
                    <div class="widget-user-image">
                        <i class="fas fa-balance-scale fa-3x text-white"></i>
                    </div>
                    <h3 class="widget-user-username">Profitability</h3>
                    <h5 class="widget-user-desc">By farm and batch type</h5>
                </div>
                <div class="card-footer p-3">
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check-circle text-success mr-2"></i>Farm comparison</li>
                        <li><i class="fas fa-check-circle text-success mr-2"></i>Batch type analysis</li>
                        <li><i class="fas fa-check-circle text-success mr-2"></i>Top performers</li>
                    </ul>
                    <button class="btn btn-warning btn-block">
                        <i class="fas fa-arrow-right mr-1"></i>View Analysis
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Financial Insights -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>Key Financial Insights
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5><i class="fas fa-check-circle text-success mr-2"></i>Financial Strengths</h5>
                            <ul>
                                @if($stats['monthly_profit'] > 0)
                                    <li class="text-success">
                                        <strong>Profitable Operations:</strong> Generated ${{ number_format($stats['monthly_profit'], 2) }} profit this month
                                    </li>
                                @endif
                                
                                @if($stats['profit_margin'] > 20)
                                    <li class="text-success">
                                        <strong>Healthy Margins:</strong> Profit margin of {{ number_format($stats['profit_margin'], 1) }}% indicates efficient operations
                                    </li>
                                @endif
                                
                                @if($stats['cash_balance'] > $stats['monthly_costs'])
                                    <li class="text-success">
                                        <strong>Strong Liquidity:</strong> Cash balance covers monthly operating costs
                                    </li>
                                @endif
                                
                                @if($stats['monthly_revenue'] > 0)
                                    <li class="text-info">
                                        <strong>Revenue Generation:</strong> Monthly revenue of ${{ number_format($stats['monthly_revenue'], 2) }}
                                    </li>
                                @endif
                            </ul>
                        </div>

                        <div class="col-md-6">
                            <h5><i class="fas fa-exclamation-triangle text-warning mr-2"></i>Areas for Attention</h5>
                            <ul>
                                @if($stats['monthly_profit'] < 0)
                                    <li class="text-danger">
                                        <strong>Operating Loss:</strong> Review cost structure and pricing strategy
                                    </li>
                                @endif
                                
                                @if($stats['profit_margin'] < 10)
                                    <li class="text-warning">
                                        <strong>Low Margins:</strong> Consider cost optimization measures
                                    </li>
                                @endif
                                
                                @if($stats['accounts_receivable'] > $stats['monthly_revenue'])
                                    <li class="text-warning">
                                        <strong>High Receivables:</strong> Focus on collections to improve cash flow
                                    </li>
                                @endif
                                
                                @if($stats['cash_balance'] < $stats['monthly_costs'])
                                    <li class="text-danger">
                                        <strong>Cash Concern:</strong> Monitor cash flow closely
                                    </li>
                                @endif
                                
                                <li class="text-info">
                                    <strong>Regular Monitoring:</strong> Continue tracking financial KPIs weekly
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="{{ route('poultry.invoices.index') }}" class="btn btn-outline-primary btn-block">
                                <i class="fas fa-file-invoice mr-1"></i>View Invoices
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('poultry.payments.index') }}" class="btn btn-outline-success btn-block">
                                <i class="fas fa-money-bill-wave mr-1"></i>View Payments
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('poultry.budgets.index') }}" class="btn btn-outline-warning btn-block">
                                <i class="fas fa-clipboard-list mr-1"></i>View Budgets
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('poultry.reports.cost.index') }}" class="btn btn-outline-secondary btn-block">
                                <i class="fas fa-chart-pie mr-1"></i>Cost Reports
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.card-widget {
    transition: transform 0.2s, box-shadow 0.2s;
}
.card-widget:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}
.widget-user-image {
    text-align: center;
    margin-bottom: 10px;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Add smooth scroll
    $('a[href^="#"]').on('click', function(e) {
        e.preventDefault();
        var target = $(this.hash);
        if (target.length) {
            $('html, body').animate({
                scrollTop: target.offset().top - 100
            }, 600);
        }
    });
});
</script>
@stop
