@csrf
@if ($upgrade->exists) @method('PUT') @endif

<div class="grid gap-3 max-w-lg">
  <label class="text-sm">Nama upgrade
    <input name="name" value="{{ old('name', $upgrade->name) }}" class="border rounded p-2 w-full">
  </label>

  <label class="text-sm">Shop level minimum (kosongkan jika hanya muncul lewat prerequisite)
    <input type="number" name="min_level" value="{{ old('min_level', $upgrade->min_level) }}" class="border rounded p-2 w-full">
  </label>

  <label class="text-sm">Max stack
    <input type="number" name="max_stack" value="{{ old('max_stack', $upgrade->max_stack ?? 1) }}" class="border rounded p-2 w-full">
  </label>

  <label class="text-sm">Prerequisite
    <select name="prerequisite_id" class="border rounded p-2 w-full">
      <option value="">— tanpa prerequisite —</option>
      @foreach ($options as $o)
        <option value="{{ $o->id }}" @selected(old('prerequisite_id', $upgrade->prerequisite_id) == $o->id)>{{ $o->name }}</option>
      @endforeach
    </select>
  </label>

  @foreach (['casual' => 'Casual', 'standard' => 'Standard', 'extreme' => 'Extreme'] as $slug => $label)
    <label class="text-sm">Harga dasar {{ $label }} (pisahkan koma per stack, contoh: 75,150)
      <input name="prices[{{ $slug }}]" value="{{ old("prices.$slug", $prices[$slug] ?? '') }}" class="border rounded p-2 w-full">
    </label>
  @endforeach

  <button class="bg-indigo-600 text-white rounded p-2">Simpan</button>
</div>