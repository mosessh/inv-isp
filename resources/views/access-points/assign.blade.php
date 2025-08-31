 @extends('layouts.app')

@section('content')
<div class="container">
    @include('partials.alerts')

    <div class="card shadow-sm border-0">
        <div class="card-header bg-light d-flex align-items-center justify-content-between">
            <h5 class="mb-0 text-dark">
                <i class="material-icons text-warning me-2">hub</i>
                Assign Access Point
            </h5>
            <a href="{{ route('access-points.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="material-icons me-1">arrow_back</i> Back
            </a>
        </div>
        <div class="card-body">
            
            <form method="POST" action="{{ route('access-points.storeAssign', $ap) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-bold">Access Point</label>
                    <input type="text" class="form-control" value="{{ $ap->ap_code }} - {{ $ap->mac_address }}" disabled>
                </div>

                <div class="mb-3">
                    <label for="router_id" class="form-label">Router</label>
                    <select name="router_id" id="router_id" class="form-select @error('router_id') is-invalid @enderror">
                        <option value="">-- Select Router --</option>
                        @foreach($routers as $router)
                            <option value="{{ $router->id }}" @selected(old('router_id', $ap->router_id) == $router->id)>
                                {{ $router->kit_number }} ({{ $router->model }}) - {{ $router->location?->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('router_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="location_id" class="form-label">Location</label>
                    <select name="location_id" id="location_id" class="form-select @error('location_id') is-invalid @enderror">
                        <option value="">-- Select Location --</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" @selected(old('location_id', $ap->location_id) == $loc->id)>
                                {{ $loc->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('location_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="customer_id" class="form-label">Customer <span class="text-danger">*</span></label>
                    <select name="customer_id" id="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                        <option value="">-- Select Customer --</option>
                        @foreach($customers as $cust)
                            <option value="{{ $cust->id }}" @selected(old('customer_id', $ap->customer_id) == $cust->id)>
                                {{ $cust->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="material-icons me-1">save</i> Save Assignment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
