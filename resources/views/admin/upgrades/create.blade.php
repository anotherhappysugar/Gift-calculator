@extends('layouts.app')
@section('title', 'Tambah Upgrade')

@section('content')
<h1 class="text-2xl font-bold mb-4">Tambah Upgrade</h1>
<form method="POST" action="{{ route('admin.upgrades.store') }}">
  @include('admin.upgrades._form')
</form>
@endsection