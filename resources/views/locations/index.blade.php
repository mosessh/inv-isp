@extends('layouts.app')

@section('content')
@include('partials.alerts')

<!-- Stats Cards -->
<div class="row mb-4">
    @foreach([
        ['label'=>'Total Locations','value'=>$stats['total'],'icon'=>'place','color'=>'primary'],
        ['label'=>'With Routers','value'=>$stats['withRouters'],'icon'=>'router','color'=>'success'],
        ['label'=>'With Access Points','value'=>$stats['withAccessPoints'],'icon'=>'wifi','color'=>'info'],
    ] as $card)
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex align-items-center">
                <div class="icon icon-shape bg-{{ $card['color'] }} text-white shadow text-center rounded-circle me-3" style="width:45px;height:45px;">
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
        <h6 class="mb-0 text-dark">Location Distribution</h6>
    </div>
    <div class="card-body d-flex justify-content-center">
        <div style="max-width: 350px; width: 70%;">
            <canvas id="locationChart"></canvas>
        </div>
    </div>
</div>

<!-- Table -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-light d-flex flex-wrap align-items-center justify-content-between">
        <h5 class="mb-0 text-dark d-flex align-items-center">
            <i class="material-icons me-2 text-primary">place</i> Locations
        </h5>
        <div class="d-flex flex-wrap gap-2">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search...">
                <button class="btn btn-sm btn-outline-primary">Filter</button>
            </form>
            <a href="{{ route('locations.create') }}" class="btn btn-sm btn-success">
                <i class="material-icons me-1">add</i> New
            </a>
        </div>
    </div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive">
            <table class="table table-hover align-items-center mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Name</th>
                        <th>Region</th>
                        <th>Parent</th>
                        <th>Routers</th>
                        <th>Access Points</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($locations as $l)
                        <tr>
                            <td>{{ $l->name }}</td>
                            <td>{{ $l->region ?? '—' }}</td>
                            <td>{{ $l->parent?->name ?? '—' }}</td>
                            <td><span class="badge bg-info">{{ $l->routers->count() }}</span></td>
                            <td><span class="badge bg-warning">{{ $l->accessPoints->count() }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('locations.show',$l) }}" class="btn btn-sm btn-outline-info">
                                    <i class="material-icons">visibility</i>
                                </a>
                                <a href="{{ route('locations.edit',$l) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="material-icons">edit</i>
                                </a>
                                <form action="{{ route('locations.destroy',$l) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this location?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="material-icons">delete</i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">No locations found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-3 mt-3">{{ $locations->links() }}</div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById("locationChart"), {
        type: "doughnut",
        data: {
            labels: ["With Routers", "With Access Points", "Empty"],
            datasets: [{
                data: [
                    {{ $stats['withRouters'] }},
                    {{ $stats['withAccessPoints'] }},
                    {{ $stats['total'] - ($stats['withRouters'] + $stats['withAccessPoints']) }}
                ],
                backgroundColor: [
                    "#4CAF50", // routers
                    "#03A9F4", // APs
                    "#9E9E9E"  // empty
                ],
                borderWidth: 2,
                borderColor: "#fff"
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: "70%",
            plugins: {
                legend: {
                    position: "bottom",
                    labels: {
                        font: { size: 12, family: "Arial, sans-serif" },
                        color: "#333"
                    }
                }
            }
        }
    });
</script>
@endpush
