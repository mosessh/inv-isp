@extends('layouts.app')

@section('content')
@include('partials.alerts')

<!-- Stats -->
<div class="row mb-4">
    @foreach([
        ['label'=>'Total Invoices','value'=>$stats['total'],'icon'=>'receipt_long','color'=>'primary'],
        ['label'=>'Paid','value'=>$stats['paid'],'icon'=>'check_circle','color'=>'success'],
        ['label'=>'Pending','value'=>$stats['pending'],'icon'=>'schedule','color'=>'warning'],
        ['label'=>'Overdue','value'=>$stats['overdue'],'icon'=>'error','color'=>'danger'],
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

<!-- Invoices Table -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-light d-flex flex-wrap align-items-center justify-content-between">
        <h5 class="mb-0 text-dark d-flex align-items-center">
            <i class="material-icons me-2 text-primary">receipt_long</i> Invoices
        </h5>
        <div class="d-flex flex-wrap gap-2">
            <form method="GET" class="d-flex flex-wrap gap-2">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search...">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    @foreach(['paid','pending','overdue'] as $s)
                        <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-outline-primary">Filter</button>
            </form>
            <a href="{{ route('billing.invoices.create') }}" class="btn btn-sm btn-success">
                <i class="material-icons me-1">add</i> New Invoice
            </a>
        </div>
    </div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive">
            <table class="table table-hover align-items-center mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                        <tr>
                            <td>{{ $inv->invoice_number }}</td>
                            <td>{{ $inv->customer?->name }}</td>
                            <td>${{ number_format($inv->amount,2) }}</td>
                            <td>
                                <span class="badge bg-{{ $inv->status === 'paid' ? 'success' : ($inv->status === 'pending' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($inv->status) }}
                                </span>
                            </td>
                            <td>{{ $inv->due_date->format('d M Y') }}</td>
                            <td class="text-end">
                                <a href="{{ route('billing.invoices.show',$inv) }}" class="btn btn-sm btn-outline-info">
                                    <i class="material-icons">visibility</i>
                                </a>
                                <a href="{{ route('billing.invoices.edit',$inv) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="material-icons">edit</i>
                                </a>
                                <form action="{{ route('billing.invoices.destroy',$inv) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this invoice?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="material-icons">delete</i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">No invoices found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-3 mt-3">{{ $invoices->links() }}</div>
    </div>
</div>
@endsection
