@extends('layouts.app')
@section('title', 'Plan Baru')

@section('content')
<h1 class="text-2xl font-bold mb-4">Plan Baru</h1>
<form method="POST" action="{{ route('plans.store') }}">
  @include('plans._form')
</form>
@endsection