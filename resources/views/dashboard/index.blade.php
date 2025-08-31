@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Routers Count -->
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg bg-gradient-primary shadow-primary text-center border-radius-xl mt-n4 position-absolute">
                    <i class="material-icons opacity-10">router</i>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">Routers</p>
                    <h4 class="mb-0">{{ $routersCount ?? 0 }}</h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0">Total Routers in system</p>
            </div>
        </div>
    </div>

    <!-- Access Points -->
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg bg-gradient-success shadow-success text-center border-radius-xl mt-n4 position-absolute">
                    <i class="material-icons opacity-10">wifi</i>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">Access Points</p>
                    <h4 class="mb-0">{{ $accessPointsCount ?? 0 }}</h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0">Total Access Points</p>
            </div>
        </div>
    </div>

    <!-- Billing (Revenue) -->
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg bg-gradient-info shadow-info text-center border-radius-xl mt-n4 position-absolute">
                    <i class="material-icons opacity-10">receipt_long</i>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">Monthly Revenue</p>
                    <h4 class="mb-0">KES {{ number_format($monthlyRevenue ?? 0) }}</h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0">From active clients</p>
            </div>
        </div>
    </div>

    <!-- SMS Sent -->
    <div class="col-xl-3 col-sm-6">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg bg-gradient-warning shadow-warning text-center border-radius-xl mt-n4 position-absolute">
                    <i class="material-icons opacity-10">sms</i>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">SMS Sent</p>
                    <h4 class="mb-0">{{ $smsSentCount ?? 0 }}</h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0">This month</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <!-- Revenue Chart -->
    <div class="col-lg-8">
        <div class="card z-index-2">
            <div class="card-header pb-0">
                <h6>Revenue Overview</h6>
                <p class="text-sm">
                    <i class="fa fa-arrow-up text-success"></i>
                    <span class="font-weight-bold">+15%</span> compared to last month
                </p>
            </div>
            <div class="card-body p-3">
                <div class="chart">
                    <canvas id="chart-line" class="chart-canvas" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Device Distribution Pie -->
    <div class="col-lg-4">
        <div class="card z-index-2">
            <div class="card-header pb-0">
                <h6>Devices Distribution</h6>
            </div>
            <div class="card-body p-3">
                <div class="chart">
                    <canvas id="chart-pie" class="chart-canvas" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Line Chart - Revenue
    const ctxLine = document.getElementById("chart-line").getContext("2d");
    new Chart(ctxLine, {
        type: "line",
        data: {
            labels: @json($revenueMonths ?? ["Jan","Feb","Mar","Apr"]),
            datasets: [{
                label: "Revenue",
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 0,
                borderColor: "#5e72e4",
                backgroundColor: "transparent",
                data: @json($revenueValues ?? [1000,2000,3000,4000]),
                maxBarThickness: 6
            }],
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
        },
    });

    // Pie Chart - Devices
    const ctxPie = document.getElementById("chart-pie").getContext("2d");
    new Chart(ctxPie, {
        type: "doughnut",
        data: {
            labels: ["Routers", "Access Points"],
            datasets: [{
                label: "Devices",
                backgroundColor: ["#4caf50", "#2196f3"],
                data: @json($deviceDistribution ?? [5, 10]),
            }],
        },
        options: {
            responsive: true,
            cutout: "70%",
        },
    });
</script>
@endpush
