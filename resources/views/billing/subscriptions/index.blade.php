@extends('layouts.app')

@section('content')
@include('partials.alerts')

<!-- Stats Row -->
<div class="row mb-4">
    @foreach([
        ['label'=>'Total Subscriptions','value'=>$stats['total'],'icon'=>'subscriptions','color'=>'primary'],
        ['label'=>'Active','value'=>$stats['active'],'icon'=>'check_circle','color'=>'success'],
        ['label'=>'Expired','value'=>$stats['expired'],'icon'=>'event_busy','color'=>'danger'],
        ['label'=>'Pending','value'=>$stats['pending'],'icon'=>'schedule','color'=>'warning'],
    ] as $card)
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex align-items-center">
                <div class="icon icon-shape bg-{{ $card['color'] }} text-white rounded-circle me-3" style="width:45px;height:45px;">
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

<!-- Subscriptions Table -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-dark">
            <i class="material-icons text-primary me-2">subscriptions</i> Subscriptions
        </h5>
        <a href="{{ route('billing.subscriptions.create') }}" class="btn btn-sm btn-success">
            <i class="material-icons me-1">add</i> New
        </a>
    </div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive">
            <table class="table table-hover align-items-center mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Customer</th>
                        <th>Plan</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscriptions as $sub)
                        <tr>
                            <td>{{ $sub->customer->name ?? '—' }}</td>
                            <td>{{ $sub->plan->name ?? '—' }}</td>
                            <td>{{ $sub->start_date?->format('d M Y') }}</td>
                            <td>{{ $sub->end_date?->format('d M Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $sub->status==='active'?'success':($sub->status==='pending'?'warning':'danger') }}">
                                    {{ ucfirst($sub->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('billing.subscriptions.show',$sub) }}" class="btn btn-sm btn-outline-info">
                                    <i class="material-icons">visibility</i>
                                </a>
                                <a href="{{ route('billing.subscriptions.edit',$sub) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="material-icons">edit</i>
                                </a>
                                <form action="{{ route('billing.subscriptions.destroy',$sub) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this subscription?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="material-icons">delete</i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">No subscriptions found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-3 mt-3">{{ $subscriptions->links() }}</div>
    </div>
</div>
@endsection
