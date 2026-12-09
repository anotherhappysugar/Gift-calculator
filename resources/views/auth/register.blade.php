@extends('layouts.app')
@section('title', 'Register')

@section('content')
<h1 class="text-2xl font-bold mb-4">Register</h1>
<form method="POST" action="{{ route('register') }}" class="grid gap-3 max-w-sm">
  @csrf
  <input name="name" value="{{ old('name') }}" placeholder="Nama" class="border rounded p-2">
  <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="border rounded p-2">
  <input type="password" name="password" placeholder="Password (min 8)" class="border rounded p-2">
  <input type="password" name="password_confirmation" placeholder="Ulangi password" class="border rounded p-2">
  <button class="bg-indigo-600 text-white rounded p-2">Daftar</button>
</form>
@endsection