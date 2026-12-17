<h1>Stok per Gudang</h1>
@foreach ($warehouses as $warehouse)
    <h3>{{ $warehouse->name }} ({{ $warehouse->location }})</h3>
    <ul>
        @forelse ($warehouse->items as $row)
            <li>{{ $row->item->name }}: {{ $row->quantity }} unit</li>
        @empty
            <li>Belum ada stok.</li>
        @endforelse
    </ul>
@endforeach