@extends('layouts.app')

@section('content')
@include('partials.alerts')

<form method="POST" action="{{ route('access-points.store') }}">
  @csrf
  @include('access-points.partials.form', ['title' => 'Create Access Point'])
</form>
@endsection
