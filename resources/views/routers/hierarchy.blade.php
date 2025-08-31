@extends('layouts.app')

@section('content')
@include('partials.alerts')

<div class="card shadow-sm border-0">
  {{-- Header --}}
  <div class="card-header bg-light d-flex align-items-center justify-content-between">
    <h5 class="mb-0 text-dark">
      <i class="material-icons me-2 text-primary">account_tree</i>
      Router Hierarchy — <span class="text-primary">{{ $router->kit_number }}</span>
    </h5>
    <a href="{{ route('routers.index') }}" class="btn btn-sm btn-outline-secondary">
      <i class="material-icons me-1">arrow_back</i> Back
    </a>
  </div>

  <div class="card-body">
    {{-- Router Info --}}
    <div class="row mb-3 text-muted small">
      <div class="col-md-3">
        <i class="material-icons text-primary me-1 align-middle">dns</i>
        <strong>Type:</strong> {{ ucfirst(str_replace('_',' ',$router->router_type)) }}
      </div>
      <div class="col-md-3">
        <i class="material-icons text-success me-1 align-middle">check_circle</i>
        <strong>Status:</strong> 
        <span class="badge bg-{{ $router->status==='active'?'success':($router->status==='inactive'?'secondary':'warning') }}">
          {{ ucfirst($router->status) }}
        </span>
      </div>
      <div class="col-md-3">
        <i class="material-icons text-info me-1 align-middle">place</i>
        <strong>Location:</strong> {{ $router->location?->name ?? 'Unassigned' }}
      </div>
      <div class="col-md-3">
        <i class="material-icons text-warning me-1 align-middle">person</i>
        <strong>Router Customer:</strong> {{ $router->customer?->name ?? '—' }}
      </div>
    </div>

    {{-- Quick Stats --}}
    <div class="mb-3">
      <span class="badge bg-info text-dark px-3 py-2 shadow-sm">
        <i class="material-icons align-middle me-1">wifi</i> {{ $accessPoints->count() }} APs
      </span>
      <span class="badge bg-primary px-3 py-2 shadow-sm">
        <i class="material-icons align-middle me-1">groups</i> {{ $assignedApCount }} Assigned
      </span>
    </div>


    {{-- Accordion for APs --}}
    <h6 class="mb-3 text-dark">
      <i class="material-icons me-1 text-primary">wifi</i> Access Points (Detailed View)
    </h6>
    <div class="accordion mb-4" id="apAccordion">
      @forelse($accessPoints as $ap)
        <div class="accordion-item mb-2 border rounded shadow-sm">
          <h2 class="accordion-header" id="h{{ $ap->id }}">
            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#c{{ $ap->id }}">
              <i class="material-icons text-success me-2">wifi</i>
              {{ $ap->ap_code ?? 'No Code' }} — {{ $ap->model ?? 'Unknown Model' }}
              <span class="ms-auto badge bg-light text-dark">MAC: {{ $ap->mac_address }}</span>
            </button>
          </h2>
          <div id="c{{ $ap->id }}" class="accordion-collapse collapse" data-bs-parent="#apAccordion">
            <div class="accordion-body">
              <div class="row mb-3">
                <div class="col-md-4">
                  <strong>Status:</strong> 
                  <span class="badge bg-{{ $ap->status==='active'?'success':($ap->status==='inactive'?'secondary':'warning') }}">
                    {{ ucfirst($ap->status) }}
                  </span>
                </div>
                <div class="col-md-4">
                  <strong>Location:</strong> 
                  <span class="text-info">{{ $ap->location?->name ?? '—' }}</span>
                </div>
                <div class="col-md-4">
                  <strong>Assigned Customer:</strong> 
                  @if($ap->customer)
                    <span class="badge bg-success">
                      <i class="material-icons small align-middle me-1">person</i> {{ $ap->customer->name }}
                    </span>
                  @else
                    <span class="badge bg-secondary">Not Assigned</span>
                  @endif
                </div>
              </div>

              {{-- Action Button --}}
              <a href="{{ route('access-points.assign', $ap) }}" class="btn btn-sm btn-outline-primary shadow-sm">
                <i class="material-icons me-1">swap_horiz</i> Assign / Change Customer
              </a>
            </div>
          </div>
        </div>
      @empty
        <div class="alert alert-light text-center mt-3">
          <i class="material-icons me-1">info</i> No Access Points under this router.
        </div>
      @endforelse
    </div>


    {{-- Chart --}}
    <div class="row mb-4">
      <div class="col-md-6 mx-auto">
        <div class="card shadow-sm border-0">
          <div class="card-header bg-light">
            <h6 class="mb-0">
              <i class="material-icons text-primary me-2">pie_chart</i> AP Assignment Summary
            </h6>
          </div>
          <div class="card-body">
            <canvas id="apAssignmentChart" height="220"></canvas>
          </div>
        </div>
      </div>
    </div>

    <hr>



    {{-- Table View --}}
    <h6 class="mb-3 text-dark">
      <i class="material-icons me-1 text-secondary">table_chart</i> Access Points (Quick Table View)
    </h6>
    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>AP Code</th>
            <th>Model</th>
            <th>MAC</th>
            <th>Status</th>
            <th>Location</th>
            <th>Customer</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($accessPoints as $ap)
            <tr>
              <td>{{ $ap->ap_code ?? '—' }}</td>
              <td>{{ $ap->model ?? '—' }}</td>
              <td><code>{{ $ap->mac_address ?? '—' }}</code></td>
              <td>
                <span class="badge bg-{{ $ap->status==='active'?'success':($ap->status==='inactive'?'secondary':'warning') }}">
                  {{ ucfirst($ap->status) }}
                </span>
              </td>
              <td>{{ $ap->location?->name ?? '—' }}</td>
              <td>
                @if($ap->customer)
                  <span class="badge bg-success">{{ $ap->customer->name }}</span>
                @else
                  <span class="badge bg-secondary">Not Assigned</span>
                @endif
              </td>
              <td>
                <a href="{{ route('access-points.assign', $ap) }}" class="btn btn-sm btn-outline-primary">
                  <i class="material-icons small me-1">swap_horiz</i> Assign
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center text-muted">No Access Points found</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('js')
<script src="{{ asset('assets/js/plugins/chartjs.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const ctx = document.getElementById('apAssignmentChart').getContext('2d');
  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: ['Assigned to Customers', 'Unassigned', 'Inactive'],
      datasets: [{
        data: [
          {{ $accessPoints->whereNotNull('customer_id')->count() }},
          {{ $accessPoints->whereNull('customer_id')->count() }},
          {{ $accessPoints->where('status','inactive')->count() }}
        ],
        backgroundColor: ['#10B981', '#F59E0B', '#EF4444'],
        borderWidth: 1,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { position: 'bottom' }
      }
    }
  });
});
</script>
@endpush
