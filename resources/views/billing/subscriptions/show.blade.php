@extends('layouts.app')

@section('content')
@include('partials.alerts')

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-dark">
            <i class="material-icons me-2 text-primary">subscriptions</i> Subscription Details
        </h5>
        <div class="d-flex gap-2">
            <a href="{{ route('billing.subscriptions.edit',$subscription) }}" class="btn btn-sm btn-outline-primary">
                <i class="material-icons">edit</i> Edit
            </a>
            <a href="{{ route('billing.subscriptions.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="material-icons">arrow_back</i> Back
            </a>
        </div>
    </div>
    <div class="card-body row g-4">
        <div class="col-md-6">
            <p><strong>Customer:</strong> {{ $subscription->customer->name ?? '—' }}</p>
            <p><strong>Plan:</strong> {{ $subscription->plan->name ?? '—' }}</p>
            <p><strong>Status:</strong>
                <span class="badge bg-{{ $subscription->status==='active'?'success':($subscription->status==='pending'?'warning':'danger') }}">
                    {{ ucfirst($subscription->status) }}
                </span>
            </p>
        </div>
        <div class="col-md-6">
            <p><strong>Start Date:</strong> {{ $subscription->start_date?->format('d M Y') }}</p>
            <p><strong>End Date:</strong> {{ $subscription->end_date?->format('d M Y') ?? '—' }}</p>
        </div>
    </div>
</div>
@endsection
