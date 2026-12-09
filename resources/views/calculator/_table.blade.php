<table class="w-full bg-white rounded shadow text-sm">
  <thead class="bg-slate-100 text-left">
    <tr>
      <th class="p-2">Upgrade</th><th>Shop Lv</th><th>Syarat</th>
      <th>Stack</th><th>Base</th><th>Harga (gold gift)</th>
    </tr>
  </thead>
  <tbody>
  @foreach ($rows as $row)
    @foreach ($row['stacks'] as $s)
      <tr class="border-t">
        <td class="p-2">{{ $loop->first ? $row['upgrade'] : '' }}</td>
        <td>{{ $loop->first ? ($row['min_level'] ?? '—') : '' }}</td>
        <td>{{ $loop->first ? ($row['requires'] ?? '') : '' }}</td>
        <td>{{ $s['stack'] }}</td>
        <td>{{ $s['base_price'] }}</td>
        <td class="font-semibold">{{ number_format($s['price'], $s['price'] == floor($s['price']) ? 0 : 2) }}</td>
      </tr>
    @endforeach
  @endforeach
  </tbody>
</table>