@extends('layouts.app')

@section('content')
@include('partials.alerts')

<form method="POST" action="{{ route('billing.plans.update',$plan) }}">
    @csrf @method('PUT')
    <div class="card shadow-sm border-0">
        <div class="card-header bg-light">
            <h5 class="mb-0 text-dark"><i class="material-icons me-2 text-primary">edit</i> Edit Plan</h5>
        </div>
        <div class="card-body row g-4">
            <div class="col-md-6">
                <label class="form-label fw-bold">Name</label>
                <input type="text" name="name" value="{{ $plan->name }}" class="form-control shadow-sm" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Speed (Mbps)</label>
                <input type="number" name="speed" value="{{ $plan->speed }}" class="form-control shadow-sm" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Price ($)</label>
                <input type="number" step="0.01" name="price" value="{{ $plan->price }}" class="form-control shadow-sm" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Status</label>
                <select name="status" class="form-select shadow-sm">
                    <option value="active" @selected($plan->status==='active')>Active</option>
                    <option value="inactive" @selected($plan->status==='inactive')>Inactive</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" class="form-control shadow-sm" rows="3">{{ $plan->description }}</textarea>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="{{ route('billing.plans.index') }}" class="btn btn-outline-secondary">
                <i class="material-icons">arrow_back</i> Cancel
            </a>
            <button type="submit" class="btn btn-primary shadow">
                <i class="material-icons">save</i> Update
            </button>
        </div>
    </div>
</form>
@endsection
