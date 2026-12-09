@extends('layouts.app')
@section('title', 'Edit Upgrade')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit {{ $upgrade->name }}</h1>
<form method="POST" action="{{ route('admin.upgrades.update', $upgrade) }}">
  @include('admin.upgrades._form')
</form>
@endsection