@extends('layouts.app')

@section('content')
@include('partials.alerts')

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-dark"><i class="material-icons me-2 text-primary">view_list</i> {{ $plan->name }}</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('billing.plans.edit',$plan) }}" class="btn btn-sm btn-outline-primary">
                <i class="material-icons">edit</i> Edit
            </a>
            <a href="{{ route('billing.plans.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="material-icons">arrow_back</i> Back
            </a>
        </div>
    </div>
    <div class="card-body row g-4">
        <div class="col-md-6">
            <p><strong>Speed:</strong> {{ $plan->speed }} Mbps</p>
            <p><strong>Price:</strong> ${{ number_format($plan->price,2) }}</p>
            <p><strong>Status:</strong> 
                <span class="badge bg-{{ $plan->status==='active'?'success':'secondary' }}">{{ ucfirst($plan->status) }}</span>
            </p>
        </div>
        <div class="col-md-6">
            <p><strong>Description:</strong></p>
            <p>{{ $plan->description ?? '—' }}</p>
        </div>
    </div>
</div>
@endsection
