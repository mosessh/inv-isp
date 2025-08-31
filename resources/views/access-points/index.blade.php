 @extends('layouts.app')

@section('content')
@include('partials.alerts')

<!-- Reports -->
<div class="row mb-4">
    @foreach([
        ['label'=>'Active','value'=>$stats['active'],'icon'=>'wifi','color'=>'success'],
        ['label'=>'Inactive','value'=>$stats['inactive'],'icon'=>'wifi_off','color'=>'secondary'],
        ['label'=>'Unknown','value'=>$stats['unknown'],'icon'=>'help_outline','color'=>'warning'],
        ['label'=>'Assigned','value'=>$stats['assigned'],'icon'=>'hub','color'=>'info'],
        ['label'=>'Unassigned','value'=>$stats['unassigned'],'icon'=>'dns','color'=>'danger'],
        ['label'=>'Total','value'=>$stats['total'],'icon'=>'storage','color'=>'dark'],
    ] as $card)
    <div class="col-lg-2 col-md-4 col-6 mb-3">
        <div class="card shadow-sm border-0 text-center">
            <div class="card-body p-3">
                <i class="material-icons text-{{ $card['color'] }} mb-2" style="font-size:24px">{{ $card['icon'] }}</i>
                <p class="text-muted mb-1 small">{{ $card['label'] }}</p>
                <h6 class="fw-bold">{{ $card['value'] }}</h6>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Chart -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-light">
        <h6 class="mb-0 text-dark">Access Point Status Distribution</h6>
    </div>
    <div class="card-body text-center">
        <canvas id="apChart" height="150" style="max-height:250px;max-width:400px"></canvas>
    </div>
</div>

<!-- Table -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-gradient-light d-flex flex-wrap align-items-center justify-content-between">
        <h5 class="mb-0 text-dark d-flex align-items-center">
            <i class="material-icons me-2 text-primary">wifi</i> Access Points
        </h5>
        <div class="d-flex flex-wrap gap-2">
            <form method="GET" class="d-flex flex-wrap gap-2">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search...">

                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    @foreach(['active','inactive','unknown'] as $s)
                        <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>

                <!-- ✅ Customer Filter -->
                <select name="customer_id" class="form-select form-select-sm">
                    <option value="">All Customers</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" @selected(request('customer_id')==$c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>

                <button class="btn btn-sm btn-outline-primary">
                    <i class="material-icons me-1">filter_list</i> Filter
                </button>
            </form>

            <a href="{{ route('access-points.create') }}" class="btn btn-sm btn-success">
                <i class="material-icons me-1">add</i> New
            </a>

            <form method="POST" action="{{ route('access-points.import') }}" enctype="multipart/form-data" class="d-flex gap-2">
                @csrf
                <input type="file" name="csv" class="form-control form-control-sm" accept=".csv">
                <button class="btn btn-sm btn-outline-secondary">
                    <i class="material-icons me-1">upload</i> Import
                </button>
            </form>

            <a href="{{ route('access-points.export') }}" class="btn btn-sm btn-outline-info">
                <i class="material-icons me-1">download</i> Export
            </a>
        </div>
    </div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive">
            <table class="table table-hover align-items-center mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>AP Code</th>
                        <th>Model</th>
                        <th>MAC</th>
                        <th>Status</th>
                        <th>Router</th>
                        <th>Location</th>
                        <th>Customer</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aps as $ap)
                        <tr>
                            <td>{{ $ap->ap_code }}</td>
                            <td>{{ $ap->model }}</td>
                            <td>{{ $ap->mac_address }}</td>
                            <td>
                                <span class="badge bg-{{ $ap->status==='active'?'success':($ap->status==='inactive'?'secondary':'warning') }}">
                                    {{ ucfirst($ap->status) }}
                                </span>
                            </td>
                            <td>{{ $ap->router?->kit_number ?? 'Unassigned' }}</td>
                            <td>{{ $ap->location?->name ?? 'Unassigned' }}</td>
                            <td>
                                @if($ap->customer)
                                    <span class="badge bg-success">{{ $ap->customer->name }}</span>
                                @else
                                    <span class="badge bg-secondary">None</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('access-points.show',$ap) }}" class="btn btn-sm btn-outline-info">
                                    <i class="material-icons">visibility</i>
                                </a>
                                <a href="{{ route('access-points.edit',$ap) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="material-icons">edit</i>
                                </a>
                                <a href="{{ route('access-points.assign',$ap) }}" class="btn btn-sm btn-outline-warning" title="Assign Customer">
                                    <i class="material-icons">hub</i>
                                </a>
                                <form action="{{ route('access-points.destroy',$ap) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this AP?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="material-icons">delete</i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">No access points found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-3 mt-3">{{ $aps->links() }}</div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById("apChart"), {
        type: "doughnut",
        data: {
            labels: ["Active","Inactive","Unknown","Assigned","Unassigned"],
            datasets: [{
                data: [
                    {{ $stats['active'] }},
                    {{ $stats['inactive'] }},
                    {{ $stats['unknown'] }},
                    {{ $stats['assigned'] }},
                    {{ $stats['unassigned'] }},
                ],
                backgroundColor: ["#4CAF50","#9E9E9E","#FFC107","#03A9F4","#215580ff"],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endpush
