@extends('layouts.app')
@section('content')
@include('partials.alerts')
<div class="card"><div class="card-header"><h5>Edit Router</h5></div>
<div class="card-body">
  <form method="POST" action="{{ route('routers.update',$router) }}">
    @method('PUT')
    @include('routers._form', ['router'=>$router])
  </form>
</div></div>
@endsection
