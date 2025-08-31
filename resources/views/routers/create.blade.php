@extends('layouts.app')
@section('content')
@include('partials.alerts')
<div class="card"><div class="card-header"><h5>New Router</h5></div>
<div class="card-body">
  <form method="POST" action="{{ route('routers.store') }}">
    @include('routers._form', ['router'=>null])
  </form>
</div></div>
@endsection
