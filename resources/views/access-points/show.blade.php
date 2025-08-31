@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
  <div class="card-header bg-light d-flex justify-content-between">
    <h5 class="mb-0 text-dark"><i class="material-icons me-2 text-info">wifi</i> Access Point Details</h5>
    <a href="{{ route('access-points.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
  </div>
  <div class="card-body">
    <dl class="row">
      <dt class="col-sm-3">AP Code</dt><dd class="col-sm-9">{{ $ap->ap_code ?? '-' }}</dd>
      <dt class="col-sm-3">Model</dt><dd class="col-sm-9">{{ $ap->model ?? '-' }}</dd>
      <dt class="col-sm-3">MAC Address</dt><dd class="col-sm-9">{{ $ap->mac_address ?? '-' }}</dd>
      <dt class="col-sm-3">Status</dt><dd class="col-sm-9"><span class="badge bg-{{ $ap->status==='active'?'success':($ap->status==='inactive'?'secondary':'warning') }}">{{ ucfirst($ap->status) }}</span></dd>
      <dt class="col-sm-3">Router</dt><dd class="col-sm-9">{{ $ap->router?->kit_number ?? 'Unassigned' }}</dd>
      <dt class="col-sm-3">Location</dt><dd class="col-sm-9">{{ $ap->location?->name ?? 'Unassigned' }}</dd>
      <dt class="col-sm-3">Installation Date</dt><dd class="col-sm-9">{{ $ap->installation_date ?? '-' }}</dd>
      <dt class="col-sm-3">GIS Code</dt><dd class="col-sm-9">{{ $ap->gis_code ?? '-' }}</dd>
      <dt class="col-sm-3">Photo</dt>
      <dd class="col-sm-9">
        @if($ap->photo_url)
          <img src="{{ $ap->photo_url }}" alt="AP Photo" class="img-thumbnail" style="max-height:200px;">
        @else
          <span class="text-muted">No photo uploaded</span>
        @endif
      </dd>
    </dl>
  </div>
</div>
@endsection
