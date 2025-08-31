@extends('layouts.app')

@section('content')
@include('partials.alerts')

<!-- Stats -->
<div class="row mb-4">
    @foreach([
        ['label'=>'Total Plans','value'=>$stats['total'],'icon'=>'view_list','color'=>'primary'],
        ['label'=>'Active Plans','value'=>$stats['active'],'icon'=>'check_circle','color'=>'success'],
        ['label'=>'Inactive Plans','value'=>$stats['inactive'],'icon'=>'block','color'=>'secondary'],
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

<!-- Plans Table -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-dark d-flex align-items-center">
            <i class="material-icons me-2 text-primary">view_list</i> Plans
        </h5>
        <a href="{{ route('billing.plans.create') }}" class="btn btn-sm btn-success">
            <i class="material-icons me-1">add</i> New Plan
        </a>
    </div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive">
            <table class="table table-hover align-items-center mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Name</th>
                        <th>Speed</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($plans as $p)
                        <tr>
                            <td>{{ $p->name }}</td>
                            <td>{{ $p->speed }} Mbps</td>
                            <td>${{ number_format($p->price,2) }}</td>
                            <td>
                                <span class="badge bg-{{ $p->status==='active'?'success':'secondary' }}">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('billing.plans.show',$p) }}" class="btn btn-sm btn-outline-info">
                                    <i class="material-icons">visibility</i>
                                </a>
                                <a href="{{ route('billing.plans.edit',$p) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="material-icons">edit</i>
                                </a>
                                <form action="{{ route('billing.plans.destroy',$p) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this plan?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="material-icons">delete</i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">No plans found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-3 mt-3">{{ $plans->links() }}</div>
    </div>
</div>
@endsection
