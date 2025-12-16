@extends('layouts.dashboard')

@section('title', 'Field Harvest Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-seedling mr-2"></i>Harvest Record <small class="text-muted">(#{{ $harvest->id ?? 'HRV-001' }})</small></h1>
            <p class="text-muted mb-0">Detailed harvest information, yield tracking and post-harvest operation monitoring</p>
        </div>
        <div>
            <a href="{{ route('field-harvests.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Harvests
            </a>
            <a href="{{ route('field-harvests.edit', $harvest) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Harvest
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

    <!-- Harvest Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Harvest Date</span>
                    <span class="info-box-number">{{ $harvest->harvest_date ? $harvest->harvest_date->format('M d') : 'N/A' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $harvest->harvest_date ? $harvest->harvest_date->format('Y') : 'Not set' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $harvest->status == 'sold' ? 'success' : ($harvest->status == 'stored' ? 'warning' : ($harvest->status == 'processed' ? 'info' : 'secondary')) }} elevation-1">
                    <i class="fas fa-{{ $harvest->status == 'sold' ? 'money-bill-wave' : ($harvest->status == 'stored' ? 'warehouse' : ($harvest->status == 'processed' ? 'cogs' : 'question')) }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status</span>
                    <span class="info-box-number">{{ ucfirst(str_replace('_', ' ', $harvest->status ?? 'Stored')) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $harvest->status == 'sold' ? 'success' : ($harvest->status == 'stored' ? 'warning' : ($harvest->status == 'processed' ? 'info' : 'secondary')) }}" style="width: {{ $harvest->status == 'sold' ? 100 : ($harvest->status == 'processed' ? 75 : 50) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Current stage
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-weight"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Yield</span>
                    <span class="info-box-number">{{ $harvest->quantity ? number_format($harvest->quantity, 1) : '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ min((($harvest->quantity ?? 0) / 1000) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        {{ strtoupper($harvest->unit ?? 'kg') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Value</span>
                    <span class="info-box-number">{{ $harvest->total_value ? number_format($harvest->total_value, 0) : '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ min((($harvest->total_value ?? 0) / 10000) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        KSh
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Harvest Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="harvestTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="details-tab" data-toggle="tab" href="#details" role="tab" aria-controls="details" aria-selected="false">
                                <i class="fas fa-seedling mr-1"></i> Harvest Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="quality-tab" data-toggle="tab" href="#quality" role="tab" aria-controls="quality" aria-selected="false">
                                <i class="fas fa-star mr-1"></i> Quality & Storage
                            </a>
                        </li>
                        @if($harvest->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="harvestTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Harvest Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Harvest ID</th>
                                                <td><span class="badge badge-primary">{{ $harvest->id }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-map-marker-alt mr-2 text-info"></i>Field</th>
                                                <td><strong>{{ $harvest->field->field_name ?? $harvest->field->name ?? 'Unknown Field' }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-seedling mr-2 text-success"></i>Crop</th>
                                                <td><strong>{{ $harvest->cropPlanting->crop->crop_name ?? $harvest->cropPlanting->crop->name ?? 'Unknown Crop' }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-flag mr-2 text-warning"></i>Status</th>
                                                <td>
                                                    @if ($harvest->status == 'sold')
                                                        <span class="badge badge-success">Sold</span>
                                                    @elseif ($harvest->status == 'stored')
                                                        <span class="badge badge-warning">Stored</span>
                                                    @elseif ($harvest->status == 'processed')
                                                        <span class="badge badge-info">Processed</span>
                                                    @elseif ($harvest->status == 'lost')
                                                        <span class="badge badge-danger">Lost</span>
                                                    @else
                                                        <span class="badge badge-secondary">{{ ucfirst(str_replace('_', ' ', $harvest->status ?? 'Unknown')) }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Harvest Date</th>
                                                <td>{{ $harvest->harvest_date ? $harvest->harvest_date->format('F d, Y') : 'Not set' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-weight mr-2 text-success"></i>Total Yield</th>
                                                <td>{{ $harvest->quantity ? number_format($harvest->quantity, 2) : '0' }} {{ strtoupper($harvest->unit ?? 'kg') }}</td>
                                            </tr>
                                            @if($harvest->area_harvested)
                                            <tr>
                                                <th><i class="fas fa-expand-arrows-alt mr-2 text-info"></i>Area Harvested</th>
                                                <td>{{ $harvest->area_harvested }} {{ $harvest->area_unit ?? 'acres' }}</td>
                                            </tr>
                                            @endif
                                            @if($harvest->total_value)
                                            <tr>
                                                <th><i class="fas fa-dollar-sign mr-2 text-info"></i>Total Value</th>
                                                <td>KSh {{ number_format($harvest->total_value, 2) }}</td>
                                            </tr>
                                            @endif
                                            @if($harvest->employee)
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-primary"></i>Harvested By</th>
                                                <td>{{ $harvest->employee->first_name }} {{ $harvest->employee->last_name }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-primary"></i>Recorded By</th>
                                                <td>{{ $harvest->user->name ?? 'Unknown User' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Created</th>
                                                <td>{{ $harvest->created_at->format('F d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar-alt mr-2 text-info"></i>Last Updated</th>
                                                <td>{{ $harvest->updated_at->format('F d, Y') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Harvest Details Tab -->
                        <div class="tab-pane fade" id="details" role="tabpanel" aria-labelledby="details-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-seedling mr-2"></i>Harvest Details & Specifications</h5>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Detail</th>
                                                    <th>Value</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th><i class="fas fa-weight mr-2 text-primary"></i>Quantity Harvested</th>
                                                    <td>{{ $harvest->quantity ? number_format($harvest->quantity, 2) : '0' }} {{ strtoupper($harvest->unit ?? 'kg') }}</td>
                                                </tr>
                                                @if($harvest->area_harvested)
                                                <tr>
                                                    <th><i class="fas fa-expand-arrows-alt mr-2 text-info"></i>Area Harvested</th>
                                                    <td>{{ $harvest->area_harvested }} {{ $harvest->area_unit ?? 'acres' }}</td>
                                                </tr>
                                                @endif
                                                @if($harvest->price_per_unit)
                                                <tr>
                                                    <th><i class="fas fa-tag mr-2 text-success"></i>Price per Unit</th>
                                                    <td>KSh {{ number_format($harvest->price_per_unit, 2) }} per {{ strtolower($harvest->unit ?? 'kg') }}</td>
                                                </tr>
                                                @endif
                                                @if($harvest->labor_cost)
                                                <tr>
                                                    <th><i class="fas fa-user-hard-hat mr-2 text-info"></i>Labor Cost</th>
                                                    <td>KSh {{ number_format($harvest->labor_cost, 2) }}</td>
                                                </tr>
                                                @endif
                                                @if($harvest->equipment_cost)
                                                <tr>
                                                    <th><i class="fas fa-tractor mr-2 text-warning"></i>Equipment Cost</th>
                                                    <td>KSh {{ number_format($harvest->equipment_cost, 2) }}</td>
                                                </tr>
                                                @endif
                                                @if($harvest->transport_cost)
                                                <tr>
                                                    <th><i class="fas fa-truck mr-2 text-primary"></i>Transport Cost</th>
                                                    <td>KSh {{ number_format($harvest->transport_cost, 2) }}</td>
                                                </tr>
                                                @endif
                                                @if($harvest->other_costs)
                                                <tr>
                                                    <th><i class="fas fa-coins mr-2 text-secondary"></i>Other Costs</th>
                                                    <td>KSh {{ number_format($harvest->other_costs, 2) }}</td>
                                                </tr>
                                                @endif
                                                @if($harvest->buyer)
                                                <tr>
                                                    <th><i class="fas fa-handshake mr-2 text-success"></i>Buyer</th>
                                                    <td>{{ $harvest->buyer }}</td>
                                                </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>

                                    @if($harvest->labor_cost && $harvest->equipment_cost && $harvest->transport_cost)
                                    <div class="card border-success mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0"><i class="fas fa-calculator mr-2"></i>Cost Breakdown</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-3 text-center">
                                                    <h4 class="text-success">{{ number_format($harvest->labor_cost, 0) }}</h4>
                                                    <small class="text-muted">Labor Cost (KSh)</small>
                                                </div>
                                                <div class="col-md-3 text-center">
                                                    <h4 class="text-info">{{ number_format($harvest->equipment_cost, 0) }}</h4>
                                                    <small class="text-muted">Equipment Cost (KSh)</small>
                                                </div>
                                                <div class="col-md-3 text-center">
                                                    <h4 class="text-primary">{{ number_format($harvest->transport_cost, 0) }}</h4>
                                                    <small class="text-muted">Transport Cost (KSh)</small>
                                                </div>
                                                <div class="col-md-3 text-center">
                                                    <h4 class="text-warning">{{ number_format($harvest->total_cost ?? 0, 0) }}</h4>
                                                    <small class="text-muted">Total Cost (KSh)</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Quality & Storage Tab -->
                        <div class="tab-pane fade" id="quality" role="tabpanel" aria-labelledby="quality-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-star mr-2"></i>Quality Assessment & Storage Information</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-info mb-4">
                                                <div class="card-header bg-light">
                                                    <h6 class="mb-0"><i class="fas fa-star mr-2"></i>Quality Information</h6>
                                                </div>
                                                <div class="card-body">
                                                    @if($harvest->quality)
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Quality Grade:</span>
                                                        <span>
                                                            @if($harvest->quality == 'excellent')
                                                                <span class="badge badge-success">Excellent</span>
                                                            @elseif($harvest->quality == 'good')
                                                                <span class="badge badge-info">Good</span>
                                                            @elseif($harvest->quality == 'average')
                                                                <span class="badge badge-warning">Average</span>
                                                            @elseif($harvest->quality == 'poor')
                                                                <span class="badge badge-danger">Poor</span>
                                                            @else
                                                                <span class="badge badge-secondary">{{ ucfirst($harvest->quality) }}</span>
                                                            @endif
                                                        </span>
                                                    </div>
                                                    @endif
                                                    @if($harvest->moisture_content)
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Moisture Content:</span>
                                                        <span class="font-weight-bold">{{ number_format($harvest->moisture_content, 1) }}%</span>
                                                    </div>
                                                    @endif
                                                    @if($harvest->area_harvested && $harvest->quantity)
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Yield per {{ $harvest->area_unit ?? 'acre' }}:</span>
                                                        <span class="font-weight-bold text-success">{{ number_format($harvest->quantity / ($harvest->area_harvested ?? 1), 2) }} {{ strtolower($harvest->unit ?? 'kg') }}</span>
                                                    </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border-warning mb-4">
                                                <div class="card-header bg-light">
                                                    <h6 class="mb-0"><i class="fas fa-warehouse mr-2"></i>Storage Information</h6>
                                                </div>
                                                <div class="card-body">
                                                    @if($harvest->storage_location)
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Storage Location:</span>
                                                        <span class="font-weight-bold">{{ $harvest->storage_location }}</span>
                                                    </div>
                                                    @endif
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Current Status:</span>
                                                        <span>
                                                            @if ($harvest->status == 'stored')
                                                                <span class="badge badge-warning">In Storage</span>
                                                            @elseif ($harvest->status == 'sold')
                                                                <span class="badge badge-success">Sold</span>
                                                            @elseif ($harvest->status == 'processed')
                                                                <span class="badge badge-info">Processed</span>
                                                            @else
                                                                <span class="badge badge-secondary">{{ ucfirst($harvest->status ?? 'Unknown') }}</span>
                                                            @endif
                                                        </span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Storage Date:</span>
                                                        <span>{{ $harvest->harvest_date ? $harvest->harvest_date->format('M d, Y') : 'N/A' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($harvest->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Notes</h5>
                                    
                                    <div class="card border-info mb-3">
                                        <div class="card-header bg-info">
                                            <h6 class="mb-0 text-white"><i class="fas fa-file-alt mr-2"></i>Harvest Notes</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $harvest->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('field-harvests.destroy', $harvest) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this harvest record? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Harvest
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Harvest Profile -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-seedling mr-1"></i>
                        Harvest Profile
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border: 4px solid #28a745;">
                            <i class="fas fa-seedling fa-4x text-success"></i>
                        </div>
                    </div>
                    
                    <h4>{{ $harvest->cropPlanting->crop->crop_name ?? $harvest->cropPlanting->crop->name ?? 'Unknown Crop' }}</h4>
                    <p class="text-muted">{{ $harvest->field->field_name ?? $harvest->field->name ?? 'Unknown Field' }}</p>
                    <p class="text-muted">{{ $harvest->harvest_date ? $harvest->harvest_date->format('M d, Y') : 'Date not set' }}</p>
                    <p>
                        @if($harvest->status == 'sold')
                            <span class="badge badge-success">Sold</span>
                        @elseif($harvest->status == 'stored')
                            <span class="badge badge-warning">Stored</span>
                        @elseif($harvest->status == 'processed')
                            <span class="badge badge-info">Processed</span>
                        @elseif($harvest->status == 'lost')
                            <span class="badge badge-danger">Lost</span>
                        @else
                            <span class="badge badge-secondary">{{ ucfirst(str_replace('_', ' ', $harvest->status ?? 'Unknown')) }}</span>
                        @endif
                    </p>

                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $harvest->quantity ? number_format($harvest->quantity, 1) : '0' }}</h5>
                                <span class="description-text">YIELD ({{ strtoupper($harvest->unit ?? 'KG') }})</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header">{{ $harvest->total_value ? number_format($harvest->total_value, 0) : '0' }}</h5>
                                <span class="description-text">VALUE (KSH)</span>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('field-harvests.edit', $harvest) }}" class="btn btn-primary btn-block mt-3">
                        <i class="fas fa-edit mr-2"></i> Edit Harvest
                    </a>
                </div>
            </div>

            <!-- Harvest Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info mr-1"></i>
                        Harvest Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Field:</span>
                        <span class="font-weight-bold">{{ $harvest->field->field_name ?? $harvest->field->name ?? 'Unknown' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Crop:</span>
                        <span class="font-weight-bold">{{ $harvest->cropPlanting->crop->crop_name ?? $harvest->cropPlanting->crop->name ?? 'Unknown' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span>
                            @if($harvest->status == 'sold')
                                <span class="badge badge-success">Sold</span>
                            @elseif($harvest->status == 'stored')
                                <span class="badge badge-warning">Stored</span>
                            @elseif($harvest->status == 'processed')
                                <span class="badge badge-info">Processed</span>
                            @elseif($harvest->status == 'lost')
                                <span class="badge badge-danger">Lost</span>
                            @else
                                <span class="badge badge-secondary">{{ ucfirst(str_replace('_', ' ', $harvest->status ?? 'Unknown')) }}</span>
                            @endif
                        </span>
                    </div>
                    @if($harvest->harvest_date)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Harvest Date:</span>
                        <span>{{ $harvest->harvest_date->format('M d, Y') }}</span>
                    </div>
                    @endif
                    @if($harvest->quantity)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Yield:</span>
                        <span class="text-success font-weight-bold">{{ number_format($harvest->quantity, 2) }} {{ strtoupper($harvest->unit ?? 'kg') }}</span>
                    </div>
                    @endif
                    @if($harvest->total_value)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Value:</span>
                        <span>KSh {{ number_format($harvest->total_value, 2) }}</span>
                    </div>
                    @endif
                    @if($harvest->storage_location)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Storage:</span>
                        <span class="text-info font-weight-bold">{{ $harvest->storage_location }}</span>
                    </div>
                    @endif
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
                        @if($harvest->status != 'sold')
                        <button class="btn btn-success btn-block" onclick="updateStatus('sold')">
                            <i class="fas fa-money-bill-wave mr-2"></i> Mark as Sold
                        </button>
                        @endif
                        @if($harvest->status == 'stored')
                        <button class="btn btn-info btn-block" onclick="updateStatus('processed')">
                            <i class="fas fa-cogs mr-2"></i> Mark as Processed
                        </button>
                        @endif
                        <a href="{{ route('field-harvests.edit', $harvest) }}" class="btn btn-primary btn-block">
                            <i class="fas fa-edit mr-2"></i> Edit Harvest
                        </a>
                        <a href="{{ route('field-harvests.create', ['field_id' => $harvest->field_id ?? 1]) }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-plus mr-2"></i> New Harvest
                        </a>
                        <button class="btn btn-secondary btn-block" onclick="printHarvestInfo()">
                            <i class="fas fa-print mr-2"></i> Print Details
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('css')
<style>
.d-grid {
    display: grid;
}

.gap-2 {
    gap: 0.5rem;
}

.btn-block {
    display: block;
    width: 100%;
    margin-bottom: 0.5rem;
}

.info-box-number {
    font-weight: bold;
}

.description-block {
    text-align: center;
}

.description-header {
    font-size: 1.1rem;
    font-weight: bold;
}

.description-text {
    font-size: 0.8rem;
    color: #6c757d;
}
</style>
@stop

@section('js')
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});

function updateStatus(newStatus) {
    if (confirm('Are you sure you want to update the status to ' + newStatus.replace('_', ' ') + '?')) {
        // Create form to update status
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("field-harvests.update", $harvest) }}';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PUT';
        
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = newStatus;
        
        // Include current values to avoid validation errors
        const fieldInput = document.createElement('input');
        fieldInput.type = 'hidden';
        fieldInput.name = 'field_id';
        fieldInput.value = '{{ $harvest->field_id }}';
        
        const cropInput = document.createElement('input');
        cropInput.type = 'hidden';
        cropInput.name = 'crop_id';
        cropInput.value = '{{ $harvest->crop_id ?? $harvest->cropPlanting->crop_id ?? 1 }}';
        
        const dateInput = document.createElement('input');
        dateInput.type = 'hidden';
        dateInput.name = 'harvest_date';
        dateInput.value = '{{ $harvest->harvest_date ? $harvest->harvest_date->format("Y-m-d") : date("Y-m-d") }}';
        
        const quantityInput = document.createElement('input');
        quantityInput.type = 'hidden';
        quantityInput.name = 'quantity_harvested';
        quantityInput.value = '{{ $harvest->quantity ?? 0 }}';
        
        const unitInput = document.createElement('input');
        unitInput.type = 'hidden';
        unitInput.name = 'unit';
        unitInput.value = '{{ $harvest->unit ?? "kg" }}';
        
        form.appendChild(csrfToken);
        form.appendChild(methodInput);
        form.appendChild(statusInput);
        form.appendChild(fieldInput);
        form.appendChild(cropInput);
        form.appendChild(dateInput);
        form.appendChild(quantityInput);
        form.appendChild(unitInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

function printHarvestInfo() {
    window.print();
}
</script>
@stop
