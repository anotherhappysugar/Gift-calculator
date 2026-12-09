@extends('layouts.app')
@section('title', 'Kalkulator')

@section('content')
@php $in = $input ?? []; @endphp

<h1 class="text-2xl font-bold mb-4">Kalkulator Upgrade Shop</h1>

<form method="POST" action="{{ route('calculator.calculate') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-6">
  @csrf
  <select name="difficulty" class="border rounded p-2">
    @foreach ($difficulties as $d)
      <option value="{{ $d->slug }}" @selected(old('difficulty', $in['difficulty'] ?? null) === $d->slug)>{{ $d->name }}</option>
    @endforeach
  </select>

  <select name="room_type" class="border rounded p-2">
    @foreach ($roomTypes as $r)
      <option value="{{ $r->value }}" @selected(old('room_type', $in['room_type'] ?? null) === $r->value)>{{ $r->label() }}</option>
    @endforeach
  </select>

  <input type="number" name="player_count" min="1" max="20"
         value="{{ old('player_count', $in['player_count'] ?? 2) }}" class="border rounded p-2">

  <button class="bg-indigo-600 text-white rounded p-2">Hitung</button>
</form>

@if ($result)
  @include('calculator._table', ['rows' => $result])
@endif
@endsection