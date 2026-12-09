@extends('layouts.app')
@section('title', 'Edit Plan')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Plan</h1>
<form method="POST" action="{{ route('plans.update', $plan) }}">
  @include('plans._form')
</form>
@endsection