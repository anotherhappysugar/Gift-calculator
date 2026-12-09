@csrf
@if ($plan->exists) @method('PUT') @endif

<div class="grid gap-3 max-w-md">
  <label class="text-sm">Nama plan
    <input name="name" value="{{ old('name', $plan->name) }}" class="border rounded p-2 w-full">
  </label>

  <label class="text-sm">Difficulty
    <select name="difficulty_id" class="border rounded p-2 w-full">
      @foreach ($difficulties as $d)
        <option value="{{ $d->id }}" @selected(old('difficulty_id', $plan->difficulty_id) == $d->id)>{{ $d->name }}</option>
      @endforeach
    </select>
  </label>

  <label class="text-sm">Room type
    <select name="room_type" class="border rounded p-2 w-full">
      @foreach ($roomTypes as $r)
        <option value="{{ $r->value }}" @selected(old('room_type', $plan->room_type?->value) === $r->value)>{{ $r->label() }}</option>
      @endforeach
    </select>
  </label>

  <label class="text-sm">Jumlah player
    <input type="number" name="player_count" min="1" max="20"
           value="{{ old('player_count', $plan->player_count ?? 2) }}" class="border rounded p-2 w-full">
  </label>

  <label class="text-sm">Gold gift yang dimiliki
    <input type="number" name="gold" min="0" step="0.01"
           value="{{ old('gold', $plan->gold ?? 0) }}" class="border rounded p-2 w-full">
  </label>

  <label class="text-sm">Level sekarang
    <input type="number" name="current_level" min="1" max="50"
           value="{{ old('current_level', $plan->current_level ?? 1) }}" class="border rounded p-2 w-full">
  </label>

  <button class="bg-indigo-600 text-white rounded p-2">Simpan</button>
</div>