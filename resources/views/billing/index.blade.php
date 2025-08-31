{{-- resources/views/billing/index.blade.php --}}
@extends('layouts.app')
@section('content')
<div class="row">
  <div class="col-lg-6">
    <a href="{{ route('billing.invoices.index') }}" class="card text-decoration-none">
      <div class="card-body">
        <h5>Invoices</h5>
        <p class="text-muted mb-0">Manage, import, and track invoices</p>
      </div>
    </a>
  </div>
  <div class="col-lg-6">
    <a href="{{ route('billing.payments.index') }}" class="card text-decoration-none">
      <div class="card-body">
        <h5>Payments</h5>
        <p class="text-muted mb-0">Record, import, and reconcile payments</p>
      </div>
    </a>
  </div>
</div>
@endsection
