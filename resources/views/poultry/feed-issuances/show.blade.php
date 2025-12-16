@extends('layouts.dashboard')

@section('title', 'Feed Issuance Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-dolly mr-2"></i>Feed Issuance Details</h1>
            <p class="text-muted mb-0">{{ $feedIssuance->issuance_date->format('M d, Y') }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.feed-issuances.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!-- Issuance Details -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Issuance Information</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Issuance Date:</strong> {{ $feedIssuance->issuance_date->format('F d, Y') }}</p>
                            <p><strong>Batch:</strong> {{ $feedIssuance->batch->batch_number }}</p>
                            <p><strong>Farm:</strong> {{ $feedIssuance->batch->farm->name }}</p>
                            @if($feedIssuance->batch->house)
                            <p><strong>House:</strong> {{ $feedIssuance->batch->house->name }}</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <p><strong>Feed:</strong> {{ $feedIssuance->feed->name }}</p>
                            <p><strong>Feed Type:</strong> <span class="badge badge-info">{{ ucfirst($feedIssuance->feed->feed_type) }}</span></p>
                            <p><strong>Issued By:</strong> {{ $feedIssuance->issued_by ?? 'N/A' }}</p>
                            @if($feedIssuance->purpose)
                            <p><strong>Purpose:</strong> <span class="badge badge-secondary">{{ ucfirst(str_replace('_', ' ', $feedIssuance->purpose)) }}</span></p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quantity & Cost -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-calculator mr-1"></i>Quantity & Cost Details</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-box bg-info">
                                <span class="info-box-icon"><i class="fas fa-weight"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Quantity Issued</span>
                                    <span class="info-box-number">{{ number_format($feedIssuance->quantity_issued) }} {{ $feedIssuance->feed->unit_of_measure }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box bg-success">
                                <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Cost</span>
                                    <span class="info-box-number">KES {{ number_format($feedIssuance->total_cost, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <table class="table table-sm table-bordered">
                                <tr>
                                    <td class="bg-light" width="40%"><strong>Unit Cost:</strong></td>
                                    <td>KES {{ number_format($feedIssuance->unit_cost, 2) }} per {{ $feedIssuance->feed->unit_of_measure }}</td>
                                </tr>
                                <tr>
                                    <td class="bg-light"><strong>Quantity Issued:</strong></td>
                                    <td>{{ number_format($feedIssuance->quantity_issued) }} {{ $feedIssuance->feed->unit_of_measure }}</td>
                                </tr>
                                <tr class="table-success">
                                    <td class="bg-light"><strong>Total Cost:</strong></td>
                                    <td><strong>KES {{ number_format($feedIssuance->total_cost, 2) }}</strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            @if($feedIssuance->notes)
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-sticky-note mr-1"></i>Notes</h3>
                </div>
                <div class="card-body">
                    <p>{{ $feedIssuance->notes }}</p>
                </div>
            </div>
            @endif
        </div>

        <div class="col-md-4">
            <!-- Batch Information -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-egg mr-1"></i>Batch Information</h3>
                </div>
                <div class="card-body">
                    <p><strong>Batch Number:</strong><br>{{ $feedIssuance->batch->batch_number }}</p>
                    <p><strong>Poultry Type:</strong><br>{{ ucfirst($feedIssuance->batch->poultry_type) }}</p>
                    <p><strong>Current Quantity:</strong><br>{{ number_format($feedIssuance->batch->current_quantity) }} birds</p>
                    <p><strong>Start Date:</strong><br>{{ $feedIssuance->batch->start_date->format('M d, Y') }}</p>
                    <p><strong>Status:</strong><br>
                        <span class="badge badge-{{ $feedIssuance->batch->status == 'active' ? 'success' : 'secondary' }}">
                            {{ ucfirst($feedIssuance->batch->status) }}
                        </span>
                    </p>
                    <a href="{{ route('poultry.batches.show', $feedIssuance->batch) }}" class="btn btn-sm btn-info btn-block">
                        <i class="fas fa-eye mr-1"></i> View Batch
                    </a>
                </div>
            </div>

            <!-- Feed Information -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-wheat-awn mr-1"></i>Feed Information</h3>
                </div>
                <div class="card-body">
                    <p><strong>Feed Name:</strong><br>{{ $feedIssuance->feed->name }}</p>
                    <p><strong>Code:</strong><br>{{ $feedIssuance->feed->code }}</p>
                    <p><strong>Type:</strong><br>
                        <span class="badge badge-info">{{ ucfirst($feedIssuance->feed->feed_type) }}</span>
                    </p>
                    @if($feedIssuance->feed->protein_percentage)
                    <p><strong>Protein:</strong><br>{{ number_format($feedIssuance->feed->protein_percentage, 1) }}%</p>
                    @endif
                    <p><strong>Current Stock:</strong><br>{{ number_format($feedIssuance->feed->quantity_in_stock) }} {{ $feedIssuance->feed->unit_of_measure }}</p>
                    <a href="{{ route('poultry.feeds.show', $feedIssuance->feed) }}" class="btn btn-sm btn-warning btn-block">
                        <i class="fas fa-eye mr-1"></i> View Feed
                    </a>
                </div>
            </div>

            <!-- Record Information -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-clock mr-1"></i>Record Information</h3>
                </div>
                <div class="card-body">
                    <p><strong>Recorded By:</strong><br>{{ $feedIssuance->recorder->name ?? 'N/A' }}</p>
                    <p><strong>Created:</strong><br>{{ $feedIssuance->created_at->format('M d, Y h:i A') }}</p>
                    @if($feedIssuance->updated_at != $feedIssuance->created_at)
                    <p><strong>Last Updated:</strong><br>{{ $feedIssuance->updated_at->format('M d, Y h:i A') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
