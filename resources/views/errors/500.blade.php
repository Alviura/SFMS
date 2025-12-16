@extends('layouts.app')

@section('title', 'Server Error')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Server Error') }}</div>

                    <div class="card-body">
                        <p>Sorry, something went wrong on our end. Please try again later.</p>

                        @if(isset($exception))
                            <pre>{{ $exception->getMessage() }}</pre>
                            <pre>{{ $exception->getTraceAsString() }}</pre>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
