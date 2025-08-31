 @extends('layouts.app')

@section('content')
@include('partials.alerts')

<!-- Customer Info -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-dark fw-bold d-flex align-items-center">
            <i class="material-icons text-primary me-2">person</i>
            {{ $customer->name }}
        </h5>
        <div class="d-flex gap-2">
            <a href="{{ route('customers.edit',$customer) }}" class="btn btn-sm btn-outline-primary">
                <i class="material-icons me-1">edit</i> Edit
            </a>
            <a href="{{ route('customers.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="material-icons me-1">arrow_back</i> Back
            </a>
        </div>
    </div>
    <div class="card-body bg-light">
        <div class="row g-4">
            <div class="col-md-6">
                <p class="mb-2"><strong>Email:</strong> {{ $customer->email ?? '—' }}</p>
                <p class="mb-2"><strong>Phone:</strong> {{ $customer->phone ?? '—' }}</p>
                <p class="mb-2"><strong>Region:</strong> {{ $customer->region ?? '—' }}</p>
            </div>
            <div class="col-md-6">
                <p class="mb-2"><strong>Address:</strong> {{ $customer->address ?? '—' }}</p>
                <p class="mb-2"><strong>Created At:</strong> {{ $customer->created_at->format('d M Y') }}</p>
                <p class="mb-0"><strong>Updated At:</strong> {{ $customer->updated_at->format('d M Y') }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Routers -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom">
        <h6 class="mb-0 fw-bold text-dark d-flex align-items-center">
            <i class="material-icons me-2 text-success">router</i> Routers
        </h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped align-items-center mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Kit #</th>
                        <th>Model</th>
                        <th>MAC</th>
                        <th>Status</th>
                        <th>Location</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customer->routers as $r)
                        <tr>
                            <td>{{ $r->kit_number }}</td>
                            <td>{{ $r->model }}</td>
                            <td>{{ $r->mac_address }}</td>
                            <td>
                                <span class="badge bg-{{ $r->status === 'active' ? 'success' : ($r->status === 'inactive' ? 'secondary' : 'warning') }}">
                                    {{ ucfirst($r->status) }}
                                </span>
                            </td>
                            <td>{{ $r->location?->name ?? 'Unassigned' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">No routers assigned</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Access Points -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom">
        <h6 class="mb-0 fw-bold text-dark d-flex align-items-center">
            <i class="material-icons me-2 text-info">wifi</i> Access Points
        </h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped align-items-center mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>AP Code</th>
                        <th>Model</th>
                        <th>MAC</th>
                        <th>Status</th>
                        <th>Router</th>
                        <th>Location</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customer->accessPoints as $ap)
                        <tr>
                            <td>{{ $ap->ap_code ?? '—' }}</td>
                            <td>{{ $ap->model }}</td>
                            <td>{{ $ap->mac_address }}</td>
                            <td>
                                <span class="badge bg-{{ $ap->status === 'active' ? 'success' : ($ap->status === 'inactive' ? 'secondary' : 'warning') }}">
                                    {{ ucfirst($ap->status) }}
                                </span>
                            </td>
                            <td>{{ $ap->router?->kit_number ?? 'Unassigned' }}</td>
                            <td>{{ $ap->location?->name ?? 'Unassigned' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">No access points assigned</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
