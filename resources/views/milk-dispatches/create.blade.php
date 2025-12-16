@extends('layouts.dashboard')

@section('title', 'Create Milk Dispatch')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-shipping-fast mr-2"></i>Create Milk Dispatch</h1>
            <p class="text-muted mb-0">Create new dispatch record for milk delivery and distribution</p>
        </div>
        <div>
            <a href="{{ route('milk-dispatches.dispatches.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dispatches
            </a>
        </div>
    </div>
@stop

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <h5><i class="icon fas fa-ban"></i> Validation Error!</h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-warehouse"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Available Volume</span>
                    <span class="info-box-number">{{ number_format($totalMilkAvailable, 1) }}L</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-info-circle"></i> Ready for dispatch
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-list-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Storage Tanks</span>
                    <span class="info-box-number">{{ $milkStorages->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ $milkStorages->count() > 0 ? '100' : '25' }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check"></i> Available tanks
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-truck"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Dispatch Status</span>
                    <span class="info-box-number">New</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 25%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-plus"></i> Creating dispatch
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-calendar-day"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Dispatch Date</span>
                    <span class="info-box-number">{{ date('d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-clock"></i> {{ date('M Y') }}
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Dispatch Information Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-shipping-fast mr-1"></i>
                        Dispatch Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('milk-dispatches.dispatches.store') }}" method="POST" id="dispatchForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tank_id"><i class="fas fa-warehouse mr-1"></i>Storage Tank <span class="text-danger">*</span></label>
                                    <select name="tank_id" id="tank_id" class="form-control @error('tank_id') is-invalid @enderror" required>
                                        <option value="">Select Storage Tank</option>
                                        @foreach($milkStorages as $storage)
                                            <option value="{{ $storage->id }}" data-volume="{{ $storage->current_volume }}" {{ old('tank_id') == $storage->id ? 'selected' : '' }}>
                                                {{ $storage->batch_number }} - {{ $storage->storage_location }} ({{ number_format($storage->current_volume, 2) }}L)
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-info"><i class="fas fa-info-circle"></i> Select tank containing milk for dispatch</small>
                                    @error('tank_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="quantity"><i class="fas fa-fill-drip mr-1"></i>Quantity (Liters) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity') }}" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text">Liters</span>
                                        </div>
                                    </div>
                                    <small id="available-volume" class="text-muted">Available: <span id="available-volume-value">0</span>L</small>
                                    @error('quantity')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="dispatch_date"><i class="fas fa-calendar mr-1"></i>Dispatch Date <span class="text-danger">*</span></label>
                                    <input type="date" name="dispatch_date" id="dispatch_date" class="form-control @error('dispatch_date') is-invalid @enderror" value="{{ old('dispatch_date', date('Y-m-d')) }}" required>
                                    @error('dispatch_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="dispatch_time"><i class="fas fa-clock mr-1"></i>Dispatch Time <span class="text-danger">*</span></label>
                                    <input type="time" name="dispatch_time" id="dispatch_time" class="form-control @error('dispatch_time') is-invalid @enderror" value="{{ old('dispatch_time', date('H:i')) }}" required>
                                    @error('dispatch_time')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="destination"><i class="fas fa-map-marker-alt mr-1"></i>Destination <span class="text-danger">*</span></label>
                                    <input type="text" name="destination" id="destination" class="form-control @error('destination') is-invalid @enderror" value="{{ old('destination') }}" placeholder="Enter delivery destination" required>
                                    @error('destination')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient_name"><i class="fas fa-user mr-1"></i>Recipient Name <span class="text-danger">*</span></label>
                                    <input type="text" name="recipient_name" id="recipient_name" class="form-control @error('recipient_name') is-invalid @enderror" value="{{ old('recipient_name') }}" placeholder="Enter recipient's name" required>
                                    @error('recipient_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient_contact"><i class="fas fa-phone mr-1"></i>Recipient Contact</label>
                                    <input type="text" name="recipient_contact" id="recipient_contact" class="form-control @error('recipient_contact') is-invalid @enderror" value="{{ old('recipient_contact') }}" placeholder="Phone number or email">
                                    @error('recipient_contact')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="vehicle_info"><i class="fas fa-truck mr-1"></i>Vehicle Information</label>
                                    <input type="text" name="vehicle_info" id="vehicle_info" class="form-control @error('vehicle_info') is-invalid @enderror" value="{{ old('vehicle_info') }}" placeholder="Vehicle plate number or details">
                                    @error('vehicle_info')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="driver_name"><i class="fas fa-user-tie mr-1"></i>Driver Name</label>
                                    <input type="text" name="driver_name" id="driver_name" class="form-control @error('driver_name') is-invalid @enderror" value="{{ old('driver_name') }}" placeholder="Driver's full name">
                                    @error('driver_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="driver_contact"><i class="fas fa-mobile-alt mr-1"></i>Driver Contact</label>
                                    <input type="text" name="driver_contact" id="driver_contact" class="form-control @error('driver_contact') is-invalid @enderror" value="{{ old('driver_contact') }}" placeholder="Driver's phone number">
                                    @error('driver_contact')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="quality_check"><i class="fas fa-vial mr-1"></i>Quality Check</label>
                                    <textarea name="quality_check" id="quality_check" class="form-control @error('quality_check') is-invalid @enderror" rows="3" placeholder="Quality assessment results and observations">{{ old('quality_check') }}</textarea>
                                    @error('quality_check')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Additional notes and special instructions">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="d-flex justify-content-between">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save mr-2"></i>Create Dispatch
                                        </button>
                                        <a href="{{ route('milk-dispatches.dispatches.index') }}" class="btn btn-secondary btn-lg">
                                            <i class="fas fa-times mr-2"></i>Cancel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Available Storage Tanks -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-warehouse mr-1"></i>
                        Available Storage Tanks
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($milkStorages->count() > 0)
                        <div class="table-responsive" style="max-height: 300px;">
                            <table class="table table-hover table-striped m-0">
                                <thead class="bg-light sticky-top">
                                    <tr>
                                        <th>Tank Details</th>
                                        <th>Volume</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($milkStorages as $storage)
                                        <tr class="storage-row" data-tank-id="{{ $storage->id }}" style="cursor: pointer;">
                                            <td>
                                                <div>
                                                    <div class="font-weight-bold text-sm">{{ $storage->batch_number }}</div>
                                                    <small class="text-muted">{{ $storage->storage_location }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="font-weight-bold text-primary">{{ number_format($storage->current_volume, 1) }}L</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="card-footer bg-light">
                            <div class="text-center">
                                <small class="text-muted">
                                    {{ $milkStorages->count() }} tanks available • Total: {{ number_format($totalMilkAvailable, 1) }}L
                                </small>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Storage Available</h5>
                            <p class="text-muted">No milk storage tanks are available for dispatch.</p>
                            <a href="{{ route('milk-storage.storage.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus mr-2"></i>Add Storage
                            </a>
                        </div>
                    @endif
                </div>
            </div>
            <!-- /.card -->

            <!-- Dispatch Guidelines -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Dispatch Guidelines
                    </h3>
                </div>
                <div class="card-body">
                    <div class="dispatch-tips">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-vial text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Quality Check</div>
                                <small class="text-muted">Test quality before dispatch</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-thermometer-half text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Temperature Control</div>
                                <small class="text-muted">Maintain cold chain during transport</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Timely Delivery</div>
                                <small class="text-muted">Dispatch within 24 hours of storage</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-clipboard-check text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Documentation</div>
                                <small class="text-muted">Complete all delivery forms</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('css')
<style>
.dispatch-tips {
    font-size: 0.9rem;
}

.info-box-number {
    font-weight: bold;
}

.sticky-top {
    position: sticky;
    top: 0;
    z-index: 10;
}

.storage-row:hover {
    background-color: rgba(0,123,255,.1);
    cursor: pointer;
}

.table-responsive {
    border: none;
}

.table-hover tbody tr:hover {
    background-color: rgba(0,0,0,.02);
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Update available volume when storage tank is selected
    $('#tank_id').change(function() {
        var selectedOption = $(this).find('option:selected');
        var availableVolume = selectedOption.data('volume');
        
        if (availableVolume) {
            $('#available-volume-value').text(availableVolume.toFixed(2));
            $('#quantity').attr('max', availableVolume);
            
            // Set the quantity to the available volume by default
            if (!$('#quantity').val()) {
                $('#quantity').val(availableVolume.toFixed(2));
            }
        } else {
            $('#available-volume-value').text('0');
            $('#quantity').attr('max', '');
            $('#quantity').val('');
        }
    });
    
    // Click on storage row to select tank
    $('.storage-row').click(function() {
        var tankId = $(this).data('tank-id');
        $('#tank_id').val(tankId).trigger('change');
        
        // Highlight selected row
        $('.storage-row').removeClass('table-active');
        $(this).addClass('table-active');
        
        // Scroll to form
        $('#tank_id')[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
    
    // Trigger change event on page load if a tank is already selected
    if ($('#tank_id').val()) {
        $('#tank_id').trigger('change');
        
        // Highlight corresponding row
        var selectedTankId = $('#tank_id').val();
        $('.storage-row[data-tank-id="' + selectedTankId + '"]').addClass('table-active');
    }
    
    // Validate quantity doesn't exceed available volume
    $('#quantity').on('input', function() {
        var quantity = parseFloat($(this).val());
        var availableVolume = parseFloat($('#available-volume-value').text());
        
        if (quantity > availableVolume && availableVolume > 0) {
            $(this).addClass('is-invalid');
            $(this).siblings('.invalid-feedback').remove();
            $(this).after('<div class="invalid-feedback">Quantity cannot exceed available volume.</div>');
        } else {
            $(this).removeClass('is-invalid');
            $(this).siblings('.invalid-feedback').remove();
        }
    });
    
    // Form validation before submit
    $('#dispatchForm').on('submit', function(e) {
        var isValid = true;
        var errorMessages = [];
        
        // Check if tank is selected
        if (!$('#tank_id').val()) {
            errorMessages.push('Please select a storage tank');
            $('#tank_id').addClass('is-invalid');
            isValid = false;
        }
        
        // Check if quantity is valid
        var quantity = parseFloat($('#quantity').val());
        var availableVolume = parseFloat($('#available-volume-value').text());
        
        if (!quantity || quantity <= 0) {
            errorMessages.push('Please enter a valid quantity');
            $('#quantity').addClass('is-invalid');
            isValid = false;
        } else if (quantity > availableVolume && availableVolume > 0) {
            errorMessages.push('Quantity cannot exceed available volume');
            $('#quantity').addClass('is-invalid');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            
            // Show error message
            var errorHtml = '<div class="alert alert-danger alert-dismissible fade show">' +
                '<h5><i class="icon fas fa-ban"></i> Validation Error!</h5>' +
                '<ul class="mb-0">';
            
            errorMessages.forEach(function(message) {
                errorHtml += '<li>' + message + '</li>';
            });
            
            errorHtml += '</ul>' +
                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                '<span aria-hidden="true">&times;</span>' +
                '</button>' +
                '</div>';
            
            // Remove existing alerts
            $('.alert-danger').remove();
            
            // Add new alert at top of content
            $('.content').prepend(errorHtml);
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
            
            return false;
        }
        
        return true;
    });
});
</script>
@stop
