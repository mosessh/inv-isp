@extends('layouts.app')

@section('content')
<div class="row">
    {{-- Dashboard Cards --}}
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-dark shadow-dark text-center border-radius-xl mt-n4 position-absolute">
                    <i class="material-icons opacity-10">router</i>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">Routers</p>
                    <h4 class="mb-0">{{ $routers }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-primary shadow-primary text-center border-radius-xl mt-n4 position-absolute">
                    <i class="material-icons opacity-10">wifi</i>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">Access Points</p>
                    <h4 class="mb-0">{{ $accessPoints }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-success shadow-success text-center border-radius-xl mt-n4 position-absolute">
                    <i class="material-icons opacity-10">groups</i>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">Customers</p>
                    <h4 class="mb-0">{{ $customers }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-info shadow-info text-center border-radius-xl mt-n4 position-absolute">
                    <i class="material-icons opacity-10">storage</i>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">Locations</p>
                    <h4 class="mb-0">{{ $locations }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Hierarchy Quick Stats --}}
<div class="row mt-4">
    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="material-icons text-primary me-2">hub</i> APs per Router</h6>
            </div>
            <div class="card-body">
                <canvas id="chart-ap-router" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="material-icons text-success me-2">place</i> APs per Location</h6>
            </div>
            <div class="card-body">
                <canvas id="chart-ap-location" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="material-icons text-warning me-2">person</i> APs per Customer</h6>
            </div>
            <div class="card-body">
                <canvas id="chart-ap-customer" height="200"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="{{ asset('assets/js/plugins/chartjs.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script>
    // APs per Router
    new Chart(document.getElementById("chart-ap-router"), {
        type: "bar",
        data: {
            labels: @json(array_keys($apsPerRouter)),
            datasets: [{
                label: "APs",
                data: @json(array_values($apsPerRouter)),
                backgroundColor: "#6366F1"
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // APs per Location
    new Chart(document.getElementById("chart-ap-location"), {
        type: "doughnut",
        data: {
            labels: @json(array_keys($apsPerLocation)),
            datasets: [{
                label: "APs",
                data: @json(array_values($apsPerLocation)),
                backgroundColor: ["#10B981","#3B82F6","#F59E0B","#EF4444","#8B5CF6"]
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // APs per Customer
    new Chart(document.getElementById("chart-ap-customer"), {
        type: "pie",
        data: {
            labels: @json(array_keys($apsPerCustomer)),
            datasets: [{
                label: "APs",
                data: @json(array_values($apsPerCustomer)),
                backgroundColor: ["#4F46E5","#06B6D4","#F97316","#84CC16","#EC4899"]
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
</script>
@endpush
