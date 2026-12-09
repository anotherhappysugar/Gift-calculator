@if (session('status'))
  <div class="mb-4 rounded bg-green-100 p-3">{{ session('status') }}</div>
@endif
@if ($errors->any())
  <div class="mb-4 rounded bg-red-100 p-3">
    <ul class="list-disc pl-5">
      @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
  </div>
@endif