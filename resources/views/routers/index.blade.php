@extends('layouts.app')

@section('content')
@include('partials.alerts')

<!-- Reports Row -->
<div class="row mb-4">
    @foreach([
        ['label'=>'Active','value'=>$stats['active'],'icon'=>'check_circle','color'=>'success'],
        ['label'=>'Inactive','value'=>$stats['inactive'],'icon'=>'highlight_off','color'=>'secondary'],
        ['label'=>'Unknown','value'=>$stats['unknown'],'icon'=>'help_outline','color'=>'warning'],
        ['label'=>'Assigned','value'=>$stats['assigned'],'icon'=>'assignment_turned_in','color'=>'info'],
        ['label'=>'Unassigned','value'=>$stats['unassigned'],'icon'=>'assignment_late','color'=>'danger'],
        ['label'=>'Available','value'=>$stats['available'],'icon'=>'inventory_2','color'=>'primary'],
        ['label'=>'Total','value'=>$stats['total'],'icon'=>'storage','color'=>'dark'],
    ] as $card)
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex align-items-center">
                <div class="icon icon-shape bg-gradient-{{ $card['color'] }} text-white shadow text-center border-radius-md me-3">
                    <i class="material-icons">{{ $card['icon'] }}</i>
                </div>
                <div>
                    <p class="text-sm text-muted mb-0">{{ $card['label'] }}</p>
                    <h5 class="mb-0 text-dark">{{ $card['value'] }}</h5>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Chart -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-light">
        <h6 class="mb-0 text-dark">Router Distribution Overview</h6>
    </div>
    <div class="card-body">
        <div class="d-flex justify-content-center">
            <canvas id="routerChart" style="max-width: 420px; max-height: 420px;"></canvas>
        </div>
    </div>
</div>

<!-- Routers Table -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-light d-flex flex-wrap align-items-center justify-content-between">
        <h5 class="mb-0 text-dark d-flex align-items-center">
            <i class="material-icons me-2 text-primary">router</i> Routers
        </h5>
        <div class="d-flex flex-wrap gap-2 align-items-center">

            <!-- Filters -->
            <form method="GET" class="d-flex flex-wrap gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control form-control-sm shadow-sm"
                       placeholder="Search...">
                <select name="status" class="form-select form-select-sm shadow-sm">
                    <option value="">All Status</option>
                    @foreach(['active','inactive','unknown'] as $s)
                        <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <select name="type" class="form-select form-select-sm shadow-sm">
                    <option value="">All Types</option>
                    @foreach(['starlink_kit','gateway','msp_kit','customer_kit'] as $t)
                        <option value="{{ $t }}" @selected(request('type')===$t)>{{ str_replace('_',' ',$t) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-outline-primary shadow-sm">
                    <i class="material-icons me-1">filter_list</i> Filter
                </button>
            </form>

            <!-- Add New -->
            <a href="{{ route('routers.create') }}" class="btn btn-sm btn-primary shadow-sm">
                <i class="material-icons me-1">add_circle</i> Add New
            </a>

            <!-- Import -->
            <form method="POST" action="{{ route('routers.import') }}" enctype="multipart/form-data" class="d-flex align-items-center gap-2">
                @csrf
                <label class="btn btn-sm btn-outline-secondary shadow-sm mb-0">
                    <i class="material-icons me-1">upload</i> Choose CSV
                    <input type="file" name="csv" accept=".csv" hidden onchange="this.form.querySelector('.file-name').textContent=this.files[0]?.name || 'No file'">
                </label>
                <span class="file-name small text-muted">No file</span>
                <button class="btn btn-sm btn-outline-success shadow-sm">
                    <i class="material-icons me-1">check</i> Import
                </button>
            </form>
        </div>
    </div>

    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-items-center mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Kit #</th>
                        <th>Type</th>
                        <th>Model</th>
                        <th>MAC</th>
                        <th>Status</th>
                        <th>Customer</th>
                        <th>Location</th>
                        <th>Access Points</th>
                        <th>Clients</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($routers as $r)
                        <tr>
                            <td class="fw-bold">{{ $r->kit_number }}</td>
                            <td>{{ ucfirst(str_replace('_',' ',$r->router_type)) }}</td>
                            <td>{{ $r->model }}</td>
                            <td><code>{{ $r->mac_address }}</code></td>
                            <td>
                                <span class="badge bg-{{ $r->status==='active'?'success':($r->status==='inactive'?'secondary':'warning') }}">
                                    {{ ucfirst($r->status) }}
                                </span>
                            </td>
                            <td>{{ $r->customer?->name ?? 'Unassigned' }}</td>
                            <td>{{ $r->location?->name ?? 'Unassigned' }}</td>
                            <td>
                                <span class="badge bg-info text-dark">{{ $r->access_points_count }} AP</span>
                            </td>
                            <td>
                                <span class="badge bg-primary text-white">{{ $r->clients_count }} Clients</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('routers.hierarchy',$r->id) }}" class="btn btn-sm btn-outline-info">
                                    <i class="material-icons">account_tree</i>
                                </a>
                                <a href="{{ route('routers.edit',$r) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="material-icons">edit</i>
                                </a>
                                <form action="{{ route('routers.destroy',$r) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this router?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="material-icons">delete</i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="text-center text-muted">No routers found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-3 mt-3">{{ $routers->links() }}</div>
    </div>
</div>

@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById("routerChart"), {
        type: "doughnut",
        data: {
            labels: ["Active", "Inactive", "Unknown", "Assigned", "Unassigned", "Available"],
            datasets: [{
                data: [
                    {{ $stats['active'] }},
                    {{ $stats['inactive'] }},
                    {{ $stats['unknown'] }},
                    {{ $stats['assigned'] }},
                    {{ $stats['unassigned'] }},
                    {{ $stats['available'] }}
                ],
                backgroundColor: ["#4CAF50","#9E9E9E","#FFC107","#03A9F4","#E53935","#00ACC1"],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            cutout: "70%",
            plugins: { 
                legend: { 
                    position: 'bottom',
                    labels: {
                        font: { family: 'Roboto, sans-serif', size: 13 },
                        color: '#333'
                    }
                }
            }
        }
    });
</script>
@endpush
