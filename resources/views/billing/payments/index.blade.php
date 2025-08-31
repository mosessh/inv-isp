@extends('layouts.app')

@section('content')
@include('partials.alerts')

<!-- Stats Row -->
<div class="row mb-4">
    @foreach([
        ['label'=>'Total Payments','value'=>$stats['total'],'icon'=>'payments','color'=>'primary'],
        ['label'=>'Successful','value'=>$stats['successful'],'icon'=>'check_circle','color'=>'success'],
        ['label'=>'Pending','value'=>$stats['pending'],'icon'=>'schedule','color'=>'warning'],
        ['label'=>'Failed','value'=>$stats['failed'],'icon'=>'error','color'=>'danger'],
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

<!-- Chart -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-light">
        <h6 class="mb-0 text-dark"><i class="material-icons text-primary me-2">pie_chart</i> Payment Methods</h6>
    </div>
    <div class="card-body d-flex justify-content-center">
        <div style="max-width: 320px; width: 100%;">
            <canvas id="paymentChart"></canvas>
        </div>
    </div>
</div>

<!-- Payments Table -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-dark d-flex align-items-center">
            <i class="material-icons text-primary me-2">payments</i> Payments
        </h5>
        <a href="{{ route('billing.payments.create') }}" class="btn btn-sm btn-success">
            <i class="material-icons me-1">add</i> New
        </a>
    </div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive">
            <table class="table table-hover align-items-center mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Customer</th>
                        <th>Invoice</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $p)
                        <tr>
                            <td>{{ $p->customer->name ?? '—' }}</td>
                            <td>#{{ $p->invoice->id ?? '—' }}</td>
                            <td>${{ number_format($p->amount,2) }}</td>
                            <td>{{ ucfirst($p->method) }}</td>
                            <td>
                                <span class="badge bg-{{ $p->status==='successful'?'success':($p->status==='pending'?'warning':'danger') }}">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                            <td>{{ $p->created_at->format('d M Y') }}</td>
                            <td class="text-end">
                                <a href="{{ route('billing.payments.show',$p) }}" class="btn btn-sm btn-outline-info">
                                    <i class="material-icons">visibility</i>
                                </a>
                                <a href="{{ route('billing.payments.edit',$p) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="material-icons">edit</i>
                                </a>
                                <form action="{{ route('billing.payments.destroy',$p) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this payment?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="material-icons">delete</i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">No payments found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-3 mt-3">{{ $payments->links() }}</div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById("paymentChart"), {
        type: "doughnut",
        data: {
            labels: ["Cash", "Mpesa", "Bank"],
            datasets: [{
                data: [
                    {{ $stats['cash'] ?? 0 }},
                    {{ $stats['mpesa'] ?? 0 }},
                    {{ $stats['bank'] ?? 0 }}
                ],
                backgroundColor: ["#4CAF50","#2196F3","#FF9800"],
                borderColor: "#fff",
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: "70%",
            plugins: {
                legend: {
                    position: "bottom",
                    labels: { font: { size: 12 }, color: "#333" }
                }
            }
        }
    });
</script>
@endpush
