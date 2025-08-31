@extends('layouts.app')

@section('content')
@include('partials.alerts')

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-dark"><i class="material-icons me-2 text-primary">payments</i> Payment #{{ $payment->id }}</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('billing.payments.edit',$payment) }}" class="btn btn-sm btn-outline-primary">
                <i class="material-icons">edit</i> Edit
            </a>
            <a href="{{ route('billing.payments.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="material-icons">arrow_back</i> Back
            </a>
        </div>
    </div>
    <div class="card-body row g-4">
        <div class="col-md-6">
            <p><strong>Invoice:</strong> {{ $payment->invoice?->invoice_number }}</p>
            <p><strong>Customer:</strong> {{ $payment->customer?->name }}</p>
            <p><strong>Amount:</strong> ${{ number_format($payment->amount,2) }}</p>
            <p><strong>Status:</strong> 
                <span class="badge bg-{{ $payment->status==='successful'?'success':($payment->status==='failed'?'danger':'warning') }}">
                    {{ ucfirst($payment->status) }}
                </span>
            </p>
        </div>
        <div class="col-md-6">
            <p><strong>Method:</strong> {{ $payment->method ?? '—' }}</p>
            <p><strong>Payment Date:</strong> {{ $payment->payment_date->format('d M Y') }}</p>
            <p><strong>Created At:</strong> {{ $payment->created_at->format('d M Y') }}</p>
            <p><strong>Updated At:</strong> {{ $payment->updated_at->format('d M Y') }}</p>
        </div>
    </div>
</div>
@endsection
