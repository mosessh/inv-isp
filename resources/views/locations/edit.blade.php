@extends('layouts.app')

@section('content')
@include('partials.alerts')

<form method="POST" action="{{ route('locations.update',$location) }}">
    @csrf @method('PUT')
    <div class="card shadow-sm border-0">
        <div class="card-header bg-light">
            <h5 class="mb-0 text-dark"><i class="material-icons me-2 text-primary">edit_location</i> Edit Location</h5>
        </div>
        <div class="card-body row g-4">
            <div class="col-md-6">
                <label class="form-label fw-bold">Name</label>
                <input type="text" name="name" value="{{ old('name',$location->name) }}" class="form-control shadow-sm" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Parent</label>
                <select name="parent_id" class="form-select shadow-sm">
                    <option value="">— None —</option>
                    @foreach($parents as $id=>$name)
                        <option value="{{ $id }}" @selected($location->parent_id==$id)>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Region</label>
                <input type="text" name="region" value="{{ old('region',$location->region) }}" class="form-control shadow-sm">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Address</label>
                <input type="text" name="address" value="{{ old('address',$location->address) }}" class="form-control shadow-sm">
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" rows="3" class="form-control shadow-sm">{{ old('description',$location->description) }}</textarea>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="{{ route('locations.index') }}" class="btn btn-outline-secondary">
                <i class="material-icons">arrow_back</i> Cancel
            </a>
            <button class="btn btn-primary shadow">
                <i class="material-icons">save</i> Update
            </button>
        </div>
    </div>
</form>
@endsection
