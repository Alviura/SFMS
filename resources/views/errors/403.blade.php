@extends('layouts.dashboard')

@section('content')
<div class="error-page">
    <h2 class="headline text-warning"> 403</h2>

    <div class="error-content">
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! Unauthorized access.</h3>

        <p>
            You do not have permission to access this page.
            Meanwhile, you may <a href="{{ route('dashboard') }}">return to dashboard</a>.
        </p>
    </div>
    <!-- /.error-content -->
</div>
<!-- /.error-page -->
@endsection
