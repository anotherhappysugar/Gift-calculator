@extends('layouts.app')
@section('title', 'Admin: Upgrades')

@section('content')
<div class="flex items-center justify-between mb-4">
  <h1 class="text-2xl font-bold">Daftar Upgrade</h1>
  <a href="{{ route('admin.upgrades.create') }}" class="bg-indigo-600 text-white rounded px-3 py-2">+ Upgrade</a>
</div>

<table class="w-full bg-white rounded shadow text-sm">
  <thead class="bg-slate-100 text-left">
    <tr><th class="p-2">Nama</th><th>Shop Lv</th><th>Stack</th><th>Prerequisite</th><th>Harga dasar (Casual / Standard / Extreme)</th><th></th></tr>
  </thead>
  <tbody>
  @foreach ($upgrades as $u)
    <tr class="border-t">
      <td class="p-2">{{ $u->name }}</td>
      <td>{{ $u->min_level ?? '—' }}</td>
      <td>{{ $u->max_stack }}</td>
      <td>{{ $u->prerequisite?->name }}</td>
      <td>
  @php $p = $u->priceStrings(); @endphp
  <span class="text-green-700">{{ $p['casual'] ?? '-' }}</span> /
  <span class="text-amber-600">{{ $p['standard'] ?? '-' }}</span> /
  <span class="text-red-600">{{ $p['extreme'] ?? '-' }}</span>
</td>
      <td>
        <a href="{{ route('admin.upgrades.edit', $u) }}" class="text-indigo-600">Edit</a>
        <form method="POST" action="{{ route('admin.upgrades.destroy', $u) }}" class="inline"
              onsubmit="return confirm('Hapus {{ $u->name }}?')">
          @csrf @method('DELETE')
          <button class="text-red-600">Hapus</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
@endsection