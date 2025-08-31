@extends('layouts.app')

@section('content')
@include('partials.alerts')

<form method="POST" action="{{ route('billing.subscriptions.update',$subscription) }}">
    @csrf @method('PUT')
    <div class="card shadow-sm border-0">
        <div class="card-header bg-light">
            <h5 class="mb-0 text-dark"><i class="material-icons me-2 text-primary">edit</i> Edit Subscription</h5>
        </div>
        <div class="card-body row g-4">
            <div class="col-md-6">
                <label class="form-label fw-bold">Customer</label>
                <select name="customer_id" class="form-select shadow-sm" required>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" @selected($subscription->customer_id==$c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Plan</label>
                <select name="plan_id" class="form-select shadow-sm" required>
                    @foreach($plans as $p)
                        <option value="{{ $p->id }}" @selected($subscription->plan_id==$p->id)>{{ $p->name }} ({{ $p->speed }} Mbps - ${{ $p->price }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Start Date</label>
                <input type="date" name="start_date" value="{{ $subscription->start_date }}" class="form-control shadow-sm" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">End Date</label>
                <input type="date" name="end_date" value="{{ $subscription->end_date }}" class="form-control shadow-sm">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Status</label>
                <select name="status" class="form-select shadow-sm">
                    <option value="active" @selected($subscription->status==='active')>Active</option>
                    <option value="pending" @selected($subscription->status==='pending')>Pending</option>
                    <option value="expired" @selected($subscription->status==='expired')>Expired</option>
                </select>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="{{ route('billing.subscriptions.index') }}" class="btn btn-outline-secondary">
                <i class="material-icons">arrow_back</i> Cancel
            </a>
            <button type="submit" class="btn btn-primary shadow">
                <i class="material-icons">save</i> Update
            </button>
        </div>
    </div>
</form>
@endsection
