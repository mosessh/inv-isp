@extends('layouts.app')

@section('content')
@include('partials.alerts')

<form method="POST" action="{{ route('customers.store') }}">
@csrf
<div class="card shadow-sm border-0">
  <div class="card-body">
    <div class="row g-4">
      <div class="col-md-6">
        <label class="form-label fw-bold">Name</label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control shadow-sm" required>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-bold">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control shadow-sm">
      </div>
      <div class="col-md-6">
        <label class="form-label fw-bold">Phone</label>
        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control shadow-sm">
      </div>
      <div class="col-md-6">
        <label class="form-label fw-bold">Region</label>
        <input type="text" name="region" value="{{ old('region') }}" class="form-control shadow-sm">
      </div>
      <div class="col-md-12">
        <label class="form-label fw-bold">Address</label>
        <textarea name="address" class="form-control shadow-sm">{{ old('address') }}</textarea>
      </div>
    </div>
    <div class="mt-4 d-flex justify-content-end gap-2">
      <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
        <i class="material-icons">arrow_back</i> Cancel
      </a>
      <button class="btn btn-primary shadow">
        <i class="material-icons">save</i> Save
      </button>
    </div>
  </div>
</div>
</form>
@endsection
