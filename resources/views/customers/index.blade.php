@extends('layouts.app')

@section('content')
@include('partials.alerts')
 
<div class="row mb-4">
    @foreach([
        ['label'=>'Total Customers','value'=>$stats['total'],'icon'=>'groups','color'=>'primary'],
        ['label'=>'With Routers','value'=>$stats['withRouters'],'icon'=>'router','color'=>'success'],
        ['label'=>'Without Routers','value'=>$stats['withoutRouters'],'icon'=>'router_off','color'=>'secondary'],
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
        <h6 class="mb-0 text-dark">Customer Distribution</h6>
    </div>
    <div class="card-body">
         <div style="max-width: 350px; width: 70%;">
            <canvas id="routerChart"></canvas>
        </div>
       
    </div>
</div>

<!-- Customers Table -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-light d-flex flex-wrap align-items-center justify-content-between">
        <h5 class="mb-0 text-dark d-flex align-items-center">
            <i class="material-icons me-2 text-primary">groups</i> Customers
        </h5>
        <div class="d-flex flex-wrap gap-2">
            <form method="GET" class="d-flex flex-wrap gap-2">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search...">
                <button class="btn btn-sm btn-outline-primary">Filter</button>
            </form>

            <a href="{{ route('customers.create') }}" class="btn btn-sm btn-success">
                <i class="material-icons me-1">add</i> New
            </a>

            <form method="POST" action="{{ route('customers.import') }}" enctype="multipart/form-data" class="d-flex gap-2">
                @csrf
                <input type="file" name="csv" class="form-control form-control-sm" accept=".csv">
                <button class="btn btn-sm btn-outline-secondary">
                    <i class="material-icons me-1">upload</i> Import
                </button>
            </form>
        </div>
    </div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive">
            <table class="table table-hover align-items-center mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Region</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $c)
                        <tr>
                            <td>{{ $c->name }}</td>
                            <td>{{ $c->email }}</td>
                            <td>{{ $c->phone }}</td>
                            <td>{{ $c->region }}</td>
                            <td class="text-end">
                                <a href="{{ route('customers.show',$c) }}" class="btn btn-sm btn-outline-info">
                                    <i class="material-icons">visibility</i>
                                </a>
                                <a href="{{ route('customers.edit',$c) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="material-icons">edit</i>
                                </a>
                                <form action="{{ route('customers.destroy',$c) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this customer?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="material-icons">delete</i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">No customers found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-3 mt-3">{{ $customers->links() }}</div>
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
                    {{ $stats['active'] ?? 0 }},
                    {{ $stats['inactive'] ?? 0 }},
                    {{ $stats['unknown'] ?? 0 }},
                    {{ $stats['assigned'] ?? 0 }},
                    {{ $stats['unassigned'] ?? 0 }},
                    {{ $stats['available'] ?? 0 }}
                ],
                backgroundColor: [
                    "#4CAF50", // Active
                    "#9E9E9E", // Inactive
                    "#FFC107", // Unknown
                    "#03A9F4", // Assigned
                    "#FF5722", // Unassigned
                    "#8BC34A"  // Available
                ],
                borderWidth: 2,
                borderColor: "#fff"
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: "70%", // thinner ring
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
 
