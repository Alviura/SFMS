@extends('layouts.dashboard')

@section('title', 'Milk Records')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-tint mr-2"></i>Milk Records</h1>
            <p class="text-muted mb-0">Track and monitor daily milk production records and quality metrics</p>
        </div>
        <div>
            <a href="{{ route('milk-records.records.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add New Record
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->


     <!-- Milk Production Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-tint"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Quantity</span>
                    <span class="info-box-number">{{ number_format($todayProduction, 1) }} L</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Total milk produced
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-sun"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Morning</span>
                    <span class="info-box-number">{{ number_format($todayMorningProduction, 1) }} L</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Morning session
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Afternoon</span>
                    <span class="info-box-number">{{ number_format($todayAfternoonProduction, 1) }} L</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Afternoon session
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-moon"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Evening</span>
                    <span class="info-box-number">{{ number_format($todayEveningProduction, 1) }} L</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Evening session
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->














    <div class="row">
        <div class="col-md-8">
            <!-- Milk Records Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Production Records
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('milk-records.records.index') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <div class="btn-group w-100">
                                    <a href="{{ route('milk-records.records.index', ['period' => 'today']) }}" class="btn btn-outline-secondary @if(request('period') == 'today') active @endif">Today</a>
                                    <a href="{{ route('milk-records.records.index', ['period' => 'weekly']) }}" class="btn btn-outline-secondary @if(request('period') == 'weekly') active @endif">This Week</a>
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                    </div>
                                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <select name="cow_id" class="form-control w-100">
                                    <option value="">All Cows</option>
                                    @foreach($cows as $cow)
                                        <option value="{{ $cow->id }}" {{ request('cow_id') == $cow->id ? 'selected' : '' }}>
                                            {{ $cow->tag_id }} - {{ $cow->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 mb-2">
                                <button type="submit" class="btn btn-primary w-30"><i class="fas fa-filter"></i></button>
                                <a href="{{ route('milk-records.records.index') }}" class="btn btn-secondary w-50 mt-1">Clear</a>
                            </div>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>S/n</th>
                                    <th>Date</th>
                                    <th>Cow</th>
                                    <th>Morning</th>
                                    <th>Afternoon</th>
                                    <th>Evening</th>
                                    <th>Total Production</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($milkRecords ?? [] as $index => $record)
                                <tr>
                                    <td>{{ $milkRecords->firstItem() + $index }}</td>
                                    <td>{{ \Carbon\Carbon::parse($record->record_date)->format('M d, Y') }}</td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $record->cow->tag_id ?? 'N/A' }}</div>
                                            <small class="text-muted">{{ $record->cow->name ?? 'N/A' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        {{ number_format($record->morning_qty, 1) }} L
                                        @if($record->morning_target)
                                            <small class="d-block text-muted">
                                                Target: {{ $record->morning_target }}L {{ $record->morning_qty >= $record->morning_target ? '✅' : '❌' }}
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        {{ number_format($record->afternoon_qty, 1) }} L
                                        @if($record->afternoon_target)
                                            <small class="d-block text-muted">
                                                Target: {{ $record->afternoon_target }}L {{ $record->afternoon_qty >= $record->afternoon_target ? '✅' : '❌' }}
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        {{ number_format($record->evening_qty, 1) }} L
                                        @if($record->evening_target)
                                            <small class="d-block text-muted">
                                                Target: {{ $record->evening_target }}L {{ $record->evening_qty >= $record->evening_target ? '✅' : '❌' }}
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">{{ number_format($record->total_qty, 1) }} L</div>
                                        @if($record->total_daily_target)
                                            <small class="d-block text-muted">
                                                Target: {{ $record->total_daily_target }}L {{ $record->total_qty >= $record->total_daily_target ? '✅' : '❌' }}
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('cows.show', $record->cow_id) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-tint fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Milk Records Found</h5>
                                            <p class="text-muted">Start recording milk production to track daily yields.</p>
                                            <a href="{{ route('milk-records.records.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add First Record
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <div class="float-left">
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-success" onclick="exportMilkRecords()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printMilkRecords()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                            <a href="{{ route('milk-records.analytics') }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-chart-line mr-1"></i>Analytics
                            </a>
                        </div>
                    </div>
                    <div class="float-right">
                        {{ $milkRecords->links() }}
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Production Trends Chart -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Production Trends
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="milk-chart" style="height: 250px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 0.25rem;">
                        <div>
                            <canvas id="milkChart" style="width: 100%; height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Top Producers -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-trophy mr-1"></i>
                        Top Producers
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="top-producers">
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">COW-025 - 24.5L</div>
                                <div class="text-muted small">Morning milking champion</div>
                                <small class="text-success"><i class="fas fa-trophy"></i> #1 Producer</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">COW-032 - 22.8L</div>
                                <div class="text-muted small">Consistent performer</div>
                                <small class="text-info"><i class="fas fa-medal"></i> #2 Producer</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">COW-018 - 21.2L</div>
                                <div class="text-muted small">Excellent quality</div>
                                <small class="text-warning"><i class="fas fa-award"></i> #3 Producer</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('milk-records.analytics') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-chart-bar mr-1"></i>View Analytics
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Production Statistics -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Production Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">2,845L</h5>
                                <span class="description-text text-primary">TODAY</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">9.2/10</h5>
                                <span class="description-text text-success">QUALITY</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">18,745L</h5>
                                <span class="description-text">THIS WEEK</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">3.8%</h5>
                                <span class="description-text">AVG FAT</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-4 -->
    </div>
    <!-- /.row -->
@stop

@section('css')
<style>
.milk-chart {
    border: 2px dashed #dee2e6;
}
</style>
@stop

@section('js')
<script>
// Milk Production Chart
$(function() {
    var ctx = document.getElementById('milkChart').getContext('2d');
    var milkChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Daily Production (L)',
                data: [2650, 2720, 2580, 2845, 2675, 2590, 2480],
                backgroundColor: 'rgba(54, 162, 235, 0.1)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: false,
                    min: 2000,
                    title: {
                        display: true,
                        text: 'Production (Liters)'
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});

// Quick actions
function confirmDelete(recordId) {
    if (confirm('Are you sure you want to delete this milk record? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/milk/records/' + recordId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportMilkRecords() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printMilkRecords() {
    window.print();
}
</script>
@stop
