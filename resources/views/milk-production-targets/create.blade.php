@extends('layouts.dashboard')

@section('title', 'Set Milk Production Target')

@section('content_header')
    <h1><i class="fas fa-bullseye mr-2"></i>Set Milk Production Target</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Set a New Production Target</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('production-targets.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="cow_id">Select Cow</label>
                    <select name="cow_id" id="cow_id" class="form-control">
                        @foreach($cows as $cow)
                            <option value="{{ $cow->id }}" {{ $selectedCow && $selectedCow->id == $cow->id ? 'selected' : '' }}>
                                {{ $cow->tag_id }} - {{ $cow->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="morning_target">Morning Target (L)</label>
                            <input type="number" name="morning_target" id="morning_target" class="form-control" step="0.1" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="afternoon_target">Afternoon Target (L)</label>
                            <input type="number" name="afternoon_target" id="afternoon_target" class="form-control" step="0.1" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="evening_target">Evening Target (L)</label>
                            <input type="number" name="evening_target" id="evening_target" class="form-control" step="0.1" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="start_date">Start Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="end_date">End Date</label>
                            <input type="date" name="end_date" id="end_date" class="form-control" required>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Set Target</button>
            </form>
        </div>
    </div>
@stop
