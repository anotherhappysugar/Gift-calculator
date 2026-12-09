@extends('layouts.app')
@section('title', 'Build Plans')

@section('content')
<div class="flex items-center justify-between mb-4">
  <h1 class="text-2xl font-bold">Build Plans</h1>
  <a href="{{ route('plans.create') }}" class="bg-indigo-600 text-white rounded px-3 py-2">+ Plan Baru</a>
</div>

<table class="w-full bg-white rounded shadow text-sm">
  <thead class="bg-slate-100 text-left">
    <tr><th class="p-2">Nama</th><th>Difficulty</th><th>Room</th><th>Player</th><th>Item</th><th>Total</th><th></th></tr>
  </thead>
  <tbody>
  @forelse ($plans as $plan)
    <tr class="border-t">
      <td class="p-2"><a href="{{ route('plans.show', $plan) }}" class="text-indigo-600">{{ $plan->name }}</a></td>
      <td>{{ $plan->difficulty->name }}</td>
      <td>{{ $plan->room_type->label() }}</td>
      <td>{{ $plan->player_count }}</td>
      <td>{{ $plan->items->count() }}</td>
      <td>{{ number_format($plan->totalSpent(), 2) }}</td>
      <td>
        <a href="{{ route('plans.edit', $plan) }}" class="text-indigo-600">Edit</a>
        <form method="POST" action="{{ route('plans.destroy', $plan) }}" class="inline"
              onsubmit="return confirm('Hapus plan ini?')">
          @csrf @method('DELETE')
          <button class="text-red-600">Hapus</button>
        </form>
      </td>
    </tr>
  @empty
    <tr><td colspan="7" class="p-3">Belum ada plan.</td></tr>
  @endforelse
  </tbody>
</table>
@endsection