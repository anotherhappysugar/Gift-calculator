@extends('layouts.app')
@section('title', $plan->name)

@section('content')
<div class="flex items-center justify-between mb-2">
  <h1 class="text-2xl font-bold">{{ $plan->name }}</h1>
  <a href="{{ route('plans.edit', $plan) }}" class="text-indigo-600">Edit pengaturan</a>
</div>
<p class="mb-4 text-sm text-slate-600">
  {{ $plan->difficulty->name }} · {{ $plan->room_type->label() }} · {{ $plan->player_count }} player
</p>

<div class="grid grid-cols-3 gap-3 mb-4">
  <div class="bg-white rounded shadow p-3">
    <div class="text-xs text-slate-500">Saldo gold gift</div>
    <div class="text-xl font-bold">{{ number_format($plan->gold, 2) }}</div>
  </div>
  <div class="bg-white rounded shadow p-3">
    <div class="text-xs text-slate-500">Level sekarang</div>
    <div class="text-xl font-bold">{{ $plan->current_level }}</div>
  </div>
  <div class="bg-white rounded shadow p-3">
    <div class="text-xs text-slate-500">Total belanja</div>
    <div class="text-xl font-bold">{{ number_format($plan->totalSpent(), 2) }}</div>
  </div>
</div>

<form method="POST" action="{{ route('plans.wallet', $plan) }}" class="flex flex-wrap gap-3 items-end mb-8 bg-white rounded shadow p-3">
  @csrf @method('PATCH')
  <label class="text-sm">Saldo gold gift
    <input type="number" name="gold" min="0" step="0.01" value="{{ old('gold', $plan->gold) }}" class="border rounded p-2 block">
  </label>
  <label class="text-sm">Level
    <input type="number" name="current_level" min="1" max="50" value="{{ old('current_level', $plan->current_level) }}" class="border rounded p-2 block">
  </label>
  <button class="bg-slate-800 text-white rounded px-3 py-2">Update saldo &amp; level</button>
</form>

<h2 class="font-semibold mb-2">Shop (level {{ $plan->current_level }})</h2>
<table class="w-full bg-white rounded shadow text-sm mb-8">
  @forelse ($available as $o)
    <tr class="border-t">
      <td class="p-2">
        {{ $o['upgrade']->name }}
        @if ($o['upgrade']->max_stack > 1)
          (stack {{ $o['stack'] }}/{{ $o['upgrade']->max_stack }})
        @endif
      </td>
      <td>{{ number_format($o['price'], 2) }}</td>
      <td class="text-right pr-2">
        @if ($o['price'] <= $plan->gold)
          <form method="POST" action="{{ route('plans.items.store', $plan) }}">
            @csrf
            <input type="hidden" name="upgrade_id" value="{{ $o['upgrade']->id }}">
            <button class="text-indigo-600">Beli</button>
          </form>
        @else
          <span class="text-red-500">Kurang {{ number_format($o['price'] - $plan->gold, 2) }}</span>
        @endif
      </td>
    </tr>
  @empty
    <tr><td class="p-3">Tidak ada upgrade tersedia di level ini.</td></tr>
  @endforelse
</table>

<h2 class="font-semibold mb-2">Sudah dibeli</h2>
<ul class="bg-white rounded shadow divide-y">
  @forelse ($plan->items->sortBy('bought_at_level') as $item)
    <li class="p-2 flex justify-between">
      <span>
        Lv {{ $item->bought_at_level }} — {{ $item->upgrade->name }} (stack {{ $item->stack_level }})
        · {{ number_format($item->price_paid, 2) }}
      </span>
      <form method="POST" action="{{ route('plans.items.destroy', [$plan, $item]) }}">
        @csrf @method('DELETE')
        <button class="text-red-600">Batalkan</button>
      </form>
    </li>
  @empty
    <li class="p-3">Belum ada yang dibeli.</li>
  @endforelse
</ul>
@endsection