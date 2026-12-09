@extends('layouts.app')
@section('title', 'Login')

@section('content')
<h1 class="text-2xl font-bold mb-4">Login</h1>
<form method="POST" action="{{ route('login') }}" class="grid gap-3 max-w-sm">
  @csrf
  <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="border rounded p-2">
  <input type="password" name="password" placeholder="Password" class="border rounded p-2">
  <label class="text-sm"><input type="checkbox" name="remember"> Ingat saya</label>
  <button class="bg-indigo-600 text-white rounded p-2">Login</button>
</form>
@endsection