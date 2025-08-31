@extends('layouts.app')

@section('content')
@include('partials.alerts')

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-dark"><i class="material-icons me-2 text-primary">receipt_long</i> Invoice #{{ $invoice->invoice_number }}</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('billing.invoices.edit',$invoice) }}" class="btn btn-sm btn-outline-primary">
                <i class="material-icons">edit</i> Edit
            </a>
            <a href="{{ route('billing.invoices.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="material-icons">arrow_back</i> Back
            </a>
        </div>
    </div>
    <div class="card-body row g-4">
        <div class="col-md-6">
            <p><strong>Customer:</strong> {{ $invoice->customer?->name }}</p>
            <p><strong>Amount:</strong> ${{ number_format($invoice->amount,2) }}</p>
            <p><strong>Status:</strong> <span class="badge bg-{{ $invoice->status=='paid'?'success':($invoice->status=='pending'?'warning':'danger') }}">{{ ucfirst($invoice->status) }}</span></p>
        </div>
        <div class="col-md-6">
            <p><strong>Due Date:</strong> {{ $invoice->due_date->format('d M Y') }}</p>
            <p><strong>Created At:</strong> {{ $invoice->created_at->format('d M Y') }}</p>
            <p><strong>Updated At:</strong> {{ $invoice->updated_at->format('d M Y') }}</p>
        </div>
    </div>
</div>
@endsection
