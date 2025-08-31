@extends('layouts.app')

@section('content')
@include('partials.alerts')

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-dark">
            <i class="material-icons text-primary me-2">place</i> {{ $location->name }}
        </h5>
        <div class="d-flex gap-2">
            <a href="{{ route('locations.edit',$location) }}" class="btn btn-sm btn-outline-primary">
                <i class="material-icons">edit</i> Edit
            </a>
            <a href="{{ route('locations.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="material-icons">arrow_back</i> Back
            </a>
        </div>
    </div>
    <div class="card-body">
        <p><strong>Region:</strong> {{ $location->region ?? '—' }}</p>
        <p><strong>Address:</strong> {{ $location->address ?? '—' }}</p>
        <p><strong>Parent:</strong> {{ $location->parent?->name ?? '—' }}</p>
        <p><strong>Description:</strong> {{ $location->description ?? '—' }}</p>
    </div>
</div>

<!-- Child Locations -->
@if($location->children->count())
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-light">
        <h6 class="mb-0 text-dark"><i class="material-icons me-2 text-secondary">subdirectory_arrow_right</i> Sub Locations</h6>
    </div>
    <div class="card-body">
        <ul class="list-group">
            @foreach($location->children as $child)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    {{ $child->name }}
                    <a href="{{ route('locations.show',$child) }}" class="btn btn-sm btn-outline-info">View</a>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endif

<!-- Routers -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-light">
        <h6 class="mb-0 text-dark"><i class="material-icons me-2 text-success">router</i> Routers</h6>
    </div>
    <div class="card-body">
        <ul class="list-group">
            @forelse($location->routers as $r)
                <li class="list-group-item">
                    {{ $r->kit_number }} ({{ $r->status }})
                </li>
            @empty
                <p class="text-muted">No routers assigned</p>
            @endforelse
        </ul>
    </div>
</div>

<!-- Access Points -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-light">
        <h6 class="mb-0 text-dark"><i class="material-icons me-2 text-info">wifi</i> Access Points</h6>
    </div>
    <div class="card-body">
        <ul class="list-group">
            @forelse($location->accessPoints as $ap)
                <li class="list-group-item">
                    {{ $ap->ap_code ?? '—' }} ({{ $ap->status }})
                </li>
            @empty
                <p class="text-muted">No access points assigned</p>
            @endforelse
        </ul>
    </div>
</div>
@endsection
