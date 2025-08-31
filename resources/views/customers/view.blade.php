@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0 mb-4">
  <div class="card-body">
    <h4 class="text-dark">{{ $customer->name }}</h4>
    <p class="mb-1"><i class="material-icons text-primary">email</i> {{ $customer->email ?? 'N/A' }}</p>
    <p class="mb-1"><i class="material-icons text-primary">phone</i> {{ $customer->phone ?? 'N/A' }}</p>
    <p class="mb-1"><i class="material-icons text-primary">place</i> {{ $customer->region ?? 'N/A' }}</p>
    <p><i class="material-icons text-primary">home</i> {{ $customer->address ?? 'N/A' }}</p>
  </div>
</div>

<!-- Linked Routers -->
<div class="card shadow-sm border-0">
  <div class="card-header bg-light">
    <h6 class="mb-0 text-dark">Routers</h6>
  </div>
  <div class="card-body">
    @if($customer->routers->count())
      <ul class="list-group">
        @foreach($customer->routers as $r)
          <li class="list-group-item d-flex justify-content-between align-items-center">
            {{ $r->kit_number }} ({{ ucfirst($r->status) }})
            <a href="{{ route('routers.edit',$r) }}" class="btn btn-sm btn-outline-primary">Manage</a>
          </li>
        @endforeach
      </ul>
    @else
      <p class="text-muted">No routers assigned</p>
    @endif
  </div>
</div>
@endsection
