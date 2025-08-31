@extends('layouts.app')

@section('content')
@include('partials.alerts')

<form method="POST" action="{{ route('billing.invoices.update',$invoice) }}">
    @csrf @method('PUT')
    <div class="card shadow-sm border-0">
        <div class="card-header bg-light">
            <h5 class="mb-0 text-dark"><i class="material-icons me-2 text-primary">edit</i> Edit Invoice</h5>
        </div>
        <div class="card-body row g-4">
            <div class="col-md-6">
                <label class="form-label fw-bold">Customer</label>
                <select name="customer_id" class="form-select shadow-sm" required>
                    @foreach($customers as $id=>$name)
                        <option value="{{ $id }}" @selected($invoice->customer_id==$id)>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Invoice Number</label>
                <input type="text" name="invoice_number" value="{{ $invoice->invoice_number }}" class="form-control shadow-sm" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Amount</label>
                <input type="number" step="0.01" name="amount" value="{{ $invoice->amount }}" class="form-control shadow-sm" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Due Date</label>
                <input type="date" name="due_date" value="{{ $invoice->due_date->toDateString() }}" class="form-control shadow-sm" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Status</label>
                <select name="status" class="form-select shadow-sm" required>
                    @foreach(['paid','pending','overdue'] as $s)
                        <option value="{{ $s }}" @selected($invoice->status==$s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="{{ route('billing.invoices.index') }}" class="btn btn-outline-secondary">
                <i class="material-icons">arrow_back</i> Cancel
            </a>
            <button type="submit" class="btn btn-primary shadow">
                <i class="material-icons">save</i> Update
            </button>
        </div>
    </div>
</form>
@endsection
