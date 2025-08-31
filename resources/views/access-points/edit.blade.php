@extends('layouts.app')

@section('content')
@include('partials.alerts')

<form method="POST" action="{{ route('access-points.update',$ap) }}">
  @csrf @method('PUT')
  @include('access-points.partials.form', ['title' => 'Edit Access Point'])
</form>
@endsection
