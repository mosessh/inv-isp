@extends('layouts.app')

@section('content')
@include('partials.alerts')

<form method="POST" action="{{ route('customers.update', $customer) }}">
  @csrf
  @method('PUT')

  <div class="card shadow-sm border-0">
    <div class="card-header bg-light">
      <h5 class="mb-0 text-dark">
        <i class="material-icons text-primary me-2">edit</i>
        Edit Customer – {{ $customer->name }}
      </h5>
    </div>
    <div class="card-body">
      <div class="row g-4">

        {{-- Name --}}
        <div class="col-md-6">
          <label class="form-label fw-bold">Name</label>
          <input type="text" name="name"
                 value="{{ old('name',$customer->name) }}"
                 class="form-control shadow-sm" required>
        </div>

        {{-- Email --}}
        <div class="col-md-6">
          <label class="form-label fw-bold">Email</label>
          <input type="email" name="email"
                 value="{{ old('email',$customer->email) }}"
                 class="form-control shadow-sm">
        </div>

        {{-- Phone --}}
        <div class="col-md-6">
          <label class="form-label fw-bold">Phone</label>
          <input type="text" name="phone"
                 value="{{ old('phone',$customer->phone) }}"
                 class="form-control shadow-sm">
        </div>

        {{-- Region --}}
        <div class="col-md-6">
          <label class="form-label fw-bold">Region</label>
          <input type="text" name="region"
                 value="{{ old('region',$customer->region) }}"
                 class="form-control shadow-sm">
        </div>

        {{-- Address --}}
        <div class="col-md-12">
          <label class="form-label fw-bold">Address</label>
          <textarea name="address" rows="3"
                    class="form-control shadow-sm">{{ old('address',$customer->address) }}</textarea>
        </div>

      </div>

      {{-- Actions --}}
      <div class="mt-4 d-flex justify-content-end gap-2">
        <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
          <i class="material-icons align-middle">arrow_back</i> Cancel
        </a>
        <button type="submit" class="btn btn-primary shadow">
          <i class="material-icons align-middle">save</i> Update
        </button>
      </div>
    </div>
  </div>
</form>
@endsection
