@extends('layouts.app')

@section('content')
@include('partials.alerts')

<form method="POST" action="{{ route('billing.payments.update',$payment) }}">
    @csrf @method('PUT')
    <div class="card shadow-sm border-0">
        <div class="card-header bg-light">
            <h5 class="mb-0 text-dark"><i class="material-icons me-2 text-primary">edit</i> Edit Payment</h5>
        </div>
        <div class="card-body row g-4">
            <div class="col-md-6">
                <label class="form-label fw-bold">Invoice</label>
                <select name="invoice_id" class="form-select shadow-sm" required>
                    @foreach($invoices as $id=>$num)
                        <option value="{{ $id }}" @selected($payment->invoice_id==$id)>{{ $num }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Customer</label>
                <select name="customer_id" class="form-select shadow-sm" required>
                    @foreach($customers as $id=>$name)
                        <option value="{{ $id }}" @selected($payment->customer_id==$id)>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Amount</label>
                <input type="number" step="0.01" name="amount" value="{{ $payment->amount }}" class="form-control shadow-sm" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Payment Date</label>
                <input type="date" name="payment_date" value="{{ $payment->payment_date->toDateString() }}" class="form-control shadow-sm" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Status</label>
                <select name="status" class="form-select shadow-sm" required>
                    @foreach(['successful','failed','refunded'] as $s)
                        <option value="{{ $s }}" @selected($payment->status==$s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Method</label>
                <input type="text" name="method" value="{{ $payment->method }}" class="form-control shadow-sm">
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="{{ route('billing.payments.index') }}" class="btn btn-outline-secondary">
                <i class="material-icons">arrow_back</i> Cancel
            </a>
            <button type="submit" class="btn btn-primary shadow">
                <i class="material-icons">save</i> Update
            </button>
        </div>
    </div>
</form>
@endsection
